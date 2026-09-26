<?php
/**
 * CUSTOM SEO META TAGS
 *
 * TO DO: If you won't use SEO plugin, create the necessary ACF/SCF fields
 * to match these.
 *
 * @package VeloceWP
 * @author Dapo Obembe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add custom SEO features.
 *
 * Use this if you don't like too many plugins like me.
 *
 * TODO: 1. Add a default OG image and named as default-og.webp inside the images/
 *      2. Add favicon.ico inside the images/
 */
function custom_dynamic_seo_meta_tags() {
	// Don't run if a dedicated SEO plugin is active.
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}

	// Default Fallbacks.
	$site_name    = get_bloginfo( 'name' );
	$default_desc = get_bloginfo( 'description' );
	$default_img  = get_stylesheet_directory_uri() . '/assets/images/default-og.webp';
	$current_url  = home_url( add_query_arg( null, null ) );

	$title       = $site_name;
	$description = $default_desc;
	$image_url   = $default_img;
	$type        = 'website';
	$robots      = 'index, follow';

	// Singular Pages (Posts, Pages).
	if ( is_singular() && ! is_front_page() ) {
		global $post;
		$title = get_the_title() . ' | ' . $site_name;
		$type  = 'article';

		// Post meta description.
		$custom_desc = get_field( 'post_meta_description', $post->ID );

		// Pull the SEO description directly from the TinyMCE content editor.
		$raw_content = $post->post_content;

		if ( ! empty( $custom_desc ) ) {
			$description = wp_strip_all_tags( $custom_desc );
		}
		// Fallback to post content or excerpt.
		elseif ( ! empty( $raw_content ) ) {
			$description = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $raw_content ) ), 30, '...' );
		} elseif ( has_excerpt() ) {
			$description = wp_strip_all_tags( get_the_excerpt() );
		} else {
			$description = $default_desc;
		}

		// Featured Image for OG/Twitter.
		if ( has_post_thumbnail() ) {
			$image_url = get_the_post_thumbnail_url( $post->ID, 'large' );
		}

		$current_url = get_permalink();
	}
	// 2. Taxonomies & Archives (The ones we want to hide from Google).
	elseif ( is_category() || is_tag() || is_tax() || is_author() || is_date() ) {
		$queried_object = get_queried_object();
		$title          = $queried_object->name . ' | ' . $site_name;
		$description    = $queried_object->description ? wp_strip_all_tags( $queried_object->description ) : $default_desc;

		// NOINDEX taxonomies to prevent crawl budget waste.
		$robots = 'noindex, follow';
	}
	// 3. Front Page.
	elseif ( is_front_page() ) {
		$page_id   = get_option( 'page_on_front' );
		$page_post = get_post( $page_id );

		$title = $site_name . ' | ' . $default_desc;

		// Pull content from TinyMCE.
		if ( ! empty( $page_post->post_content ) ) {
			$description = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $page_post->post_content ) ), 30, '...' );
		} else {
			$description = $default_desc;
		}

		$image_url = function_exists( 'get_field' ) ? get_field( 'awc_og_image', 'option' ) : '';
		$image_url = $image_url ?: $default_img;
	}

	// 4. Blog Archive (The Posts Page)
	elseif ( is_home() && ! is_front_page() ) {
		$blog_page_id = get_option( 'page_for_posts' );
		$title        = get_the_title( $blog_page_id ) . ' | ' . $site_name;

		// 1. Try ACF first
		$custom_desc = function_exists( 'get_field' ) ? get_field( 'blog_archive_description', 'option' ) : '';

		if ( ! empty( $custom_desc ) ) {
			$description = wp_strip_all_tags( $custom_desc );
		} else {
			// 2. Fallback to the TinyMCE editor of the assigned Blog Page
			$blog_post = get_post( $blog_page_id );
			if ( ! empty( $blog_post->post_content ) ) {
				$description = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $blog_post->post_content ) ), 30, '...' );
			} else {
				$description = $default_desc;
			}
		}

		$current_url = get_permalink( $blog_page_id );
	}

	// 5. Custom Post Type Archives
	elseif ( is_post_type_archive() ) {
		$cpt   = get_queried_object();
		$title = $cpt->labels->name . ' | ' . $site_name;

		// Try an ACF Options field first (e.g., naming convention: {post_type}_archive_meta_description)
		$cpt_acf_desc = function_exists( 'get_field' ) ? get_field( $cpt->name . '_archive_meta_description', 'option' ) : '';

		if ( ! empty( $cpt_acf_desc ) ) {
			$description = wp_strip_all_tags( $cpt_acf_desc );
		}
		// Fallback to the native CPT description defined in register_post_type()
		elseif ( ! empty( $cpt->description ) ) {
			$description = wp_strip_all_tags( $cpt->description );
		} else {
			$description = $default_desc;
		}

		$current_url = get_post_type_archive_link( $cpt->name );
	}

	// Fetch Favicon (ACF with fallbacks).
	$favicon_url = function_exists( 'get_field' ) ? get_field( 'veloce_favicon', 'option' ) : '';
	if ( empty( $favicon_url ) ) {
		// Fallback to WP native site icon, then a local default
		$favicon_url = function_exists( 'get_site_icon_url' ) && get_site_icon_url() ? get_site_icon_url() : get_stylesheet_directory_uri() . '/assets/images/favicon.ico';
	}

	// Escape everything before output
	$title       = esc_attr( $title );
	$description = esc_attr( $description );
	$image_url   = esc_url( $image_url );
	$current_url = esc_url( $current_url );
	$favicon_url = esc_url( $favicon_url );

	// Standard Meta
	echo '<meta name="description" content="' . $description . '">' . "\n";
	echo '<meta name="robots" content="' . esc_attr( $robots ) . '">' . "\n";
	echo '<meta name="robots" content="max-image-preview:large">' . "\n";

	// Favicon
	if ( ! empty( $favicon_url ) ) {
		echo '<link rel="icon" href="' . $favicon_url . '" sizes="32x32">' . "\n";
		echo '<link rel="icon" href="' . $favicon_url . '" sizes="192x192">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . $favicon_url . '">' . "\n";
	}

	// Open Graph
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
	echo '<meta property="og:title" content="' . $title . '">' . "\n";
	echo '<meta property="og:description" content="' . $description . '">' . "\n";
	echo '<meta property="og:url" content="' . $current_url . '">' . "\n";
	echo '<meta property="og:type" content="' . $type . '">' . "\n";
	echo '<meta property="og:image" content="' . $image_url . '">' . "\n";

	// Twitter Card
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . $title . '">' . "\n";
	echo '<meta name="twitter:description" content="' . $description . '">' . "\n";
	echo '<meta name="twitter:image" content="' . $image_url . '">' . "\n";
}
add_action( 'wp_head', 'custom_dynamic_seo_meta_tags', 1 );
