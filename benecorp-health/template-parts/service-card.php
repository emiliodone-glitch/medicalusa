<?php
/**
 * Service card.
 *
 * @package Benecorp
 * @var array $args { svc: array }
 */

defined( 'ABSPATH' ) || exit;
$svc = $args['svc'];
?>
<a class="svc-card svc-card--<?php echo esc_attr( $svc['category'] ); ?> reveal" href="<?php echo esc_url( $svc['url'] ); ?>" data-cat="<?php echo esc_attr( $svc['category'] ); ?>">
	<span class="svc-card__icon"><?php echo bc_icon( $svc['icon'] ); // phpcs:ignore ?></span>
	<span class="svc-card__cat"><?php bc_e( 'cat_' . $svc['category'] ); ?></span>
	<h3 class="svc-card__title"><?php echo esc_html( $svc['name'] ); ?></h3>
	<p class="svc-card__text"><?php echo esc_html( $svc['short'] ); ?></p>
	<span class="svc-card__more"><?php bc_e( 'cta_learn' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></span>
</a>
