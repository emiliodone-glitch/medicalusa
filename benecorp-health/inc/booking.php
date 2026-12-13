<?php
/**
 * Online appointment booking.
 *
 * - Availability comes from Appearance → Customize → "Benecorp: appointments"
 *   (working days, hours, slot length, notice, blocked dates).
 * - Visitors book on /book/ (/es/book/); the page talks to two REST routes:
 *     GET  /wp-json/benecorp/v1/slots?date=YYYY-MM-DD
 *     POST /wp-json/benecorp/v1/appointments
 * - Each booking is stored as an "Appointment" in the admin, with a status
 *   (pending / confirmed / completed / cancelled), and both the client and the
 *   office receive an email.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;

const BC_APPT_STATUSES = array( 'pending', 'confirmed', 'completed', 'cancelled' );

/* -------------------------------------------------------------------------
 * Settings
 * ---------------------------------------------------------------------- */

/**
 * Booking configuration (also sent to the browser).
 */
function bc_booking_config() {
	$days    = array_filter( array_map( 'intval', explode( ',', (string) get_theme_mod( 'bc_book_days', '1,2,3,4,5,6' ) ) ) );
	$blocked = array_filter( array_map( 'trim', explode( ',', (string) get_theme_mod( 'bc_book_blocked', '2026-12-25,2027-01-01' ) ) ) );
	$now     = new DateTimeImmutable( 'now', wp_timezone() );
	return array(
		'days'     => array_values( $days ),                                   // ISO weekdays, 1 = Monday.
		'start'    => (string) get_theme_mod( 'bc_book_start', '09:00' ),      // Weekday opening.
		'end'      => (string) get_theme_mod( 'bc_book_end', '18:00' ),
		'satStart' => (string) get_theme_mod( 'bc_book_sat_start', '10:00' ),  // Saturday hours.
		'satEnd'   => (string) get_theme_mod( 'bc_book_sat_end', '14:00' ),
		'slot'     => max( 15, (int) get_theme_mod( 'bc_book_slot', 30 ) ),     // Minutes.
		'notice'   => max( 0, (int) get_theme_mod( 'bc_book_notice', 4 ) ),    // Hours of notice.
		'ahead'    => max( 7, (int) get_theme_mod( 'bc_book_ahead', 45 ) ),    // Days bookable ahead.
		'capacity' => max( 1, (int) get_theme_mod( 'bc_book_capacity', 1 ) ), // Appointments per slot.
		'blocked'  => array_values( $blocked ),
		'today'    => $now->format( 'Y-m-d' ),
		'now'      => $now->format( 'Y-m-d\TH:i' ),
		'tz'       => wp_timezone_string(),
	);
}

/**
 * Opening and closing time for a given date, or null if closed.
 *
 * @param DateTimeImmutable $day Day.
 * @param array             $cfg Config.
 * @return array{0:string,1:string}|null
 */
function bc_booking_hours( DateTimeImmutable $day, array $cfg ) {
	$dow = (int) $day->format( 'N' );
	if ( ! in_array( $dow, $cfg['days'], true ) || in_array( $day->format( 'Y-m-d' ), $cfg['blocked'], true ) ) {
		return null;
	}
	return 6 === $dow ? array( $cfg['satStart'], $cfg['satEnd'] ) : array( $cfg['start'], $cfg['end'] );
}

/**
 * Times offered on a date with their availability.
 *
 * @param string $date Y-m-d.
 * @return array<array{t:string,available:bool}>
 */
function bc_booking_slots( $date ) {
	$cfg = bc_booking_config();
	$tz  = wp_timezone();
	$day = DateTimeImmutable::createFromFormat( '!Y-m-d', $date, $tz );
	if ( ! $day || $day->format( 'Y-m-d' ) !== $date ) {
		return array();
	}
	$today = new DateTimeImmutable( 'today', $tz );
	if ( $day < $today || $day > $today->modify( '+' . $cfg['ahead'] . ' days' ) ) {
		return array();
	}
	$hours = bc_booking_hours( $day, $cfg );
	if ( ! $hours ) {
		return array();
	}

	$earliest = ( new DateTimeImmutable( 'now', $tz ) )->modify( '+' . $cfg['notice'] . ' hours' );
	$taken    = bc_booking_taken( $date );
	$out      = array();
	$t        = DateTimeImmutable::createFromFormat( 'Y-m-d H:i', $date . ' ' . $hours[0], $tz );
	$end      = DateTimeImmutable::createFromFormat( 'Y-m-d H:i', $date . ' ' . $hours[1], $tz );
	if ( ! $t || ! $end ) {
		return array();
	}
	while ( $t->modify( '+' . $cfg['slot'] . ' minutes' ) <= $end ) {
		$key   = $t->format( 'H:i' );
		$out[] = array(
			't'         => $key,
			'available' => $t >= $earliest && ( $taken[ $key ] ?? 0 ) < $cfg['capacity'],
		);
		$t = $t->modify( '+' . $cfg['slot'] . ' minutes' );
	}
	return $out;
}

