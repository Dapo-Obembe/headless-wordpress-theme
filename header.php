<?php
/**
 * The header.
 *
 * This is the template that displays all of the <head> section and everything up until main.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package VeloceWP
 */

// ACF DATA.
$contact_us_btn = get_field( 'contact_us_btn', 'option' );

$custom_logo_id = get_theme_mod( 'custom_logo' );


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

	<style>
		/* Hide the body or specific animated elements until CSS loads */
		.no-fouc { 
			opacity: 0; 
			transform: translateY(20px);
			visibility: hidden;
		}
		
		@keyframes backup-show { to { opacity: 1; visibility: visible; transform: translateY(0); } }
		.no-fouc { animation: backup-show 0.3s forwards .8s;  }
	</style>

	<script>
		document.documentElement.classList.add('no-fouc');
		window.addEventListener('DOMContentLoaded', () => {
			document.documentElement.classList.remove('no-fouc');
		});
	</script>

	<?php wp_head(); ?>
	
</head>

<body <?php body_class(); ?>
	hx-boost="true"
	hx-ext="head-support, preload"
	hx-config='{"defaultSettleDelay":100}'
	x-data="{ loading: false }" 
	@htmx:before-request="if (!$event.detail.pathInfo.requestPath.includes('/contact')) { loading = true }"
	@htmx:after-settle="loading = false"

	hx-headers='<?php echo esc_attr( wp_json_encode( array( 'X-WP-Nonce' => wp_create_nonce( 'wp_rest' ) ) ) ); ?>'
	>
	<?php wp_body_open(); ?>

	<!--Global Loading overlay. Remove the one you don't want or keep both -->
	
	<div 
		x-show="loading" 
		x-transition:enter="transition-all ease-out duration-500"
		x-transition:enter-start="opacity-0 scale-x-0"
		x-transition:enter-end="opacity-100 scale-x-100"
		class="fixed top-0 left-0 right-0 h-1 bg-red-600 z-[999999] origin-left no-observer"
		style="display: none; opacity: 1 !important;"
	></div>

	
	<!-- <div 
		x-show="loading"
		x-transition:enter="transition translate-y-10 opacity-0 ease-out duration-200"
		x-transition:enter-start="translate-y-10 opacity-0"
		x-transition:enter-end="translate-y-0 opacity-100"
		x-transition:leave="transition translate-y-0 opacity-100 ease-in duration-200"
		x-transition:leave-start="translate-y-0 opacity-100"
		x-transition:leave-end="translate-y-10 opacity-0"
		class="fixed inset-0 z-99999 flex items-center justify-center bg-primary backdrop-blur-xl"
		style="display: none;"
	>
	
		<div class="flex flex-col justify-center items-center gap-4">
			<div class="text-white"> 
			<?php
				// echo the_svg(
				// 'loader',
				// array(
				// 'class'  => 'w-12 h-12 animate-spin',
				// 'width'  => '48',
				// 'height' => '48',
				// )
				// );
			?>
			</div>
			<p class="text-sm font-bold tracking-widest uppercase text-secondary">Loading...</p>
		</div>

		
	</div> 
	-->


	

	<!-- HEADER -->
	<header class="min-h-20 flex items-center pb-0 border-b-2 border-secondary bg-primary sticky z-99999 top-0 px-4 lg:px-10" style="view-transition-name: main-header;">
		<div class="container mx-auto flex justify-between items-center">
			
			<div class="site-logo">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php if ( $custom_logo_id ) : ?>
					<?php
					// Adjust the array parameters as determined by the logo.
					echo wp_get_attachment_image(
						$custom_logo_id,
						'full',
						false,
						array(
							'class'         => 'w-[40px] lg:w-[60px] h-auto object-contain',
							'loading'       => 'eager',
							'fetchpriority' => 'high',
							'decoding'      => 'async',
							'alt'           => 'VeloceWP logo',
							'sizes'         => '(max-width: 1024px) 40px, 60px',
						)
					);
					?>
				</a>
				<?php else : ?>
					<h1 class="text-2xl font-bold">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
					</h1>
				<?php endif; ?>
			</div>

			<!--
				preload on the nav <nav> wraps its links: every top-level
				menu item preloads on mousedown. Small, high-value set of
				links — safe default. Do NOT add preload to a wrapper
				around a large archive/grid of cards; that fires one
				preload request per card and can hammer the endpoint.
			-->
			<nav class="header-navigation hidden lg:flex flex-nowrap gap-8 items-center" role="navigation" preload>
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
		<div class="entry-content">
			
