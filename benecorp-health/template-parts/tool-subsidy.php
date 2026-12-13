<?php
/**
 * Marketplace savings estimator (federal poverty level).
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
$bands = bc_t( 'tool_band' );
?>
<div class="tool reveal" data-tool-subsidy>
	<div class="tool__head">
		<span class="tool__icon"><?php echo bc_icon( 'scale' ); // phpcs:ignore ?></span>
		<div>
			<h2 class="tool__title"><?php bc_e( 'tool_subsidy_title' ); ?></h2>
			<p class="tool__lead"><?php bc_e( 'tool_subsidy_lead' ); ?></p>
		</div>
	</div>
	<div class="tool__body">
		<div class="tool__inputs">
			<label class="field">
				<span class="field__label"><?php bc_e( 'tool_household' ); ?></span>
				<span class="stepper-input">
					<button type="button" data-hh="-1" aria-label="-">−</button>
					<input type="number" name="household" value="2" min="1" max="10" inputmode="numeric">
					<button type="button" data-hh="1" aria-label="+">+</button>
				</span>
			</label>
			<label class="field">
				<span class="field__label"><?php bc_e( 'tool_income' ); ?></span>
				<span class="money-input"><span>$</span><input type="text" name="income" value="45,000" inputmode="numeric"></span>
			</label>
			<input class="range" type="range" name="income_range" min="0" max="200000" step="500" value="45000" aria-label="<?php echo esc_attr( bc_t( 'tool_income' ) ); ?>">
		</div>
		<div class="tool__result">
			<p class="tool__big"><strong data-fpl>0%</strong> <span><?php bc_e( 'tool_fpl' ); ?></span></p>
			<div class="gauge" aria-hidden="true">
				<span class="gauge__seg gauge__seg--gap"></span><span class="gauge__seg gauge__seg--csr1"></span><span class="gauge__seg gauge__seg--csr2"></span><span class="gauge__seg gauge__seg--ptc"></span><span class="gauge__seg gauge__seg--high"></span>
				<span class="gauge__marker" data-marker></span>
			</div>
			<div class="gauge__labels" aria-hidden="true"><span>0%</span><span>100%</span><span>150%</span><span>250%</span><span>400%</span><span>500%+</span></div>
			<?php foreach ( $bands as $key => $band ) : ?>
				<div class="band band--<?php echo esc_attr( $key ); ?>" data-band="<?php echo esc_attr( $key ); ?>" hidden>
					<strong><?php echo esc_html( $band[0] ); ?></strong>
					<p><?php echo esc_html( $band[1] ); ?></p>
				</div>
			<?php endforeach; ?>
			<a class="btn btn--primary btn--sm" href="<?php echo esc_url( bc_booking_url( 'health-insurance' ) ); ?>"><?php bc_e( 'tool_cta' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>
	</div>
	<p class="tool__note"><?php bc_e( 'tool_fpl_note' ); ?></p>
</div>
