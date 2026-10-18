<?php
/**
 * The template for displaying all single pages
 */

get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	?>

	<!-- PAGE CONTENT + INLINE ALPINE COMPONENT -->
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'max-w-4xl mx-auto px-4 py-12' ); ?>
			x-data="pageSpecificLogic()">
		
		<header class="mb-8">
			<h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">
				<?php the_title(); ?>
			</h1>
		</header>

		<div class="prose prose-lg prose-blue max-w-none">
			<?php the_content(); ?>
		</div>

		<!-- Example of inline component logic for this specific page -->
		<div class="mt-12 p-6 bg-blue-50 rounded-lg reveal">
			<button @click="sayHello" class="bg-blue-600 text-white px-4 py-2 rounded">
				Test Alpine Component
			</button>
		</div>

	</article>

	<!-- PAGE-SPECIFIC JS -->
	<!-- HTMX will evaluate this script when it swaps the HTML in -->
	<script>
		// Use a unique function name per template, or an IIFE, to avoid global collisions
		function pageSpecificLogic() {
			return {
				sayHello() {
					alert('Hello from the <?php echo esc_js( get_the_title() ); ?> page!');
				}
			}
		}
	</script>

<?php endwhile; ?>

<?php get_footer(); ?>
