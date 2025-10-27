<?php
/**
 * Theme/Website Options Pages
 *
 * You can create more options here, developer.
 *
 * @package TailPress
 *
 * @author Dapo Obembe <https://www.dapoobembe.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * Add the main options page.
 */
if ( function_exists( 'acf_add_options_page' ) ) {
	acf_add_options_page(
		array(
			'page_title' => 'Website Settings', // Title displayed on the options page.
			'menu_title' => 'Website Settings', // Title displayed in the WordPress admin menu.
			'menu_slug'  => 'theme-settings', // The slug for the menu item.
			'capability' => 'manage_options', // Capability required to access the page.
			'redirect'   => false,            // Keep the user on the same page after saving.
			'position'   => 3,
		)
	);
}
