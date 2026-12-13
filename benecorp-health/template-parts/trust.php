<?php
/**
 * Numbers + carriers strip (home).
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
$stats    = bc_stats();
$carriers = bc_x_rows( 'carriers' );
if ( ! $stats && ! $carriers ) {
	return;
}
?>
<section class="trust" aria-label="<?php echo esc_attr( bc_t( 'stats_kicker' ) ); ?>">
	<div class="container">
		<?php if ( $stats ) : ?>
			<dl class="stats">
				<?php foreach ( $stats as $s ) : ?>
					<div class="stats__item reveal">
						<dt class="stats__label"><?php echo esc_html( $s['label'] ); ?></dt>
						<dd class="stats__value"><span data-count="<?php echo (int) $s['value']; ?>"><?php echo esc_html( number_format_i18n( $s['value'] ) ); ?></span><?php echo esc_html( $s['suffix'] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		<?php endif; ?>
		<?php if ( $carriers ) : ?>
			<div class="carriers reveal">
				<p class="carriers__label"><?php bc_e( 'carriers_kicker' ); ?></p>
				<ul class="carriers__list">
					<?php foreach ( $carriers as $c ) : ?>
						<li class="carriers__item">
							<?php if ( ! empty( $c[1] ) ) : ?>
								<img src="<?php echo esc_url( $c[1] ); ?>" alt="<?php echo esc_attr( $c[0] ); ?>" loading="lazy">
							<?php else : ?>
								<span><?php echo esc_html( $c[0] ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
</section>
