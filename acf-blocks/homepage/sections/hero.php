<?php
/**
 * HOME PAGE - Hero Section
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// SCF/ACF DATA.
$home_hero_title = get_field( 'hero_title' ) ?? 'HERO SECTION';

?>
<section class="homepage__hero min-h-screen flex justify-center items-center bg-[#000] text-white">
	<div class="container text-center">
		<?php if ( $home_hero_title ) : ?>
		<h1 class="text-6xl"><?php echo esc_html( $home_hero_title ); ?></h1>
		<?php endif; ?>
	</div>
</section>
