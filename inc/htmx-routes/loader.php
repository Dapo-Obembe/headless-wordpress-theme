<?php
/**
 * Loads the base HTMX controller and auto-registers every route class
 * in this directory.
 *
 * New route = drop a class-htmx-*.php file in this folder that extends
 * Veloce_HTMX_Controller and ends with `new Your_Class_Name();`.
 * No other wiring needed.
 *
 * @package VeloceWP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-veloce-htmx-controller.php';

foreach ( glob( __DIR__ . '/class-htmx-*.php' ) as $route_file ) {
	require_once $route_file;
}
