<?php
/**
 * Quick quote wizard (/quote/, /es/quote/).
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
get_header();

$types = bc_t( 'quote_types' );
$pre   = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'kicker' => bc_t( 'nav_quote' ),
		'title'  => bc_t( 'quote_title' ),
		'lead'   => bc_t( 'quote_lead' ),
		'crumbs' => array( array( bc_t( 'nav_quote' ) ) ),
	)
);
?>
<section class="section booking-section">
	<div class="container booking-layout">
		<form class="booking quote" data-quote novalidate
			data-err="<?php echo esc_attr( bc_t( 'quote_err' ) ); ?>"
			data-err-server="<?php echo esc_attr( bc_t( 'quote_err_server' ) ); ?>"
			data-sending="<?php echo esc_attr( bc_t( 'book_sending' ) ); ?>">
			<ol class="stepper" aria-hidden="true">
				<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
					<li class="stepper__item<?php echo 1 === $i ? ' is-active' : ''; ?>" data-q-stepper="<?php echo (int) $i; ?>">
						<span class="stepper__num"><?php echo (int) $i; ?></span>
						<span class="stepper__label"><?php bc_e( 'quote_step_' . $i ); ?></span>
					</li>
				<?php endfor; ?>
			</ol>

			<fieldset class="bk-step is-active" data-q-step="1">
				<legend class="bk-step__title"><?php bc_e( 'quote_q_type' ); ?></legend>
				<div class="bk-options">
					<?php foreach ( $types as $key => $t ) : ?>
						<label class="bk-option">
							<input type="radio" name="type" value="<?php echo esc_attr( $key ); ?>" <?php checked( $pre, $key ); ?>>
							<span class="bk-option__body">
								<span class="bk-option__icon"><?php echo bc_icon( $t[2] ); // phpcs:ignore ?></span>
								<span><span class="bk-option__name"><?php echo esc_html( $t[0] ); ?></span><span class="bk-option__desc"><?php echo esc_html( $t[1] ); ?></span></span>
							</span>
						</label>
					<?php endforeach; ?>
				</div>
			</fieldset>

			<fieldset class="bk-step" data-q-step="2">
				<legend class="bk-step__title"><?php bc_e( 'quote_q_about' ); ?></legend>
				<div class="form__grid">
					<label class="field">
						<span class="field__label"><?php bc_e( 'quote_zip' ); ?> *</span>
						<input type="text" name="zip" inputmode="numeric" maxlength="5" autocomplete="postal-code" required>
					</label>
					<label class="field" data-for="individual medicare dental life">
						<span class="field__label"><?php bc_e( 'quote_age' ); ?></span>
						<input type="number" name="age" min="0" max="120" inputmode="numeric">
					</label>
					<label class="field" data-for="individual dental">
						<span class="field__label"><?php bc_e( 'quote_household' ); ?></span>
						<input type="number" name="household" min="1" max="20" value="1" inputmode="numeric">
					</label>
					<label class="field" data-for="individual">
						<span class="field__label"><?php bc_e( 'quote_income' ); ?></span>
						<span class="money-input"><span>$</span><input type="text" name="income" inputmode="numeric" placeholder="45,000"></span>
					</label>
					<label class="field" data-for="group">
						<span class="field__label"><?php bc_e( 'quote_employees' ); ?></span>
						<input type="number" name="employees" min="1" max="5000" inputmode="numeric">
					</label>
					<label class="field" data-for="life">
						<span class="field__label"><?php bc_e( 'quote_amount' ); ?></span>
						<select name="amount">
							<?php foreach ( bc_t( 'quote_amounts' ) as $k => $label ) : ?>
								<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
					<fieldset class="field field--full">
						<legend class="field__label"><?php bc_e( 'quote_current' ); ?></legend>
						<div class="chips">
							<?php foreach ( bc_t( 'quote_current_opts' ) as $k => $label ) : ?>
								<label class="chip"><input type="radio" name="current" value="<?php echo esc_attr( $k ); ?>" <?php checked( 'no', $k ); ?>><span><?php echo esc_html( $label ); ?></span></label>
							<?php endforeach; ?>
						</div>
					</fieldset>
				</div>
			</fieldset>

			<fieldset class="bk-step" data-q-step="3">
				<legend class="bk-step__title"><?php bc_e( 'quote_q_contact' ); ?></legend>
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
						<legend class="field__label"><?php bc_e( 'quote_best_time' ); ?></legend>
						<div class="chips">
							<?php foreach ( bc_t( 'quote_times' ) as $k => $label ) : ?>
								<label class="chip"><input type="radio" name="best_time" value="<?php echo esc_attr( $k ); ?>" <?php checked( 'morning', $k ); ?>><span><?php echo esc_html( $label ); ?></span></label>
							<?php endforeach; ?>
						</div>
					</fieldset>
				</div>
				<div class="form__hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
				<label class="checkbox">
					<input type="checkbox" name="consent" value="1" required>
					<span><?php bc_e( 'quote_consent' ); ?></span>
				</label>
				<input type="hidden" name="lang" value="<?php echo esc_attr( bc_lang() ); ?>">
			</fieldset>

			<p class="notice notice--error" data-q-error hidden></p>

			<div class="bk-nav" data-q-nav>
				<button type="button" class="btn btn--ghost" data-q-back hidden><?php echo bc_icon( 'arrow-left' ); // phpcs:ignore ?> <?php bc_e( 'book_back' ); ?></button>
				<button type="button" class="btn btn--primary" data-q-next disabled><?php bc_e( 'book_next' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></button>
				<button type="submit" class="btn btn--primary" data-q-submit hidden><?php bc_e( 'quote_submit' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></button>
			</div>

			<div class="bk-done" data-q-done hidden>
				<span class="bk-done__icon"><?php echo bc_icon( 'check' ); // phpcs:ignore ?></span>
				<h2><?php bc_e( 'quote_done_title' ); ?></h2>
				<p class="bk-done__ref"><?php bc_e( 'quote_done_ref' ); ?>: <strong data-q-ref></strong></p>
				<p><?php bc_e( 'quote_done_text' ); ?></p>
				<p class="bk-done__preview" data-q-preview hidden><?php bc_e( 'book_preview_note' ); ?></p>
				<div class="quote-insight" data-q-insight hidden>
					<p class="quote-insight__label"><?php bc_e( 'quote_insight' ); ?></p>
					<?php foreach ( bc_t( 'tool_band' ) as $key => $band ) : ?>
						<div data-insight="band-<?php echo esc_attr( $key ); ?>" hidden><strong><?php echo esc_html( $band[0] ); ?></strong><p><?php echo esc_html( $band[1] ); ?></p></div>
					<?php endforeach; ?>
					<div data-insight="medicare-65" hidden><p><?php bc_e( 'quote_medicare_65' ); ?></p></div>
					<div data-insight="medicare" hidden><p><?php bc_e( 'quote_medicare_in' ); ?></p></div>
					<div data-insight="group" hidden><p><?php bc_e( 'quote_group_note' ); ?></p></div>
					<div data-insight="dental" hidden><p><?php bc_e( 'quote_dental_note' ); ?></p></div>
					<div data-insight="life" hidden><p><?php bc_e( 'quote_life_note' ); ?></p></div>
				</div>
				<div class="bk-done__actions">
					<a class="btn btn--primary btn--sm" href="<?php echo esc_url( bc_booking_url() ); ?>"><?php echo bc_icon( 'calendar' ); // phpcs:ignore ?> <?php bc_e( 'nav_book' ); ?></a>
					<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( bc_tel() ); ?>"><?php echo bc_icon( 'phone' ); // phpcs:ignore ?> <?php echo esc_html( bc_opt( 'phone' ) ); ?></a>
				</div>
			</div>
		</form>

		<aside class="booking-aside">
			<div class="bk-summary">
				<h2><?php bc_e( 'quote_side_title' ); ?></h2>
				<ul>
					<?php foreach ( bc_t( 'quote_side' ) as $item ) : ?>
						<li><span class="bk-summary__icon"><?php echo bc_icon( $item[0] ); // phpcs:ignore ?></span><span><strong><?php echo esc_html( $item[1] ); ?></strong><small class="quote-side__text"><?php echo esc_html( $item[2] ); ?></small></span></li>
					<?php endforeach; ?>
				</ul>
				<p class="bk-summary__free"><?php echo bc_icon( 'check' ); // phpcs:ignore ?> <?php bc_e( 'book_free' ); ?></p>
			</div>
			<a class="bk-call" href="<?php echo esc_url( bc_tel() ); ?>"><?php echo bc_icon( 'phone' ); // phpcs:ignore ?> <span><small><?php bc_e( 'cta_call' ); ?></small><?php echo esc_html( bc_opt( 'phone' ) ); ?></span></a>
		</aside>
	</div>
</section>
<?php
get_footer();
