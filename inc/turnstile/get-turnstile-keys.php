<?php
/**
 * Get the CLoudflare Turnstile keys from the settings in the dashboard
 * handled by SCF fields
 *
 * @package VeloceWP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * This function gets the turnstile site key.
 */
function get_turnstile_site_key() {
	return get_field( 'turnstile_site_key', 'option' ) ?: '';
}
/**
 * This function gets the turnstile secret key.
 */
function get_turnstile_secret_key() {
	return get_field( 'turnstile_secret_key', 'option' ) ?: '';
}
