<?php
/**
 * The Front-Page template file.
 *
 * This template is for the home page. Arrange the template files
 * to how you want it to show. or replace the content with what is in
 * page.php if you will be using blocks.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package VeloceWP
 * @author Dapo Obembe | https://www.dapoobembe.com
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

		<h1>FRONT PAGE</h1>

		<!--
			Note: this hits WP core's own /wp/v2/posts route, which
			returns JSON, not HTML. HTMX will swap the raw JSON string
			in as text. Fine for demonstrating "HTMX can call any REST
			endpoint," but if you want a real formatted fragment here,
			build a controller (see class-htmx-example-read.php) that
			renders HTML instead of pointing at a core WP JSON route.
		-->
		<?php
			veloce_ui(
				'ui/button',
				array(
					'label' => 'Load Post JSON',
					'type'  => 'primary',
					'attr'  => 'hx-get="/wp-json/wp/v2/posts?per_page=1" 
								hx-target="#htmx-test" 
								hx-swap="innerHTML" 
								hx-trigger="click once"
								hx-on::after-request="if (event.detail.successful) { this.setAttribute(\'disabled\', \'true\'); this.innerText=\'Loaded\'; } else { this.innerText=\'Failed — try again\'; }"',
				)
			);
			?>

			<div id="htmx-test">Response will appear here</div>


		<?php
		veloce_ui(
			'ui/button',
			array(
				'label'    => 'View All Posts',
				'url'      => get_post_type_archive_link( 'post' ),
				'type'     => 'outline',
				'icon'     => 'arrow-right',
				'icon_pos' => 'right',
			)
		);
		?>

	<div id="user-display" style="view-transition-name: user-card;" class="mt-10">
		<p>Click below to load user data...</p>
	</div>

	<button
		hx-get="<?php echo esc_url( rest_url( 'veloce/v1/load-user?id=1' ) ); ?>"
		hx-target="#user-display"
		hx-trigger="click once"
		hx-on::after-request="if (event.detail.successful) { this.setAttribute('disabled', 'true'); this.innerText='Loaded Admin Profile!'; } else { this.innerText='Failed — try again'; }"
		hx-swap="innerHTML transition:true"
		preload
		class="mt-4 bg-black text-white px-6 py-2 rounded">
		Load Admin Profile
	</button>


<?php
get_footer();
