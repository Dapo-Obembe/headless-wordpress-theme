<?php
/**
 * The page template file.
 *
 * This is the template file for all single page.
 *
 * To override this template, create e.g page-about.php and modify the structure.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package TailPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


get_header();
?>
	

	<?php if ( have_posts() ) : ?>
	
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<?php the_content(); ?>
		<?php endwhile; ?>
	<?php endif; ?>
				
<?php
get_footer();
