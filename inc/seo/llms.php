<?php
/**
 * LLMS Integration
 *
 * @package VeloceWp
 * @author Dapo Obembe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function custom_seo_serve_llms_full_txt() {
	// Intercept requests specifically for /llms.txt.
	if ( isset( $_SERVER['REQUEST_URI'] ) && trim( $_SERVER['REQUEST_URI'], '/' ) === 'llms.txt' ) {

		// Force plain text rendering.
		header( 'Content-Type: text/plain; charset=utf-8' );
		status_header( 200 );

		// 1. Check if we have a cached version (Transient).
		$output = get_transient( 'custom_seo_llms_full_cache' );

		// 2. If no cache exists, generate the data.
		if ( false === $output ) {
			$output  = '# Full Site Documentation: ' . esc_html( get_bloginfo( 'name' ) ) . "\n";
			$output .= '> ' . esc_html( get_bloginfo( 'description' ) ) . "\n\n";

			// Fetch all public post types (Posts, Pages, Custom Post Types).
			$post_types = get_post_types( array( 'public' => true ), 'names' );
			unset( $post_types['attachment'] ); // Skip media files

			// Set up the heavy query.
			$args = array(
				'post_type'      => array_values( $post_types ),
				'post_status'    => 'publish',
				'posts_per_page' => 200, // Adjust this limit based on your server capacity.
				'orderby'        => 'post_type', // Groups pages together, then posts, etc.
				'no_found_rows'  => true, // Speeds up the query.
			);

			$query = new WP_Query( $args );

			if ( $query->have_posts() ) {
				while ( $query->have_posts() ) {
					$query->the_post();

					$output .= '## ' . get_the_title() . "\n";
					$output .= '- **URL:** [' . get_permalink() . '](' . get_permalink() . ")\n";
					$output .= '- **Type:** ' . get_post_type() . "\n\n";

					// Get content, process blocks/shortcodes, and strip HTML for LLM readability.
					$content = get_the_content();
					$content = apply_filters( 'the_content', $content );
					$content = wp_strip_all_tags( $content );

					// Add the cleaned content to the output.
					$output .= trim( $content ) . "\n\n";
					$output .= "---\n\n"; // Visual separator for the LLM.
				}
				wp_reset_postdata();
			} else {
				$output .= "No content available.\n";
			}

			// 3. Save to cache for 24 hours (86400 seconds)
			set_transient( 'custom_seo_llms_full_cache', $output, 24 * HOUR_IN_SECONDS );
		}

		// Output the final markdown string.
		echo $output;
		exit;
	}
}
add_action( 'template_redirect', 'custom_seo_serve_llms_full_txt' );


/**
 * Cache Buster for LLMS
 */
function custom_seo_clear_llms_cache_on_save( $post_id ) {
	// Don't clear cache for autosaves or simple revisions to save server resources.
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	// Check if the post type is public before clearing.
	$post_type    = get_post_type( $post_id );
	$public_types = get_post_types( array( 'public' => true ), 'names' );

	if ( in_array( $post_type, $public_types ) ) {
		// Delete the transient so it regenerates on the next bot visit.
		delete_transient( 'custom_seo_llms_full_cache' );
	}
}
add_action( 'save_post', 'custom_seo_clear_llms_cache_on_save' );
add_action( 'post_updated', 'custom_seo_clear_llms_cache_on_save' );
add_action( 'transition_post_status', 'custom_seo_clear_llms_cache_on_save', 10, 3 );
