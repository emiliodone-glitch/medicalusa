<?php
/**
 * Language, routing and content helpers.
 *
 * The site is bilingual without plugins: English lives at the root
 * (/services/medicare/) and Spanish under /es/ (/es/services/medicare/).
 * Theme pages (home, services, about, contact, privacy, blog) are served by
 * rewrite rules registered here, so the site works as soon as the theme is
 * activated, with no pages to create by hand.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;

const BC_REWRITE_VERSION = '4';
const BC_VIEWS           = array( 'home', 'services', 'service', 'about', 'contact', 'privacy', 'blog', 'book', 'tools' );

/* -------------------------------------------------------------------------
 * Routing
 * ---------------------------------------------------------------------- */

add_filter(
	'query_vars',
	static function ( $vars ) {
		return array_merge( $vars, array( 'bc_view', 'bc_service', 'bc_lang' ) );
	}
);

add_action(
	'init',
	static function () {
		$lang = '^(?:(es)/)?';
		add_rewrite_rule( '^es/?$', 'index.php?bc_view=home&bc_lang=es', 'top' );
		add_rewrite_rule( $lang . 'services/([^/]+)/?$', 'index.php?bc_lang=$matches[1]&bc_view=service&bc_service=$matches[2]', 'top' );
		add_rewrite_rule( $lang . 'blog(?:/page/([0-9]+))?/?$', 'index.php?bc_lang=$matches[1]&bc_view=blog&paged=$matches[2]', 'top' );
		foreach ( array( 'services', 'about', 'contact', 'privacy', 'book', 'tools' ) as $view ) {
			add_rewrite_rule( $lang . $view . '/?$', 'index.php?bc_lang=$matches[1]&bc_view=' . $view, 'top' );
		}

		if ( get_option( 'bc_rewrite_version' ) !== BC_REWRITE_VERSION ) {
			flush_rewrite_rules( false );
			update_option( 'bc_rewrite_version', BC_REWRITE_VERSION );
		}
	}
);

add_action(
	'after_switch_theme',
	static function () {
		delete_option( 'bc_rewrite_version' );
	}
);

// Theme views are not the blog index or the front page as far as WordPress is concerned.
add_action(
	'parse_query',
	static function ( $query ) {
		if ( ! $query->is_main_query() || ! $query->get( 'bc_view' ) ) {
			return;
		}
		$query->is_home    = false;
		$query->is_archive = false;
		$query->set( 'posts_per_page', 1 );
		$query->set( 'ignore_sticky_posts', true );
	}
);

// Theme views never depend on posts existing, so WordPress must not 404 them.
add_filter(
	'pre_handle_404',
	static function ( $handled, $query ) {
		return $query->get( 'bc_view' ) ? true : $handled;
	},
	10,
	2
);

// Unknown service slugs return a proper 404.
add_action(
	'wp',
	static function () {
		if ( 'service' === get_query_var( 'bc_view' ) && ! bc_service( get_query_var( 'bc_service' ) ) ) {
			global $wp_query;
			$wp_query->set( 'bc_view', '' );
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
		}
	}
);

add_filter(
	'redirect_canonical',
	static function ( $redirect ) {
		return get_query_var( 'bc_view' ) ? false : $redirect;
	}
);

add_filter(
	'template_include',
	static function ( $template ) {
		$view = bc_view();
		if ( $view && 'wp' !== $view ) {
			$file = locate_template( 'views/' . $view . '.php' );
			if ( $file ) {
				return $file;
			}
		}
		return $template;
	}
);

/**
 * Current theme view: one of BC_VIEWS, or "wp" for regular WordPress content.
 */
function bc_view() {
	$view = get_query_var( 'bc_view' );
	if ( $view && in_array( $view, apply_filters( 'bc_views', BC_VIEWS ), true ) ) {
		return $view;
	}
	if ( is_front_page() && ! is_paged() ) {
		return 'home';
	}
	return 'wp';
}

/* -------------------------------------------------------------------------
 * Language
 * ---------------------------------------------------------------------- */

/**
 * Current language code: "en" or "es".
 */
