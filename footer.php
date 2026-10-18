<?php
/**
 * The template for displaying the footer
 */

// HTMX INTERCEPTOR
$is_htmx = isset( $_SERVER['HTTP_HX_REQUEST'] ) && $_SERVER['HTTP_HX_REQUEST'] === 'true';
if ( $is_htmx ) {
	echo '</div></main></body></html>';
	return;
}
?>
	</main> <!-- Closes #main-content from header.php -->

	<footer class="bg-gray-900 text-white py-12 mt-20">
		<div class="max-w-7xl mx-auto px-4 text-center">
			<p>&copy; <?php echo date( 'Y' ); ?> LearnWP. All rights reserved.</p>
		</div>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>