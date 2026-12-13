<?php
/**
 * Contact / consultation request form.
 *
 * Sends the request by email to the address set in the Customizer and keeps
 * a copy in the database (Benecorp → Requests in the admin menu) so no lead
 * is lost if email delivery fails. It deliberately asks for no medical data.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		register_post_type(
			'bc_request',
			array(
				'labels'          => array(
					'name'          => 'Requests',
					'singular_name' => 'Request',
					'menu_name'     => 'Requests',
				),
				'public'          => false,
				'show_ui'         => true,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 3,
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

add_action( 'admin_post_nopriv_bc_contact', 'bc_handle_contact' );
add_action( 'admin_post_bc_contact', 'bc_handle_contact' );

/**
 * Validate, store and email a request, then redirect back to the form.
 */
function bc_handle_contact() {
	$lang = ( isset( $_POST['lang'] ) && 'es' === $_POST['lang'] ) ? 'es' : 'en'; // phpcs:ignore WordPress.Security.NonceVerification
	$back = bc_url( 'contact', '', $lang );

	$fail = static function () use ( $back ) {
		wp_safe_redirect( add_query_arg( 'sent', '0', $back ) . '#form' );
		exit;
	};

	if ( ! isset( $_POST['bc_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['bc_nonce'] ), 'bc_contact' ) ) {
		$fail();
	}
	// Honeypot: real people never fill this field.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#form' );
		exit;
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$service = sanitize_key( wp_unslash( $_POST['service'] ?? '' ) );
	$pref    = sanitize_text_field( wp_unslash( $_POST['pref'] ?? '' ) );
	$langpf  = sanitize_text_field( wp_unslash( $_POST['language'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	$consent = ! empty( $_POST['consent'] );

	if ( ! $name || ( ! is_email( $email ) && ! $phone ) || ! $consent ) {
		$fail();
	}

	// Basic rate limit: 5 requests per IP per hour.
	$ip_key = 'bc_rl_' . md5( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$count  = (int) get_transient( $ip_key );
	if ( $count >= 5 ) {
		$fail();
	}
	set_transient( $ip_key, $count + 1, HOUR_IN_SECONDS );

	$svc_name = $service && bc_service( $service ) ? bc_service( $service )['name'] : 'Not sure yet';
	$lines    = array(
		'Name: ' . $name,
		'Email: ' . $email,
		'Phone: ' . $phone,
		'Interested in: ' . $svc_name,
		'Preferred language: ' . $langpf,
		'Best way to reach: ' . $pref,
		'Site language: ' . strtoupper( $lang ),
		'',
		$message,
	);
	$body     = implode( "\n", $lines );

	wp_insert_post(
		array(
			'post_type'    => 'bc_request',
			'post_status'  => 'private',
			'post_title'   => $name . ' · ' . $svc_name,
			'post_content' => $body,
		)
	);

	$headers = array();
	if ( is_email( $email ) ) {
		$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
	}
	wp_mail( bc_opt( 'email' ), 'New consultation request: ' . $name, $body, $headers );

	wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#form' );
	exit;
}
