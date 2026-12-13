<?php
/**
 * Areas we serve (/areas/).
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
get_header();
get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'kicker' => bc_t( 'nav_areas' ),
		'title'  => bc_t( 'areas_title' ),
		'lead'   => bc_t( 'areas_lead' ),
		'crumbs' => array( array( bc_t( 'nav_areas' ) ) ),
		'cta'    => true,
	)
);
?>
<section class="section">
	<div class="container">
		<div class="area-grid">
			<?php foreach ( bc_areas() as $area ) : ?>
				<a class="area-card reveal" href="<?php echo esc_url( $area['url'] ); ?>">
					<span class="area-card__pin"><?php echo bc_icon( 'pin' ); // phpcs:ignore ?></span>
					<h2 class="area-card__title"><?php echo esc_html( $area['name'] ); ?></h2>
					<p><?php echo esc_html( $area['intro'] ); ?></p>
					<span class="svc-card__more"><?php bc_e( 'areas_more' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/cta' );
get_footer();
