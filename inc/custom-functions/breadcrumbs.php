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
 * This function renders custom breadcrumbs.
 *
 * USAGE: <?php if ( function_exists( 'veloce_render_breadcrumbs' ) ) : ?>
 *          <nav class="breadcrumbs mt-6 inline-flex items-center text-xs tracking-wide font-medium" aria-label="<?php esc_attr_e( 'Breadcrumb', 'velocewp' ); ?>">
 *              <?php veloce_render_breadcrumbs(); ?>
 *          </nav>
 *      <?php endif; ?>
 *
 * Apply your tailwind classes as you see fit.
 */
function veloce_render_breadcrumbs() {
	// Keep it secure and non-destructive on structural pages.
	if ( is_front_page() || is_home() && is_front_page() ) {
		return;
	}

	$crumbs    = array();
	$separator = '<span class="separator mx-2 text-slate-600 select-none" aria-hidden="true">/</span>';

	// 1. Core Root / Anchor Node.
	$crumbs[] = array(
		'label' => __( 'Home', 'velocewp' ),
		'url'   => home_url( '/' ),
	);

	// 2. Custom Post Type Archives / Blog Archive Layer.
	if ( is_home() ) {
		$crumbs[] = array(
			'label' => get_the_title( get_option( 'page_for_posts' ) ),
			'url'   => '',
		);
	} elseif ( is_post_type_archive() ) {
		$post_type_object = get_queried_object();
		$crumbs[]         = array(
			'label' => $post_type_object->labels->name,
			'url'   => '',
		);
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$queried_object = get_queried_object();
		// If it's a dynamic post type taxonomy (like a project category), fetch its archive link first.
		if ( is_tax() ) {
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
		$crumbs[] = array(
			'label' => $queried_object->name,
			'url'   => '',
		);
	} // 3. Hierarchical Single Post/Page Tree Layer.
	elseif ( is_page() || is_singular() ) {
		global $post;

		// Handle custom post types matching your theme scope (e.g., 'project').
		if ( is_singular() && ! is_page() ) {
			$post_type_object = get_post_type_object( $post->post_type );
			if ( $post_type_object && $post_type_object->has_archive ) {
				$crumbs[] = array(
					'label' => $post_type_object->labels->name,
					'url'   => get_post_type_archive_link( $post->post_type ),
				);
			}
		}

		// Handle structural Ancestors/Parents (Failsafe dynamic while loop tracker).
		if ( $post->post_parent ) {
			$ancestors = array_reverse( get_post_ancestors( $post->ID ) );
			foreach ( $ancestors as $ancestor_id ) {
				$crumbs[] = array(
					'label' => get_the_title( $ancestor_id ),
					'url'   => get_permalink( $ancestor_id ),
				);
			}
		}

		// Active page node descriptor.
		$crumbs[] = array(
			'label' => get_the_title(),
			'url'   => '',
		);
	}

	// Process array into dynamic, scannable markup.
	if ( ! empty( $crumbs ) ) {
		$total_items = count( $crumbs );
		$counter     = 0;

		foreach ( $crumbs as $crumb ) {
			++$counter;
			$is_last = ( $counter === $total_items );

			if ( $is_last || empty( $crumb['url'] ) ) {
				// Active node link cannot be interactive for accessibility and SEO clarity.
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
