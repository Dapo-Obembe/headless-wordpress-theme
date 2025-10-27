<?php
/**
 * Theme Performance Enhancements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	function () {
		// Disable emojis & oEmbed clutter.
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );

		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'rest_output_link_wp_head' );
		remove_action( 'template_redirect', 'rest_output_link_header', 11 );
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	}
);

/**
 * Dequeue unneeded styles (safe for FSE)
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	},
	20
);

/**
 * Smart Lazy Load — skip above-the-fold images
 */
add_filter(
	'the_content',
	function ( $content ) {
		// Skip if AMP or admin.
		if ( is_admin() || defined( 'AMP_QUERY_VAR' ) ) {
			return $content;
		}

		// Load DOM.
		$dom = new DOMDocument();
		libxml_use_internal_errors( true );
		$dom->loadHTML( '<?xml encoding="utf-8" ?>' . $content );
		libxml_clear_errors();

		$imgs  = $dom->getElementsByTagName( 'img' );
		$count = 0;

		foreach ( $imgs as $img ) {
			$count++;
			$loading = $img->getAttribute( 'loading' );

			// Don't touch existing lazy attrs.
			if ( $loading ) {
				continue;
			}

			// Skip first 2–3 images (usually above-the-fold).
			if ( $count > 3 ) {
				$img->setAttribute( 'loading', 'lazy' );
				$img->setAttribute( 'decoding', 'async' );
			} else {
				$img->setAttribute( 'fetchpriority', 'high' ); // boost LCP
			}
		}

		return preg_replace(
			'/^.*?<body>(.*)<\/body>.*$/is',
			'$1',
			$dom->saveHTML()
		);
	}
);

/**
 * Preload first image (likely hero image)
 */
add_action(
	'wp_head',
	function () {
		if ( is_admin() ) {
			return;
		}

		global $post;
		if ( has_post_thumbnail( $post->ID ) ) {
			$hero = get_the_post_thumbnail_url( $post->ID, 'full' );
			echo '<link rel="preload" href="' . esc_url( $hero ) . '" as="image" fetchpriority="high">';
		}
	}
);


/**
 * Defer scripts
 */
add_filter(
	'script_loader_tag',
	function ( $tag, $handle, $src ) {
		if ( is_admin() ) {
			return $tag;
		}
		if ( strpos( $tag, ' defer' ) === false ) {
			$tag = str_replace( '<script ', '<script defer ', $tag );
		}
		return $tag;
	},
	10,
	3
);
