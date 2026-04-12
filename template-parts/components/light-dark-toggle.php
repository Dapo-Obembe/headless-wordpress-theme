<?php
/**
 * Light and Dark mode toggle.
 *
 * @package TailPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


?>

<button 
	x-data 
	@click="$store.theme.toggle()" 
	class="p-2 border-0 flex items-center relative group" 
	aria-label="Toggle dark mode"
>
	<span x-show="!$store.theme.isDark" x-cloak>
		<?php
		echo the_svg(
			'moon',
			array(
				'class'  => 'text-white',
				'width'  => 20,
				'height' => 20,
			)
		);
		?>
	</span>

	<span x-show="$store.theme.isDark" x-cloak>
		<?php
		echo the_svg(
			'sun',
			array(
				'class'  => 'text-white',
				'width'  => 20,
				'height' => 20,
			)
		);
		?>
	</span>
</button>

