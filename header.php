<?php
/**
 * The header.
 *
 * NOTE: If you don't want the SPA feature from HTMX, feel free to remove.
 *
 * Happy coding!!!
 *
 * @package VeloceWP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_htmx        = isset( $_SERVER['HTTP_HX_REQUEST'] ) && $_SERVER['HTTP_HX_REQUEST'] === 'true';
$custom_logo_id = get_theme_mod( 'custom_logo' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head<?php echo $is_htmx ? ' hx-head="merge"' : ''; ?>>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

	<style>
		.no-fouc { opacity: 0; transform: translateY(20px); visibility: hidden; }
		@keyframes backup-show { to { opacity: 1; visibility: visible; transform: translateY(0); } }
		.no-fouc { animation: backup-show 0.3s forwards .8s; }
	</style>

	<script>
		document.documentElement.classList.add('no-fouc');
		window.addEventListener('DOMContentLoaded', () => {
			document.documentElement.classList.remove('no-fouc');
		});
	</script>

	<?php wp_head(); ?>
</head>

<?php
if ( $is_htmx ) {
	echo '<body><main id="main" class="site-main mt-0 mb-0" role="main">';
	echo '<div class="entry-content" style="view-transition-name: main-content;">';
	return;
}
?>

<body <?php body_class(); ?>
	hx-ext="head-support"
	x-data="{ loading: false, currentPath: window.location.pathname }" 
	@show-loader.window="loading = true"
	@hide-loader.window="loading = false"
	@htmx:pushed-into-history.window="currentPath = window.location.pathname"
	hx-headers='<?php echo esc_attr( wp_json_encode( array( 'X-WP-Nonce' => wp_create_nonce( 'wp_rest' ) ) ) ); ?>'
	>
	<?php wp_body_open(); ?>

	<!-- Global Loading overlay -->
	<div 
		x-show="loading" 
		x-transition:enter="transition-all ease-out duration-500"
		x-transition:enter-start="opacity-0 scale-x-0"
		x-transition:enter-end="opacity-100 scale-x-100"
		class="fixed top-0 left-0 right-0 h-1 bg-red-600 z-[999999] origin-left no-observer"
		style="display: none; opacity: 1 !important;"
	></div>

	<!-- HEADER -->
	<header class="min-h-20 flex items-center pb-0 border-b-2 border-secondary sticky z-99999 top-0 px-4 lg:px-10" style="view-transition-name: main-header;">
		<div class="container mx-auto flex justify-between items-center">
			
			<div class="site-logo">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php if ( $custom_logo_id ) : ?>
						<?php
						// TODO: Adjust the array params as determined by the logo.
						echo wp_get_attachment_image(
							$custom_logo_id,
							'full',
							false,
							array(
								'class'         => 'w-[40px] lg:w-[60px] h-auto object-contain',
								'loading'       => 'eager',
								'fetchpriority' => 'high',
								'decoding'      => 'async',
								'alt'           => 'Sabiwp logo',
								'sizes'         => '(max-width: 1024px) 40px, 60px',
							)
						);
						?>
					</a>
					<?php else : ?>
						<h1 class="text-2xl font-bold dark:text-white">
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
			<?php get_template_part( 'template-parts/components/mobile-nav' ); ?>
		</div>
	</header>

	<!-- WRAPPER FOR HTMX SWAPS -->
	<main id="main" class="site-main mt-0 mb-0" role="main">
		<div class="entry-content" style="view-transition-name: main-content;">
