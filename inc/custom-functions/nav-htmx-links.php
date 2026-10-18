<?php
/**
 * Add htmx get to nav links
 */



add_filter( 'nav_menu_link_attributes', 'velocewp_htmx_menu_attributes', 10, 3 );
function velocewp_htmx_menu_attributes( $atts, $item, $args ) {
	// Only apply to the primary header menu
	if ( $args->theme_location === 'primary' ) {
		// Only intercept internal links
		if ( strpos( $item->url, home_url() ) !== false ) {
			$atts['hx-get']      = esc_url( $item->url );
			$atts['hx-target']   = '#main';
			$atts['hx-swap']     = 'outerHTML';
			$atts['hx-push-url'] = 'true';
			// Trigger Alpine loading bar
			$atts['@click'] = 'window.dispatchEvent(new CustomEvent("show-loader"))';
		}
	}
	return $atts;
}
