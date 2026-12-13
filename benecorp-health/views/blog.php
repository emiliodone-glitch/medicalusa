<?php
/**
 * Blog listing (/blog/ and /es/blog/).
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
get_header();
get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'kicker' => bc_t( 'nav_blog' ),
		'title'  => bc_t( 'blog_title' ),
		'lead'   => bc_t( 'blog_lead' ),
		'crumbs' => array( array( bc_t( 'nav_blog' ) ) ),
	)
);
$paged = max( 1, (int) get_query_var( 'paged' ) );
$posts = new WP_Query(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 9,
		'paged'          => $paged,
	)
);
?>
<section class="section">
	<div class="container">
		<?php if ( $posts->have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( $posts->have_posts() ) :
					$posts->the_post();
					get_template_part( 'template-parts/post-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php if ( $posts->max_num_pages > 1 ) : ?>
				<nav class="pager">
					<?php if ( $paged > 1 ) : ?>
						<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( $paged > 2 ? bc_url( 'blog' ) . 'page/' . ( $paged - 1 ) . '/' : bc_url( 'blog' ) ); ?>"><?php echo bc_icon( 'arrow-left' ); // phpcs:ignore ?> <?php bc_e( 'prev_posts' ); ?></a>
					<?php endif; ?>
					<?php if ( $paged < $posts->max_num_pages ) : ?>
						<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( bc_url( 'blog' ) . 'page/' . ( $paged + 1 ) . '/' ); ?>"><?php bc_e( 'next_posts' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></a>
					<?php endif; ?>
				</nav>
			<?php endif; ?>
		<?php else : ?>
			<p class="empty"><?php bc_e( 'blog_empty' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/cta' );
get_footer();
