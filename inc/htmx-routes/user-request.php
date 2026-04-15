<?php
/**
 * REST API endpoint to load user data and return an HTML fragment.
 *
 * This file defines a custom REST API endpoint at /wp-json/veloce/v1/load-user that accepts a GET request with a user ID parameter. It retrieves the user data based on the provided ID and uses the `veloce_fragment` helper function to render an HTML fragment (user-card) with the user information. The rendered HTML is then returned in the REST response.
 * This allows for dynamic loading of user information on the frontend using HTMX or any AJAX method, without needing to reload the entire page. The endpoint is publicly accessible, but you can modify the permission callback to restrict access as needed.
 *
 * @package VeloceWP
 * @author Dapo Obembe <https://www.dapoobembe.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'veloce/v1',
			'/load-user',
			array(
				'methods'             => 'GET',
				'callback'            => 'veloce_handle_user_request',
				'permission_callback' => '__return_true',
			)
		);
	}
);

/**
 * Handles the REST API request to load user data and return an HTML fragment.
 *
 * @param WP_REST_Request $request The REST request object containing parameters.
 * @return WP_REST_Response The REST response containing the rendered HTML fragment or an error message
 */
// function veloce_handle_user_request( $request ) {
// $user_id = $request->get_param( 'id' );
// $user    = get_userdata( $user_id );

// if ( ! $user ) {
// return new WP_Error( 'no_user', 'User not found', array( 'status' => 404 ) );
// }

// Capture the HTML using your helper (false means don't echo).
// $html = veloce_fragment( 'user-card', array( 'user' => $user ), false );

// Create the response object with the HTML Content-Type header.
// $response = new WP_REST_Response( $html, 200 );
// $response->header( 'Content-Type', 'text/html' );

// Return the clean object.
// return $response;
// }

function veloce_handle_user_request( $request ) {
	$user_id = $request->get_param( 'id' );
	$user    = get_userdata( $user_id );

	if ( ! $user ) {
		wp_send_json_error( 'User not found', 404 );
	}

	// 1. Set the header to HTML so the browser (and HTMX) knows what to do
	header( 'Content-Type: text/html' );

	// 2. Use the helper to ECHO the content directly
	// Note: We leave the 3rd param as TRUE (default) so it echoes immediately
	veloce_fragment( 'user-card', array( 'user' => $user ) );

	// 3. Stop WordPress from doing anything else (like adding JSON quotes)
	exit;
}
