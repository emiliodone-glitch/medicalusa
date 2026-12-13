<?php
/**
 * Site header.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
$view = bc_view();
$nav  = array(
	array( bc_url( 'home' ), bc_t( 'nav_home' ), 'home' === $view ),
	array( bc_url( 'services' ) . '#coverage', bc_t( 'nav_coverage' ), false ),
	array( bc_url( 'services' ) . '#care', bc_t( 'nav_care' ), in_array( $view, array( 'services', 'service' ), true ) ),
	array( bc_url( 'about' ), bc_t( 'nav_about' ), 'about' === $view ),
	array( bc_url( 'blog' ), bc_t( 'nav_blog' ), 'blog' === $view || is_singular( 'post' ) ),
	array( bc_url( 'contact' ), bc_t( 'nav_contact' ), 'contact' === $view ),
);
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php bc_e( 'skip' ); ?></a>

<div class="topbar">
	<div class="container topbar__inner">
		<span class="topbar__item"><?php echo bc_icon( 'clock' ); // phpcs:ignore ?> <?php echo esc_html( bc_opt( 'hours_' . bc_lang() ) ); ?></span>
		<span class="topbar__right">
			<a class="topbar__item" href="<?php echo esc_url( bc_tel() ); ?>"><?php echo bc_icon( 'phone' ); // phpcs:ignore ?> <?php echo esc_html( bc_opt( 'phone' ) ); ?></a>
			<?php if ( bc_opt( 'email' ) ) : ?>
				<a class="topbar__item topbar__email" href="mailto:<?php echo esc_attr( bc_opt( 'email' ) ); ?>"><?php echo bc_icon( 'mail' ); // phpcs:ignore ?> <?php echo esc_html( bc_opt( 'email' ) ); ?></a>
			<?php endif; ?>
		</span>
	</div>
</div>

<header class="site-header" data-header>
	<div class="container site-header__inner">
		<a class="site-header__brand" href="<?php echo esc_url( bc_url( 'home' ) ); ?>" aria-label="Benecorp">
			<?php echo bc_logo(); // phpcs:ignore ?>
		</a>

		<nav class="nav" id="site-nav" aria-label="<?php echo esc_attr( bc_t( 'menu' ) ); ?>" data-nav>
			<ul class="nav__list">
				<?php foreach ( $nav as $item ) : ?>
					<li><a class="nav__link<?php echo $item[2] ? ' is-active' : ''; ?>" href="<?php echo esc_url( $item[0] ); ?>"<?php echo $item[2] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item[1] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<div class="nav__mobile-cta">
				<a class="btn btn--primary btn--block" href="<?php echo esc_url( bc_booking_url() ); ?>"><?php bc_e( 'cta_book' ); ?></a>
				<a class="btn btn--ghost btn--block" href="<?php echo esc_url( bc_tel() ); ?>"><?php echo bc_icon( 'phone' ); // phpcs:ignore ?> <?php echo esc_html( bc_opt( 'phone' ) ); ?></a>
			</div>
		</nav>

		<div class="site-header__actions">
			<a class="lang-switch" href="<?php echo esc_url( bc_switch_url() ); ?>" hreflang="<?php echo 'es' === bc_lang() ? 'en' : 'es'; ?>" title="<?php bc_e( 'lang_switch' ); ?>">
				<?php echo bc_icon( 'globe' ); // phpcs:ignore ?><span><?php bc_e( 'lang_switch_short' ); ?></span>
			</a>
			<a class="btn btn--primary btn--sm site-header__cta" href="<?php echo esc_url( bc_booking_url() ); ?>"><?php bc_e( 'cta_book_short' ); ?></a>
			<button class="nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false" data-nav-toggle>
				<span class="screen-reader-text"><?php bc_e( 'menu' ); ?></span>
				<?php echo bc_icon( 'menu', 'nav-toggle__open' ) . bc_icon( 'x', 'nav-toggle__close' ); // phpcs:ignore ?>
			</button>
		</div>
	</div>
</header>

<main id="main" class="site-main">
