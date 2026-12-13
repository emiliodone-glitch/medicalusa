<?php
/**
 * Trust content (stats, carriers, reviews, license, video), quote requests,
 * local area pages, SMS notifications and the private calendar feed.
 *
 * Everything here is additive: it does not change how booking or the
 * contact form work. All sample content is editable in
 * Appearance → Customize → "Benecorp: trust & reviews".
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Sample defaults (replace in the Customizer with real data)
 * ---------------------------------------------------------------------- */

/**
 * Default values for the trust settings.
 */
function bc_extras_defaults() {
	return array(
		// value|suffix|label EN|label ES
		'stats'        => "15|+|Years helping families|Años ayudando a familias\n2500|+|Clients served|Clientes atendidos\n12||Carriers compared|Aseguradoras comparadas\n98|%|Would recommend us|Nos recomendarían",
		// name|logo URL (optional)
		'carriers'     => "Carrier One\nCarrier Two\nCarrier Three\nCarrier Four\nCarrier Five\nCarrier Six",
		// name|city|stars|text
		'reviews'      => "María G.|Hialeah|5|Me explicaron todo en español y con mucha paciencia. Encontré un plan con mejor cobertura y pago menos que antes.\nRobert T.|Miami|5|Turning 65 felt overwhelming. They walked me through Medicare step by step and I finally understand my plan.\nYanet R.|Doral|5|Agendé la cita en línea y me atendieron por video ese mismo día. Muy profesionales y rápidos.\nCarlos M.|Kendall|5|They set up benefits for my small business. My employees are happy and the cost fit our budget.\nAna L.|Miami Gardens|5|Siempre responden cuando tengo una duda con mi seguro, no solo cuando me inscribo.\nDavid P.|Homestead|5|Clear, honest advice. They compared several companies and never pushed me into anything.",
		'rating'       => '4.9',
		'review_count' => '180',
		'review_url'   => '',
		'npn'          => '',
		'states'       => 'FL',
		'video_url'    => '',
	);
}

/**
 * Trust setting.
 *
 * @param string $key Key without prefix.
 */
function bc_x( $key ) {
	$d = bc_extras_defaults();
	$v = get_theme_mod( 'bc_x_' . $key, $d[ $key ] ?? '' );
	return is_string( $v ) ? trim( $v ) : $v;
}

/**
 * Split a multi-line "a|b|c" setting into rows.
 *
 * @param string $key Setting key.
 * @return array<array<string>>
 */
function bc_x_rows( $key ) {
	$rows = array();
	foreach ( preg_split( '/\r?\n/', (string) bc_x( $key ) ) as $line ) {
		$line = trim( $line );
		if ( '' !== $line ) {
			$rows[] = array_map( 'trim', explode( '|', $line ) );
		}
	}
	return $rows;
}

/**
 * Stats for the current language.
 *
 * @return array<array{value:int,suffix:string,label:string}>
 */
function bc_stats() {
	$out = array();
	foreach ( bc_x_rows( 'stats' ) as $r ) {
		$out[] = array(
			'value'  => (int) preg_replace( '/\D+/', '', $r[0] ?? '0' ),
			'suffix' => $r[1] ?? '',
			'label'  => 'es' === bc_lang() ? ( $r[3] ?? $r[2] ?? '' ) : ( $r[2] ?? '' ),
		);
	}
	return $out;
}

/**
 * Reviews.
 *
 * @return array<array{name:string,city:string,stars:int,text:string}>
 */
function bc_reviews() {
	$out = array();
	foreach ( bc_x_rows( 'reviews' ) as $r ) {
		if ( count( $r ) < 4 ) {
			continue;
		}
		$out[] = array(
			'name'  => $r[0],
			'city'  => $r[1],
			'stars' => max( 1, min( 5, (int) $r[2] ) ),
			'text'  => implode( '|', array_slice( $r, 3 ) ),
		);
	}
	return $out;
}

