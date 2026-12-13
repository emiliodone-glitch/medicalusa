<?php
/**
 * Contact page with consultation request form.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
get_header();
$sent = isset( $_GET['sent'] ) ? sanitize_key( $_GET['sent'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'kicker' => bc_t( 'nav_contact' ),
		'title'  => bc_t( 'contact_title' ),
		'lead'   => bc_t( 'contact_lead' ),
		'crumbs' => array( array( bc_t( 'nav_contact' ) ) ),
	)
);
?>
<section class="section">
	<div class="container contact">
		<div class="contact__form-wrap reveal" id="form">
			<?php if ( '1' === $sent ) : ?>
				<div class="notice notice--success" role="status"><?php echo bc_icon( 'check' ); // phpcs:ignore ?> <?php bc_e( 'form_success' ); ?></div>
			<?php elseif ( '0' === $sent ) : ?>
				<div class="notice notice--error" role="alert"><?php bc_e( 'form_error' ); ?></div>
			<?php endif; ?>

			<form class="form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="bc_contact">
				<input type="hidden" name="lang" value="<?php echo esc_attr( bc_lang() ); ?>">
				<?php wp_nonce_field( 'bc_contact', 'bc_nonce' ); ?>
				<div class="form__hp" aria-hidden="true">
					<label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
				</div>

				<div class="form__grid">
					<label class="field field--full">
						<span class="field__label"><?php bc_e( 'form_name' ); ?> *</span>
						<input type="text" name="name" required autocomplete="name">
					</label>
					<label class="field">
						<span class="field__label"><?php bc_e( 'form_phone' ); ?> *</span>
						<input type="tel" name="phone" required autocomplete="tel">
					</label>
					<label class="field">
						<span class="field__label"><?php bc_e( 'form_email' ); ?></span>
						<input type="email" name="email" autocomplete="email">
					</label>
					<label class="field field--full">
						<span class="field__label"><?php bc_e( 'form_interest' ); ?></span>
						<select name="service">
							<option value=""><?php bc_e( 'form_interest_any' ); ?></option>
							<?php foreach ( array( 'coverage', 'care' ) as $cat ) : ?>
								<optgroup label="<?php echo esc_attr( bc_t( 'cat_' . $cat ) ); ?>">
									<?php foreach ( bc_services( $cat ) as $svc ) : ?>
										<option value="<?php echo esc_attr( $svc['slug'] ); ?>"><?php echo esc_html( $svc['name'] ); ?></option>
									<?php endforeach; ?>
								</optgroup>
							<?php endforeach; ?>
						</select>
					</label>
					<fieldset class="field">
						<legend class="field__label"><?php bc_e( 'form_language' ); ?></legend>
						<div class="chips">
							<label class="chip"><input type="radio" name="language" value="English" <?php checked( 'en', bc_lang() ); ?>><span>English</span></label>
							<label class="chip"><input type="radio" name="language" value="Español" <?php checked( 'es', bc_lang() ); ?>><span>Español</span></label>
						</div>
					</fieldset>
					<fieldset class="field">
						<legend class="field__label"><?php bc_e( 'form_contact_pref' ); ?></legend>
						<div class="chips">
							<label class="chip"><input type="radio" name="pref" value="Phone" checked><span><?php bc_e( 'contact_phone' ); ?></span></label>
							<label class="chip"><input type="radio" name="pref" value="WhatsApp"><span>WhatsApp</span></label>
							<label class="chip"><input type="radio" name="pref" value="Email"><span><?php bc_e( 'contact_email' ); ?></span></label>
						</div>
					</fieldset>
					<label class="field field--full">
						<span class="field__label"><?php bc_e( 'form_message' ); ?></span>
						<textarea name="message" rows="4" maxlength="1500"></textarea>
					</label>
				</div>

				<p class="form__note"><?php echo bc_icon( 'lock' ); // phpcs:ignore ?> <?php bc_e( 'form_privacy_note' ); ?></p>
				<label class="checkbox">
					<input type="checkbox" name="consent" value="1" required>
					<span><?php bc_e( 'form_consent' ); ?></span>
				</label>
				<button class="btn btn--primary btn--lg" type="submit"><?php bc_e( 'form_submit' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></button>
			</form>
		</div>

		<aside class="contact__info">
			<div class="info-card reveal">
				<h2><?php bc_e( 'contact_info' ); ?></h2>
				<ul class="info-list">
					<li>
						<span class="info-list__icon"><?php echo bc_icon( 'phone' ); // phpcs:ignore ?></span>
						<span><small><?php bc_e( 'contact_phone' ); ?></small><a href="<?php echo esc_url( bc_tel() ); ?>"><?php echo esc_html( bc_opt( 'phone' ) ); ?></a></span>
					</li>
					<?php if ( bc_whatsapp_url() ) : ?>
						<li>
							<span class="info-list__icon info-list__icon--wa"><?php echo bc_icon( 'whatsapp' ); // phpcs:ignore ?></span>
							<span><small>WhatsApp</small><a href="<?php echo esc_url( bc_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( bc_opt( 'phone' ) ); ?></a></span>
						</li>
					<?php endif; ?>
					<?php if ( bc_opt( 'email' ) ) : ?>
						<li>
							<span class="info-list__icon"><?php echo bc_icon( 'mail' ); // phpcs:ignore ?></span>
							<span><small><?php bc_e( 'contact_email' ); ?></small><a href="mailto:<?php echo esc_attr( bc_opt( 'email' ) ); ?>"><?php echo esc_html( bc_opt( 'email' ) ); ?></a></span>
						</li>
					<?php endif; ?>
					<li>
						<span class="info-list__icon"><?php echo bc_icon( 'pin' ); // phpcs:ignore ?></span>
						<span><small><?php bc_e( 'contact_address' ); ?></small><?php echo esc_html( bc_opt( 'address' ) ); ?></span>
					</li>
					<li>
						<span class="info-list__icon"><?php echo bc_icon( 'clock' ); // phpcs:ignore ?></span>
						<span><small><?php bc_e( 'contact_hours' ); ?></small><?php echo esc_html( bc_opt( 'hours_' . bc_lang() ) ); ?></span>
					</li>
				</ul>
				<?php if ( bc_socials() ) : ?>
					<p class="info-card__follow"><?php bc_e( 'contact_follow' ); ?></p>
					<div class="socials socials--dark">
						<?php foreach ( bc_socials() as $net => $url ) : ?>
							<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $net ) ); ?>"><?php echo bc_icon( $net ); // phpcs:ignore ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="map-card reveal">
				<iframe title="Map" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?php echo rawurlencode( bc_opt( 'address' ) ); ?>&output=embed"></iframe>
			</div>
		</aside>
	</div>
</section>
<?php
get_footer();
