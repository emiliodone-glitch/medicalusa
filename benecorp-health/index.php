<?php
/**
 * Fallback template: archives, search and the posts page.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
get_header();
get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'  => is_search() ? get_search_query() : ( is_archive() ? wp_strip_all_tags( get_the_archive_title() ) : bc_t( 'blog_title' ) ),
		'crumbs' => array( array( bc_t( 'nav_blog' ), bc_url( 'blog' ) ) ),
	)
);
?>
<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/post-card' );
				endwhile;
				?>
			</div>
			<nav class="pager"><?php posts_nav_link( ' ', bc_t( 'prev_posts' ), bc_t( 'next_posts' ) ); ?></nav>
		<?php else : ?>
			<p class="empty"><?php bc_e( 'blog_empty' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
