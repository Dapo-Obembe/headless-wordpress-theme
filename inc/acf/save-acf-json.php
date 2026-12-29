<?php
/**
 * These files save the SCF/ACF data from the backend inside the acf-json/
 *
 * @package HeadlessWordPressTheme
 *
 * @author Dapo Obembe <https://www.dapoobembe.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Save ACF JSON directly into the acf-json/ folder.
 */
add_filter(
	'acf/settings/save_json',
	function ( $path ) {
		// Save ACF JSON files in the specified directory.
		$path = get_stylesheet_directory() . '/acf-json';
		return $path;
	}
);

add_filter(
	'acf/settings/load_json',
	function ( $paths ) {
		// Load ACF JSON files from the specified directory.
		$paths[] = get_stylesheet_directory() . '/acf-json';
		return $paths;
	}
);
