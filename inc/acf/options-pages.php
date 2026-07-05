<?php
/**
 * Theme/Website Options Pages
 *
 * You can create more options here and edit to match the project.
 *
 * @package VeloceWP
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
			'page_title' => 'Website Settings', // Title displayed on the options page. Change to match project name
			'menu_title' => 'Website Settings', // Title displayed in the WordPress admin menu.
			'menu_slug'  => 'theme-settings', // The slug for the menu item.
			'capability' => 'manage_options', // Capability required to access the page.
			'redirect'   => false,            // Keep the user on the same page after saving.
			'position'   => 3,
		)
	);

	acf_add_options_page(
		array(
			'page_title'  => 'General', // Title displayed on the options page.
			'menu_title'  => 'General', // Title displayed in the WordPress admin menu.
			'parent_slug' => 'theme-settings',
			'capability'  => 'manage_options',
			'redirect'    => false,
		)
	);

	acf_add_options_page(
		array(
			'page_title'  => 'Footer', // Title displayed on the options page.
			'menu_title'  => 'Footer', // Title displayed in the WordPress admin menu.
			'parent_slug' => 'theme-settings',
			'capability'  => 'manage_options',
			'redirect'    => false,
		)
	);

	acf_add_options_page(
		array(
			'page_title'  => 'Header', // Title displayed on the options page.
			'menu_title'  => 'Header', // Title displayed in the WordPress admin menu.
			'parent_slug' => 'theme-settings',
			'capability'  => 'manage_options',
			'redirect'    => false,
		)
	);
}
