<?php
/**
 * Add turnstile widget to comment form.
 * usually for a website with blog and accept comments.
 *
 * @package VeloceWP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'comment_form_after_fields',
	function () {
		$site_key = get_turnstile_site_key();
		if ( empty( $site_key ) ) {
			return;
		}
		echo '<div class="cf-turnstile" data-sitekey="' . esc_attr( $site_key ) . '"></div>';
	}
);
