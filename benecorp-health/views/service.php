<?php
/**
 * Service detail page.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
$svc = bc_service( get_query_var( 'bc_service' ) );
get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'kicker' => bc_t( 'cat_' . $svc['category'] ),
		'title'  => $svc['name'],
		'lead'   => $svc['short'],
		'cta'    => true,
		'service' => $svc['slug'],
		'crumbs' => array(
			array( bc_t( 'services_page_title' ), bc_url( 'services' ) ),
			array( $svc['name'] ),
		),
	)
);
?>

<div class="section">
	<div class="container svc-layout">
		<article class="svc-main">
			<header class="svc-intro reveal">
				<span class="svc-intro__icon"><?php echo bc_icon( $svc['icon'] ); // phpcs:ignore ?></span>
				<h2 class="svc-intro__title"><?php echo esc_html( $svc['headline'] ); ?></h2>
				<?php foreach ( $svc['intro'] as $para ) : ?>
					<p><?php echo esc_html( $para ); ?></p>
				<?php endforeach; ?>
			</header>

			<?php if ( 'health-insurance' === $svc['slug'] ) : ?>
				<div class="svc-block"><?php get_template_part( 'template-parts/tool-subsidy' ); ?></div>
			<?php elseif ( 'medicare' === $svc['slug'] ) : ?>
				<div class="svc-block"><?php get_template_part( 'template-parts/tool-medicare' ); ?></div>
			<?php endif; ?>

			<section class="svc-block">
				<h2 class="svc-block__title reveal"><?php bc_e( 'svc_why' ); ?></h2>
				<ul class="checklist">
					<?php foreach ( $svc['why'] as $item ) : ?>
						<li class="reveal"><span class="checklist__icon"><?php echo bc_icon( 'check' ); // phpcs:ignore ?></span><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
			</section>

			<section class="svc-block">
				<h2 class="svc-block__title reveal"><?php bc_e( 'svc_includes' ); ?></h2>
				<div class="includes">
					<?php foreach ( $svc['includes'] as $i => $inc ) : ?>
						<div class="includes__item reveal">
							<span class="includes__num"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
							<h3><?php echo esc_html( $inc[0] ); ?></h3>
							<p><?php echo esc_html( $inc[1] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</section>

			<section class="svc-block">
				<h2 class="svc-block__title reveal"><?php bc_e( 'svc_process' ); ?></h2>
				<ol class="timeline">
					<?php foreach ( bc_t( 'process_steps' ) as $i => $step ) : ?>
						<li class="timeline__item reveal">
							<span class="timeline__dot"><?php echo (int) $i + 1; ?></span>
							<div>
								<h3><?php echo esc_html( $step[0] ); ?></h3>
								<p><?php echo esc_html( $step[1] ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			</section>

			<section class="svc-block">
				<h2 class="svc-block__title reveal"><?php bc_e( 'svc_faq' ); ?></h2>
				<?php get_template_part( 'template-parts/faq', null, array( 'items' => $svc['faq'] ) ); ?>
			</section>

			<div class="svc-main__cta reveal">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( bc_booking_url( $svc['slug'] ) ); ?>"><?php bc_e( 'cta_book' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></a>
			</div>
		</article>

		<aside class="svc-aside">
			<div class="aside-card aside-card--contact">
				<div class="aside-card__photo">
					<img src="<?php echo esc_url( bc_asset( 'img/advisor-portrait.jpg' ) ); ?>" alt="" width="900" height="1351" loading="lazy">
				</div>
				<h2><?php bc_e( 'hero_card_title' ); ?></h2>
				<p><?php bc_e( 'hero_card_text' ); ?></p>
				<a class="btn btn--primary btn--block" href="<?php echo esc_url( bc_booking_url( $svc['slug'] ) ); ?>"><?php bc_e( 'cta_book_short' ); ?></a>
				<a class="btn btn--ghost btn--block" href="<?php echo esc_url( bc_tel() ); ?>"><?php echo bc_icon( 'phone' ); // phpcs:ignore ?> <?php echo esc_html( bc_opt( 'phone' ) ); ?></a>
				<?php if ( bc_whatsapp_url() ) : ?>
					<a class="btn btn--whatsapp btn--block" href="<?php echo esc_url( bc_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo bc_icon( 'whatsapp' ); // phpcs:ignore ?> WhatsApp</a>
				<?php endif; ?>
			</div>

			<div class="aside-card">
				<h2 class="aside-card__title"><?php bc_e( 'services_page_title' ); ?></h2>
				<ul class="aside-links">
					<?php foreach ( bc_services() as $other ) : ?>
						<li>
							<a class="<?php echo $other['slug'] === $svc['slug'] ? 'is-active' : ''; ?>" href="<?php echo esc_url( $other['url'] ); ?>">
								<?php echo bc_icon( $other['icon'] ); // phpcs:ignore ?><span><?php echo esc_html( $other['name'] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</aside>
	</div>
</div>

<section class="section section--tint">
	<div class="container">
		<div class="section-head">
			<h2 class="section-title reveal"><?php bc_e( 'svc_related' ); ?></h2>
		</div>
		<div class="svc-grid svc-grid--3 svc-grid--scroll">
			<?php
			$related = array_filter(
				bc_services(),
				static function ( $s ) use ( $svc ) {
					return $s['slug'] !== $svc['slug'];
				}
			);
			// Mix: two from the same category, one from the other.
			$same  = array_slice( array_filter( $related, static fn( $s ) => $s['category'] === $svc['category'] ), 0, 2 );
			$other = array_slice( array_filter( $related, static fn( $s ) => $s['category'] !== $svc['category'] ), 0, 3 - count( $same ) );
			foreach ( array_merge( $same, $other ) as $rel ) {
				get_template_part( 'template-parts/service-card', null, array( 'svc' => $rel ) );
			}
			?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/cta' ); ?>
<?php
get_footer();