/**
 * Number of active appointments per time on a date.
 *
 * @param string $date Y-m-d.
 * @return array<string,int>
 */
function bc_booking_taken( $date ) {
	$ids   = get_posts(
		array(
			'post_type'      => 'bc_appointment',
			'post_status'    => 'private',
			'posts_per_page' => 200,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array( 'key' => '_bc_date', 'value' => $date ),
				array( 'key' => '_bc_status', 'value' => 'cancelled', 'compare' => '!=' ),
			),
		)
	);
	$taken = array();
	foreach ( $ids as $id ) {
		$time           = (string) get_post_meta( $id, '_bc_time', true );
		$taken[ $time ] = ( $taken[ $time ] ?? 0 ) + 1;
	}
	return $taken;
}

/* -------------------------------------------------------------------------
 * Post type & admin
 * ---------------------------------------------------------------------- */

add_action(
	'init',
	static function () {
		register_post_type(
			'bc_appointment',
			array(
				'labels'          => array(
					'name'          => 'Appointments',
					'singular_name' => 'Appointment',
					'menu_name'     => 'Appointments',
					'edit_item'     => 'Appointment',
				),
				'public'          => false,
				'show_ui'         => true,
				'menu_icon'       => 'dashicons-calendar-alt',
				'menu_position'   => 2,
				'supports'        => array( 'title' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

/**
 * Human label for a service slug ("general" included).
 *
 * @param string $slug Slug.
 */
function bc_booking_service_name( $slug ) {
	$svc = bc_service( $slug );
	return $svc ? $svc['name'] : bc_t( 'book_general' );
}

add_filter(
	'manage_bc_appointment_posts_columns',
	static function () {
		return array(
			'cb'        => '<input type="checkbox">',
			'title'     => 'Client',
			'bc_when'   => 'Date & time',
			'bc_svc'    => 'Service',
			'bc_mode'   => 'Format',
			'bc_phone'  => 'Phone',
			'bc_status' => 'Status',
		);
	}
);

add_action(
	'manage_bc_appointment_posts_custom_column',
	static function ( $col, $id ) {
		$m = static fn( $k ) => (string) get_post_meta( $id, '_bc_' . $k, true );
		switch ( $col ) {
			case 'bc_when':
				echo esc_html( $m( 'date' ) . ' · ' . $m( 'time' ) );
				break;
			case 'bc_svc':
				echo esc_html( bc_booking_service_name( $m( 'service' ) ) );
				break;
			case 'bc_mode':
				echo esc_html( ucfirst( $m( 'mode' ) ) . ' · ' . strtoupper( $m( 'lang' ) ) );
				break;
			case 'bc_phone':
				echo '<a href="tel:' . esc_attr( $m( 'phone' ) ) . '">' . esc_html( $m( 'phone' ) ) . '</a>';
				break;
			case 'bc_status':
				$colors = array( 'pending' => '#b45309', 'confirmed' => '#047857', 'completed' => '#1d4ed8', 'cancelled' => '#9ca3af' );
				$s      = $m( 'status' );
				printf( '<strong style="color:%s">%s</strong>', esc_attr( $colors[ $s ] ?? '#111' ), esc_html( ucfirst( $s ) ) );
				break;
		}
	},
	10,
	2
);

// Upcoming appointments first.
add_action(
	'pre_get_posts',
	static function ( $q ) {
		if ( is_admin() && $q->is_main_query() && 'bc_appointment' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
			$q->set( 'meta_key', '_bc_slot' );
			$q->set( 'orderby', 'meta_value' );
			$q->set( 'order', 'ASC' );
		}
	}
);

add_action(
	'add_meta_boxes_bc_appointment',
	static function () {
		add_meta_box(
			'bc_appt',
			'Appointment details',
			static function ( $post ) {
				$m = static fn( $k ) => (string) get_post_meta( $post->ID, '_bc_' . $k, true );
				wp_nonce_field( 'bc_appt_save', 'bc_appt_nonce' );
				$rows = array(
					'Confirmation code'  => $m( 'ref' ),
					'Date'               => $m( 'date' ),
					'Time'               => $m( 'time' ),
					'Service'            => bc_booking_service_name( $m( 'service' ) ),
					'Format'             => ucfirst( $m( 'mode' ) ),
					'Name'               => $m( 'name' ),
					'Phone'              => $m( 'phone' ),
					'Email'              => $m( 'email' ),
					'Preferred language' => strtoupper( $m( 'lang' ) ),
					'Notes'              => $m( 'notes' ),
				);
				echo '<table class="widefat striped" style="max-width:720px"><tbody>';
				foreach ( $rows as $label => $value ) {
					printf( '<tr><th style="width:180px">%s</th><td>%s</td></tr>', esc_html( $label ), nl2br( esc_html( $value ) ) );
				}
				echo '<tr><th>Status</th><td><select name="bc_status">';
				foreach ( BC_APPT_STATUSES as $s ) {
					printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $s ), selected( $m( 'status' ), $s, false ), esc_html( ucfirst( $s ) ) );
				}
				echo '</select> <label style="margin-left:12px"><input type="checkbox" name="bc_notify" value="1"> Email (and text, if SMS is set up) the client about this status</label></td></tr>';
				echo '</tbody></table>';
			},
			'bc_appointment',
			'normal',
			'high'
		);
	}
);

add_action(
	'save_post_bc_appointment',
	static function ( $id ) {
		if ( ! isset( $_POST['bc_appt_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['bc_appt_nonce'] ), 'bc_appt_save' ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		$status = sanitize_key( $_POST['bc_status'] ?? '' );
		if ( in_array( $status, BC_APPT_STATUSES, true ) ) {
			update_post_meta( $id, '_bc_status', $status );
			if ( ! empty( $_POST['bc_notify'] ) ) {
				bc_booking_email_client( $id, $status );
			}
			do_action( 'bc_appointment_status', $id, $status, ! empty( $_POST['bc_notify'] ) );
		}
	}
);

/* -------------------------------------------------------------------------
 * REST API
 * ---------------------------------------------------------------------- */

add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'benecorp/v1',
			'/slots',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'args'                => array( 'date' => array( 'required' => true ) ),
				'callback'            => static function ( WP_REST_Request $r ) {
					$res = new WP_REST_Response( array( 'slots' => bc_booking_slots( (string) $r['date'] ) ) );
					$res->header( 'Cache-Control', 'no-store' );
					return $res;
				},
			)
		);

		register_rest_route(
			'benecorp/v1',
			'/appointments',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true',
				'callback'            => 'bc_booking_create',
			)
		);
	}
);

/**
 * Create an appointment from the booking form.
 *
 * @param WP_REST_Request $r Request.
 */
function bc_booking_create( WP_REST_Request $r ) {
	$p = $r->get_json_params();
	if ( ! is_array( $p ) ) {
		$p = $r->get_body_params();
	}
	$err = static fn( $code, $status = 400 ) => new WP_REST_Response( array( 'ok' => false, 'error' => $code ), $status );

	// Spam protection: honeypot and minimum time on the page.
	if ( ! empty( $p['website'] ) || ( time() - (int) ( $p['started'] ?? 0 ) / 1000 ) < 4 ) {
		return $err( 'invalid' );
	}

	$ip_key = 'bc_bk_' . md5( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	if ( (int) get_transient( $ip_key ) >= 6 ) {
		return $err( 'rate', 429 );
	}

	$lang    = 'es' === ( $p['lang'] ?? '' ) ? 'es' : 'en';
	$service = sanitize_key( $p['service'] ?? 'general' );
	$mode    = sanitize_key( $p['mode'] ?? '' );
	$date    = sanitize_text_field( $p['date'] ?? '' );
	$time    = sanitize_text_field( $p['time'] ?? '' );
	$name    = sanitize_text_field( $p['name'] ?? '' );
	$phone   = sanitize_text_field( $p['phone'] ?? '' );
	$email   = sanitize_email( $p['email'] ?? '' );
	$notes   = sanitize_textarea_field( $p['notes'] ?? '' );

	if ( 'general' !== $service && ! bc_service( $service ) ) {
		$service = 'general';
	}
	if ( ! in_array( $mode, array( 'office', 'phone', 'video' ), true ) || ! $name || ! $phone || empty( $p['consent'] ) ) {
		return $err( 'invalid' );
	}
	if ( $email && ! is_email( $email ) ) {
		return $err( 'invalid' );
	}

	$slot = null;
	foreach ( bc_booking_slots( $date ) as $s ) {
		if ( $s['t'] === $time ) {
			$slot = $s;
		}
	}
	if ( ! $slot || ! $slot['available'] ) {
		return $err( 'taken', 409 );
	}

	set_transient( $ip_key, (int) get_transient( $ip_key ) + 1, HOUR_IN_SECONDS );

	$ref = strtoupper( substr( str_replace( array( '0', 'O', '1', 'I' ), '', wp_generate_password( 12, false ) ), 0, 6 ) );
	$id  = wp_insert_post(
		array(
			'post_type'   => 'bc_appointment',
			'post_status' => 'private',
			'post_title'  => $name,
		)
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return $err( 'server', 500 );
	}
	$meta = compact( 'ref', 'date', 'time', 'service', 'mode', 'name', 'phone', 'email', 'lang', 'notes' );
	$meta['status'] = 'pending';
	$meta['slot']   = $date . ' ' . $time;
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, '_bc_' . $k, $v );
	}

	bc_booking_email_office( $id );
	bc_booking_email_client( $id, 'pending' );
	do_action( 'bc_appointment_created', $id );

	$cfg   = bc_booking_config();
	$start = DateTimeImmutable::createFromFormat( 'Y-m-d H:i', $date . ' ' . $time, wp_timezone() );
	$end   = $start->modify( '+' . $cfg['slot'] . ' minutes' );
	$utc   = new DateTimeZone( 'UTC' );

	return new WP_REST_Response(
		array(
			'ok'    => true,
			'ref'   => $ref,
			'start' => $start->setTimezone( $utc )->format( 'Ymd\THis\Z' ),
			'end'   => $end->setTimezone( $utc )->format( 'Ymd\THis\Z' ),
		)
	);
}

