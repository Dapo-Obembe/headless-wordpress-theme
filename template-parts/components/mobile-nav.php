<?php
/**
 * Mobile navigation template part
 *
 * This template is used for displaying the mobile navigation.
 *
 * This file is part of the TailPress theme and is included in the header.php file. It uses Alpine.js for interactivity and Tailwind CSS for styling.
 *
 * @package TailPress
 *
 * @author Dapo Obembe <https://www.dapoobembe.com>
 * @version 1.0.0
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact_us_btn = get_field( 'contact_us_btn', 'option' );
?>

<div x-data class="relative"> 
	<button 
		class="menu-toggle -mt-8 lg:hidden" 
		@click="$store.mobileMenu.toggle()"
		:aria-expanded="$store.mobileMenu.open"
		:class="$store.mobileMenu.open ? 'menu-toggle--open' : ''"
		aria-label="<?php esc_attr_e( 'Menu', 'tailpress' ); ?>"
	>
		<?php
		echo the_svg(
			'menu',
			array(
				'class'  => 'menu-toggle__icon menu-toggle__icon--open text-secondary',
				'height' => 32,
				'width'  => 32,
			)
		);
		echo the_svg(
			'close',
			array(
				'class'  => 'menu-toggle__icon menu-toggle__icon--close',
				'height' => 32,
				'width'  => 32,
			)
		);
		?>
	</button>

	<nav 
		class="mobile-nav w-full bg-primary text-secondary lg:hidden flex flex-col" 
		x-show="$store.mobileMenu.open"
		x-cloak

		/* Transition effect */
		x-transition:enter="transition ease-out duration-400"
		x-transition:enter-start="transform translate-x-full"
		x-transition:enter-end="transform translate-x-0"
		x-transition:leave="transition ease-in duration-400"
		x-transition:leave-start="transform translate-x-0"
		x-transition:leave-end="transform translate-x-full"

		:class="$store.mobileMenu.open ? 'mobile-nav--open' : ''"
		@click.away="$store.mobileMenu.close()"
		@keydown.escape.window="$store.mobileMenu.close()"
	>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'mobile-nav__menu py-8 flex flex-col gap-6 text-lg uppercase text-center',
				'fallback_cb'    => false,
			)
		);
		?>

		<div class="header-cta flex flex-col gap-8 items-center justify-center">
			<?php if ( $contact_us_btn ) : ?>
				<a href="<?php echo esc_url( $contact_us_btn['url'] ); ?>" 
					class="primary-button w-1/2 mx-auto flex justify-center">
					<?php echo esc_html( $contact_us_btn['title'] ); ?>
				</a>
			<?php endif; ?>
			<?php get_template_part( 'template-parts/components/social-icons' ); ?>
		</div>
	</nav>
</div>