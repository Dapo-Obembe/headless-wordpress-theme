<?php
/**
 * Veloce Performance & Asset Management
 *
 * Consolidates Gutenberg control, asset dequeuing, and third-party plugin
 * optimization (CF7, Fluent Forms) into a single optimized file.
 *
 * @package VeloceWp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * Disable Gutenberg for all post types EXCEPT 'post'.
 *
 * NOTE: Remove this if you want to use gutenberg for other post types or custom post types. You can also selectively enable it for specific post types by modifying the condition.
 */
add_filter(
	'use_block_editor_for_post_type',
	function ( $can_edit, $post_type ) {
		return ( 'post' === $post_type ) ? $can_edit : false;
	},
	10,
	2
);

/**
 * Smartly remove block library assets and global styles.
 * Loads only on single blog posts.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		// If we are on a single post or the page actually has blocks, keep assets.
		if ( is_singular( 'post' ) || veloce_page_has_blocks() ) {
			return;
		}

		$block_styles = array(
			'wp-block-library',
			'wp-block-library-theme',
			'wc-blocks-style',
			'global-styles',
			'classic-theme-styles',
		);

		foreach ( $block_styles as $handle ) {
			wp_dequeue_style( $handle );
			wp_deregister_style( $handle );
		}

		// Remove inline global styles and SVG filters.
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
		remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
		remove_action( 'wp_footer', 'wp_global_styles_render_svg_filters' );
	},
	999
);

/**
 * Helper: Check if current page/post contains Gutenberg blocks or block widgets.
 */
function veloce_page_has_blocks(): bool {
	if ( is_singular() ) {
		$post = get_post();
		if ( $post && has_blocks( $post->post_content ) ) {
			return true;
		}
	}
	return is_active_widget( false, false, 'block', true );
}


// Disable CF7 default loading. We will conditionally load it later if we detect the shortcode or block.
add_filter( 'wpcf7_load_js', '__return_false' );
add_filter( 'wpcf7_load_css', '__return_false' );

/**
 * Selectively load CF7 and Fluent Forms based on presence.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_admin() ) {
			return;
		}

		$post = get_post();
		if ( ! $post ) {
			return;
		}

		// Check for Contact Form 7.
		$has_cf7 = has_shortcode( $post->post_content, 'contact-form-7' ) ||
				has_block( 'contact-form-7/contact-form-selector', $post ) ||
				veloce_acf_contains( $post->ID, 'contact-form-7' );

		if ( $has_cf7 ) {
			wpcf7_enqueue_scripts();
			wpcf7_enqueue_styles();
		}
	},
	99
);

// Fluent Forms conditional loading.
add_filter(
	'fluentform/assets_loading',
	function ( bool $should_load ) {
		if ( is_admin() ) {
			return $should_load;
		}

		$post = get_post();
		if ( ! $post ) {
			return false;
		}

		return has_shortcode( $post->post_content, 'fluentform' ) ||
			has_block( 'fluentform/form', $post ) ||
			veloce_acf_contains( $post->ID, 'fluentform' );
	}
);

/**
 * Utility: Search ACF fields for specific keywords.
 */
function veloce_acf_contains( int $post_id, string $keyword ): bool {
	if ( ! function_exists( 'get_fields' ) ) {
		return false;
	}
	$fields = get_fields( $post_id );
	if ( empty( $fields ) || ! is_array( $fields ) ) {
		return false;
	}

	return str_contains( wp_json_encode( $fields ), $keyword );
}


/**
 * Smart Lazy Load — Skip first 3 images to protect LCP.
 */
add_filter(
	'the_content',
	function ( $content ) {
		if ( is_admin() || defined( 'AMP_QUERY_VAR' ) ) {
			return $content;
		}

		$dom = new DOMDocument();
		libxml_use_internal_errors( true );
		// Use UTF-8 encoding to prevent character mangling.
		$dom->loadHTML( '<?xml encoding="utf-8" ?>' . $content );
		libxml_clear_errors();

		$imgs  = $dom->getElementsByTagName( 'img' );
		$count = 0;

		foreach ( $imgs as $img ) {
			$count++;
			if ( $img->getAttribute( 'loading' ) ) {
				continue;
			}

			if ( $count > 3 ) {
				$img->setAttribute( 'loading', 'lazy' );
				$img->setAttribute( 'decoding', 'async' );
			} else {
				$img->setAttribute( 'fetchpriority', 'high' );
			}
		}

		$html = $dom->saveHTML();
		return preg_replace( '/^.*?<body>(.*)<\/body>.*$/is', '$1', $html );
	}
);

/**
 * Preload Hero Image (Post Thumbnail) for better LCP.
 */
add_action(
	'wp_head',
	function () {
		if ( is_admin() || ! is_singular() ) {
			return;
		}

		$post_id = get_the_ID();
		if ( has_post_thumbnail( $post_id ) ) {
			$hero = get_the_post_thumbnail_url( $post_id, 'full' );
			if ( $hero ) {
				echo '<link rel="preload" href="' . esc_url( $hero ) . '" as="image" fetchpriority="high">' . "\n";
			}
		}
	}
);
