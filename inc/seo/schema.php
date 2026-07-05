<?php
/**
 * Dynamic JSON-LD Schema Output
 *
 * NOTE: For the global/actual website schema, the business/brand will determine
 * the schema type you'll use.
 *
 * Create more schemas if you need them. You can reach out for guidance.
 *
 * @package VeloceWP
 *
 * @author Dapo Obembe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Strip HTML and normalize whitespace from ACF WYSIWYG/textarea output
 * before it goes into JSON-LD. Raw <p>/<br> tags break structured data.
 */
function awc_schema_clean( $value ) {
	if ( ! $value ) {
		return '';
	}
	$value = wp_strip_all_tags( $value );
	return trim( preg_replace( '/\s+/', ' ', $value ) );
}

/**
 * GLOBAL: Professional Business Schema.
 *
 * TO DO: Replace the ACF/SCF fields with the one for the business you will have in the Theme
 * GENERAL Options. And also other necessary info.
 * Change the type to match the website's purpose.
 */
function custom_seo_inject_homepage_schema() {

	if ( ! is_front_page() ) {
		return;
	}

	$site_url = esc_url( home_url( '/' ) );
	$logo_url = esc_url( get_field( 'awc_logo', 'option' ) ?: get_site_icon_url( 512 ) );

	$organization = array(
		'@type'       => 'ProfessionalService',
		'@id'         => $site_url . '#organization',
		'name'        => get_bloginfo( 'name' ),
		'description' => awc_schema_clean( get_field( 'awc_business_description', 'option' ) ),
		'url'         => $site_url,
		'logo'        => array(
			'@type' => 'ImageObject',
			'url'   => $logo_url,
		),
		'image'       => array(
			'@type' => 'ImageObject',
			'url'   => $logo_url,
		),
		'telephone'   => get_field( 'awc_phone', 'option' ),
		'priceRange'  => '$$',
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => get_field( 'awc_street_address', 'option' ),
			'addressLocality' => get_field( 'awc_city', 'option' ),
			'addressRegion'   => get_field( 'awc_region', 'option' ),
			'postalCode'      => get_field( 'awc_postcode', 'option' ),
			'addressCountry'  => 'NG',
		),
		'areaServed'  => array(
			array(
				'@type' => 'Country',
				'name'  => 'Nigeria',
			),
			array(
				'@type' => 'Country',
				'name'  => 'United Kingdom',
			),
			array(
				'@type' => 'Country',
				'name'  => 'United State of America',
			),
			array(
				'@type' => 'Country',
				'name'  => 'Canada',
			),
			array(
				'@type' => 'Country',
				'name'  => 'United Arab Emirate',
			),
			array(
				'@type' => 'Country',
				'name'  => 'Germany',
			),
		),
		'sameAs'      => array_values(
			array_filter(
				array(
					get_field( 'awc_facebook', 'option' ),
					get_field( 'awc_instagram', 'option' ),
					get_field( 'awc_twitter', 'option' ),
					get_field( 'awc_linkedin', 'option' ),
					get_field( 'awc_whatsapp', 'option' ),
				)
			)
		),
	);

	$lat = get_field( 'awc_latitude', 'option' );
	$lng = get_field( 'awc_longitude', 'option' );
	if ( $lat && $lng ) {
		$organization['geo'] = array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => $lat,
			'longitude' => $lng,
		);
	}

	$maps_url = get_field( 'awc_google_maps_url', 'option' );
	if ( $maps_url ) {
		$organization['hasMap'] = esc_url( $maps_url );
	}

	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			$organization,
			array(
				'@type'     => 'WebSite',
				'@id'       => $site_url . '#website',
				'url'       => $site_url,
				'name'      => get_bloginfo( 'name' ),
				'publisher' => array( '@id' => $site_url . '#organization' ),
			),
			array(
				'@type'              => 'WebPage',
				'@id'                => $site_url . '#webpage',
				'url'                => $site_url,
				'name'               => get_bloginfo( 'name' ) . ' | ' . get_bloginfo( 'description' ),
				'isPartOf'           => array( '@id' => $site_url . '#website' ),
				'about'              => array( '@id' => $site_url . '#organization' ),
				'primaryImageOfPage' => array(
					'@type' => 'ImageObject',
					'url'   => esc_url( get_field( 'awc_og_image', 'option' ) ?: get_stylesheet_directory_uri() . '/assets/images/default-og.webp' ),
				),
			),
		),
	);

	echo "\n" . '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'custom_seo_inject_homepage_schema', 15 );