/* -------------------------------------------------------------------------
 * Emails
 * ---------------------------------------------------------------------- */

/**
 * Readable date/time in a language, e.g. "Tuesday, December 15, 2026 at 9:30 AM".
 *
 * @param int $id Appointment ID.
 */
function bc_booking_when( $id ) {
	$lang = get_post_meta( $id, '_bc_lang', true );
	$dt   = DateTimeImmutable::createFromFormat( 'Y-m-d H:i', get_post_meta( $id, '_bc_date', true ) . ' ' . get_post_meta( $id, '_bc_time', true ), wp_timezone() );
	if ( ! $dt ) {
		return '';
	}
	if ( 'es' === $lang ) {
		$days   = array( 1 => 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado', 'domingo' );
		$months = array( 1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre' );
		return $days[ (int) $dt->format( 'N' ) ] . ' ' . $dt->format( 'j' ) . ' de ' . $months[ (int) $dt->format( 'n' ) ] . ' de ' . $dt->format( 'Y' ) . ', ' . $dt->format( 'g:i A' );
	}
	return $dt->format( 'l, F j, Y \a\t g:i A' );
}

/**
 * Notify the office about a new appointment.
 *
 * @param int $id Appointment ID.
 */
function bc_booking_email_office( $id ) {
	$m     = static fn( $k ) => (string) get_post_meta( $id, '_bc_' . $k, true );
	$lines = array(
		'New appointment request (' . $m( 'ref' ) . ')',
		'',
		'When: ' . $m( 'date' ) . ' ' . $m( 'time' ),
		'Service: ' . bc_booking_service_name( $m( 'service' ) ),
		'Format: ' . ucfirst( $m( 'mode' ) ),
		'Name: ' . $m( 'name' ),
		'Phone: ' . $m( 'phone' ),
		'Email: ' . $m( 'email' ),
		'Language: ' . strtoupper( $m( 'lang' ) ),
		'Notes: ' . $m( 'notes' ),
		'',
		'Manage it: ' . admin_url( 'post.php?post=' . $id . '&action=edit' ),
	);
	$headers = $m( 'email' ) ? array( 'Reply-To: ' . $m( 'name' ) . ' <' . $m( 'email' ) . '>' ) : array();
	wp_mail( bc_opt( 'email' ), 'New appointment: ' . $m( 'name' ) . ' · ' . $m( 'date' ) . ' ' . $m( 'time' ), implode( "\n", $lines ), $headers );
}

/**
 * Email the client about their appointment.
 *
 * @param int    $id     Appointment ID.
 * @param string $status Status to communicate.
 */
function bc_booking_email_client( $id, $status ) {
	$email = (string) get_post_meta( $id, '_bc_email', true );
	if ( ! is_email( $email ) ) {
		return;
	}
	$es    = 'es' === get_post_meta( $id, '_bc_lang', true );
	$name  = (string) get_post_meta( $id, '_bc_name', true );
	$ref   = (string) get_post_meta( $id, '_bc_ref', true );
	$modes = $es ? array( 'office' => 'En la oficina', 'phone' => 'Llamada telefónica', 'video' => 'Videollamada' ) : array( 'office' => 'In our office', 'phone' => 'Phone call', 'video' => 'Video call' );
	$mode  = $modes[ get_post_meta( $id, '_bc_mode', true ) ] ?? '';

	$subjects = $es
		? array( 'pending' => 'Recibimos su solicitud de cita', 'confirmed' => 'Su cita está confirmada', 'completed' => 'Gracias por su visita', 'cancelled' => 'Su cita fue cancelada' )
		: array( 'pending' => 'We received your appointment request', 'confirmed' => 'Your appointment is confirmed', 'completed' => 'Thank you for your visit', 'cancelled' => 'Your appointment was cancelled' );

	$svc_raw = (string) get_post_meta( $id, '_bc_service', true );
	$all     = require __DIR__ . '/content-services.php';
	$svc     = isset( $all[ $svc_raw ] ) ? $all[ $svc_raw ][ $es ? 'es' : 'en' ]['name'] : ( $es ? 'Consulta general' : 'General consultation' );

	$body = array(
		( $es ? 'Hola ' : 'Hi ' ) . $name . ',',
		'',
		$subjects[ $status ] . '.',
		'',
		( $es ? 'Servicio: ' : 'Service: ' ) . $svc,
		( $es ? 'Fecha: ' : 'When: ' ) . bc_booking_when( $id ),
		( $es ? 'Modalidad: ' : 'Format: ' ) . $mode,
		( $es ? 'Código: ' : 'Confirmation code: ' ) . $ref,
		'',
		$es ? 'Si necesita cambiar la cita, llámenos al ' . bc_opt( 'phone' ) . '.' : 'If you need to change it, call us at ' . bc_opt( 'phone' ) . '.',
		'',
		'Benecorp',
	);
	wp_mail( $email, $subjects[ $status ] . ' · Benecorp', implode( "\n", $body ) );
}

/* -------------------------------------------------------------------------
 * Customizer
 * ---------------------------------------------------------------------- */

add_action(
	'customize_register',
	static function ( WP_Customize_Manager $c ) {
		$c->add_section(
			'bc_booking',
			array(
				'title'       => 'Benecorp: appointments',
				'priority'    => 31,
				'description' => 'Availability for online booking. Times use the site time zone (Settings → General).',
			)
		);
		$fields = array(
			'bc_book_days'      => array( 'Open days (1 = Monday … 7 = Sunday, comma separated)', '1,2,3,4,5,6', 'text' ),
			'bc_book_start'     => array( 'Weekday opening time (24h, e.g. 09:00)', '09:00', 'text' ),
			'bc_book_end'       => array( 'Weekday closing time', '18:00', 'text' ),
			'bc_book_sat_start' => array( 'Saturday opening time', '10:00', 'text' ),
			'bc_book_sat_end'   => array( 'Saturday closing time', '14:00', 'text' ),
			'bc_book_slot'      => array( 'Appointment length (minutes)', 30, 'number' ),
			'bc_book_notice'    => array( 'Minimum notice (hours)', 4, 'number' ),
			'bc_book_ahead'     => array( 'How many days ahead can people book', 45, 'number' ),
			'bc_book_capacity'  => array( 'Appointments allowed at the same time', 1, 'number' ),
			'bc_book_blocked'   => array( 'Closed dates (YYYY-MM-DD, comma separated)', '2026-12-25,2027-01-01', 'text' ),
		);
		foreach ( $fields as $key => $f ) {
			$c->add_setting( $key, array( 'default' => $f[1], 'sanitize_callback' => 'number' === $f[2] ? 'absint' : 'sanitize_text_field' ) );
			$c->add_control( $key, array( 'label' => $f[0], 'section' => 'bc_booking', 'type' => $f[2] ) );
		}
	}
);
