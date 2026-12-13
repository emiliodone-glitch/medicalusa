<?php
/**
 * Regular WordPress pages created in the editor.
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
			'title'  => get_the_title(),
			'crumbs' => array( array( get_the_title() ) ),
		)
	);
	?>
	<section class="section">
		<div class="container prose">
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;
get_footer();
