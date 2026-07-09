<?php
/**
 * Abstract base controller for high-performance HTMX REST endpoints.
 *
 * Drop child controllers into inc/htmx-routes/ and they self-register on
 * `rest_api_init`. This base class handles hypermedia gating, CSRF checks,
 * rate limiting, dual-layer caching (object cache + transient fallback),
 * and forces correct HTML response headers.
 *
 * @package VeloceWP
 * @author  Dapo Obembe <https://www.dapoobembe.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

abstract class Veloce_HTMX_Controller {

	/**
	 * REST namespace, shared across all VeloceWP endpoints.
	 *
	 * @var string
	 */
	protected $namespace = 'veloce/v1';

	/**
	 * Route path, e.g. '/load-user'. Set in child class.
	 *
	 * @var string
	 */
	protected $endpoint = '';

	/**
	 * HTTP method(s) this endpoint accepts.
	 *
	 * @var string
	 */
	protected $methods = WP_REST_Server::READABLE;

	/**
	 * Cache lifetime in seconds. 0 disables caching.
	 *
	 * @var int
	 */
	protected $cache_ttl = 0;

	/**
	 * Reject requests that don't carry the HX-Request header.
	 * Set false if an endpoint also needs to serve non-HTMX callers.
	 *
	 * @var bool
	 */
	protected $require_htmx = true;

	/**
	 * Require a valid `X-WP-Nonce` header. Always enable this for any
	 * endpoint that writes data (POST/PUT/DELETE) or is limited to
	 * logged-in users.
	 *
	 * @var bool
	 */
	protected $require_nonce = false;

	/**
	 * Max requests allowed per IP within `rate_limit_window` seconds.
	 * 0 disables rate limiting.
	 *
	 * @var int
	 */
	protected $rate_limit = 0;

	/**
	 * Rate limit window in seconds.
	 *
	 * @var int
	 */
	protected $rate_limit_window = 60;

	/**
	 * Whether cached output differs per logged-in user. Set true for
	 * any fragment that renders "edit" buttons, ownership state, etc.
	 * Prevents cache bleed between users.
	 *
	 * @var bool
	 */
	protected $vary_by_user = false;

	/**
	 * Object cache group.
	 *
	 * @var string
	 */
	protected $cache_group = 'veloce_htmx';

	public function __construct() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Business logic + markup. Child classes MUST echo output directly
	 * (via veloce_fragment(), get_template_part(), etc). Do not return
	 * strings from this method.
	 *
	 * @param WP_REST_Request $request Current request.
	 */
	abstract protected function render( WP_REST_Request $request ): void;

	/**
	 * REST args schema for this endpoint (validation + sanitization).
	 * Override in child class. Always define this instead of manually
	 * sanitizing inside render() when possible — WP validates before
	 * your callback ever runs.
	 *
	 * @return array
	 */
	protected function args(): array {
		return array();
	}

	/**
	 * Register the route. Runs automatically on rest_api_init.
	 */
	public function register_routes() {
		register_rest_route(
			$this->namespace,
			$this->endpoint,
			array(
				'methods'             => $this->methods,
				'callback'            => array( $this, 'handle_request' ),
				'permission_callback' => array( $this, 'permissions_check' ),
				'args'                => $this->args(),
			)
		);
	}

	/**
	 * Default permission check. Public by default — override in any
	 * child controller that touches private data or write actions.
	 *
	 * @param WP_REST_Request $request Current request.
	 * @return bool|WP_Error
	 */
	public function permissions_check( WP_REST_Request $request ) {
		return true;
	}

	/**
	 * Centralized request pipeline: guardrails, cache, render, respond.
	 *
	 * @param WP_REST_Request $request Current request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function handle_request( WP_REST_Request $request ) {

		// 1. Hypermedia-only guardrail. The real HTMX header is
		// "HX-Request", not "X-HX-Request" — get_header() canonicalizes
		// dashes to underscores internally so casing here doesn't matter.
		if ( $this->require_htmx && empty( $request->get_header( 'HX-Request' ) ) ) {
			return new WP_Error(
				'rest_forbidden',
				__( 'Hypermedia requests only.', 'veloce' ),
				array( 'status' => 403 )
			);
		}

		/*
		 * 2. CSRF protection. Pair this with a global nonce emitted once
		 * in your footer template, e.g.:
		 *
		 *   <body hx-headers='{"X-WP-Nonce":"ECHO_WP_CREATE_NONCE_WP_REST_HERE"}'>
		 *
		 * (Use PHP's wp_create_nonce( 'wp_rest' ), escaped with esc_js(),
		 * to output the actual token — written as a placeholder above
		 * because a literal "?>" inside a // comment would otherwise
		 * terminate PHP's comment parsing early and break this file.)
		 */
		if ( $this->require_nonce ) {
			$nonce = $request->get_header( 'X-WP-Nonce' );
			if ( ! $nonce || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
				// 409, not 403: this is very likely a *stale* nonce (page
				// served from full-page cache past the ~24h nonce window)
				// rather than an actual forged/CSRF request. 409 tells the
				// frontend "your state is out of date, refresh and retry"
				// instead of a dead-end "forbidden." See
				// veloce-nonce-refresh.js for the client-side handler and
				// class-htmx-nonce-refresh.php for the token endpoint.
				return new WP_Error(
					'veloce_nonce_expired',
					__( 'Your session token has expired. Refreshing…', 'veloce' ),
					array(
						'status'      => 409,
						'refresh_url' => rest_url( 'veloce/v1/nonce' ),
					)
				);
			}
		}

		// 3. Rate limiting — cheap insurance against scraping/abuse on
		// endpoints that hit the DB or external APIs.
		if ( $this->rate_limit > 0 ) {
			$rate_check = $this->check_rate_limit();
			if ( is_wp_error( $rate_check ) ) {
				return $rate_check;
			}
		}

		$cache_key = $this->build_cache_key( $request );

		// 4. Cache read — object cache first (fast, in-memory when Redis/
		// Memcached is available), transient as the persistent fallback.
		if ( $this->cache_ttl > 0 ) {
			$cached = wp_cache_get( $cache_key, $this->cache_group );
			if ( false === $cached ) {
				$cached = get_transient( $cache_key );
			}
			if ( is_array( $cached ) && isset( $cached['html'] ) ) {
				return $this->respond( $cached['html'], $cached['headers'] );
			}
		}

		// 5. Output buffer with error containment — a fatal in render()
		// must never leak a stack trace to the frontend.
		ob_start();
		try {
			$this->render( $request );
		} catch ( \Throwable $e ) {
			ob_end_clean();
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				error_log( sprintf( '[Veloce HTMX] %s failed: %s', static::class, $e->getMessage() ) );
			}
			return new WP_REST_Response(
				'<div class="hx-error">' . esc_html__( 'Something went wrong. Please try again.', 'veloce' ) . '</div>',
				500,
				array( 'Content-Type' => 'text/html; charset=UTF-8' )
			);
		}
		$html = ob_get_clean();

		$extra_headers = $this->extra_headers( $request );

		// 6. Cache write.
		if ( $this->cache_ttl > 0 && '' !== trim( $html ) ) {
			$payload = array(
				'html'    => $html,
				'headers' => $extra_headers,
			);
			wp_cache_set( $cache_key, $payload, $this->cache_group, $this->cache_ttl );
			set_transient( $cache_key, $payload, $this->cache_ttl );
		}

		return $this->respond( $html, $extra_headers );
	}

	/**
	 * Override to add response headers such as HX-Trigger or HX-Redirect.
	 *
	 * @param WP_REST_Request $request Current request.
	 * @return array<string,string>
	 */
	protected function extra_headers( WP_REST_Request $request ): array {
		return array();
	}

	/**
	 * Build the final REST response with correct content type and cache
	 * headers so browsers/proxies don't have to guess.
	 *
	 * @param string               $html    Rendered fragment.
	 * @param array<string,string> $headers Extra headers to attach.
	 * @return WP_REST_Response
	 */
	protected function respond( string $html, array $headers = array() ): WP_REST_Response {
		$response = new WP_REST_Response( $html, 200 );
		$response->header( 'Content-Type', 'text/html; charset=UTF-8' );

		// Vary on HX-Request and Cookie so caching proxies (Cloudflare,
		// etc.) never mix HTMX fragments with full-page loads, or one
		// logged-in user's fragment with another's.
		$response->header( 'Vary', 'HX-Request, Cookie' );

		if ( $this->cache_ttl > 0 ) {
			$response->header( 'Cache-Control', 'private, max-age=' . (int) $this->cache_ttl );
		} else {
			$response->header( 'Cache-Control', 'no-store' );
		}

		foreach ( $headers as $key => $value ) {
			$response->header( $key, $value );
		}

		return $response;
	}

	/**
	 * Build a cache key scoped to endpoint + request params, and
	 * optionally the current user, to avoid cross-user cache bleed.
	 *
	 * @param WP_REST_Request $request Current request.
	 * @return string
	 */
	protected function build_cache_key( WP_REST_Request $request ): string {
		$parts = array( $this->endpoint, wp_json_encode( $request->get_params() ) );

		if ( $this->vary_by_user ) {
			$parts[] = get_current_user_id();
		}

		return 'htmx_' . md5( implode( '|', $parts ) );
	}

	/**
	 * Simple transient-based fixed-window rate limiter, keyed by IP.
	 * Good enough for single-server or Redis-object-cache setups; for
	 * heavy traffic sites, push this to Cloudflare rate limiting rules
	 * instead and drop this check.
	 *
	 * @return true|WP_Error
	 */
	protected function check_rate_limit() {
		$ip   = $this->get_client_ip();
		$key  = 'htmx_rl_' . md5( $this->endpoint . '|' . $ip );
		$hits = (int) get_transient( $key );

		if ( $hits >= $this->rate_limit ) {
			return new WP_Error(
				'rest_rate_limited',
				__( 'Too many requests. Please slow down.', 'veloce' ),
				array( 'status' => 429 )
			);
		}

		set_transient( $key, $hits + 1, $this->rate_limit_window );
		return true;
	}

	/**
	 * Resolve client IP, preferring trusted proxy headers when present
	 * (e.g. behind Cloudflare). Falls back to REMOTE_ADDR.
	 *
	 * @return string
	 */
	protected function get_client_ip(): string {
		foreach ( array( 'HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR' ) as $header ) {
			if ( ! empty( $_SERVER[ $header ] ) ) {
				$ip = explode( ',', sanitize_text_field( wp_unslash( $_SERVER[ $header ] ) ) )[0];
				return trim( $ip );
			}
		}
		return '0.0.0.0';
	}
}
