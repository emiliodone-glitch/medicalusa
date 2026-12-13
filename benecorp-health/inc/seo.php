<?php
/**
 * Titles, meta descriptions, hreflang links and structured data.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;

/**
 * Title and description of the current theme view.
 *
 * @return array{0:string,1:string}|null
 */
function bc_view_meta() {
	$es = 'es' === bc_lang();
	switch ( bc_view() ) {
		case 'home':
			return array(
				$es ? 'Benecorp | Servicios de salud y seguros médicos' : 'Benecorp | Health Services & Health Insurance',
				bc_t( 'hero_text' ),
			);
		case 'services':
			return array( bc_t( 'services_page_title' ) . ' | Benecorp', bc_t( 'services_page_text' ) );
		case 'service':
			$svc = bc_service( get_query_var( 'bc_service' ) );
			return $svc ? array( $svc['name'] . ' | Benecorp', $svc['short'] ) : null;
		case 'about':
			return array( bc_t( 'about_title' ), bc_t( 'about_lead' ) );
		case 'contact':
			return array( bc_t( 'contact_title' ) . ' | Benecorp', bc_t( 'contact_lead' ) );
		case 'privacy':
			return array( bc_t( 'privacy_title' ) . ' | Benecorp', bc_t( 'footer_about' ) );
		case 'book':
			return array( bc_t( 'book_title' ) . ' | Benecorp', bc_t( 'book_lead' ) );
		case 'tools':
			return array( bc_t( 'tools_title' ) . ' | Benecorp', bc_t( 'tools_lead' ) );
		case 'blog':
			return array( bc_t( 'blog_title' ) . ' | Benecorp', bc_t( 'blog_lead' ) );
		case 'quote':
			return array( bc_t( 'quote_title' ) . ' | Benecorp', bc_t( 'quote_lead' ) );
		case 'areas':
			return array( bc_t( 'areas_title' ) . ' | Benecorp', bc_t( 'areas_lead' ) );
		case 'area':
			$area = bc_areas()[ get_query_var( 'bc_service' ) ] ?? null;
			return $area ? array( sprintf( bc_t( 'area_title' ), $area['name'] ) . ' | Benecorp', $area['intro'] ) : null;
	}
	return null;
}

add_filter(
	'pre_get_document_title',
	static function ( $title ) {
		$meta = bc_view_meta();
		return $meta ? $meta[0] : $title;
	}
);

add_action(
	'wp_head',
	static function () {
		$meta = bc_view_meta();
		$desc = $meta ? $meta[1] : ( is_singular() ? wp_strip_all_tags( get_the_excerpt() ) : bc_t( 'footer_about' ) );
		$url  = 'wp' === bc_view() ? ( is_singular() ? get_permalink() : home_url( '/' ) ) : bc_url( bc_view(), (string) get_query_var( 'bc_service' ) );

		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $desc ) );
		printf( "<meta property=\"og:title\" content=\"%s\">\n", esc_attr( $meta ? $meta[0] : wp_get_document_title() ) );
		printf( "<meta property=\"og:description\" content=\"%s\">\n", esc_attr( $desc ) );
		printf( "<meta property=\"og:url\" content=\"%s\">\n", esc_url( $url ) );
		printf( "<meta property=\"og:image\" content=\"%s\">\n", esc_url( bc_asset( 'img/og-image.jpg' ) ) );
		printf( "<meta property=\"og:locale\" content=\"%s\">\n", 'es' === bc_lang() ? 'es_US' : 'en_US' );
		echo "<meta property=\"og:type\" content=\"website\">\n";
		echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";

		if ( 'wp' !== bc_view() ) {
			$slug = (string) get_query_var( 'bc_service' );
			printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( $url ) );
			printf( "<link rel=\"alternate\" hreflang=\"en-US\" href=\"%s\">\n", esc_url( bc_url( bc_view(), $slug, 'en' ) ) );
			printf( "<link rel=\"alternate\" hreflang=\"es-US\" href=\"%s\">\n", esc_url( bc_url( bc_view(), $slug, 'es' ) ) );
			printf( "<link rel=\"alternate\" hreflang=\"x-default\" href=\"%s\">\n", esc_url( bc_url( bc_view(), $slug, 'en' ) ) );
		}

		if ( 'home' === bc_view() ) {
			$schema = array(
				'@context'    => 'https://schema.org',
				'@type'       => array( 'InsuranceAgency', 'MedicalBusiness' ),
				'name'        => 'Benecorp',
				'url'         => home_url( '/' ),
				'logo'        => bc_asset( 'brand/logo.png' ),
				'image'       => bc_asset( 'img/og-image.jpg' ),
				'description' => bc_t( 'footer_about' ),
				'telephone'   => bc_opt( 'phone' ),
				'email'       => bc_opt( 'email' ),
				'address'     => array(
					'@type'          => 'PostalAddress',
					'streetAddress'  => bc_opt( 'address' ),
					'addressCountry' => 'US',
				),
				'knowsLanguage' => array( 'en', 'es' ),
				'sameAs'      => array_values( bc_socials() ),
			);
			echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
		}

		if ( 'service' === bc_view() && ( $svc = bc_service( get_query_var( 'bc_service' ) ) ) ) { // phpcs:ignore
			$faq = array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => array_map(
					static function ( $qa ) {
						return array(
							'@type'          => 'Question',
							'name'           => $qa[0],
							'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $qa[1] ),
						);
					},
					$svc['faq']
				),
			);
			echo '<script type="application/ld+json">' . wp_json_encode( $faq, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
		}
	},
	2
);
