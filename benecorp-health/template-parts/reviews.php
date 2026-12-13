<?php
/**
 * Reviews carousel with the Google rating.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
$reviews = bc_reviews();
if ( ! $reviews ) {
	return;
}
$rating = bc_x( 'rating' );
$count  = bc_x( 'review_count' );
$url    = bc_x( 'review_url' );
$stars  = static function ( $n ) {
	$out = '<span class="stars" aria-label="' . esc_attr( $n . '/5' ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$out .= bc_icon( 'star', $i <= $n ? 'is-on' : '' );
	}
	return $out . '</span>';
};
?>
<section class="section reviews" data-reviews>
	<div class="container">
		<div class="reviews__head">
			<div>
				<p class="kicker reveal"><?php bc_e( 'reviews_kicker' ); ?></p>
				<h2 class="section-title reveal"><?php bc_e( 'reviews_title' ); ?></h2>
			</div>
			<?php if ( $rating ) : ?>
				<div class="rating reveal">
					<strong class="rating__value"><?php echo esc_html( $rating ); ?></strong>
					<div>
						<?php echo $stars( (int) round( (float) $rating ) ); // phpcs:ignore ?>
						<small>
							<?php bc_e( 'rating_label' ); ?>
							<?php if ( $count ) : ?>
								· <?php echo esc_html( sprintf( bc_t( 'rating_reviews' ), $count ) ); ?>
							<?php endif; ?>
						</small>
					</div>
				</div>
			<?php endif; ?>
		</div>

		<div class="reviews__track" data-reviews-track tabindex="0">
			<?php foreach ( $reviews as $r ) : ?>
				<figure class="review">
					<?php echo $stars( $r['stars'] ); // phpcs:ignore ?>
					<blockquote><p><?php echo esc_html( $r['text'] ); ?></p></blockquote>
					<figcaption>
						<span class="review__avatar" aria-hidden="true"><?php echo esc_html( mb_substr( $r['name'], 0, 1 ) ); ?></span>
						<span><strong><?php echo esc_html( $r['name'] ); ?></strong><small><?php echo esc_html( $r['city'] ); ?></small></span>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>

		<div class="reviews__foot">
			<div class="reviews__nav">
				<button type="button" class="reviews__btn" data-reviews-prev aria-label="<?php echo esc_attr( bc_t( 'reviews_prev' ) ); ?>"><?php echo bc_icon( 'arrow-left' ); // phpcs:ignore ?></button>
				<button type="button" class="reviews__btn" data-reviews-next aria-label="<?php echo esc_attr( bc_t( 'reviews_next' ) ); ?>"><?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></button>
			</div>
			<?php if ( $url ) : ?>
				<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php bc_e( 'reviews_leave' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
