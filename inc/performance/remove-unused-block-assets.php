<?php
/**
 * Conditionally remove block library assets.
 *
 * @package TailPress
 * @author  Dapo Obembe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * This fxn removes unused block assets from the frontend.
 * we need it because are pages are beign handled by custom acf blocks.
 */
function tailpress_remove_unused_block_assets() {

	// Skip if this is a block theme or in admin/editor requests.
	if ( wp_is_block_theme() || is_admin() || wp_doing_ajax() || wp_is_json_request() ) {
		return;
	}

	$load_block_assets = false;

	// Check if we're on a single post/page and it contains blocks.
	if ( is_singular() ) {
		$post = get_post();
		if ( $post && has_blocks( $post->post_content ) ) {
			$load_block_assets = true;
		}
	}

	// Check if any active widgets are block-based.
	if ( is_active_widget( false, false, 'block', true ) ) {
		$load_block_assets = true;
	}

	// If no blocks are used, remove block-related assets.
	if ( ! $load_block_assets ) {
		$styles = array(
			'wp-block-library',
			'wp-block-library-theme',
			'wc-blocks-style',
			'global-styles',
		);

		foreach ( $styles as $style ) {
			wp_dequeue_style( $style );
			wp_deregister_style( $style );
		}

		// Remove global styles and duotone filters.
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
		remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
		remove_action( 'wp_footer', 'wp_global_styles_render_svg_filters' );
	}
}
add_action( 'wp_enqueue_scripts', 'tailpress_remove_unused_block_assets', 100 );
