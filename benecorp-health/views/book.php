<?php
/**
 * Online booking page (/book/, /es/book/).
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
get_header();

$pre = isset( $_GET['service'] ) ? sanitize_key( wp_unslash( $_GET['service'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
if ( 'general' !== $pre && ! bc_service( $pre ) ) {
	$pre = '';
}

/**
 * Formats available for a service.
 *
 * @param array|null $svc Service.
 */
$modes_for = static function ( $svc ) {
	if ( ! $svc ) {
		return 'phone,video,office';
	}
	if ( 'telehealth' === $svc['slug'] ) {
		return 'video';
	}
	return 'care' === $svc['category'] ? 'office,video' : 'phone,video,office';
};

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'kicker' => bc_t( 'nav_book' ),
		'title'  => bc_t( 'book_title' ),
		'lead'   => bc_t( 'book_lead' ),
		'crumbs' => array( array( bc_t( 'nav_book' ) ) ),
	)
);
?>
<section class="section booking-section">
	<div class="container booking-layout">
		<form class="booking" data-booking novalidate<?php echo $pre ? ' data-preselected="1"' : ''; ?>>
			<ol class="stepper" aria-hidden="true">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
					<li class="stepper__item<?php echo 1 === $i ? ' is-active' : ''; ?>" data-stepper="<?php echo (int) $i; ?>">
						<span class="stepper__num"><?php echo (int) $i; ?></span>
						<span class="stepper__label"><?php bc_e( 'book_step_' . $i ); ?></span>
					</li>
				<?php endfor; ?>
			</ol>

			<!-- Step 1: service -->
			<fieldset class="bk-step is-active" data-step="1">
				<legend class="bk-step__title"><?php bc_e( 'book_q_service' ); ?></legend>
				<?php foreach ( array( 'coverage', 'care' ) as $cat ) : ?>
					<p class="bk-group"><?php bc_e( 'cat_' . $cat ); ?></p>
					<div class="bk-options">
						<?php foreach ( bc_services( $cat ) as $svc ) : ?>
							<label class="bk-option bk-option--<?php echo esc_attr( $cat ); ?>">
								<input type="radio" name="service" value="<?php echo esc_attr( $svc['slug'] ); ?>" data-label="<?php echo esc_attr( $svc['name'] ); ?>" data-modes="<?php echo esc_attr( $modes_for( $svc ) ); ?>" <?php checked( $pre, $svc['slug'] ); ?>>
								<span class="bk-option__body">
									<span class="bk-option__icon"><?php echo bc_icon( $svc['icon'] ); // phpcs:ignore ?></span>
									<span class="bk-option__name"><?php echo esc_html( $svc['name'] ); ?></span>
								</span>
							</label>
						<?php endforeach; ?>
					</div>
				<?php endforeach; ?>
				<div class="bk-options bk-options--single">
					<label class="bk-option bk-option--general">
						<input type="radio" name="service" value="general" data-label="<?php echo esc_attr( bc_t( 'book_general' ) ); ?>" data-modes="phone,video,office" <?php checked( $pre, 'general' ); ?>>
						<span class="bk-option__body">
							<span class="bk-option__icon"><?php echo bc_icon( 'chat' ); // phpcs:ignore ?></span>
							<span><span class="bk-option__name"><?php bc_e( 'book_general' ); ?></span><span class="bk-option__desc"><?php bc_e( 'book_general_short' ); ?></span></span>
						</span>
					</label>
				</div>
			</fieldset>

			<!-- Step 2: format -->
			<fieldset class="bk-step" data-step="2">
				<legend class="bk-step__title"><?php bc_e( 'book_q_mode' ); ?></legend>
				<div class="bk-options bk-options--modes">
					<?php foreach ( array( 'office' => 'pin', 'phone' => 'phone', 'video' => 'video' ) as $mode => $icon ) : ?>
						<label class="bk-option bk-option--mode" data-mode="<?php echo esc_attr( $mode ); ?>">
							<input type="radio" name="mode" value="<?php echo esc_attr( $mode ); ?>" data-label="<?php echo esc_attr( bc_t( 'mode_' . $mode ) ); ?>">
							<span class="bk-option__body">
								<span class="bk-option__icon"><?php echo bc_icon( $icon ); // phpcs:ignore ?></span>
								<span><span class="bk-option__name"><?php bc_e( 'mode_' . $mode ); ?></span><span class="bk-option__desc"><?php bc_e( 'mode_' . $mode . '_d' ); ?></span></span>
							</span>
						</label>
					<?php endforeach; ?>
				</div>
			</fieldset>

			<!-- Step 3: date & time -->
			<fieldset class="bk-step" data-step="3">
				<legend class="bk-step__title"><?php bc_e( 'book_q_date' ); ?></legend>
				<div class="bk-when">
					<div class="cal" data-cal>
						<div class="cal__head">
							<button type="button" class="cal__nav" data-cal-prev aria-label="<?php echo esc_attr( bc_t( 'cal_prev' ) ); ?>"><?php echo bc_icon( 'arrow-left' ); // phpcs:ignore ?></button>
							<strong class="cal__month" data-cal-month></strong>
							<button type="button" class="cal__nav" data-cal-next aria-label="<?php echo esc_attr( bc_t( 'cal_next' ) ); ?>"><?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></button>
						</div>
						<div class="cal__grid" data-cal-grid role="grid"></div>
					</div>
					<div class="slots" data-slots aria-live="polite">
						<p class="slots__empty"><?php echo bc_icon( 'calendar' ); // phpcs:ignore ?><?php bc_e( 'book_pick_date' ); ?></p>
					</div>
				</div>
				<input type="hidden" name="date">
				<input type="hidden" name="time">
			</fieldset>

			<!-- Step 4: details -->
			<fieldset class="bk-step" data-step="4">
				<legend class="bk-step__title"><?php bc_e( 'book_q_details' ); ?></legend>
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
					<fieldset class="field field--full">
						<legend class="field__label"><?php bc_e( 'form_language' ); ?></legend>
						<div class="chips">
							<label class="chip"><input type="radio" name="lang" value="en" <?php checked( 'en', bc_lang() ); ?>><span>English</span></label>
							<label class="chip"><input type="radio" name="lang" value="es" <?php checked( 'es', bc_lang() ); ?>><span>Español</span></label>
						</div>
					</fieldset>
					<label class="field field--full">
						<span class="field__label"><?php bc_e( 'book_notes' ); ?></span>
						<textarea name="notes" rows="3" maxlength="800"></textarea>
					</label>
				</div>
				<div class="form__hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
				<label class="checkbox">
					<input type="checkbox" name="consent" value="1" required>
					<span><?php bc_e( 'form_consent' ); ?></span>
				</label>
			</fieldset>

			<p class="notice notice--error" data-bk-error hidden></p>

			<div class="bk-nav" data-bk-nav>
				<button type="button" class="btn btn--ghost" data-bk-back hidden><?php echo bc_icon( 'arrow-left' ); // phpcs:ignore ?> <?php bc_e( 'book_back' ); ?></button>
				<button type="button" class="btn btn--primary" data-bk-next disabled><?php bc_e( 'book_next' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></button>
				<button type="submit" class="btn btn--primary" data-bk-submit hidden><?php bc_e( 'book_confirm' ); ?> <?php echo bc_icon( 'check' ); // phpcs:ignore ?></button>
			</div>

			<!-- Done -->
			<div class="bk-done" data-bk-done hidden>
				<span class="bk-done__icon"><?php echo bc_icon( 'check' ); // phpcs:ignore ?></span>
				<h2><?php bc_e( 'book_done_title' ); ?></h2>
				<p data-bk-done-when class="bk-done__when"></p>
				<p class="bk-done__ref"><?php bc_e( 'book_ref' ); ?>: <strong data-bk-ref></strong></p>
				<p><?php bc_e( 'book_done_text' ); ?></p>
				<p class="bk-done__preview" data-bk-preview hidden></p>
				<div class="bk-done__actions">
					<a class="btn btn--primary btn--sm" data-bk-gcal target="_blank" rel="noopener" href="#"><?php echo bc_icon( 'calendar' ); // phpcs:ignore ?> <?php bc_e( 'book_add_google' ); ?></a>
					<a class="btn btn--ghost btn--sm" data-bk-ics href="#" download="benecorp-appointment.ics"><?php echo bc_icon( 'calendar' ); // phpcs:ignore ?> <?php bc_e( 'book_add_ics' ); ?></a>
				</div>
				<a class="bk-done__again" href="<?php echo esc_url( bc_url( 'book' ) ); ?>"><?php bc_e( 'book_another' ); ?></a>
			</div>
		</form>

		<aside class="booking-aside">
			<div class="bk-summary" data-bk-summary>
				<h2><?php bc_e( 'book_summary' ); ?></h2>
				<ul>
					<li><span class="bk-summary__icon"><?php echo bc_icon( 'shield-heart' ); // phpcs:ignore ?></span><span><small><?php bc_e( 'book_step_1' ); ?></small><strong data-sum="service">—</strong></span></li>
					<li><span class="bk-summary__icon"><?php echo bc_icon( 'chat' ); // phpcs:ignore ?></span><span><small><?php bc_e( 'book_step_2' ); ?></small><strong data-sum="mode">—</strong></span></li>
					<li><span class="bk-summary__icon"><?php echo bc_icon( 'calendar' ); // phpcs:ignore ?></span><span><small><?php bc_e( 'book_step_3' ); ?></small><strong data-sum="when">—</strong></span></li>
				</ul>
				<p class="bk-summary__free"><?php echo bc_icon( 'check' ); // phpcs:ignore ?> <?php bc_e( 'book_free' ); ?></p>
			</div>
			<ul class="bk-why">
				<?php foreach ( bc_t( 'book_why' ) as $item ) : ?>
					<li><span class="why__icon"><?php echo bc_icon( $item[0] ); // phpcs:ignore ?></span><span><strong><?php echo esc_html( $item[1] ); ?></strong><?php echo esc_html( $item[2] ); ?></span></li>
				<?php endforeach; ?>
			</ul>
			<a class="bk-call" href="<?php echo esc_url( bc_tel() ); ?>"><?php echo bc_icon( 'phone' ); // phpcs:ignore ?> <span><small><?php bc_e( 'cta_call' ); ?></small><?php echo esc_html( bc_opt( 'phone' ) ); ?></span></a>
		</aside>
	</div>
</section>
<?php
get_footer();
