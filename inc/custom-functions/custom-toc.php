<?php
/**
 * Custom ToC
 *
 * @package VeloceWP
 * @since 1.0.0
 *
 * NOTE: It appears before the first h2 tag inside your post content.
 *
 * If you want to use it in a sidebar, check the get_post_toc_html() below.
 *
 * Check the css/components/custom-toc.css for the style and modify to your project.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function custom_native_toc( $content ) {

	if ( ! is_singular( 'post' ) ) {
		return $content;
	}

		// Flat list of headings in document order, with level info
		$headings = array();

		$content = preg_replace_callback(
			'/<h([2-3])(.*?)>(.*?)<\/h\1>/i',
			function ( $matches ) use ( &$headings ) {
				$level      = (int) $matches[1];
				$attributes = $matches[2];
				$inner_html = $matches[3];
				$clean_text = wp_strip_all_tags( $inner_html );

				if ( preg_match( '/id=[\'"]([^\'"]+)[\'"]/i', $attributes, $id_match ) ) {
					$id = $id_match[1];
				} else {
					$id          = sanitize_title( $clean_text );
					$attributes .= ' id="' . esc_attr( $id ) . '"';
				}

				$headings[] = array(
					'level' => $level,
					'id'    => $id,
					'text'  => $clean_text,
				);

				return sprintf( '<h%d%s>%s</h%d>', $level, $attributes, $inner_html, $level );
			},
			$content
		);

	if ( empty( $headings ) ) {
		return $content;
	}

		// Build nested <ul> structure based on heading level
		$toc_html  = '<details class="native-toc rounded my-6 w-full max-h-[540px] overflow-hidden overflow-y-auto sticky top-20 z-1 bg-secondary">';
		$toc_html .= '<summary class="toc-summary py-2 px-4 text-secondary! bg-primary ">Table of Contents</summary>';
		$toc_html .= custom_toc_build_tree( $headings );
		$toc_html .= '</details>';

		// Insert before the first heading found (whatever level it is)
	if ( preg_match( '/<h[2-3][^>]*>/i', $content, $m, PREG_OFFSET_CAPTURE ) ) {
		$pos     = $m[0][1];
		$content = substr_replace( $content, $toc_html, $pos, 0 );
	}

	return $content;
}
add_filter( 'the_content', 'custom_native_toc', 99 );

/**
 * Turns a flat heading list into nested <ul> markup based on level.
 */
function custom_toc_build_tree( $headings ) {
	$html    = '<ol class="toc-list toc-list--l2 pb-4">';
	$stack   = array( 2 ); // tracks currently open levels
	$open_ul = array();    // track which levels have an open nested <ul>

	foreach ( $headings as $i => $h ) {
		$level      = $h['level'];
		$prev_level = $stack[ count( $stack ) - 1 ];

		if ( $level > $prev_level ) {
			// Open nested <ul> for each level step down,
			for ( $l = $prev_level + 1; $l <= $level; $l++ ) {
				$html   .= '<ul class="toc-list toc-list--l' . $l . '">';
				$stack[] = $l;
			}
		} elseif ( $level < $prev_level ) {
			// Close nested <ul>/<li> for each level step up,
			while ( count( $stack ) > 1 && end( $stack ) > $level ) {
				array_pop( $stack );
				$html .= '</ul></li>';
			}
		} else {
			// Same level as previous — close previous <li>,
			if ( $i > 0 ) {
				$html .= '</li>';
			}
		}

		$html .= sprintf(
			'<li><a href="#%s" class="toc-link toc-link--l%d">%s</a>',
			esc_attr( $h['id'] ),
			$level,
			esc_html( $h['text'] )
		);
	}

	// Close remaining open tags,
	$html .= '</li>';
	while ( count( $stack ) > 1 ) {
		array_pop( $stack );
		$html .= '</ul></li>';
	}
	$html .= '</ol>';

	return $html;
}


/**
 * Get just the ToC HTML for a post, without re-running side-effecting filters twice.
 *
 * USAGE: <?php echo get_post_toc_html(); ?> anywhere you want to have it.
 */
function get_post_toc_html( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	if ( ! $post_id ) {
		return '';
	}

	$post = get_post( $post_id );
	if ( ! $post ) {
		return '';
	}

	// Temporarily unhook our own filter so apply_filters() below doesn't
	// double-process (it would otherwise try to insert a second inline ToC).
	$rendered = apply_filters( 'the_content', $post->post_content );
	add_filter( 'the_content', 'custom_native_toc', 99 );

	// Scan the fully-rendered content for headings (IDs already injected
	// by the main filter when it ran on the primary content area).
	$headings = array();
	preg_match_all( '/<h([2-4])[^>]*id=[\'"]([^\'"]+)[\'"][^>]*>(.*?)<\/h\1>/is', $rendered, $matches, PREG_SET_ORDER );

	foreach ( $matches as $m ) {
		$headings[] = array(
			'level' => (int) $m[1],
			'id'    => $m[2],
			'text'  => wp_strip_all_tags( $m[3] ),
		);
	}

	if ( empty( $headings ) ) {
		return '';
	}

	$toc_html  = '<details class="native-toc">';
	$toc_html .= '<summary class="toc-summary">Table of Contents</summary>';
	$toc_html .= custom_toc_build_tree( $headings );
	$toc_html .= '</details>';

	return $toc_html;
}
