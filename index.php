<?php
/**
 * The main blog archive template file.
 * Edit to match your design.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package VeloceWP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
	
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();

				the_content();

			endwhile;
		endif;
		?>
		
<?php
get_footer();
