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
 * @package tailpress
 * @author Dapo Obembe | https://www.dapoobembe.com
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

		<h1>FRONT PAGE</h1>
		<button 
			hx-get="<?php echo esc_url( home_url( '/wp-json/wp/v2/posts?per_page=1' ) ); ?>"
			hx-target="#htmx-test"
			hx-swap="innerHTML"
		>
			Test htmx
		</button>
		<div id="htmx-test">Response will appear here</div>


<?php
get_footer();