/**
 * YouTube/Vimeo URL as an embeddable URL, or "".
 */
function bc_video_embed() {
	$url = bc_x( 'video_url' );
	if ( preg_match( '~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([\w-]{11})~', $url, $m ) ) {
		return 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?autoplay=1&rel=0';
	}
	if ( preg_match( '~vimeo\.com/(\d+)~', $url, $m ) ) {
		return 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1';
	}
	return '';
}

/* -------------------------------------------------------------------------
 * Customizer
 * ---------------------------------------------------------------------- */

add_action(
	'customize_register',
	static function ( WP_Customize_Manager $c ) {
		$c->add_section(
			'bc_trust',
			array(
				'title'       => 'Benecorp: trust & reviews',
				'priority'    => 33,
				'description' => 'Numbers, carriers, reviews, license and video. The site ships with SAMPLE values: replace them with Benecorp’s real information before going live. One item per line; parts separated with |.',
			)
		);
		$fields = array(
			'stats'        => array( 'Numbers (value|suffix|label EN|label ES)', 'textarea' ),
			'carriers'     => array( 'Carriers (name|logo URL). Upload logos in Media and paste their URL. Only list carriers you are appointed with.', 'textarea' ),
			'reviews'      => array( 'Reviews (name|city|stars 1-5|text). Use real reviews only, with the client’s permission.', 'textarea' ),
			'rating'       => array( 'Google rating (e.g. 4.9)', 'text' ),
			'review_count' => array( 'Number of Google reviews', 'text' ),
			'review_url'   => array( 'Google reviews link (optional)', 'url' ),
			'npn'          => array( 'National Producer Number (NPN)', 'text' ),
			'states'       => array( 'Licensed states (e.g. FL, GA, TX)', 'text' ),
			'video_url'    => array( 'Advisor intro video (YouTube or Vimeo link)', 'url' ),
		);
		$d = bc_extras_defaults();
		foreach ( $fields as $key => $f ) {
			$c->add_setting(
				'bc_x_' . $key,
				array(
					'default'           => $d[ $key ],
					'sanitize_callback' => 'textarea' === $f[1] ? 'sanitize_textarea_field' : ( 'url' === $f[1] ? 'esc_url_raw' : 'sanitize_text_field' ),
				)
			);
			$c->add_control( 'bc_x_' . $key, array( 'label' => $f[0], 'section' => 'bc_trust', 'type' => $f[1] ) );
		}

		// SMS.
		$c->add_section(
			'bc_sms',
			array(
				'title'       => 'Benecorp: text messages (SMS)',
				'priority'    => 34,
				'description' => 'Optional. With a Twilio account, clients get a text when they book, when you confirm, and a reminder 24 hours before. The office also gets a text for each new appointment and quote. Leave empty to turn SMS off.',
			)
		);
		$sms = array(
			'sms_sid'    => 'Twilio Account SID',
			'sms_token'  => 'Twilio Auth Token',
			'sms_from'   => 'Twilio phone number (e.g. +17865550123)',
			'sms_office' => 'Office mobile for alerts (e.g. +17865550123)',
		);
		foreach ( $sms as $key => $label ) {
			$c->add_setting( 'bc_' . $key, array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
			$c->add_control( 'bc_' . $key, array( 'label' => $label, 'section' => 'bc_sms', 'type' => 'sms_token' === $key ? 'password' : 'text' ) );
		}
	}
);

/* -------------------------------------------------------------------------
 * Routing: /quote/, /areas/, /areas/{city}/
 * ---------------------------------------------------------------------- */

add_action(
	'init',
	static function () {
		$lang = '^(?:(es)/)?';
		add_rewrite_rule( $lang . 'quote/?$', 'index.php?bc_lang=$matches[1]&bc_view=quote', 'top' );
		add_rewrite_rule( $lang . 'areas/?$', 'index.php?bc_lang=$matches[1]&bc_view=areas', 'top' );
		add_rewrite_rule( $lang . 'areas/([^/]+)/?$', 'index.php?bc_lang=$matches[1]&bc_view=area&bc_service=$matches[2]', 'top' );
		if ( get_option( 'bc_extras_rewrite' ) !== '1' ) {
			flush_rewrite_rules( false );
			update_option( 'bc_extras_rewrite', '1' );
		}
	},
	11
);

add_filter(
	'bc_views',
	static function ( $views ) {
		return array_merge( $views, array( 'quote', 'areas', 'area' ) );
	}
);

/**
 * All local areas.
 *
 * @return array<string,array>
 */
function bc_areas() {
	static $areas = null;
	if ( null === $areas ) {
		$areas = require __DIR__ . '/content-areas.php';
	}
	$out = array();
	foreach ( $areas as $slug => $a ) {
		$out[ $slug ] = array(
			'slug'  => $slug,
			'name'  => $a['name'],
			'hoods' => $a['hoods'],
			'focus' => $a['focus'],
			'intro' => $a[ bc_lang() ] ?? $a['en'],
			'url'   => bc_area_url( $slug ),
		);
	}
	return $out;
}

/**
 * URL of an area page.
 *
 * @param string      $slug Area slug ("" for the index).
 * @param string|null $lang Language.
 */
function bc_area_url( $slug = '', $lang = null ) {
	$base = bc_url( 'areas', '', $lang );
	if ( ! $slug ) {
		return $base;
	}
	return get_option( 'permalink_structure' ) ? trailingslashit( $base ) . $slug . '/' : add_query_arg( array( 'bc_view' => 'area', 'bc_service' => $slug ), $base );
}

// Unknown area slugs return a 404.
add_action(
	'wp',
	static function () {
		if ( 'area' === get_query_var( 'bc_view' ) && ! isset( bc_areas()[ get_query_var( 'bc_service' ) ] ) ) {
			global $wp_query;
			$wp_query->set( 'bc_view', '' );
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
		}
	}
);

/* -------------------------------------------------------------------------
 * Quote requests
 * ---------------------------------------------------------------------- */

add_action(
	'init',
	static function () {
		register_post_type(
			'bc_quote',
			array(
				'labels'        => array(
					'name'          => 'Quote requests',
					'singular_name' => 'Quote request',
					'menu_name'     => 'Quotes',
				),
				'public'        => false,
				'show_ui'       => true,
				'menu_icon'     => 'dashicons-money-alt',
				'menu_position' => 27,
				'supports'      => array( 'title' ),
				'capability_type' => 'post',
				'capabilities'  => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'  => true,
			)
		);
	}
);

/**
 * Readable labels for quote fields.
 */
function bc_quote_fields() {
	return array(
		'ref'       => 'Request number',
		'type'      => 'Coverage',
		'zip'       => 'ZIP code',
		'age'       => 'Age',
		'household' => 'Household size',
		'income'    => 'Yearly income',
		'employees' => 'Employees',
		'amount'    => 'Coverage amount',
		'current'   => 'Current coverage',
		'name'      => 'Name',
		'phone'     => 'Phone',
		'email'     => 'Email',
		'best_time' => 'Best time to call',
		'lang'      => 'Language',
	);
}

add_filter(
	'manage_bc_quote_posts_columns',
	static function () {
		return array(
			'cb'       => '<input type="checkbox">',
			'title'    => 'Name',
			'bcq_type' => 'Coverage',
			'bcq_phone'=> 'Phone',
			'bcq_zip'  => 'ZIP',
			'date'     => 'Received',
		);
	}
);

add_action(
	'manage_bc_quote_posts_custom_column',
	static function ( $col, $id ) {
		$map = array( 'bcq_type' => 'type', 'bcq_phone' => 'phone', 'bcq_zip' => 'zip' );
		if ( isset( $map[ $col ] ) ) {
			$v = (string) get_post_meta( $id, '_bcq_' . $map[ $col ], true );
			echo 'bcq_phone' === $col ? '<a href="tel:' . esc_attr( preg_replace( '/[^\d+]/', '', $v ) ) . '">' . esc_html( $v ) . '</a>' : esc_html( ucfirst( $v ) );
		}
	},
	10,
	2
);

add_action(
	'add_meta_boxes_bc_quote',
	static function () {
		add_meta_box(
			'bc_quote',
			'Quote request',
			static function ( $post ) {
				echo '<table class="widefat striped" style="max-width:720px"><tbody>';
				foreach ( bc_quote_fields() as $k => $label ) {
					$v = (string) get_post_meta( $post->ID, '_bcq_' . $k, true );
					if ( '' !== $v ) {
						printf( '<tr><th style="width:180px">%s</th><td>%s</td></tr>', esc_html( $label ), esc_html( $v ) );
					}
				}
				echo '</tbody></table>';
			},
			'bc_quote',
			'normal',
			'high'
		);
	}
);

add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'benecorp/v1',
			'/quotes',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true',
				'callback'            => 'bc_quote_create',
			)
		);
		register_rest_route(
			'benecorp/v1',
			'/calendar',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => 'bc_calendar_feed',
			)
		);
	}
);

