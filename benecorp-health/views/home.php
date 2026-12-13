<?php
/**
 * Home page.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
get_header();

$rotating        = bc_t( 'hero_rotating' );
list( $adv_name, $adv_role ) = bc_advisor();
?>

<section class="hero">
	<div class="hero__bg" aria-hidden="true">
		<span class="hero__orb hero__orb--1"></span>
		<span class="hero__orb hero__orb--2"></span>
		<span class="hero__grid"></span>
	</div>
	<div class="container hero__inner">
		<div class="hero__copy">
			<p class="pill reveal"><?php echo bc_icon( 'sparkle' ); // phpcs:ignore ?> <?php bc_e( 'hero_kicker' ); ?></p>
			<h1 class="hero__title reveal">
				<?php bc_e( 'hero_title_a' ); ?>
				<span class="rotator" data-rotator aria-live="polite"><span class="rotator__word"><?php echo esc_html( $rotating[0] ); ?></span></span>
			</h1>
			<p class="hero__text reveal"><?php bc_e( 'hero_text' ); ?></p>
			<div class="hero__actions reveal">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( bc_booking_url() ); ?>"><?php bc_e( 'cta_book' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></a>
				<?php if ( bc_whatsapp_url() ) : ?>
					<a class="btn btn--outline-light btn--lg" href="<?php echo esc_url( bc_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo bc_icon( 'whatsapp' ); // phpcs:ignore ?> WhatsApp</a>
				<?php else : ?>
					<a class="btn btn--outline-light btn--lg" href="<?php echo esc_url( bc_tel() ); ?>"><?php echo bc_icon( 'phone' ); // phpcs:ignore ?> <?php bc_e( 'cta_call' ); ?></a>
				<?php endif; ?>
			</div>
			<a class="hero__quote reveal" href="<?php echo esc_url( bc_url( 'quote' ) ); ?>"><?php bc_e( 'quote_hero_link' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></a>
			<ul class="hero__badges reveal">
				<li><?php echo bc_icon( 'check' ); // phpcs:ignore ?> <?php bc_e( 'hero_badge_1' ); ?></li>
				<li><?php echo bc_icon( 'check' ); // phpcs:ignore ?> <?php bc_e( 'hero_badge_2' ); ?></li>
				<li><?php echo bc_icon( 'check' ); // phpcs:ignore ?> <?php bc_e( 'hero_badge_3' ); ?></li>
			</ul>
		</div>

		<div class="hero__visual reveal">
			<div class="hero__arch">
				<img src="<?php echo esc_url( bc_asset( 'img/advisor-hero.jpg' ) ); ?>" width="1000" height="1501" alt="<?php echo esc_attr( $adv_name . ', Benecorp' ); ?>" fetchpriority="high">
			</div>
			<?php echo bc_tower( 'hero__tower' ); // phpcs:ignore ?>
			<div class="float-card float-card--next">
				<span class="float-card__icon"><?php echo bc_icon( 'calendar' ); // phpcs:ignore ?></span>
				<span>
					<strong><?php bc_e( 'hero_card_title' ); ?></strong>
					<small><?php bc_e( 'hero_card_text' ); ?></small>
				</span>
			</div>
			<div class="float-card float-card--chip">
				<span class="float-card__icon float-card__icon--teal"><?php echo bc_icon( 'shield-heart' ); // phpcs:ignore ?></span>
				<strong><?php bc_e( 'hero_badge_3' ); ?></strong>
			</div>
		</div>
	</div>
</section>

<div class="marquee" aria-hidden="true">
	<div class="marquee__track">
		<?php for ( $r = 0; $r < 2; $r++ ) : ?>
			<?php foreach ( bc_t( 'marquee' ) as $item ) : ?>
				<span class="marquee__item"><img class="marquee__dot" src="<?php echo esc_url( bc_asset( 'brand/tower-white.png' ) ); ?>" width="16" height="24" alt=""><?php echo esc_html( $item ); ?></span>
			<?php endforeach; ?>
		<?php endfor; ?>
	</div>
</div>

<?php get_template_part( 'template-parts/trust' ); ?>

<section class="section" id="services">
	<div class="container">
		<div class="section-head section-head--split">
			<div>
				<p class="kicker reveal"><?php bc_e( 'services_kicker' ); ?></p>
				<h2 class="section-title reveal"><?php bc_e( 'services_title' ); ?></h2>
			</div>
			<div>
				<p class="section-lead reveal"><?php bc_e( 'services_text' ); ?></p>
				<div class="tabs reveal" role="tablist" data-filter>
					<button class="tabs__btn is-active" type="button" role="tab" aria-selected="true" data-filter-value="all"><?php bc_e( 'filter_all' ); ?></button>
					<button class="tabs__btn" type="button" role="tab" aria-selected="false" data-filter-value="coverage"><?php bc_e( 'filter_coverage' ); ?></button>
					<button class="tabs__btn" type="button" role="tab" aria-selected="false" data-filter-value="care"><?php bc_e( 'filter_care' ); ?></button>
				</div>
			</div>
		</div>

		<div class="svc-grid svc-grid--scroll" data-filter-grid>
			<?php foreach ( bc_services() as $svc ) : ?>
				<?php get_template_part( 'template-parts/service-card', null, array( 'svc' => $svc ) ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section online">
	<div class="container">
		<div class="section-head section-head--center">
			<p class="kicker reveal"><?php bc_e( 'online_kicker' ); ?></p>
			<h2 class="section-title reveal"><?php bc_e( 'online_title' ); ?></h2>
			<p class="section-lead section-lead--center reveal"><?php bc_e( 'online_text' ); ?></p>
		</div>
		<div class="online__grid">
			<a class="online__card online__card--main reveal" href="<?php echo esc_url( bc_booking_url() ); ?>">
				<span class="online__icon"><?php echo bc_icon( 'calendar' ); // phpcs:ignore ?></span>
				<h3><?php bc_e( 'online_book_t' ); ?></h3>
				<p><?php bc_e( 'online_book_d' ); ?></p>
				<span class="online__mini" aria-hidden="true">
					<?php foreach ( array( '9:00', '9:30', '10:30', '11:00', '2:00', '3:30' ) as $i => $t ) : ?>
						<span class="<?php echo 2 === $i ? 'is-on' : ''; ?>"><?php echo esc_html( $t ); ?></span>
					<?php endforeach; ?>
				</span>
				<span class="svc-card__more"><?php bc_e( 'nav_book' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></span>
			</a>
			<a class="online__card reveal" href="<?php echo esc_url( bc_url( 'tools' ) ); ?>#subsidy">
				<span class="online__icon online__icon--teal"><?php echo bc_icon( 'scale' ); // phpcs:ignore ?></span>
				<h3><?php bc_e( 'tool_subsidy_title' ); ?></h3>
				<p><?php bc_e( 'online_subsidy_d' ); ?></p>
				<span class="svc-card__more"><?php bc_e( 'online_try' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></span>
			</a>
			<a class="online__card reveal" href="<?php echo esc_url( bc_url( 'tools' ) ); ?>#medicare">
				<span class="online__icon online__icon--teal"><?php echo bc_icon( 'medicare' ); // phpcs:ignore ?></span>
				<h3><?php bc_e( 'tool_medicare_title' ); ?></h3>
				<p><?php bc_e( 'online_medicare_d' ); ?></p>
				<span class="svc-card__more"><?php bc_e( 'online_try' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></span>
			</a>
			<a class="online__card reveal" href="<?php echo esc_url( bc_whatsapp_url() ? bc_whatsapp_url() : bc_tel() ); ?>" target="_blank" rel="noopener">
				<span class="online__icon online__icon--wa"><?php echo bc_icon( 'whatsapp' ); // phpcs:ignore ?></span>
				<h3><?php bc_e( 'online_chat_t' ); ?></h3>
				<p><?php bc_e( 'online_chat_d' ); ?></p>
				<span class="svc-card__more"><?php bc_e( 'online_chat_cta' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></span>
			</a>
		</div>
	</div>
</section>

<section class="section section--tint finder" id="finder">
	<div class="container finder__inner">
		<div class="finder__copy">
			<p class="kicker reveal"><?php bc_e( 'finder_kicker' ); ?></p>
			<h2 class="section-title reveal"><?php bc_e( 'finder_title' ); ?></h2>
			<p class="section-lead reveal"><?php bc_e( 'finder_text' ); ?></p>
		</div>
		<div class="finder__panel reveal" data-finder>
			<p class="finder__q"><?php bc_e( 'finder_q' ); ?></p>
			<div class="finder__options" role="radiogroup">
				<?php foreach ( bc_t( 'finder_options' ) as $slug => $label ) : ?>
					<?php $svc = bc_service( $slug ); ?>
					<button type="button" class="finder__opt" role="radio" aria-checked="false"
						data-name="<?php echo esc_attr( $svc['name'] ); ?>"
						data-short="<?php echo esc_attr( $svc['short'] ); ?>"
						data-url="<?php echo esc_url( $svc['url'] ); ?>"
						data-book="<?php echo esc_url( bc_booking_url( $slug ) ); ?>"
						data-icon="<?php echo esc_attr( $svc['icon'] ); ?>">
						<span class="finder__radio" aria-hidden="true"></span><?php echo esc_html( $label ); ?>
					</button>
				<?php endforeach; ?>
			</div>
			<div class="finder__result" data-finder-result hidden>
				<p class="finder__result-label"><?php bc_e( 'finder_result' ); ?></p>
				<h3 data-finder-name></h3>
				<p data-finder-short></p>
				<div class="finder__result-actions">
					<a class="btn btn--primary btn--sm" data-finder-url href="#"><?php bc_e( 'cta_learn' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></a>
					<a class="btn btn--ghost btn--sm" data-finder-book href="<?php echo esc_url( bc_booking_url() ); ?>"><?php bc_e( 'cta_book_short' ); ?></a>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section why">
	<div class="container why__inner">
		<div class="why__media reveal">
			<div class="why__photo">
				<img src="<?php echo esc_url( bc_asset( 'img/advisor-portrait.jpg' ) ); ?>" width="900" height="1351" alt="" loading="lazy">
			</div>
			<div class="why__stamp">
				<?php echo bc_tower( 'why__stamp-tower' ); // phpcs:ignore ?>
				<span>EN · ES</span>
			</div>
		</div>
		<div>
			<p class="kicker reveal"><?php bc_e( 'why_kicker' ); ?></p>
			<h2 class="section-title reveal"><?php bc_e( 'why_title' ); ?></h2>
			<div class="why__grid">
				<?php foreach ( bc_t( 'why_items' ) as $item ) : ?>
					<div class="why__item reveal">
						<span class="why__icon"><?php echo bc_icon( $item[0] ); // phpcs:ignore ?></span>
						<h3><?php echo esc_html( $item[1] ); ?></h3>
						<p><?php echo esc_html( $item[2] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<section class="section section--navy process">
	<div class="container">
		<div class="section-head section-head--center">
			<p class="kicker kicker--light reveal"><?php bc_e( 'process_kicker' ); ?></p>
			<h2 class="section-title reveal"><?php bc_e( 'process_title' ); ?></h2>
		</div>
		<ol class="steps">
			<?php foreach ( bc_t( 'process_steps' ) as $i => $step ) : ?>
				<li class="steps__item reveal" style="--d: <?php echo (int) $i; ?>">
					<span class="steps__num"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3><?php echo esc_html( $step[0] ); ?></h3>
					<p><?php echo esc_html( $step[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="section advisor">
	<div class="container advisor__inner">
		<div class="advisor__copy">
			<p class="kicker reveal"><?php bc_e( 'advisor_kicker' ); ?></p>
			<h2 class="section-title reveal"><?php bc_e( 'advisor_title' ); ?></h2>
			<p class="section-lead reveal"><?php bc_e( 'advisor_text' ); ?></p>
			<blockquote class="advisor__quote reveal">
				<?php echo bc_icon( 'quote' ); // phpcs:ignore ?>
				<p><?php bc_e( 'advisor_quote' ); ?></p>
				<footer><strong><?php echo esc_html( $adv_name ); ?></strong><span><?php echo esc_html( $adv_role ); ?></span></footer>
			</blockquote>
			<div class="advisor__actions reveal">
				<a class="btn btn--primary" href="<?php echo esc_url( bc_booking_url() ); ?>"><?php bc_e( 'cta_book' ); ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( bc_url( 'about' ) ); ?>"><?php bc_e( 'nav_about' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></a>
			</div>
		</div>
		<div class="advisor__media reveal">
			<div class="advisor__photo">
				<img src="<?php echo esc_url( bc_asset( 'img/advisor-profile.jpg' ) ); ?>" width="900" height="1351" alt="<?php echo esc_attr( $adv_name ); ?>" loading="lazy">
				<button type="button" class="video-btn" data-video="<?php echo esc_url( bc_video_embed() ); ?>" data-video-soon="<?php echo esc_attr( bc_t( 'video_soon' ) ); ?>">
					<span class="video-btn__icon"><?php echo bc_icon( 'play' ); // phpcs:ignore ?></span><?php bc_e( 'video_play' ); ?>
				</button>
			</div>
			<span class="advisor__ring" aria-hidden="true"></span>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/reviews' ); ?>

<section class="section section--tint">
	<div class="container faq-wrap">
		<div class="faq-wrap__head">
			<p class="kicker reveal"><?php bc_e( 'faq_kicker' ); ?></p>
			<h2 class="section-title reveal"><?php bc_e( 'faq_title' ); ?></h2>
			<a class="btn btn--ghost reveal" href="<?php echo esc_url( bc_url( 'contact' ) ); ?>"><?php bc_e( 'nav_contact' ); ?> <?php echo bc_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>
		<?php get_template_part( 'template-parts/faq', null, array( 'items' => bc_t( 'faq_items' ) ) ); ?>
	</div>
</section>

<?php get_template_part( 'template-parts/cta' ); ?>

<?php
get_footer();
