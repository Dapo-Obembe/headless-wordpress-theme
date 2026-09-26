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
 * Dequeue unneeded styles (safe for FSE)
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		// Bail early if this is an editor/backend/REST/AJAX request.
		// This protects Gutenberg from having its core scripts stripped.
		if ( is_admin() || wp_is_json_request() || isset( $_GET['context'] ) && $_GET['context'] === 'edit' ) {
			return;
		}

		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );

		if ( ! is_singular( 'post' ) ) {
			wp_dequeue_script( 'wp-preferences' );
			wp_dequeue_script( 'wp-private-apis' );
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'wp-block-library-theme' );
			wp_dequeue_style( 'wp-block-library-css' );
		}

		// Safe frontend removal of preferences and api-fetch
		wp_deregister_script( 'wp-preferences' );
		wp_deregister_script( 'wp-api-fetch' );
		wp_inline_script_hide_declaration( 'wp-api-fetch' );
	},
	20
);


/**
 * Helper to prevent inline script execution for API fetch
 */
function wp_inline_script_hide_declaration( $handle ) {
	wp_add_inline_script( $handle, 'window.wp = window.wp || {}; wp.apiFetch = () => new Promise(()=>{});', 'before' );
}

// Globall css blocking fix .
add_filter(
	'style_loader_tag',
	function ( $html, $handle ) {
		if ( 'velocewp-styles' === $handle ) {
			$html  = preg_replace(
				"/rel=['\"]stylesheet['\"]/",
				"rel=\"preload\" as=\"style\" onload=\"this.onload=null;this.rel='stylesheet'\"",
				$html
			);
			$html .= '<noscript>' . str_replace(
				array( 'rel="preload" as="style" onload="this.onload=null;this.rel=\'stylesheet\'"' ),
				array( 'rel="stylesheet"' ),
				$html
			) . '</noscript>';
		}
		return $html;
	},
	10,
	2
);

/**
 * Forces the loading to eager anywhere I specify it.
 */
add_filter(
	'wp_get_attachment_image_attributes',
	function ( $attr, $attachment, $size ) {
		if ( isset( $attr['fetchpriority'] ) && $attr['fetchpriority'] === 'high' ) {
			$attr['loading'] = 'eager';
		}
		return $attr;
	},
	99,
	3
);


/**
 * Disable Gutenberg for all post types EXCEPT 'post'.
 *
 * NOTE: Remove this if you want to use gutenberg for other post types or custom post types.
 * You can also selectively enable it for specific post types by modifying the condition.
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
 * Conditionally load Turnstile only where needed
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$turnstile_handles = array( 'wpcf7-cloudflare-turnstile', 'cf-turnstile', 'simple-cloudflare-turnstile' );

		// Check if it is NOT a single blog post AND DOES NOT have a form
		if ( ! is_singular( 'post' ) && ! is_page( 'contact' ) ) {
			foreach ( $turnstile_handles as $handle ) {
				wp_dequeue_script( $handle );
				wp_deregister_script( $handle );
			}
		}
	},
	999
);

/**
 * Force async & defer on Turnstile with maximum priority, catching all handles.
 */
add_filter(
	'script_loader_tag',
	function ( $tag, $handle, $src ) {
		// Target the Turnstile URL directly, ignoring what handle it was enqueued under
		if ( str_contains( $src, 'challenges.cloudflare.com/turnstile' ) ) {
			// Strip existing attributes to prevent duplicates if a plugin added them
			$tag = str_replace( array( ' async', ' defer' ), '', $tag );

			// Inject both async and defer for optimal non-blocking load
			return str_replace( '<script ', '<script async defer ', $tag );
		}
		return $tag;
	},
	9999,
	3
);


/**
 * Forces the loading of images to eager anywhere you specify it.
 */
add_filter(
	'wp_get_attachment_image_attributes',
	function ( $attr, $attachment, $size ) {
		if ( isset( $attr['fetchpriority'] ) && $attr['fetchpriority'] === 'high' ) {
			$attr['loading'] = 'eager';
		}
		return $attr;
	},
	99,
	3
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