/**
 * Per-page schema: BlogPosting + FAQPage
 * Hooked at priority 20 — runs after global Organization/LocalBusiness node (priority 15)
 */
function awc_output_article_schema() {

	if ( ! is_singular( 'post' ) ) {
		return;
	}

	global $post;

	$headline       = get_the_title();
	$description    = get_field( 'post_meta_description' ) ?: get_the_excerpt();
	$date_published = get_the_date( 'c' );
	$date_modified  = get_the_modified_date( 'c' );
	$permalink      = get_permalink();
	$image          = get_the_post_thumbnail_url( $post->ID, 'full' );

	$graph = array();

	// BlogPosting node — references global Organization by @id, does not repeat it
	$graph[] = array(
		'@type'            => 'BlogPosting',
		'@id'              => $permalink . '#blogposting',
		'headline'         => $headline,
		'description'      => $description,
		'mainEntityOfPage' => $permalink,
		'datePublished'    => $date_published,
		'dateModified'     => $date_modified,
		'image'            => $image ?: '',
		'author'           => array(
			'@type' => 'Organization',
			'name'  => 'Alpha Web Consult',
		),
		'publisher'        => array(
			'@id' => home_url( '/#organization' ), // references global node, no duplication
		),
	);

	// FAQPage node — only output if FAQ repeater has rows
	if ( have_rows( 'article_faqs' ) ) {
		$questions = array();

		while ( have_rows( 'article_faqs' ) ) {
			the_row();
			$questions[] = array(
				'@type'          => 'Question',
				'name'           => get_sub_field( 'question' ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => get_sub_field( 'answer' ),
				),
			);
		}

		$graph[] = array(
			'@type'      => 'FAQPage',
			'@id'        => $permalink . '#faqpage',
			'mainEntity' => $questions,
		);
	}

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'awc_output_article_schema', 20 );


/**
 * AWC All Services Page Schema
 *
 * NOTE: The SCF/ACF fields must be modified and match.
 */
function awc_output_services_page_schema() {

	// TODO: Create the service template, if its needed.
	if ( ! is_page_template( 'templates/services.php' ) ) {
		return;
	}

	$permalink = get_permalink();
	$graph     = array(
		array(
			'@type'       => 'WebPage',
			'@id'         => $permalink . '#webpage',
			'url'         => $permalink,
			'name'        => get_the_title(),
			'description' => get_field( 'page_hero_description' ) ?: get_the_excerpt(),
			'isPartOf'    => array( '@id' => home_url( '/#website' ) ),
			'about'       => array( '@id' => home_url( '/#organization' ) ),
			'provider'    => array( '@id' => home_url( '/#organization' ) ),
		),
	);

	// Pull offer catalog from the same repeater driving the on-page services list
	if ( have_rows( 'awc_services', 'option' ) ) {
		$offers = array();
		while ( have_rows( 'awc_services', 'option' ) ) {
			the_row();
			$offers[] = array(
				'@type'       => 'Offer',
				'itemOffered' => array(
					'@type'       => 'Service',
					'name'        => get_sub_field( 'service_title' ),
					'description' => get_sub_field( 'service_description' ),
					'url'         => get_sub_field( 'service_link' ) ?: '',
				),
			);
		}
		$graph[0]['hasOfferCatalog'] = array(
			'@type'           => 'OfferCatalog',
			'name'            => get_the_title(),
			'itemListElement' => $offers,
		);
	}

	// Pull FAQs from the same repeater driving the on-page FAQ accordion
	if ( have_rows( 'awc_faqs', 'option' ) ) {
		$questions = array();
		while ( have_rows( 'awc_faqs', 'option' ) ) {
			the_row();
			$questions[] = array(
				'@type'          => 'Question',
				'name'           => get_sub_field( 'question' ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => get_sub_field( 'answer' ),
				),
			);
		}
		$graph[] = array(
			'@type'      => 'FAQPage',
			'@id'        => $permalink . '#faqpage',
			'mainEntity' => $questions,
		);
	}

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo "\n" . '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'awc_output_services_page_schema', 20 );
