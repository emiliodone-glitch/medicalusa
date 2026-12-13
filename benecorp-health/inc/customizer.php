<?php
/**
 * Appearance → Customize → "Benecorp: contact & profile".
 *
 * Lets the owner change phone, WhatsApp, email, address, hours, booking
 * link, social profiles and advisor name without touching code.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'customize_register',
	static function ( WP_Customize_Manager $c ) {
		$c->add_section(
			'bc_contact',
			array(
				'title'       => 'Benecorp: contact & profile',
				'priority'    => 30,
				'description' => 'Contact details, booking link and social profiles shown across the site.',
			)
		);

		$fields = array(
			'phone'           => array( 'Phone number', 'text', 'sanitize_text_field' ),
			'whatsapp'        => array( 'WhatsApp number (digits with country code, e.g. 17865550123)', 'text', 'sanitize_text_field' ),
			'email'           => array( 'Email (also receives contact form requests)', 'email', 'sanitize_email' ),
			'address'         => array( 'Office address', 'text', 'sanitize_text_field' ),
			'hours_en'        => array( 'Office hours (English)', 'text', 'sanitize_text_field' ),
			'hours_es'        => array( 'Office hours (Spanish)', 'text', 'sanitize_text_field' ),
			'booking_url'     => array( 'Online booking link (Calendly, Cal.com…). Empty = contact form', 'url', 'esc_url_raw' ),
			'facebook'        => array( 'Facebook URL', 'url', 'esc_url_raw' ),
			'instagram'       => array( 'Instagram URL', 'url', 'esc_url_raw' ),
			'linkedin'        => array( 'LinkedIn URL', 'url', 'esc_url_raw' ),
			'youtube'         => array( 'YouTube URL', 'url', 'esc_url_raw' ),
			'advisor_name'    => array( 'Advisor name (home & about pages)', 'text', 'sanitize_text_field' ),
			'advisor_role_en' => array( 'Advisor title (English), e.g. Founder & Licensed Health Insurance Agent', 'text', 'sanitize_text_field' ),
			'advisor_role_es' => array( 'Advisor title (Spanish), e.g. Fundador y agente de seguros de salud', 'text', 'sanitize_text_field' ),
		);

		foreach ( $fields as $key => $f ) {
			$c->add_setting(
				'bc_' . $key,
				array(
					'default'           => bc_opt( $key ),
					'sanitize_callback' => $f[2],
				)
			);
			$c->add_control(
				'bc_' . $key,
				array(
					'label'   => $f[0],
					'section' => 'bc_contact',
					'type'    => $f[1],
				)
			);
		}

		$c->add_setting(
			'bc_medicare_disclaimer',
			array(
				'default'           => true,
				'sanitize_callback' => 'wp_validate_boolean',
			)
		);
		$c->add_control(
			'bc_medicare_disclaimer',
			array(
				'label'   => 'Show the Medicare marketing disclaimer in the footer (required by CMS when marketing Medicare plans)',
				'section' => 'bc_contact',
				'type'    => 'checkbox',
			)
		);
	}
);
