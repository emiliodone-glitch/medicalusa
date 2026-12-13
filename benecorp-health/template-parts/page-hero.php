<?php
/**
 * Inner page hero.
 *
 * @package Benecorp
 * @var array $args { kicker?: string, title: string, lead?: string, crumbs?: array }
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="page-hero">
	<div class="page-hero__bg" aria-hidden="true"><?php echo bc_tower( 'page-hero__tower' ); // phpcs:ignore ?></div>
	<div class="container page-hero__inner">
		<?php if ( ! empty( $args['crumbs'] ) ) : ?>
			<nav class="crumbs" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( bc_url( 'home' ) ); ?>"><?php bc_e( 'nav_home' ); ?></a>
				<?php foreach ( $args['crumbs'] as $crumb ) : ?>
					<span aria-hidden="true">/</span>
					<?php if ( ! empty( $crumb[1] ) ) : ?>
						<a href="<?php echo esc_url( $crumb[1] ); ?>"><?php echo esc_html( $crumb[0] ); ?></a>
					<?php else : ?>
						<span aria-current="page"><?php echo esc_html( $crumb[0] ); ?></span>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
		<?php if ( ! empty( $args['kicker'] ) ) : ?>
			<p class="kicker kicker--light"><?php echo esc_html( $args['kicker'] ); ?></p>
		<?php endif; ?>
		<h1 class="page-hero__title"><?php echo esc_html( $args['title'] ); ?></h1>
		<?php if ( ! empty( $args['lead'] ) ) : ?>
			<p class="page-hero__lead"><?php echo esc_html( $args['lead'] ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $args['cta'] ) ) : ?>
			<div class="page-hero__actions">
				<a class="btn btn--primary" href="<?php echo esc_url( bc_booking_url( $args['service'] ?? '' ) ); ?>"><?php bc_e( 'cta_book' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></a>
				<a class="btn btn--outline-light" href="<?php echo esc_url( bc_tel() ); ?>"><?php echo bc_icon( 'phone' ); // phpcs:ignore ?> <?php echo esc_html( bc_opt( 'phone' ) ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>
