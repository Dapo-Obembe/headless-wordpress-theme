<?php
/**
 * Programmatically generates and outputs secure, semantic breadcrumbs without plugin overhead.
 * Fits perfectly into high-performance, custom-built themes.
 *
 * @package VeloceWP
 * @return void Outputs HTML directly.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom breadcrumbs with full Blog, Shop (WooCommerce), and CPT Archive support.
 */
function veloce_render_breadcrumbs() {
	// Hide breadcrumbs on the home page.
	if ( is_front_page() ) {
		return;
	}

	$crumbs    = array();
	$separator = '<span class="separator mx-2 text-slate-600 select-none" aria-hidden="true">/</span>';

	// Core Root / Home Node.
	$crumbs[] = array(
		'label' => __( 'Home', 'velocewp' ),
		'url'   => home_url( '/' ),
	);

	// WooCommerce / Shop Page Layer.
	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		$shop_page_id = wc_get_page_id( 'shop' );
		if ( $shop_page_id > 0 && ! is_shop() ) {
			$crumbs[] = array(
				'label' => get_the_title( $shop_page_id ),
				'url'   => get_permalink( $shop_page_id ),
			);
		}
	}

	// Blog Archive Layer (Inject Blog Page for Posts, Categories, Tags, and Date Archives).
	$page_for_posts = get_option( 'page_for_posts' );
	if ( $page_for_posts && ( is_singular( 'post' ) || is_category() || is_tag() || is_date() || is_author() ) ) {
		$crumbs[] = array(
			'label' => get_the_title( $page_for_posts ),
			'url'   => get_permalink( $page_for_posts ),
		);
	}

	// Archive & Post Handling Layers.
	if ( is_home() ) {
		// Blog Posts Page.
		$crumbs[] = array(
			'label' => $page_for_posts ? get_the_title( $page_for_posts ) : __( 'Blog', 'velocewp' ),
			'url'   => '',
		);
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		// WooCommerce Shop Archive.
		$shop_page_id = wc_get_page_id( 'shop' );
		$crumbs[]     = array(
			'label' => $shop_page_id ? get_the_title( $shop_page_id ) : __( 'Shop', 'velocewp' ),
			'url'   => '',
		);
	} elseif ( is_post_type_archive() ) {
		// CPT Archives.
		$post_type_object = get_queried_object();
		$crumbs[]         = array(
			'label' => $post_type_object->labels->name,
			'url'   => '',
		);
	} elseif ( is_tax() || is_category() || is_tag() ) {
		// Taxonomy Archives (Categories, Tags, CPT Taxonomies).
		$queried_object = get_queried_object();

		// If dynamic custom taxonomy (non-WooCommerce), link back to parent CPT archive.
		if ( is_tax() && ! ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) ) {
			$taxonomy         = get_taxonomy( $queried_object->taxonomy );
			$associated_types = $taxonomy->object_type;
			if ( ! empty( $associated_types ) ) {
				$cpt_object = get_post_type_object( $associated_types[0] );
				if ( $cpt_object && $cpt_object->has_archive ) {
					$crumbs[] = array(
						'label' => $cpt_object->labels->name,
						'url'   => get_post_type_archive_link( $associated_types[0] ),
					);
				}
			}
		}

		// Include term parents if taxonomy is hierarchical.
		if ( is_taxonomy_hierarchical( $queried_object->taxonomy ) && $queried_object->parent ) {
			$ancestors = array_reverse( get_ancestors( $queried_object->term_id, $queried_object->taxonomy, 'taxonomy' ) );
			foreach ( $ancestors as $ancestor_id ) {
				$ancestor_term = get_term( $ancestor_id, $queried_object->taxonomy );
				if ( $ancestor_term && ! is_wp_error( $ancestor_term ) ) {
					$crumbs[] = array(
						'label' => $ancestor_term->name,
						'url'   => get_term_link( $ancestor_term ),
					);
				}
			}
		}

		$crumbs[] = array(
			'label' => single_term_title( '', false ),
			'url'   => '',
		);
	} elseif ( is_singular() || is_page() ) {
		global $post;

		// Blog Posts: Add Primary Category.
		if ( is_singular( 'post' ) ) {
			$categories = get_the_category( $post->ID );
			if ( ! empty( $categories ) ) {
				$category = $categories[0];
				if ( $category->parent ) {
					$ancestors = array_reverse( get_ancestors( $category->term_id, 'category', 'taxonomy' ) );
					foreach ( $ancestors as $ancestor_id ) {
						$ancestor_term = get_term( $ancestor_id, 'category' );
						if ( $ancestor_term && ! is_wp_error( $ancestor_term ) ) {
							$crumbs[] = array(
								'label' => $ancestor_term->name,
								'url'   => get_term_link( $ancestor_term ),
							);
						}
					}
				}
				$crumbs[] = array(
					'label' => $category->name,
					'url'   => get_category_link( $category->term_id ),
				);
			}
		}
		// Custom Post Types: Add CPT Archive Link.
		elseif ( is_singular() && ! is_page() && ! ( function_exists( 'is_product' ) && is_product() ) ) {
			$post_type_object = get_post_type_object( $post->post_type );
			if ( $post_type_object && $post_type_object->has_archive ) {
				$crumbs[] = array(
					'label' => $post_type_object->labels->name,
					'url'   => get_post_type_archive_link( $post->post_type ),
				);
			}
		}

		// Parent Pages/Posts.
		if ( $post->post_parent ) {
			$ancestors = array_reverse( get_post_ancestors( $post->ID ) );
			foreach ( $ancestors as $ancestor_id ) {
				$crumbs[] = array(
					'label' => get_the_title( $ancestor_id ),
					'url'   => get_permalink( $ancestor_id ),
				);
			}
		}

		// Active Item.
		$crumbs[] = array(
			'label' => get_the_title(),
			'url'   => '',
		);
	} elseif ( is_search() ) {
		$crumbs[] = array(
			'label' => sprintf( __( 'Search: "%s"', 'velocewp' ), get_search_query() ),
			'url'   => '',
		);
	} elseif ( is_404() ) {
		$crumbs[] = array(
			'label' => __( '404 Not Found', 'velocewp' ),
			'url'   => '',
		);
	}

	// Output Breadcrumb HTML.
	if ( ! empty( $crumbs ) ) {
		$total_items = count( $crumbs );
		$counter     = 0;

		foreach ( $crumbs as $crumb ) {
			++$counter;
			$is_last = ( $counter === $total_items );

			if ( $is_last || empty( $crumb['url'] ) ) {
				echo '<span class="current-item text-inherit font-semibold" aria-current="page">' . esc_html( $crumb['label'] ) . '</span>';
			} else {
				echo '<a href="' . esc_url( $crumb['url'] ) . '" class="hover:text-primary transition-colors duration-200">' . esc_html( $crumb['label'] ) . '</a>';
			}

			if ( ! $is_last ) {
				echo wp_kses(
					$separator,
					array(
						'span' => array(
							'class'       => array(),
							'aria-hidden' => array(),
						),
					)
				);
			}
		}
	}
}
