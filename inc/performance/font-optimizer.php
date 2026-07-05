<?php
/**
 * Font Optimizer — Automatically cache & preload Google Fonts locally
 *
 * @package VeloceWP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Preload main font automatically
 */
add_action(
	'wp_head',
	function () {
		$font_dir = get_template_directory_uri() . '/assets/fonts';

		// Specify the critical fonts you want to preload.
		// I recommend you convert your font to .woff2 format.
		$fonts_to_preload = array(
			'/anton/Anton-Regular.woff2',
			'/roboto/Roboto-VariableFont_wdth,wght.woff2',
		);

		foreach ( $fonts_to_preload as $font_file ) {
			// Check if the file actually exists before trying to preload it.
			if ( file_exists( get_template_directory() . '/assets/fonts/' . $font_file ) ) {
				$font_url = esc_url( "$font_dir/$font_file" );
				// The type is always 'font/woff2' because we are preloading that specific file.
				echo "<link rel='preload' href='$font_url' as='font' type='font/woff2' crossorigin>";
			}
		}
	}
);