function bc_lang() {
	static $lang = null;
	if ( null !== $lang && did_action( 'wp' ) ) {
		return $lang;
	}

	$detected = 'en';
	if ( get_query_var( 'bc_view' ) || is_front_page() ) {
		// Theme pages: the URL decides.
		$detected = 'es' === get_query_var( 'bc_lang' ) ? 'es' : 'en';
	} elseif ( isset( $_GET['lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$detected = 'es' === $_GET['lang'] ? 'es' : 'en'; // phpcs:ignore WordPress.Security.NonceVerification
	} elseif ( isset( $_COOKIE['bc_lang'] ) && 'es' === $_COOKIE['bc_lang'] ) {
		// Blog posts and other WordPress pages follow the visitor's last choice.
		$detected = 'es';
	}

	if ( did_action( 'wp' ) ) {
		$lang = $detected;
	}
	return $detected;
}

// Remember the language the visitor is browsing in.
add_action(
	'template_redirect',
	static function () {
		$lang = bc_lang();
		if ( ! headers_sent() && ( $_COOKIE['bc_lang'] ?? '' ) !== $lang ) {
			setcookie( 'bc_lang', $lang, time() + YEAR_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
		}
	}
);

add_filter(
	'language_attributes',
	static function () {
		return 'lang="' . ( 'es' === bc_lang() ? 'es-US' : 'en-US' ) . '"';
	}
);

/**
 * Translated string (or array) for the current language.
 *
 * @param string $key String key from inc/content-strings.php.
 */
function bc_t( $key ) {
	static $strings = null;
	if ( null === $strings ) {
		$strings  = require __DIR__ . '/content-strings.php';
		foreach ( array( 'content-features.php', 'content-extras.php' ) as $extra ) {
			foreach ( require __DIR__ . '/' . $extra as $l => $items ) {
				$strings[ $l ] = array_merge( $strings[ $l ], $items );
			}
		}
	}
	$lang = bc_lang();
	return $strings[ $lang ][ $key ] ?? $strings['en'][ $key ] ?? $key;
}

/**
 * Echo an escaped translated string.
 *
 * @param string $key String key.
 */
function bc_e( $key ) {
	echo esc_html( bc_t( $key ) );
}

/* -------------------------------------------------------------------------
 * Services
 * ---------------------------------------------------------------------- */

/**
 * All services for the current language, optionally filtered by category.
 *
 * @param string|null $category "coverage", "care" or null for all.
 * @return array<string,array>
 */
function bc_services( $category = null ) {
	static $raw = null;
	if ( null === $raw ) {
		$raw = require __DIR__ . '/content-services.php';
	}
	$lang = bc_lang();
	$out  = array();
	foreach ( $raw as $slug => $svc ) {
		if ( $category && $svc['category'] !== $category ) {
			continue;
		}
		$out[ $slug ] = array_merge(
			$svc[ $lang ],
			array(
				'slug'     => $slug,
				'category' => $svc['category'],
				'icon'     => $svc['icon'],
				'url'      => bc_url( 'service', $slug ),
			)
		);
	}
	return $out;
}

/**
 * One service, or null if the slug is unknown.
 *
 * @param string $slug Service slug.
 */
function bc_service( $slug ) {
	$all = bc_services();
	return $all[ $slug ] ?? null;
}

/* -------------------------------------------------------------------------
 * URLs
 * ---------------------------------------------------------------------- */

/**
 * URL of a theme view in a given language.
 *
 * @param string      $view View name (home, services, service, about, contact, privacy, blog).
 * @param string      $slug Service slug for the "service" view.
 * @param string|null $lang Language; defaults to the current one.
 */
function bc_url( $view = 'home', $slug = '', $lang = null ) {
	$lang = $lang ? $lang : bc_lang();

	if ( ! get_option( 'permalink_structure' ) ) {
		$args = array( 'bc_view' => $view );
		if ( $slug ) {
			$args['bc_service'] = $slug;
		}
		if ( 'es' === $lang ) {
			$args['bc_lang'] = 'es';
		}
		return 'home' === $view && 'en' === $lang ? home_url( '/' ) : add_query_arg( $args, home_url( '/' ) );
	}

	$path = 'es' === $lang ? 'es/' : '';
	switch ( $view ) {
		case 'home':
			break;
		case 'service':
			$path .= 'services/' . $slug . '/';
			break;
		case 'area':
			$path .= 'areas/' . $slug . '/';
			break;
		default:
			$path .= $view . '/';
	}
	return home_url( '/' . $path );
}

/**
 * The current page in the other language.
 */
function bc_switch_url() {
	$other = 'es' === bc_lang() ? 'en' : 'es';
	$view  = bc_view();
	if ( 'wp' === $view ) {
		$url = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
		return add_query_arg( 'lang', $other, remove_query_arg( 'lang', $url ) );
	}
	if ( 'blog' === $view && get_query_var( 'paged' ) > 1 ) {
		return trailingslashit( bc_url( 'blog', '', $other ) ) . 'page/' . (int) get_query_var( 'paged' ) . '/';
	}
	return bc_url( $view, (string) get_query_var( 'bc_service' ), $other );
}

/* -------------------------------------------------------------------------
 * Settings (Appearance → Customize → Benecorp)
 * ---------------------------------------------------------------------- */

/**
 * Theme setting with a default.
 *
 * @param string $key Setting key without the bc_ prefix.
 */
function bc_opt( $key ) {
	$defaults = array(
		'phone'         => '(786) 277-2576',
		'whatsapp'      => '17862772576',
		'email'         => get_option( 'admin_email' ),
		'address'       => 'Miami, Florida',
		'hours_en'      => 'Mon–Fri 9:00 am – 6:00 pm · Sat by appointment',
		'hours_es'      => 'Lun–Vie 9:00 am – 6:00 pm · Sáb con cita',
		'booking_url'   => '', // Optional external booking link; empty = built-in booking.
		'facebook'      => '',
		'instagram'     => '',
		'linkedin'      => '',
		'youtube'       => '',
		'advisor_name'  => '',
		'advisor_role_en' => '',
		'advisor_role_es' => '',
		'medicare_disclaimer' => true,
		'notice_on'      => true,
		'notice_en'      => 'Open Enrollment for 2027 health coverage ends January 15.',
		'notice_es'      => 'La Inscripción Abierta para la cobertura de salud 2027 termina el 15 de enero.',
		'notice_end'     => '2027-01-15',
		'notice_service' => 'health-insurance',
	);
	$value = get_theme_mod( 'bc_' . $key, $defaults[ $key ] ?? '' );
	return is_string( $value ) ? trim( $value ) : $value;
}

/**
 * Where the main "book a consultation" buttons go.
 */
function bc_booking_url( $service = '' ) {
	$url = bc_opt( 'booking_url' );
	if ( $url ) {
		return $url;
	}
	$url = bc_url( 'book' );
	if ( ! $service ) {
		return $url;
	}
	// Static previews cannot read query strings, so they use the hash instead.
	return bc_is_preview() ? $url . '#service=' . $service : add_query_arg( 'service', $service, $url );
}

/**
 * True when the site is being exported as a static preview for client review
 * (define BC_PREVIEW in wp-config.php). Forms then run in demo mode.
 */
function bc_is_preview() {
	return defined( 'BC_PREVIEW' ) && BC_PREVIEW;
}

/**
 * Phone number as a tel: link.
 */
function bc_tel() {
	return 'tel:+1' . substr( preg_replace( '/\D+/', '', bc_opt( 'phone' ) ), -10 );
}

/**
 * WhatsApp chat link with a greeting in the visitor's language.
 */
function bc_whatsapp_url() {
	$number = preg_replace( '/\D+/', '', bc_opt( 'whatsapp' ) );
	if ( ! $number ) {
		return '';
	}
	$text = 'es' === bc_lang() ? 'Hola, me gustaría recibir información.' : 'Hi, I would like some information.';
	return 'https://wa.me/' . $number . '?text=' . rawurlencode( $text );
}

/**
 * Advisor name and role shown on the home and about pages.
 *
 * @return array{0:string,1:string}
 */
function bc_advisor() {
	$name = bc_opt( 'advisor_name' );
	$role = bc_opt( 'advisor_role_' . bc_lang() );
	if ( ! $name ) {
		return array( bc_t( 'advisor_default_name' ), bc_t( 'advisor_default_title' ) );
	}
	return array( $name, $role ? $role : bc_t( 'advisor_default_name' ) );
}

/**
 * Social links that have been filled in.
 *
 * @return array<string,string> icon => url
 */
function bc_socials() {
	$out = array();
	foreach ( array( 'facebook', 'instagram', 'linkedin', 'youtube' ) as $net ) {
		$url = bc_opt( $net );
		if ( $url ) {
			$out[ $net ] = $url;
		}
	}
	return $out;
}

/**
 * URL of a theme asset.
 *
 * @param string $path Path inside assets/.
 */
function bc_asset( $path ) {
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
}
