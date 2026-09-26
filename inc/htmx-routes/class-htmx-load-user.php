<?php
/**
 * REST API endpoint: /wp-json/veloce/v1/load-user
 *
 * This is currently used as a homepage demo (hardcoded id=1), so it
 * stays public rather than requiring login — but every field it
 * exposes is deliberately hand-picked, and every error path returns
 * HTML, never JSON, so the swap target always gets something sane.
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

class Veloce_HTMX_Load_User extends Veloce_HTMX_Controller {

	protected $endpoint     = '/load-user';
	protected $cache_ttl    = 300; // profile data rarely changes
	protected $vary_by_user = false;
	protected $rate_limit   = 30;  // 30 req/min per IP — deters enumeration attempts

	/**
	 * Public on purpose — this is a homepage demo. If it's ever used
	 * for real user profile data (not a demo), swap this for
	 * is_user_logged_in() or a capability check.
	 */
	public function permissions_check( WP_REST_Request $request ) {
		return true;
	}

	protected function args(): array {
		return array(
			'id' => array(
				'required'          => true,
				'type'              => 'integer',
				'sanitize_callback' => 'absint',
				'validate_callback' => static function ( $value ) {
					return is_numeric( $value ) && (int) $value > 0;
				},
			),
		);
	}

	protected function render( WP_REST_Request $request ): void {
		$user_id = (int) $request->get_param( 'id' );
		$user    = get_userdata( $user_id );

		if ( ! $user ) {
			// HTML, not wp_send_json_error() — the swap target always
			// gets a fragment, never a raw JSON error blob.
			echo '<div class="user-card user-card--not-found">' . esc_html__( 'User not found.', 'veloce' ) . '</div>';
			return;
		}

		// Hand-picked fields only — never pass the raw WP_User object
		// into a template that might dump meta you didn't intend to
		// expose publicly (email, session tokens, etc).
		$data = array(
			'id'           => $user->ID,
			'display_name' => $user->display_name,
			'avatar'       => get_avatar_url( $user->ID, array( 'size' => 96 ) ),
			'bio'          => wp_kses_post( get_user_meta( $user->ID, 'description', true ) ),
		);

		// Fragment lives in the template-parts/htmx/
		// Avoids dumping html here!!!!!!.
		veloce_fragment( 'user-card', array( 'user' => $data ) );

		exit;
	}
}

new Veloce_HTMX_Load_User();
