<?php
/**
 * Theme setup and asset declarations.
 *
 * @package HeadlessWordPressTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue theme styles and scripts.
 */
function headless_wordpress_theme_enqueue_assets() {

    $theme_version = wp_get_theme()->get( 'Version' );

    // Main stylesheet.
    wp_enqueue_style(
        'headless-wordpress-theme-style',
        get_stylesheet_uri(),
        array(),
        $theme_version
    );

    // Optional theme JavaScript.
	// NOTE: You can remove this if there is no need to load JS in the dashboard for the site authors.
    $js_file = get_template_directory() . '/assets/js/main.js';

    if ( file_exists( $js_file ) ) {
        wp_enqueue_script(
            'headless-wordpress-theme-scripts',
            get_template_directory_uri() . '/assets/js/main.js',
            array(),
            filemtime( $js_file ),
            array(
                'strategy'  => 'defer',
                'in_footer' => true,
            )
        );
    }
}

add_action( 'wp_enqueue_scripts', 'headless_wordpress_theme_enqueue_assets' );