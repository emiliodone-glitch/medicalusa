<?php
/**
 * Local area page (/areas/{city}/).
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
$areas = bc_areas();
$area  = $areas[ get_query_var( 'bc_service' ) ];
$name  = $area['name'];
get_header();
get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'kicker' => sprintf( bc_t( 'area_kicker' ), $name ),
		'title'  => sprintf( bc_t( 'area_title' ), $name ),
		'lead'   => sprintf( bc_t( 'area_lead' ), $name ),
		'crumbs' => array( array( bc_t( 'nav_areas' ), bc_area_url() ), array( $name ) ),
		'cta'    => true,
	)
);
?>
<section class="section">
	<div class="container">
		<p class="area-intro reveal"><?php echo esc_html( $area['intro'] ); ?></p>
		<h2 class="svc-block__title reveal"><?php echo esc_html( sprintf( bc_t( 'area_services' ), $name ) ); ?></h2>
		<div class="svc-grid area-services">
			<?php foreach ( $area['focus'] as $slug ) : ?>
				<?php $svc = bc_service( $slug ); ?>
				<?php if ( $svc ) : ?>
					<?php get_template_part( 'template-parts/service-card', null, array( 'svc' => $svc ) ); ?>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--tint">
	<div class="container area-why">
		<div>
			<h2 class="section-title reveal"><?php echo esc_html( sprintf( bc_t( 'area_why' ), $name ) ); ?></h2>
			<p class="field__label reveal"><?php bc_e( 'area_nearby' ); ?></p>
			<ul class="area-hoods reveal">
				<?php foreach ( $area['hoods'] as $hood ) : ?>
					<li><?php echo esc_html( $hood ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="area-why__list">
			<?php foreach ( bc_t( 'area_why_items' ) as $item ) : ?>
				<div class="why__item reveal">
					<span class="why__icon"><?php echo bc_icon( $item[0] ); // phpcs:ignore ?></span>
					<h3><?php echo esc_html( $item[1] ); ?></h3>
					<p><?php echo esc_html( $item[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/reviews' ); ?>

<section class="section section--tint">
	<div class="container faq-wrap">
		<div class="faq-wrap__head">
			<p class="kicker reveal"><?php echo esc_html( $name ); ?></p>
			<h2 class="section-title reveal"><?php bc_e( 'faq_title' ); ?></h2>
		</div>
		<?php
		$faq = array();
		foreach ( bc_t( 'area_faq' ) as $qa ) {
			$faq[] = array( sprintf( $qa[0], $name ), sprintf( $qa[1], $name ) );
		}
		get_template_part( 'template-parts/faq', null, array( 'items' => $faq ) );
		?>
	</div>
</section>

<section class="section">
	<div class="container">
		<h2 class="svc-block__title reveal"><?php bc_e( 'area_other' ); ?></h2>
		<ul class="area-links reveal">
			<?php foreach ( $areas as $slug => $other ) : ?>
				<?php if ( $slug !== $area['slug'] ) : ?>
					<li><a href="<?php echo esc_url( $other['url'] ); ?>"><?php echo bc_icon( 'pin' ); // phpcs:ignore ?> <?php echo esc_html( $other['name'] ); ?></a></li>
				<?php endif; ?>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php
get_template_part( 'template-parts/cta' );
get_footer();
