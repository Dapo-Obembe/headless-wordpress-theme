<?php
/**
 * Theme scripts and styles declarations.
 *
 * @package VeloceWP
 *
 * @author Dapo Obembe <https://www.dapoobembe.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Theme assets version.
define( 'THEME_VERSION', wp_get_theme()->get( 'Version' ) );

// Define the Vite Dev Server URL.
define( 'VITE_DEV_SERVER_URL', 'http://localhost:5178' );

/**
 * Check if Vite dev server is running.
 *
 * @return bool
 */
function is_vite_dev_server_running() {
	// Only check in local/development environments.
	$env = wp_get_environment_type();
	if ( $env !== 'local' && $env !== 'development' ) {
		return false;
	}

	// Use transient to cache the check for 10 seconds to avoid repeated requests.
	$transient_key = 'vite_dev_server_running';
	$cached        = get_transient( $transient_key );

	if ( false !== $cached ) {
		return (bool) $cached;
	}

	// Check if dev server is actually responding.
	$response = wp_remote_get(
		VITE_DEV_SERVER_URL . '/@vite/client',
		array(
			'timeout'     => 1,
			'sslverify'   => false,
			'redirection' => 0,
		)
	);

	$is_running = ! is_wp_error( $response ) && wp_remote_retrieve_response_code( $response ) === 200;

	// Cache the result for 10 seconds.
	set_transient( $transient_key, $is_running ? 1 : 0, 10 );

	return $is_running;
}

/**
 * Enqueues assets for development or production.
 *
 * @package VeloceWP
 */
function velocewp_enqueue_assets() {

	// Check if Vite Dev Server is Running.
	$is_dev = is_vite_dev_server_running();

	if ( $is_dev ) {

		// Vite client for HMR during dev mode.
		wp_enqueue_script(
			'vite-client',
			VITE_DEV_SERVER_URL . '/@vite/client',
			array(),
			null,
			false
		);

		// Main CSS entry.
		wp_enqueue_script(
			'vite-css',
			VITE_DEV_SERVER_URL . '/assets/css/input.css',
			array( 'vite-client' ),
			null,
			false
		);

		if ( ! is_admin() ) {

			// Main JS entry.
			wp_enqueue_script(
				'vite-app',
				VITE_DEV_SERVER_URL . '/assets/js/app.js',
				array( 'vite-client' ),
				null,
				true
			);

			// Vite serves files from the public/ folder directly at the root URL
			wp_enqueue_script(
				'htmx',
				VITE_DEV_SERVER_URL . '/htmx.min.js',
				array(),
				null,
				array(
					'in_footer' => false,
					'strategy'  => 'defer',
				)
			);
			wp_enqueue_script(
				'htmx-preload',
				VITE_DEV_SERVER_URL . '/htmx-ext-preload.js',
				array(),
				null,
				array(
					'in_footer' => false,
					'strategy'  => 'defer',
				)
			);
			wp_enqueue_script(
				'htmx-head-support',
				VITE_DEV_SERVER_URL . '/htmx-ext-head-support.js',
				array( 'htmx' ),
				null,
				array(
					'in_footer' => false,
					'strategy'  => 'defer',
				)
			);

		}
	} else {
		// Production Mode.
		$manifest_path = get_stylesheet_directory() . '/dist/.vite/manifest.json';

		if ( ! file_exists( $manifest_path ) ) {
			return;
		}

		$manifest = json_decode( file_get_contents( $manifest_path ), true );

		if ( ! $manifest ) {
			return;
		}

		// Enqueue CSS.
		if ( isset( $manifest['assets/css/input.css']['file'] ) ) {
			$css_file = $manifest['assets/css/input.css']['file'];

			wp_enqueue_style(
				'velocewp-styles',
				get_stylesheet_directory_uri() . '/dist/' . $css_file,
				array(),
				THEME_VERSION
			);
		}

		// HMTX -> Vite copied from public/ directly into the dist/ folder
		wp_enqueue_script(
			'htmx',
			get_stylesheet_directory_uri() . '/dist/htmx.min.js',
			array(),
			'2.0.10', // HTMX version, or use THEME_VERSION
			array(
				'in_footer' => false,
				'strategy'  => 'defer',
			)
		);
		wp_enqueue_script(
			'htmx-preload',
			get_stylesheet_directory_uri() . '/dist/htmx-ext-preload.js',
			array(),
			'2.1.2', // HTMX version, or use THEME_VERSION
			array(
				'in_footer' => false,
				'strategy'  => 'defer',
			)
		);
		wp_enqueue_script(
			'htmx-head-support',
			get_stylesheet_directory_uri() . '/dist/htmx-ext-head-support.js',
			array( 'htmx' ),
			'2.0.5',
			array(
				'in_footer' => false,
				'strategy'  => 'defer',
			)
		);

		// Enqueue JS.
		if ( isset( $manifest['assets/js/app.js']['file'] ) ) {
			$js_file = $manifest['assets/js/app.js']['file'];

			if ( ! is_admin() ) {

				wp_enqueue_script(
					'velocewp-scripts',
					get_stylesheet_directory_uri() . '/dist/' . $js_file,
					array(),
					THEME_VERSION,
					true
				);

			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'velocewp_enqueue_assets' );
// add_action( 'enqueue_block_editor_assets', 'velocewp_enqueue_assets' );

/**
 * Adds type="module" to the scripts.
 *
 * @param string $tag the tag being selected.
 * @param string $handle The script handle used in enqueuing it.
 */
function velocewp_add_type_module( $tag, $handle ) {
	$module_handles = array( 'velocewp-scripts', 'vite-client', 'vite-css', 'vite-app' );

	if ( in_array( $handle, $module_handles, true ) ) {
		$tag = str_replace( '<script', '<script type="module"', $tag );
	}

	return $tag;
}
add_filter( 'script_loader_tag', 'velocewp_add_type_module', 10, 2 );


/**
 * Enqueue Turnstile script on WooCommerce Account and Contact pages only.
 *
 * TODO: If you don't use Woocommerce, you can remove the condition
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_admin() ) {
			return;
		}

		$is_form_page = ( function_exists( 'is_account_page' ) && is_account_page() ) || is_page( array( 'contact', 'contact-us' ) );

		if ( ! $is_form_page ) {
			// Dequeue common third-party Turnstile handles loading on the home page.
			wp_dequeue_script( 'cloudflare-turnstile' );
			wp_dequeue_script( 'cloudflare-turnstile-js' );
			wp_dequeue_script( 'cft-turnstile' );
			wp_dequeue_script( 'turnstile' );
		} else {
			wp_enqueue_script( 'cloudflare-turnstile-js', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), null, true );
		}
	},
	9999
);
