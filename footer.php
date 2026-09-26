<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the main div.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package VeloceWP
 */

?>
		</div> <!-- .entry-content -->
	</main>

	<footer class='text-secondary mt-0' style="view-transition-name: main-footer;">

		<div class="w-full">
			<div data-reveal="fadeInUp" class="footer-bottom min-h-[300px] container px-[1rem] lg:px-[2.5rem] pt-[35px] lg:pb-[1rem]">
				<div class="left site-logo mb-8 flex flex-col gap-8 justify-between items-center">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php endif; ?>

					<?php
						wp_nav_menu(
							array(
								'theme_location' => 'primary',
								'container'      => false,
								'menu_class'     => 'header__menu flex justify-between flex-wrap gap-4 text-sm uppercase',
								'fallback_cb'    => false,
							)
						);
						?>

					<p class="text-sm text-center"><?php print_copyright_text(); ?></p>
				</div>
			</div>
		</div>
	   
	</footer>
	<?php wp_footer(); ?>
</body>
</html>
