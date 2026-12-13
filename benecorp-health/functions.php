<?php
/**
 * Benecorp Health theme bootstrap.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;

define( 'BC_VERSION', '1.0.0' );

require __DIR__ . '/inc/core.php';
require __DIR__ . '/inc/icons.php';
require __DIR__ . '/inc/seo.php';
require __DIR__ . '/inc/customizer.php';
require __DIR__ . '/inc/forms.php';
require __DIR__ . '/inc/booking.php';
require __DIR__ . '/inc/extras.php';

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'responsive-embeds' );
		add_image_size( 'bc-card', 720, 450, true );
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		$ver = BC_VERSION . '.' . filemtime( __DIR__ . '/assets/css/main.css' );
		wp_enqueue_style( 'benecorp', bc_asset( 'css/main.css' ), array(), $ver );
		wp_enqueue_script( 'benecorp', bc_asset( 'js/main.js' ), array(), BC_VERSION . '.' . filemtime( __DIR__ . '/assets/js/main.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_localize_script(
			'benecorp',
			'BC',
			array(
				'rotating' => bc_t( 'hero_rotating' ),
				'lang'     => bc_lang(),
				'preview'  => bc_is_preview(),
				'api'      => esc_url_raw( rest_url( 'benecorp/v1/' ) ),
				'booking'  => bc_booking_config(),
				'i18n'     => array(
					'openNow'   => bc_t( 'open_now' ),
					'closed'    => bc_t( 'closed_now' ),
					'opensAt'   => bc_t( 'opens_at' ),
					'daysLeft'  => bc_t( 'notice_days_left' ),
					'dayLeft'   => bc_t( 'notice_day_left' ),
					'lastDay'   => bc_t( 'notice_last_day' ),
					'noSlots'   => bc_t( 'book_no_slots' ),
					'loading'   => bc_t( 'book_loading' ),
					'morning'   => bc_t( 'book_morning' ),
					'afternoon' => bc_t( 'book_afternoon' ),
					'sending'   => bc_t( 'book_sending' ),
					'confirm'   => bc_t( 'book_confirm' ),
					'errTaken'  => bc_t( 'book_err_taken' ),
					'err'       => bc_t( 'book_err' ),
					'preview'   => bc_t( 'book_preview_note' ),
					'before'    => bc_t( 'tool_status_before' ),
					'open'      => bc_t( 'tool_status_open' ),
					'after'     => bc_t( 'tool_status_after' ),
					'far'       => bc_t( 'tool_status_far' ),
					'formOk'    => bc_t( 'form_success' ),
				),
			)
		);
		// The theme does not use block styles on its own pages.
		if ( 'wp' !== bc_view() ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'global-styles' );
			wp_dequeue_style( 'classic-theme-styles' );
		}
	}
);

add_action(
	'wp_head',
	static function () {
		if ( ! bc_is_preview() ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( bc_asset( 'fonts/jakarta.woff2' ) ) );
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( bc_asset( 'fonts/fraunces.woff2' ) ) );
		}
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="%s" type="image/png">' . "\n", esc_url( bc_asset( 'brand/favicon.png' ) ) );
			printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( bc_asset( 'img/apple-touch-icon.png' ) ) );
		}
		echo '<meta name="theme-color" content="#0B1B3F">' . "\n";
	},
	1
);

add_filter(
	'body_class',
	static function ( $classes ) {
		$classes[] = 'view-' . bc_view();
		$classes[] = 'lang-' . bc_lang();
		if ( bc_is_preview() ) {
			$classes[] = 'is-preview';
		}
		return $classes;
	}
);

// Static previews: plain asset URLs (no ?ver=) so the exported files have clean names.
foreach ( array( 'style_loader_src', 'script_loader_src' ) as $bc_filter ) {
	add_filter(
		$bc_filter,
		static function ( $src ) {
			return bc_is_preview() ? remove_query_arg( 'ver', $src ) : $src;
		}
	);
}

// No emoji scripts: the theme uses its own icons.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

add_filter(
	'excerpt_length',
	static function () {
		return 26;
	}
);
