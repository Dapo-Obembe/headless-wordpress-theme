<?php
/**
 * Global Nav
 */

?>
<nav class="hidden md:flex gap-6" hx-indicator="#global-loader">
	
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" 
		hx-get="<?php echo esc_url( home_url( '/' ) ); ?>" 
		hx-target="#main-content" 
		hx-push-url="true"
		:class="currentPath === '/' ? 'text-blue-600 font-semibold' : 'text-gray-600 hover:text-gray-900'"
		class="transition-colors">
		Home
	</a>

	<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" 
		hx-get="<?php echo esc_url( home_url( '/about/' ) ); ?>" 
		hx-target="#main-content" 
		hx-push-url="true"
		:class="currentPath === '/about/' ? 'text-blue-600 font-semibold' : 'text-gray-600 hover:text-gray-900'"
		class="transition-colors">
		About
	</a>

	<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" 
		hx-get="<?php echo esc_url( home_url( '/contact/' ) ); ?>" 
		hx-target="#main-content" 
		hx-push-url="true"
		:class="currentPath === '/contact/' ? 'text-blue-600 font-semibold' : 'text-gray-600 hover:text-gray-900'"
		class="transition-colors">
		Contact
	</a>

</nav>