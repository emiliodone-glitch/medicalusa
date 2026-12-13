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
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( bc_asset( 'fonts/jakarta.woff2' ) ) );
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( bc_asset( 'fonts/fraunces.woff2' ) ) );
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( bc_asset( 'brand/icon-app.svg' ) ) );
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
		return $classes;
	}
);

add_filter(
	'excerpt_length',
	static function () {
		return 26;
	}
);
