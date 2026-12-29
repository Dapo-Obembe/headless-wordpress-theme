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

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<!-- HEADER -->
	<header class="site-header">
		<div class="container">
			
			<div class="site-logo">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">

					<?php if ( $custom_logo_id ) : ?>

						<?php
						echo wp_get_attachment_image(
							$custom_logo_id,
							'full',
							false,
							array(
								'class'         => 'custom-logo',
								'loading'       => 'eager',
								'fetchpriority' => 'high',
								'decoding'      => 'async',
								'alt'           => get_bloginfo( 'name' ),
							)
						);
						?>

					<?php else : ?>

						<span class="site-title">
							<?php bloginfo( 'name' ); ?>
						</span>

					<?php endif; ?>

				</a>
			</div>
		</div>
	</header>

	<!-- WRAPPER FOR HTMX SWAPS -->
	<main id="main" class="site-main" role="main">
