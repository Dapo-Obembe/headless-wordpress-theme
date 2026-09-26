<?php
/**
 * Validate Turnstile Keys for comment form.
 *
 * @package VeloceWP
 *
 * TODO: Declare the Turnstile keys in the wp-config as define( 'TURNSTILE_SECRET_KEY', 'secret-key-here')
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'preprocess_comment',
	function ( $commentdata ) {
		// Turnstile can't validate on non-production hostnames..
		if ( 'production' !== wp_get_environment_type() ) {
			return $commentdata;
		}

		if ( is_admin() || current_user_can( 'manage_options' ) ) {
			return $commentdata;
		}

		if ( ! defined( 'TURNSTILE_SECRET_KEY' ) || empty( TURNSTILE_SECRET_KEY ) ) {
			return $commentdata;
		}

		$secret   = TURNSTILE_SECRET_KEY;
		$token    = sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ?? '' ) );
		$referrer = isset( $_SERVER['HTTP_REFERER'] ) ? esc_url( $_SERVER['HTTP_REFERER'] ) : home_url();

		if ( empty( $token ) ) {
			wp_die( 'Turnstile verification missing. <a href="' . $referrer . '">Go back</a>.', 'Verification Error' );
		}

		$response = wp_remote_post(
			'https://challenges.cloudflare.com/turnstile/v0/siteverify',
			array(
				'body' => array(
					'secret'   => $secret,
					'response' => $token,
					'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			error_log( 'Turnstile verification request failed: ' . $response->get_error_message() );
			wp_die( 'Turnstile verification failed. <a href="' . $referrer . '">Go back</a>.', 'Verification Error' );
		}

		$result = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( empty( $result['success'] ) ) {
			wp_die( 'Turnstile verification failed. <a href="' . $referrer . '">Go back</a>.', 'Verification Error' );
		}

		return $commentdata;
	}
);