/**
 * Store a quote request.
 *
 * @param WP_REST_Request $r Request.
 */
function bc_quote_create( WP_REST_Request $r ) {
	$p = $r->get_json_params();
	if ( ! is_array( $p ) ) {
		$p = $r->get_body_params();
	}
	$err = static fn( $code, $status = 400 ) => new WP_REST_Response( array( 'ok' => false, 'error' => $code ), $status );

	if ( ! empty( $p['website'] ) || ( time() - (int) ( $p['started'] ?? 0 ) / 1000 ) < 4 ) {
		return $err( 'invalid' );
	}
	$ip_key = 'bc_q_' . md5( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	if ( (int) get_transient( $ip_key ) >= 6 ) {
		return $err( 'rate', 429 );
	}

	$types = array( 'individual', 'medicare', 'group', 'dental', 'life' );
	$d     = array();
	$d['type']      = in_array( $p['type'] ?? '', $types, true ) ? $p['type'] : '';
	$d['zip']       = preg_replace( '/\D+/', '', (string) ( $p['zip'] ?? '' ) );
	$d['age']       = (string) min( 120, absint( $p['age'] ?? 0 ) );
	$d['household'] = (string) min( 20, absint( $p['household'] ?? 0 ) );
	$d['income']    = (string) absint( preg_replace( '/\D+/', '', (string) ( $p['income'] ?? '' ) ) );
	$d['employees'] = (string) absint( $p['employees'] ?? 0 );
	$d['amount']    = sanitize_key( $p['amount'] ?? '' );
	$d['current']   = sanitize_key( $p['current'] ?? '' );
	$d['name']      = sanitize_text_field( $p['name'] ?? '' );
	$d['phone']     = sanitize_text_field( $p['phone'] ?? '' );
	$d['email']     = sanitize_email( $p['email'] ?? '' );
	$d['best_time'] = sanitize_key( $p['best_time'] ?? '' );
	$d['lang']      = 'es' === ( $p['lang'] ?? '' ) ? 'es' : 'en';

	if ( ! $d['type'] || 5 !== strlen( $d['zip'] ) || ! $d['name'] || strlen( preg_replace( '/\D+/', '', $d['phone'] ) ) < 10 || empty( $p['consent'] ) ) {
		return $err( 'invalid' );
	}
	if ( $d['email'] && ! is_email( $d['email'] ) ) {
		return $err( 'invalid' );
	}
	foreach ( array( 'age', 'household', 'income', 'employees' ) as $k ) {
		if ( '0' === $d[ $k ] ) {
			$d[ $k ] = '';
		}
	}

	set_transient( $ip_key, (int) get_transient( $ip_key ) + 1, HOUR_IN_SECONDS );

	$d['ref'] = 'Q' . strtoupper( substr( str_replace( array( '0', 'O', '1', 'I' ), '', wp_generate_password( 12, false ) ), 0, 5 ) );
	$id       = wp_insert_post(
		array(
			'post_type'   => 'bc_quote',
			'post_status' => 'private',
			'post_title'  => $d['name'],
		)
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return $err( 'server', 500 );
	}
	foreach ( $d as $k => $v ) {
		update_post_meta( $id, '_bcq_' . $k, $v );
	}

	$lines = array();
	foreach ( bc_quote_fields() as $k => $label ) {
		if ( '' !== $d[ $k ] ) {
			$lines[] = $label . ': ' . $d[ $k ];
		}
	}
	$lines[] = '';
	$lines[] = 'Open it: ' . admin_url( 'post.php?post=' . $id . '&action=edit' );
	$headers = $d['email'] ? array( 'Reply-To: ' . $d['name'] . ' <' . $d['email'] . '>' ) : array();
	wp_mail( bc_opt( 'email' ), 'New quote request: ' . $d['name'] . ' (' . ucfirst( $d['type'] ) . ')', implode( "\n", $lines ), $headers );
	bc_sms_office( 'New quote: ' . $d['name'] . ' · ' . ucfirst( $d['type'] ) . ' · ' . $d['zip'] . ' · ' . $d['phone'] );

	return new WP_REST_Response( array( 'ok' => true, 'ref' => $d['ref'] ) );
}

/* -------------------------------------------------------------------------
 * SMS (Twilio) — off until credentials are entered
 * ---------------------------------------------------------------------- */

/**
 * Whether SMS is configured.
 */
function bc_sms_enabled() {
	return get_theme_mod( 'bc_sms_sid' ) && get_theme_mod( 'bc_sms_token' ) && get_theme_mod( 'bc_sms_from' );
}

/**
 * US phone number in E.164, or "".
 *
 * @param string $phone Phone.
 */
function bc_sms_e164( $phone ) {
	$digits = preg_replace( '/\D+/', '', (string) $phone );
	if ( 10 === strlen( $digits ) ) {
		return '+1' . $digits;
	}
	if ( 11 === strlen( $digits ) && '1' === $digits[0] ) {
		return '+' . $digits;
	}
	return 0 === strpos( trim( (string) $phone ), '+' ) ? '+' . $digits : '';
}

/**
 * Send a text message.
 *
 * @param string $to   Phone.
 * @param string $body Message.
 */
function bc_sms_send( $to, $body ) {
	$to = bc_sms_e164( $to );
	if ( ! bc_sms_enabled() || ! $to ) {
		return false;
	}
	$sid = get_theme_mod( 'bc_sms_sid' );
	$res = wp_remote_post(
		'https://api.twilio.com/2010-04-01/Accounts/' . rawurlencode( $sid ) . '/Messages.json',
		array(
			'timeout' => 10,
			'headers' => array( 'Authorization' => 'Basic ' . base64_encode( $sid . ':' . get_theme_mod( 'bc_sms_token' ) ) ), // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
			'body'    => array(
				'To'   => $to,
				'From' => get_theme_mod( 'bc_sms_from' ),
				'Body' => $body,
			),
		)
	);
	return ! is_wp_error( $res ) && wp_remote_retrieve_response_code( $res ) < 300;
}

/**
 * Text the office.
 *
 * @param string $body Message.
 */
function bc_sms_office( $body ) {
	$office = get_theme_mod( 'bc_sms_office' );
	return $office ? bc_sms_send( $office, $body ) : false;
}

/**
 * Text a client about their appointment.
 *
 * @param int    $id   Appointment ID.
 * @param string $kind booked|confirmed|reminder|cancelled.
 */
function bc_sms_appointment( $id, $kind ) {
	$es   = 'es' === get_post_meta( $id, '_bc_lang', true );
	$when = bc_booking_when( $id );
	$ref  = get_post_meta( $id, '_bc_ref', true );
	$msgs = $es
		? array(
			'booked'    => "Benecorp: recibimos su solicitud de cita para el $when. Código $ref. Le confirmaremos pronto.",
			'confirmed' => "Benecorp: su cita del $when está confirmada. Código $ref.",
			'reminder'  => "Benecorp: le recordamos su cita mañana, $when. Para cambiarla llame al " . bc_opt( 'phone' ) . '.',
			'cancelled' => "Benecorp: su cita del $when fue cancelada. Para reprogramar llame al " . bc_opt( 'phone' ) . '.',
		)
		: array(
			'booked'    => "Benecorp: we received your appointment request for $when. Code $ref. We will confirm shortly.",
			'confirmed' => "Benecorp: your appointment on $when is confirmed. Code $ref.",
			'reminder'  => "Benecorp: reminder of your appointment tomorrow, $when. To change it call " . bc_opt( 'phone' ) . '.',
			'cancelled' => "Benecorp: your appointment on $when was cancelled. To reschedule call " . bc_opt( 'phone' ) . '.',
		);
	return isset( $msgs[ $kind ] ) ? bc_sms_send( get_post_meta( $id, '_bc_phone', true ), $msgs[ $kind ] ) : false;
}

add_action(
	'bc_appointment_created',
	static function ( $id ) {
		bc_sms_appointment( $id, 'booked' );
		bc_sms_office( 'New appointment: ' . get_post_meta( $id, '_bc_name', true ) . ' · ' . get_post_meta( $id, '_bc_date', true ) . ' ' . get_post_meta( $id, '_bc_time', true ) . ' · ' . get_post_meta( $id, '_bc_phone', true ) );
	}
);

add_action(
	'bc_appointment_status',
	static function ( $id, $status, $notify ) {
		if ( $notify && in_array( $status, array( 'confirmed', 'cancelled' ), true ) ) {
			bc_sms_appointment( $id, $status );
		}
	},
	10,
	3
);

// Reminders 24 hours before (runs hourly with WP-Cron).
add_action(
	'init',
	static function () {
		if ( ! wp_next_scheduled( 'bc_sms_reminders' ) ) {
			wp_schedule_event( time() + 300, 'hourly', 'bc_sms_reminders' );
		}
	}
);

add_action(
	'bc_sms_reminders',
	static function () {
		if ( ! bc_sms_enabled() ) {
			return;
		}
		$tz   = wp_timezone();
		$from = ( new DateTimeImmutable( 'now', $tz ) )->modify( '+23 hours' )->format( 'Y-m-d H:i' );
		$to   = ( new DateTimeImmutable( 'now', $tz ) )->modify( '+25 hours' )->format( 'Y-m-d H:i' );
		$ids  = get_posts(
			array(
				'post_type'      => 'bc_appointment',
				'post_status'    => 'any',
				'posts_per_page' => 50,
				'fields'         => 'ids',
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array( 'key' => '_bc_slot', 'value' => array( $from, $to ), 'compare' => 'BETWEEN' ),
					array( 'key' => '_bc_reminded', 'compare' => 'NOT EXISTS' ),
				),
			)
		);
		foreach ( $ids as $id ) {
			if ( 'cancelled' !== get_post_meta( $id, '_bc_status', true ) ) {
				bc_sms_appointment( $id, 'reminder' );
			}
			update_post_meta( $id, '_bc_reminded', 1 );
		}
	}
);

