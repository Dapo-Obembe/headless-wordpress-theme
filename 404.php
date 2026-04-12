<?php
/**
 * The template for displaying 404 pages (Not Found)
 *
 * @package TailPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


get_header(); ?>

		<section class="error-404 not-found">

			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'tailpress' ); ?></h1>
			</header>

			<div class="page-content">
				<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'tailpress' ); ?></p>

				<?php get_search_form(); ?>

			</div>

		</section>
	

<?php get_footer(); ?>
