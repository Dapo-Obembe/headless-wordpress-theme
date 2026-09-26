<?php
/**
 * Dequeue Contact Form 7 and reCAPTCHA scripts/styles
 * on pages where the shortcode is not present.
 *
 * NOTE: I prefer to use custom css see assets/css/components/contact.css
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return bool Whether the currently-queried page is one that needs CF7.
 */
function velocewp_page_uses_cf7(): bool {
	return is_page( 'contact' );
}

/**
 * Dequeue CF7 + reCAPTCHA assets on every page EXCEPT the ones that need them.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( velocewp_page_uses_cf7() ) {
			return; // This page needs CF7 — leave everything alone.
		}

		add_filter( 'wpcf7_load_css', '__return_false' );
		add_filter( 'wpcf7_load_js', '__return_false' );

		wp_dequeue_script( 'contact-form-7' );
		wp_dequeue_style( 'contact-form-7' );
		wp_dequeue_script( 'google-recaptcha' );
		wp_dequeue_script( 'wpcf7-recaptcha' );
		wp_dequeue_style( 'wpcf7-recaptcha' );
	},
	100
);