/* -------------------------------------------------------------------------
 * Private calendar feed (subscribe in Google Calendar / Outlook / iPhone)
 * ---------------------------------------------------------------------- */

/**
 * Secret key for the calendar feed.
 */
function bc_calendar_key() {
	$key = get_option( 'bc_calendar_key' );
	if ( ! $key ) {
		$key = wp_generate_password( 24, false );
		update_option( 'bc_calendar_key', $key, false );
	}
	return $key;
}

/**
 * Private feed URL.
 */
function bc_calendar_url() {
	return add_query_arg( 'key', bc_calendar_key(), rest_url( 'benecorp/v1/calendar' ) );
}

/**
 * Output the appointments as an iCalendar feed.
 *
 * @param WP_REST_Request $r Request.
 */
function bc_calendar_feed( WP_REST_Request $r ) {
	if ( ! hash_equals( bc_calendar_key(), (string) $r['key'] ) ) {
		return new WP_REST_Response( array( 'ok' => false ), 403 );
	}
	$ids  = get_posts(
		array(
			'post_type'      => 'bc_appointment',
			'post_status'    => 'any',
			'posts_per_page' => 500,
			'fields'         => 'ids',
			'meta_key'       => '_bc_slot', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => wp_date( 'Y-m-d', strtotime( '-30 days' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_compare'   => '>=',
		)
	);
	$esc  = static fn( $s ) => str_replace( array( '\\', ';', ',', "\n" ), array( '\\\\', '\;', '\,', '\n' ), (string) $s );
	$slot = max( 15, (int) get_theme_mod( 'bc_book_slot', 30 ) );
	$utc  = new DateTimeZone( 'UTC' );
	$out  = array( 'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Benecorp//Appointments//EN', 'X-WR-CALNAME:Benecorp appointments', 'METHOD:PUBLISH' );
	foreach ( $ids as $id ) {
		$m     = static fn( $k ) => (string) get_post_meta( $id, '_bc_' . $k, true );
		$start = DateTimeImmutable::createFromFormat( 'Y-m-d H:i', $m( 'date' ) . ' ' . $m( 'time' ), wp_timezone() );
		if ( ! $start ) {
			continue;
		}
		$status = $m( 'status' );
		$out[]  = 'BEGIN:VEVENT';
		$out[]  = 'UID:bc-' . $id . '@' . wp_parse_url( home_url(), PHP_URL_HOST );
		$out[]  = 'DTSTAMP:' . gmdate( 'Ymd\THis\Z' );
		$out[]  = 'DTSTART:' . $start->setTimezone( $utc )->format( 'Ymd\THis\Z' );
		$out[]  = 'DTEND:' . $start->modify( '+' . $slot . ' minutes' )->setTimezone( $utc )->format( 'Ymd\THis\Z' );
		$out[]  = 'SUMMARY:' . $esc( ( 'cancelled' === $status ? '[Cancelled] ' : '' ) . $m( 'name' ) . ' · ' . bc_booking_service_name( $m( 'service' ) ) );
		$out[]  = 'DESCRIPTION:' . $esc( 'Format: ' . ucfirst( $m( 'mode' ) ) . "\nPhone: " . $m( 'phone' ) . "\nEmail: " . $m( 'email' ) . "\nCode: " . $m( 'ref' ) . "\nStatus: " . ucfirst( $status ) . "\nNotes: " . $m( 'notes' ) );
		$out[]  = 'STATUS:' . ( 'cancelled' === $status ? 'CANCELLED' : ( 'pending' === $status ? 'TENTATIVE' : 'CONFIRMED' ) );
		$out[]  = 'END:VEVENT';
	}
	$out[] = 'END:VCALENDAR';

	header( 'Content-Type: text/calendar; charset=utf-8' );
	header( 'Cache-Control: no-store' );
	echo implode( "\r\n", $out ) . "\r\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	exit;
}

// Show the feed link on the Appointments screen.
add_action(
	'admin_notices',
	static function () {
		$screen = get_current_screen();
		if ( ! $screen || 'edit-bc_appointment' !== $screen->id || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		echo '<div class="notice notice-info"><p><strong>Sync with your calendar:</strong> in Google Calendar choose “Other calendars → From URL” and paste this private link (keep it secret):<br><input type="text" readonly style="width:100%;max-width:760px" onclick="this.select()" value="' . esc_attr( bc_calendar_url() ) . '"></p></div>';
	}
);
