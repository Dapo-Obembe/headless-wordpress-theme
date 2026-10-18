<?php
/**
 * Chart
 */


get_header(); ?>

<div x-data="heavyPageLogic()">
	<!-- Shows while Vite downloads the JS chunk -->
	<div x-show="isLoading" class="p-4 bg-gray-100 rounded">
		Loading heavy assets...
	</div>
	
	<!-- Shows when the JS chunk is ready -->
	<div x-show="!isLoading" style="display:none;">
		<canvas id="myChart"></canvas>
		<p>The heavy logic is now running.</p>
	</div>

</div>

<?php
get_footer();