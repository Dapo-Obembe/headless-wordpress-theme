<?php
/**
 * Defer jQuery/Scripts
 *
 * @package VeloceWP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Defer the loading of jQuery on the front.
 *
 * NOTE: IF Woocommerce is used, you need it.
 */
function force_defer_jquery_and_woo( $tag, $handle ) {
	if ( is_admin() ) {
		return $tag;
	}

	$scripts_to_defer = array(
		'jquery',
		'jquery-core',
		'jquery-migrate',
		'woocommerce',
		'wc-add-to-cart',
		'wc-cart-fragments',
	);

	if ( in_array( $handle, $scripts_to_defer, true ) ) {
		// Only add defer if it's not already there.
		if ( strpos( $tag, ' defer' ) === false ) {
			$tag = str_replace( '<script ', '<script defer ', $tag );
		}
	}

	return $tag;
}
add_filter( 'script_loader_tag', 'force_defer_jquery_and_woo', 9999, 2 );
