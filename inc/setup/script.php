<?php
/**
 * Theme scripts and styles declarations.
 *
 * @package TailPress
 *
 * @author Dapo Obembe <https://www.dapoobembe.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Theme assets version.
define( 'THEME_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * This function enqueues the vite assets in the front and backend.
 *
 * The backend block editor is necessary so that you can see a preview
 * of a block even if that page is not previewed.
 *
 * @package TailPress
 */
function tailpress_enqueue_assets() {
	$manifest_path = get_template_directory() . '/dist/.vite/manifest.json';

	if ( ! file_exists( $manifest_path ) ) {
		return;
	}

	$manifest = json_decode( file_get_contents( $manifest_path ), true );

	if ( isset( $manifest['assets/js/app.js'] ) ) {
		$entry = $manifest['assets/js/app.js'];

		// Enqueue JS.
		wp_enqueue_script(
			'app-js',
			get_template_directory_uri() . '/dist/' . $entry['file'],
			array(),
			THEME_VERSION,
			true
		);

		// Enqueue CSS (if generated).
		if ( isset( $entry['css'] ) ) {
			foreach ( $entry['css'] as $css_file ) {
				wp_enqueue_style(
					'app-css',
					get_template_directory_uri() . '/dist/' . $css_file,
					array(),
					THEME_VERSION
				);
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'tailpress_enqueue_assets' );
add_action( 'enqueue_block_editor_assets', 'tailpress_enqueue_assets' );


// Mark the main script to not reload.
function add_swup_ignore( $tag, $handle ) {
	if ( 'app-js' === $handle ) {
		return str_replace( '<script', '<script data-swup-ignore-script', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'add_swup_ignore', 10, 2 );
