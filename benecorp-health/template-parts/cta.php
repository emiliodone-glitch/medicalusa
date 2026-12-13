<?php
/**
 * Closing call-to-action band.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="cta-band">
	<div class="container">
		<div class="cta-band__box reveal">
			<?php echo bc_tower( 'cta-band__tower' ); // phpcs:ignore ?>
			<div class="cta-band__text">
				<h2><?php bc_e( 'cta_title' ); ?></h2>
				<p><?php bc_e( 'cta_text' ); ?></p>
			</div>
			<div class="cta-band__actions">
				<a class="btn btn--light" href="<?php echo esc_url( bc_booking_url() ); ?>"><?php bc_e( 'cta_book' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></a>
				<a class="btn btn--outline-light" href="<?php echo esc_url( bc_tel() ); ?>"><?php echo bc_icon( 'phone' ); // phpcs:ignore ?> <?php echo esc_html( bc_opt( 'phone' ) ); ?></a>
			</div>
		</div>
	</div>
</section>
