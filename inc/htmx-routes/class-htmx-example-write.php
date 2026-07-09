<?php
/**
 * TEMPLATE — copy this file when building a new HTMX write/mutation
 * action (toggle, vote, subscribe, save, delete, etc).
 *
 * NOT FOR CONTACT FORM 7. CF7 submits through its own REST route
 * (contact-form-7/v1/contact-forms/{id}/feedback) or admin-ajax.php —
 * it never needs to go through this controller. Use this template for
 * custom mutations CF7 doesn't cover: like/favorite toggles, inline
 * saves, newsletter opt-ins outside a CF7 form, admin quick-actions
 * triggered by hx-post, etc.
 *
 * Do not ship this file as-is. Rename the class, the $endpoint, and
 * replace render() with real logic.
 *
 * HOW TO USE
 * 1. Copy this file to class-htmx-{action-name}.php
 * 2. Rename Veloce_HTMX_Example_Write to something specific
 * 3. Set $endpoint to your route, e.g. '/favorite-toggle'
 * 4. Leave $require_nonce = true — every write action needs this.
 *    Emit the nonce once, globally, e.g. in footer.php:
 *    <body hx-headers='{"X-WP-Nonce":"<?php echo esc_js( wp_create_nonce( 'wp_rest' ) ); ?>"}'>
 * 5. Decide permissions_check() — logged-in users only, in most cases
 * 6. Define args() for every param this action accepts
 * 7. Write render() — keep cache_ttl at 0, writes are never cached
 * 8. Use extra_headers() for HX-Trigger (toast/refresh other elements)
 *    or HX-Redirect (send the browser somewhere after success)
 *
 * @package VeloceWP
 * @author  Dapo Obembe <https://www.dapoobembe.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Veloce_HTMX_Example_Write extends Veloce_HTMX_Controller {

	protected $endpoint          = '/example-write'; // TODO: rename
	protected $methods           = WP_REST_Server::CREATABLE; // POST
	protected $cache_ttl         = 0;    // never cache a write endpoint
	protected $require_nonce     = true; // mandatory — do not disable
	protected $rate_limit        = 20;   // requests/min per IP, tune per action
	protected $rate_limit_window = 60;

	/**
	 * TODO: most write actions should require a logged-in user at
	 * minimum. Add a capability check if the action is role-restricted.
	 *
	 * @param WP_REST_Request $request Current request.
	 * @return bool
	 */
	public function permissions_check( WP_REST_Request $request ) {
		return is_user_logged_in();
	}

	/**
	 * TODO: define every param this action accepts.
	 *
	 * @return array
	 */
	protected function args(): array {
		return array(
			'item_id' => array(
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
		$item_id = (int) $request->get_param( 'item_id' );
		$user_id = get_current_user_id();

		// TODO: replace with the real mutation — save/update/delete.
		$success = true;

		if ( ! $success ) {
			echo '<div class="alert alert-error">' . esc_html__( 'Action failed. Please try again.', 'veloce' ) . '</div>';
			return;
		}

		// TODO: echo the updated fragment HTMX should swap in, e.g. a
		// toggled button state. Keep it minimal — this is a swap
		// target, not a full page.
		echo '<button class="btn btn--active" hx-post="' . esc_url( rest_url( 'veloce/v1' . $this->endpoint ) ) . '" hx-vals=\'{"item_id":' . esc_attr( $item_id ) . '}\'>' . esc_html__( 'Saved', 'veloce' ) . '</button>';
	}

	/**
	 * Example: fire a toast on success. Swap for HX-Redirect if the
	 * action should send the browser elsewhere instead, e.g.:
	 * return array( 'HX-Redirect' => home_url( '/dashboard/' ) );
	 *
	 * @param WP_REST_Request $request Current request.
	 * @return array
	 */
	protected function extra_headers( WP_REST_Request $request ): array {
		return array(
			'HX-Trigger' => wp_json_encode(
				array(
					'showToast' => array(
						'message' => __( 'Saved!', 'veloce' ),
						'type'    => 'success',
					),
				)
			),
		);
	}
}

new Veloce_HTMX_Example_Write();
