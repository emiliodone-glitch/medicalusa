<?php
/**
 * Medicare Initial Enrollment Period calculator.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="tool reveal" data-tool-medicare>
	<div class="tool__head">
		<span class="tool__icon tool__icon--teal"><?php echo bc_icon( 'medicare' ); // phpcs:ignore ?></span>
		<div>
			<h2 class="tool__title"><?php bc_e( 'tool_medicare_title' ); ?></h2>
			<p class="tool__lead"><?php bc_e( 'tool_medicare_lead' ); ?></p>
		</div>
	</div>
	<div class="tool__body">
		<div class="tool__inputs">
			<label class="field">
				<span class="field__label"><?php bc_e( 'tool_birth' ); ?></span>
				<input type="date" name="birth" value="1962-03-18" min="1920-01-01" max="2010-12-31">
			</label>
			<dl class="tool__facts">
				<div><dt><?php bc_e( 'tool_turn65' ); ?></dt><dd data-m65>—</dd></div>
				<div><dt><?php bc_e( 'tool_iep' ); ?></dt><dd data-miep>—</dd></div>
				<div><dt><?php bc_e( 'tool_coverage' ); ?></dt><dd data-mcov>—</dd></div>
			</dl>
		</div>
		<div class="tool__result">
			<div class="months" data-months></div>
			<div class="months__legend"><span class="months__k months__k--before"></span><?php bc_e( 'tool_month_before' ); ?><span class="months__k months__k--bday"></span><?php bc_e( 'tool_month_birthday' ); ?><span class="months__k months__k--after"></span><?php bc_e( 'tool_month_after' ); ?></div>
			<p class="tool__status" data-mstatus></p>
			<a class="btn btn--primary btn--sm" href="<?php echo esc_url( bc_booking_url( 'medicare' ) ); ?>"><?php bc_e( 'tool_cta' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>
	</div>
	<p class="tool__note"><?php bc_e( 'tool_disclaimer' ); ?></p>
</div>
