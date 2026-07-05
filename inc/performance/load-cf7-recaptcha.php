<?php
/**
 * Dequeue Contact Form 7 and reCAPTCHA scripts/styles
 * on pages where the shortcode is not present.
 */

/**
 * Removes CF7 codes from pages it is not used on.
 *
 * @package VeloceWP
 *
 * @since 1.0.0
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		global $post;

		// If we aren't on a page/post, or if the content doesn't have a form, stop the scripts
		if ( is_singular() && has_shortcode( $post->post_content, 'contact-form-7' ) ) {
			// Form found! Keep the scripts.
			return;
		}

		// No form found? Dequeue everything related to CF7 reCAPTCHA.
		wp_dequeue_script( 'google-recaptcha' );
		wp_dequeue_script( 'wpcf7-recaptcha' );
		wp_dequeue_style( 'wpcf7-recaptcha' );
		wp_dequeue_style( 'contact-form-7-css' );
	},
	100
);
