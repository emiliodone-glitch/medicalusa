<?php
/**
 * Single blog post.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'kicker' => bc_t( 'posted_on' ) . ' · ' . get_the_date(),
			'title'  => get_the_title(),
			'crumbs' => array( array( bc_t( 'nav_blog' ), bc_url( 'blog' ) ), array( get_the_title() ) ),
		)
	);
	?>
	<article class="section">
		<div class="container prose">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="prose__cover"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<?php the_content(); ?>
		</div>
	</article>
	<?php
endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
