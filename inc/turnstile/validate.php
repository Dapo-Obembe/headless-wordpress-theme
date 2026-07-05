<?php
/**
 * Validate Turnstile Keys
 *
 * @package VeloceWP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'preprocess_comment',
	function ( $commentdata ) {
		if ( is_admin() || current_user_can( 'manage_options' ) ) {
			return $commentdata;
		}

		$secret   = get_turnstile_secret_key();
		$token    = sanitize_text_field( $_POST['cf-turnstile-response'] ?? '' );
		$referrer = isset( $_SERVER['HTTP_REFERER'] ) ? esc_url( $_SERVER['HTTP_REFERER'] ) : home_url();

		if ( empty( $secret ) || empty( $token ) ) {
			wp_die( 'Turnstile verification missing. <a href="' . $referrer . '">Go back</a>.', 'Verification Error' );
		}

		$response = wp_remote_post(
			'https://challenges.cloudflare.com/turnstile/v0/siteverify',
			array(
				'body' => array(
					'secret'   => $secret,
					'response' => $token,
					'remoteip' => $_SERVER['REMOTE_ADDR'],
				),
			)
		);

		$result = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( empty( $result['success'] ) ) {
			wp_die( 'Turnstile verification failed. <a href="' . $referrer . '">Go back</a>.', 'Verification Error' );
		}

		return $commentdata;
	}
);
