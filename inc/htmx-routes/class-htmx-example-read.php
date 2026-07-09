<?php
/**
 * TEMPLATE — copy this file when building a new read-only HTMX fragment.
 *
 * Do not ship this file as-is. Rename the class, the $endpoint, and
 * replace render() with real logic. This is here so every dev on the
 * team wires new GET fragments the same way: validated args, correct
 * permission scoping, and caching that won't leak between users.
 *
 * Example use case: a paginated grid, a filtered list, a single-item
 * detail card — anything HTMX swaps into the page on GET.
 *
 * HOW TO USE
 * 1. Copy this file to class-htmx-{feature-name}.php
 * 2. Rename Veloce_HTMX_Example_Read to something specific
 * 3. Set $endpoint to your route, e.g. '/directory-grid'
 * 4. Decide permissions_check() — public? logged-in only? a capability?
 * 5. Define args() for every param you accept — never trust raw input
 * 6. Write render() using veloce_fragment() or get_template_part()
 * 7. Set $vary_by_user = true if the markup differs per viewer
 *    (edit buttons, "you already voted" states, etc) — otherwise a
 *    cached response for User A can be served to User B.
 *
 * @package VeloceWP
 * @author  Dapo Obembe <https://www.dapoobembe.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Veloce_HTMX_Controller' ) ) {
	require_once __DIR__ . '/class-veloce-htmx-controller.php';
}


class Veloce_HTMX_Example_Read extends Veloce_HTMX_Controller {

	protected $endpoint     = '/example-read'; // TODO: rename
	protected $methods      = WP_REST_Server::READABLE;
	protected $cache_ttl    = 300;  // TODO: tune per endpoint, 0 to disable
	protected $vary_by_user = false; // TODO: true if output is per-viewer
	protected $rate_limit   = 60;   // requests/min per IP, 0 to disable

	/**
	 * TODO: decide access level for this endpoint.
	 * - Public content:      return true;
	 * - Logged-in only:      return is_user_logged_in();
	 * - Specific capability: return current_user_can( 'edit_posts' );
	 *
	 * @param WP_REST_Request $request Current request.
	 * @return bool
	 */
	public function permissions_check( WP_REST_Request $request ) {
		return true;
	}

	/**
	 * TODO: define every param this endpoint accepts. Anything not
	 * listed here should not be trusted inside render().
	 *
	 * @return array
	 */
	protected function args(): array {
		return array(
			'search' => array(
				'required'          => false,
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
			),
			'page'   => array(
				'required'          => false,
				'type'              => 'integer',
				'default'           => 1,
				'sanitize_callback' => 'absint',
			),
		);
	}

	protected function render( WP_REST_Request $request ): void {
		$search = $request->get_param( 'search' );
		$page   = (int) $request->get_param( 'page' );

		$query = new WP_Query(
			array(
				'post_type'      => 'post', // TODO: change to your CPT
				'posts_per_page' => 9,
				'paged'          => $page,
				'no_found_rows'  => true, // skip COUNT(*) — big perf win when you don't need pagination totals
				's'              => $search,
			)
		);

		if ( ! $query->have_posts() ) {
			echo '<p class="text-center text-gray-500 py-8">' . esc_html__( 'No results found.', 'veloce' ) . '</p>';
			return;
		}

		while ( $query->have_posts() ) {
			$query->the_post();
			// TODO: replace with your actual fragment/template part.
			// veloce_fragment( 'example-card', array( 'post' => get_post() ) );
		}
		wp_reset_postdata();
	}
}

new Veloce_HTMX_Example_Read();
