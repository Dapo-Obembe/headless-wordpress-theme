<?php
/**
 * VeloceWP Helper Functions
 *
 * This file contains helper functions for rendering UI components and HTMX fragments in the VeloceWP theme.
 * These functions abstract the logic of including template parts, making it easier to maintain and reuse code across the theme.
 *
 * The `veloce_ui` function is intended for static UI components that are part of the initial page load, such as buttons, cards, and page sections. It simply includes the specified template part from the `template-parts/components/` directory.
 *
 * The `veloce_fragment` function is designed for dynamic pieces of the page that may be swapped via AJAX using HTMX. It includes the specified template part from the `template-parts/htmx/` directory. If the `$echo` parameter is set to false, it captures the output and returns it as a string, which can be useful for REST API responses or other situations where you want to manipulate the HTML before outputting it.
 *
 * @package VeloceWP
 *
 * @author Dapo Obembe <https://www.dapoobembe.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * UI Component Helper (Static)
 * For buttons, cards, and page sections.
 *
 * @param string $name The name of the template part to include (relative to template-parts/components/).
 * @param array  $args Optional arguments to pass to the template part.
 */
function veloce_ui( $name, $args = array() ) {
	// Ensures we always look in the components folder.
	get_template_part( 'template-parts/components/' . $name, null, $args );
}

/**
 * HTMX Fragment Helper (Dynamic)
 * For pieces of the page that get swapped via AJAX.
 *
 * @param string $name The name of the template part to include (relative to template-parts/htmx/).
 * @param array  $args Optional arguments to pass to the template part.
 * @param bool   $display Whether to display the output directly (default true). Set to false to return the HTML as a string.
 * @return string|null Returns the HTML string if $display is false, otherwise null.
 */
function veloce_fragment( $name, $args = array(), $display = true ) {
	if ( ! $display ) {
		ob_start(); // Start capturing HTML.
	}

	get_template_part( 'template-parts/htmx/' . $name, null, $args );

	if ( ! $display ) {
		return ob_get_clean(); // Return as a string for REST responses.
	}
}
