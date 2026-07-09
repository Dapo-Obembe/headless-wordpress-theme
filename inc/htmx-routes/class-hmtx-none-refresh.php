<?php
/**
 * REST API endpoint: /wp-json/veloce/v1/nonce
 *
 * Deliberately does NOT extend Veloce_HTMX_Controller. That base class
 * always renders HTML fragments and supports caching — this endpoint
 * needs the opposite: a tiny JSON payload, generated fresh on every
 * call, never cached. Its only job is handing the frontend a valid
 * `wp_rest` nonce when the one baked into the page HTML has gone stale
 * (typically because the page was served from a full-page cache older
 * than the ~24h nonce lifetime).
 *
 * Keep this endpoint cheap and it can absorb frequent calls safely —
 * there is intentionally no rate limiting here, since a nonce refresh
 * is often the *first* request a returning visitor makes and shouldn't
 * be the one that gets throttled.
 *
 * @package VeloceWP
 * @author  Dapo Obembe <https://www.dapoobembe.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'veloce/v1',
			'/nonce',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => 'veloce_handle_nonce_refresh',
				'permission_callback' => '__return_true',
			)
		);
	}
);

/**
 * Issue a fresh wp_rest nonce.
 *
 * @param WP_REST_Request $request Current request.
 * @return WP_REST_Response
 */
function veloce_handle_nonce_refresh( WP_REST_Request $request ) {
	$response = new WP_REST_Response(
		array(
			'nonce' => wp_create_nonce( 'wp_rest' ),
		),
		200
	);

	// Never let this get cached anywhere — proxy, browser, or object
	// cache — or you're right back to serving stale nonces.
	$response->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
	$response->header( 'Pragma', 'no-cache' );

	return $response;
}
