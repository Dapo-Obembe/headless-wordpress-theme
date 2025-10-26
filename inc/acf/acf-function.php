<?php
/**
 * ACF functions and definitions
 *
 * Sets up the Advanced Custom Fields (ACF) plugin related functions.
 * This includes setting up options pages, defining custom fields and related features.
 *
 * @package TailPress
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * Add the ACF options page.
 */
if ( function_exists( 'acf_add_options_page' ) ) {
	acf_add_options_page(
		array(
			'page_title' => 'Website Settings', // Title displayed on the options page.
			'menu_title' => 'Website Settings', // Title displayed in the WordPress admin menu.
			'menu_slug'  => 'theme-settings', // The slug for the menu item.
			'capability' => 'manage_options', // Capability required to access the page.
			'redirect'   => false,            // Keep the user on the same page after saving.
			'position'   => 60,
		)
	);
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


/**
 * AWC Blocks registration.
 */
function awc_block_registration() {
	$blocks_dir    = get_stylesheet_directory() . '/acf-blocks/';
	$block_folders = glob( $blocks_dir . '*', GLOB_ONLYDIR );

	foreach ( $block_folders as $block_path ) {
		if ( file_exists( $block_path . '/block.json' ) ) {
			register_block_type( $block_path );
		}
	}
}
add_action( 'acf/init', 'awc_block_registration' );

/**
 * Register the Blocks Style and Script
 *
 * NOTE: Register the script and Style here and use them in the
 * block.json of the each block. Check the example block.
 */
function register_script_for_block() {

	// Register Swiper assets once.
	wp_register_style( 'swiper-style', get_stylesheet_directory_uri() . '/assets/swiperjs/swiper-bundle.min.css', array(), null );
	wp_register_script( 'swiper-script', get_stylesheet_directory_uri() . '/assets/swiperjs/swiper-bundle.min.js', array(), null, true );

	$manifest_path = get_stylesheet_directory() . '/dist/manifest.json';

	if ( file_exists( $manifest_path ) ) {

		$manifest_json = file_get_contents( $manifest_path );
		$manifest      = json_decode( $manifest_json, true );

		if ( is_array( $manifest ) ) {

			$css_file = null;
			foreach ( $manifest as $entry ) {
				if ( isset( $entry['file'] ) && str_ends_with( $entry['file'], '.css' ) ) {
					$css_file = $entry['file'];
					break;
				}
			}

			if ( $css_file ) {
				$path = get_stylesheet_directory() . '/dist/' . $css_file;
				$uri  = get_stylesheet_directory_uri() . '/dist/' . $css_file;

				wp_register_style(
					'awc-tailwind-style',
					$uri,
					array(),
					filemtime( $path ),
					'all'
				);
			}
		}
	}

	$blocks_dir    = get_stylesheet_directory() . '/acf-blocks/';
	$blocks_uri    = get_stylesheet_directory_uri() . '/acf-blocks/';
	$block_folders = glob( $blocks_dir . '*', GLOB_ONLYDIR );

	// Create an array to hold module handles.
	$module_script_handles = array();

	foreach ( $block_folders as $block_path ) {
		$block_name  = basename( $block_path );
		$script_path = $blocks_dir . "{$block_name}/script.js";
		$script_uri  = $blocks_uri . "{$block_name}/script.js";

		if ( file_exists( $script_path ) ) {
			$script_handle = $block_name . '-script';

			wp_register_script(
				$script_handle,
				$script_uri,
				array(),
				filemtime( $script_path ),
				true
			);

			// Add this handle to our array.
			$module_script_handles[] = $script_handle;
		}
	}

	if ( ! empty( $module_script_handles ) ) {
		add_filter(
			'script_loader_tag',
			function ( $tag, $handle, $src ) use ( $module_script_handles ) {
				// Check if the current script handle is one of our block scripts.
				if ( in_array( $handle, $module_script_handles, true ) ) {
					// If it is, add type="module".
					return str_replace( '<script', '<script type="module"', $tag );
				}
				// Otherwise, return the tag unmodified.
				return $tag;
			},
			10,
			3
		);
	}
}
add_action( 'wp_enqueue_scripts', 'register_script_for_block' );
add_action( 'admin_enqueue_scripts', 'register_script_for_block' );
