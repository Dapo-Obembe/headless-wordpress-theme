<?php
/**
 * Conditionally remove block library assets.
 *
 * NOTE: If not using custom blocks for your pages, you may want to remove this file.
 *
 * @package TailPress
 *
 * @author Dapo Obembe <https://www.dapoobembe.com>
 */

/**
 * This function checks if blocks are used in the post content or in
 * any active widgets. If not, it dequeues the block-related stylesheets.
 * It also removes the inline global styles and SVG filters that
 * WordPress injects by default.
 */
function tailpress_remove_unused_block_assets() {
	// If this is a block theme, do nothing.
	if ( wp_is_block_theme() ) {
		return;
	}

	$load_block_assets = false;

	// Check if we're on a single post/page and if it contains blocks.
	if ( is_singular() ) {
		$post = get_post();
		// Check post content for blocks.
		if ( $post && has_blocks( $post->post_content ) ) {
			$load_block_assets = true;
		}
	}

	// Check if any active widgets are block-based.
	// This is a common reason block styles load on archive pages.
	if ( is_active_widget( false, false, 'block', true ) ) {
		$load_block_assets = true;
	}

	// If no blocks are found on the page or in widgets, remove the CSS files.
	if ( ! $load_block_assets ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );

		// In case WooCommerce is active.
		wp_dequeue_style( 'wc-blocks-style' );
	}

	// This removes the inline <style id='global-styles-inline-css'>
	// and the SVG duotone filters.
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
	remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
	remove_action( 'wp_footer', 'wp_global_styles_render_svg_filters' );
}
add_action( 'wp_enqueue_scripts', 'tailpress_remove_unused_block_assets', 100 );
