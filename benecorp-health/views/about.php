<?php
/**
 * About page.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
get_header();
list( $adv_name, $adv_role ) = bc_advisor();
get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'kicker' => bc_t( 'nav_about' ),
		'title'  => bc_t( 'about_title' ),
		'lead'   => bc_t( 'about_lead' ),
		'crumbs' => array( array( bc_t( 'nav_about' ) ) ),
	)
);
?>
<section class="section">
	<div class="container about">
		<div class="about__media reveal">
			<div class="advisor__photo">
				<img src="<?php echo esc_url( bc_asset( 'img/advisor-hero.jpg' ) ); ?>" width="1000" height="1501" alt="<?php echo esc_attr( $adv_name ); ?>">
			</div>
			<div class="about__name">
				<strong><?php echo esc_html( $adv_name ); ?></strong>
				<span><?php echo esc_html( $adv_role ); ?></span>
			</div>
		</div>
		<div class="about__copy">
			<?php foreach ( bc_t( 'about_story' ) as $i => $para ) : ?>
				<p class="<?php echo 0 === $i ? 'about__first ' : ''; ?>reveal"><?php echo esc_html( $para ); ?></p>
			<?php endforeach; ?>
			<blockquote class="advisor__quote reveal">
				<?php echo bc_icon( 'quote' ); // phpcs:ignore ?>
				<p><?php bc_e( 'advisor_quote' ); ?></p>
				<footer><strong><?php echo esc_html( $adv_name ); ?></strong><span><?php echo esc_html( $adv_role ); ?></span></footer>
			</blockquote>
		</div>
	</div>
</section>

<section class="section section--tint">
	<div class="container">
		<div class="section-head section-head--center">
			<h2 class="section-title reveal"><?php bc_e( 'values_title' ); ?></h2>
		</div>
		<div class="values">
			<?php foreach ( bc_t( 'values' ) as $i => $v ) : ?>
				<div class="values__item reveal">
					<span class="values__num"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3><?php echo esc_html( $v[0] ); ?></h3>
					<p><?php echo esc_html( $v[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head section-head--split">
			<div>
				<p class="kicker reveal"><?php bc_e( 'why_kicker' ); ?></p>
				<h2 class="section-title reveal"><?php bc_e( 'why_title' ); ?></h2>
			</div>
		</div>
		<div class="why__grid why__grid--4">
			<?php foreach ( bc_t( 'why_items' ) as $item ) : ?>
				<div class="why__item reveal">
					<span class="why__icon"><?php echo bc_icon( $item[0] ); // phpcs:ignore ?></span>
					<h3><?php echo esc_html( $item[1] ); ?></h3>
					<p><?php echo esc_html( $item[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta' );
get_footer();
