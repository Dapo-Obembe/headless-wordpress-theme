<?php
/**
 * Security functions.
 *
 * Enable or disable certain functionality to harden WordPress.
 *
 * @package HeadlessWordPressTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove generator meta tags.
 *
 * @see https://developer.wordpress.org/reference/functions/the_generator/
 */
add_filter( 'the_generator', '__return_false' );

/**
 * Disable XML RPC.
 *
 * @see https://developer.wordpress.org/reference/hooks/xmlrpc_enabled/
 */
add_filter( 'xmlrpc_enabled', '__return_false' );

/**
 * Change REST-API header from "null" to "*".
 *
 * @see https://w3c.github.io/webappsec-cors-for-developers/#avoid-returning-access-control-allow-origin-null
 */
function cors_control() {
	header( 'Access-Control-Allow-Origin: *' );
}
add_action( 'rest_api_init', 'cors_control' );


/**
 * Block ?author=N enumeration scans and redirect to homepage.
 */
add_action(
	'init',
	function () {
		if ( is_admin() ) {
			return;
		}

		if ( isset( $_GET['author'] ) || preg_match( '/author=([0-9]+)/i', $_SERVER['REQUEST_URI'] ?? '' ) ) {
			wp_safe_redirect( home_url(), 301 );
			exit;
		}
	}
);

/**
 * Disable REST API /wp/v2/users endpoint for unauthenticated visitors.
 */
add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( ! is_user_logged_in() ) {
			if ( isset( $endpoints['/wp/v2/users'] ) ) {
				unset( $endpoints['/wp/v2/users'] );
			}
			if ( isset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] ) ) {
				unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
			}
		}
		return $endpoints;
	}
);
