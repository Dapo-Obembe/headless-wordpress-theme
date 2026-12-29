<?php
/**
 * ACF Performance Fxns.
 *
 * @package HeadlessWordPressTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * Prevent ACF from loading editor assets on frontend
 */
function tailpress_dequeue_acf_editor_assets() {
	// Only on frontend, not in admin.
	if ( is_admin() ) {
		return;
	}

	// Remove ACF's editor scripts from frontend.
	wp_dequeue_script( 'acf-pro-input' );
	wp_dequeue_script( 'acf-input' );

	remove_action( 'wp_enqueue_scripts', 'wp_common_block_scripts_and_styles' );
}
add_action( 'wp_enqueue_scripts', 'tailpress_dequeue_acf_editor_assets', 100 );

/**
 * Prevent ACF from loading unnecessary editor assets on frontend
 */
function tailpress_disable_acf_frontend_assets() {
	if ( is_admin() ) {
		return;
	}

	// Disable ACF's frontend asset loading.
	add_filter( 'acf/settings/enqueue_assets', '__return_false' );
}
add_action( 'init', 'tailpress_disable_acf_frontend_assets' );
