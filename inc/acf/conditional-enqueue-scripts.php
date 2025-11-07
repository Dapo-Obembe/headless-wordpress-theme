<?php
/**
 * Conditionally enqueue ACF Block scripts.
 *
 * This is to avoid loading block scripts when the block is not used.
 *
 * @package TailPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * Only enqueue block assets when the block is actually used
 */
function tailpress_conditional_block_enqueue() {
	if ( is_admin() ) {
		return;
	}

	global $post;

	if ( ! is_a( $post, 'WP_Post' ) ) {
		return;
	}

	$content = $post->post_content;

	// Only enqueue Swiper if works block is present.
	if ( has_block( 'acf/name-of-block', $post ) ) {
		wp_enqueue_style( 'swiper-style' );
		wp_enqueue_script( 'swiper-script' );
		wp_enqueue_script( 'example-script' );
	}
}
add_action( 'wp_enqueue_scripts', 'tailpress_conditional_block_enqueue', 999 );
