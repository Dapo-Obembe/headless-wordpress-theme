<?php
/**
 * Elementor Assets manager
 *
 * Dequeue elementor assets on pages it is not used on.
 *
 * @package VeloceWP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function velocewp_dequeue_elementor_assets_aggressively() {
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}

	if ( is_admin() ||
		\Elementor\Plugin::$instance->preview->is_preview_mode() ||
		\Elementor\Plugin::$instance->editor->is_edit_mode()
	) {
		return;
	}

	$post_id = get_queried_object_id();

	// If it's an Elementor page, let it load normally.
	if ( $post_id && \Elementor\Plugin::$instance->db->is_built_with_elementor( $post_id ) ) {
		return;
	}

	// Otherwise, nuke everything Elementor-related.
	$styles_to_purge = array(
		'elementor-icons',
		'elementor-animations',
		'elementor-frontend',
		'elementor-pro',
		'elementor-global',
		'elementor-post-' . $post_id,
		'e-animations',
		'font-awesome-5-all',
		'font-awesome-4-shim',
		'elementor-lazyload',
	);

	$scripts_to_purge = array(
		'elementor-frontend',
		'elementor-pro-frontend',
		'elementor-waypoints',
		'elementor-dialog',
		'swiper',
		'share-link',
		'jquery-numerator',
		'flatpickr',
	);

	foreach ( $styles_to_purge as $style ) {
		wp_dequeue_style( $style );
		wp_deregister_style( $style );
	}

	foreach ( $scripts_to_purge as $script ) {
		wp_dequeue_script( $script );
		wp_deregister_script( $script );
	}
}
add_action( 'wp_enqueue_scripts', 'velocewp_dequeue_elementor_assets_aggressively', 9999 );
