<?php
/**
 * Site footer.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="site-footer">
	<div class="container site-footer__grid">
		<div class="site-footer__brand">
			<a href="<?php echo esc_url( bc_url( 'home' ) ); ?>" aria-label="Benecorp"><?php echo bc_logo( 'white' ); // phpcs:ignore ?></a>
			<p><?php bc_e( 'footer_about' ); ?></p>
			<?php if ( bc_socials() ) : ?>
				<div class="socials">
					<?php foreach ( bc_socials() as $net => $url ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $net ) ); ?>"><?php echo bc_icon( $net ); // phpcs:ignore ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div>
			<h2 class="site-footer__title"><?php bc_e( 'nav_coverage' ); ?></h2>
			<ul class="site-footer__links">
				<?php foreach ( bc_services( 'coverage' ) as $svc ) : ?>
					<li><a href="<?php echo esc_url( $svc['url'] ); ?>"><?php echo esc_html( $svc['name'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div>
			<h2 class="site-footer__title"><?php bc_e( 'nav_care' ); ?></h2>
			<ul class="site-footer__links">
				<?php foreach ( bc_services( 'care' ) as $svc ) : ?>
					<li><a href="<?php echo esc_url( $svc['url'] ); ?>"><?php echo esc_html( $svc['name'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<h2 class="site-footer__title site-footer__title--spaced"><?php bc_e( 'footer_company' ); ?></h2>
			<ul class="site-footer__links">
				<li><a href="<?php echo esc_url( bc_url( 'book' ) ); ?>"><?php bc_e( 'nav_book' ); ?></a></li>
				<li><a href="<?php echo esc_url( bc_url( 'quote' ) ); ?>"><?php bc_e( 'nav_quote' ); ?></a></li>
				<li><a href="<?php echo esc_url( bc_url( 'tools' ) ); ?>"><?php bc_e( 'nav_tools' ); ?></a></li>
				<li><a href="<?php echo esc_url( bc_area_url() ); ?>"><?php bc_e( 'nav_areas' ); ?></a></li>
				<li><a href="<?php echo esc_url( bc_url( 'about' ) ); ?>"><?php bc_e( 'nav_about' ); ?></a></li>
				<li><a href="<?php echo esc_url( bc_url( 'blog' ) ); ?>"><?php bc_e( 'nav_blog' ); ?></a></li>
				<li><a href="<?php echo esc_url( bc_url( 'privacy' ) ); ?>"><?php bc_e( 'footer_privacy' ); ?></a></li>
			</ul>
		</div>

		<div>
			<h2 class="site-footer__title"><?php bc_e( 'nav_contact' ); ?></h2>
			<ul class="site-footer__contact">
				<li><?php echo bc_icon( 'phone' ); // phpcs:ignore ?><a href="<?php echo esc_url( bc_tel() ); ?>"><?php echo esc_html( bc_opt( 'phone' ) ); ?></a></li>
				<?php if ( bc_whatsapp_url() ) : ?>
					<li><?php echo bc_icon( 'whatsapp' ); // phpcs:ignore ?><a href="<?php echo esc_url( bc_whatsapp_url() ); ?>" target="_blank" rel="noopener">WhatsApp</a></li>
				<?php endif; ?>
				<?php if ( bc_opt( 'email' ) ) : ?>
					<li><?php echo bc_icon( 'mail' ); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr( bc_opt( 'email' ) ); ?>"><?php echo esc_html( bc_opt( 'email' ) ); ?></a></li>
				<?php endif; ?>
				<li><?php echo bc_icon( 'pin' ); // phpcs:ignore ?><span><?php echo esc_html( bc_opt( 'address' ) ); ?></span></li>
				<li><?php echo bc_icon( 'clock' ); // phpcs:ignore ?><span><?php echo esc_html( bc_opt( 'hours_' . bc_lang() ) ); ?></span></li>
			</ul>
			<a class="btn btn--light btn--sm" href="<?php echo esc_url( bc_booking_url() ); ?>"><?php bc_e( 'cta_book' ); ?></a>
		</div>
	</div>

	<div class="container site-footer__legal">
		<p class="site-footer__emergency"><?php echo bc_icon( 'heart' ); // phpcs:ignore ?> <?php bc_e( 'footer_emergency' ); ?></p>
		<?php if ( bc_opt( 'medicare_disclaimer' ) ) : ?>
			<p class="site-footer__disclaimer"><?php bc_e( 'footer_disclaimer' ); ?></p>
		<?php endif; ?>
		<?php if ( bc_x( 'npn' ) || bc_x( 'states' ) ) : ?>
			<p class="site-footer__license"><?php echo bc_icon( 'badge' ); // phpcs:ignore ?> <?php bc_e( 'license_line' ); ?><?php echo bc_x( 'states' ) ? ' · ' . esc_html( bc_t( 'license_states' ) . ' ' . bc_x( 'states' ) ) : ''; ?><?php echo bc_x( 'npn' ) ? ' · ' . esc_html( bc_t( 'license_npn' ) . ' ' . bc_x( 'npn' ) ) : ''; ?></p>
		<?php endif; ?>
		<p class="site-footer__copy">© <?php echo esc_html( gmdate( 'Y' ) ); ?> Benecorp Inc. <?php bc_e( 'footer_rights' ); ?></p>
	</div>
</footer>

<?php if ( bc_whatsapp_url() ) : ?>
	<a class="wa-float" href="<?php echo esc_url( bc_whatsapp_url() ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
		<?php echo bc_icon( 'whatsapp' ); // phpcs:ignore ?>
	</a>
<?php endif; ?>

<div class="video-modal" data-video-modal hidden>
	<div class="video-modal__box" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( bc_t( 'video_play' ) ); ?>">
		<button type="button" class="video-modal__close" data-video-close aria-label="<?php echo esc_attr( bc_t( 'video_close' ) ); ?>"><?php echo bc_icon( 'x' ); // phpcs:ignore ?></button>
		<div class="video-modal__frame" data-video-frame></div>
	</div>
</div>

<?php if ( bc_is_preview() ) : ?>
	<div class="preview-ribbon">Preview for client review · Vista previa para revisión del cliente</div>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
