<?php
/**
 * Blog post card (inside the loop).
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
?>
<a class="post-card reveal" href="<?php echo esc_url( add_query_arg( 'lang', bc_lang(), get_permalink() ) ); ?>">
	<span class="post-card__media">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'bc-card', array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
		<?php else : ?>
			<?php echo bc_tower( 'post-card__tower' ); // phpcs:ignore ?>
		<?php endif; ?>
	</span>
	<span class="post-card__body">
		<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		<h3><?php the_title(); ?></h3>
		<p><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
		<span class="svc-card__more"><?php bc_e( 'read_more' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></span>
	</span>
</a>
