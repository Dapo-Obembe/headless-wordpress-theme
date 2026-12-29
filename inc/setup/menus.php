<?php
/**
 * Navigation Menus.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', function () {
	register_nav_menus( array(
		'header' => 'Header menu',
		'footer' => 'Footer menu',
        // Add more here if you want.
	) );
} );