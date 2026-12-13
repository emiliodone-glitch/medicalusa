<?php
/**
 * Services overview.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
get_header();
get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'kicker' => bc_t( 'services_kicker' ),
		'title'  => bc_t( 'services_page_title' ),
		'lead'   => bc_t( 'services_page_text' ),
		'cta'    => true,
		'crumbs' => array( array( bc_t( 'services_page_title' ) ) ),
	)
);

foreach ( array( 'coverage', 'care' ) as $i => $cat ) :
	?>
	<section class="section<?php echo $i ? ' section--tint' : ''; ?>" id="<?php echo esc_attr( $cat ); ?>">
		<div class="container">
			<div class="section-head section-head--split">
				<div>
					<p class="kicker reveal"><?php bc_e( 'cat_' . $cat ); ?></p>
					<h2 class="section-title reveal"><?php bc_e( $cat . '_title' ); ?></h2>
				</div>
				<p class="section-lead reveal"><?php bc_e( $cat . '_text' ); ?></p>
			</div>
			<div class="svc-grid">
				<?php foreach ( bc_services( $cat ) as $svc ) : ?>
					<?php get_template_part( 'template-parts/service-card', null, array( 'svc' => $svc ) ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
endforeach;

get_template_part( 'template-parts/cta' );
get_footer();
