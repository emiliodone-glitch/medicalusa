<?php
/**
 * Free tools page (/tools/, /es/tools/).
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
get_header();
get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'kicker' => bc_t( 'nav_tools' ),
		'title'  => bc_t( 'tools_title' ),
		'lead'   => bc_t( 'tools_lead' ),
		'crumbs' => array( array( bc_t( 'nav_tools' ) ) ),
	)
);
?>
<section class="section">
	<div class="container tools">
		<div id="subsidy"><?php get_template_part( 'template-parts/tool-subsidy' ); ?></div>
		<div id="medicare"><?php get_template_part( 'template-parts/tool-medicare' ); ?></div>
	</div>
</section>
<?php
get_template_part( 'template-parts/cta' );
get_footer();
