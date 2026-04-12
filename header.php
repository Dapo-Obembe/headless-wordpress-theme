<?php
/**
 * The header.
 *
 * This is the template that displays all of the <head> section and everything up until main.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package TailPress
 */

// ACF DATA.
$contact_us_btn = get_field( 'contact_us_btn', 'option' );

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

	<script>
		// Prevent FOUC by setting initial state before CSS loads
		if (!document.documentElement.classList.contains('swup-enabled')) {
			document.documentElement.style.opacity = '0';
		}
	</script>

	<?php wp_head(); ?>
	
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<header class="min-h-20 flex items-center pb-0 border-b-2 border-secondary bg-primary sticky z-99999 top-0 px-4 lg:px-10">
		<div class="container mx-auto flex justify-between items-center">
			<!-- Logo -->
			<div class="site-logo">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<h1 class="text-2xl font-bold">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
					</h1>
				<?php endif; ?>
			</div>

			<nav class="header-navigation hidden lg:flex flex-nowrap gap-8 items-center" role="navigation">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'header__menu',
						'fallback_cb'    => false,
					)
				);
				?>
				
			</nav>
			
			<?php get_template_part( 'template-parts/components/light-dark-toggle' ); ?>
			
			<!--Mobile Nav-->
			<?php get_template_part( 'template-parts/components/mobile-nav' ); ?>
		</div>
	</header>
	<main id="main" class="site-main mt-0 mb-0" role="main">
		<div class="overlay transition-overlay"></div> <!--Transition Overlay -->
		<div id="swup" class="entry-content transition-fade">
