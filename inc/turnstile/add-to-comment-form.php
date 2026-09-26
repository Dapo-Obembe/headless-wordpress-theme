<?php
/**
 * Add turnstile widget to comment form.
 * If the website has blog and allow comments.
 *
 * @package VeloceWP
 *
 * TODO: Declare the Turnstile keys in the wp-config as define( 'TURNSTILE_SITE_KEY', 'site-key-here')
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'comment_form_after_fields',
	function () {
		if ( 'production' !== wp_get_environment_type() ) {
			return;
		}

		if ( ! defined( 'TURNSTILE_SITE_KEY' ) || empty( TURNSTILE_SITE_KEY ) ) {
			return;
		}

		echo '<div class="cf-turnstile my-4" data-sitekey="' . esc_attr( TURNSTILE_SITE_KEY ) . '"></div>';
	}
);
