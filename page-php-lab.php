<?php
/**
 * The PHP Lab Page template file.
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

<section class="site-section">
	<div class="container">
		<h1 class="text-5xl">
		<?php
			echo 'Hello, WordPress developers';
		?>
		</h1>
		
		<p class="reveal"><?php echo 'I am learning WordPress development'; ?></p>
	</div>
</section>


<?php
get_footer();
