<?php
/**
 * Not found.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="notfound">
	<div class="container notfound__inner">
		<?php echo bc_tower( 'notfound__tower' ); // phpcs:ignore ?>
		<p class="notfound__code">404</p>
		<h1><?php bc_e( '404_title' ); ?></h1>
		<p><?php bc_e( '404_text' ); ?></p>
		<div class="notfound__actions">
			<a class="btn btn--primary" href="<?php echo esc_url( bc_url( 'home' ) ); ?>"><?php bc_e( '404_home' ); ?></a>
			<a class="btn btn--ghost" href="<?php echo esc_url( bc_url( 'services' ) ); ?>"><?php bc_e( 'cta_all_services' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
