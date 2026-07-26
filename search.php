<?php
/**
 * The template for displaying Search Results pages.
 *
 * TODO: Modify to suit your UI.
 *
 * @author Dapo Obembe <https://www.dapoobembe.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="search-result-hero site-section bg-primary-deep text-white">
	<div class="container flex flex-col lg:flex-row gap-10 items-center">
		<!-- Hero Text -->
		<div class="w-full lg:w-1/2">
			<h1 class="text-3xl md:text-5xl font-bold text-white leading-tight mb-6">
				Result for: <?php echo esc_html( the_search_query() ); ?>
			</h1>
		</div>
		
	</div>
</section>


<section class="site-section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
				<?php
				$loop_index = 0;
				while ( have_posts() ) :
					the_post();
					$categories = get_the_category();
					$cat_name   = ! empty( $categories ) ? $categories[0]->name : 'Blog';

					// First post spans full width
					$article_class = ( $loop_index === 0 && ! is_paged() && ! is_category() && ! is_search() ) ? 'md:col-span-2 md:flex md:gap-6 md:items-center' : 'flex flex-col';
					$img_class     = ( $loop_index === 0 && ! is_paged() && ! is_category() && ! is_search() ) ? 'md:w-1/2 md:h-full' : 'w-full';
					$content_class = ( $loop_index === 0 && ! is_paged() && ! is_category() && ! is_search() ) ? 'md:w-1/2' : 'flex-1 flex flex-col justify-between';

					$delay = $loop_index * 100;
					?>
					
					<article data-animate="fadeInUp" data-delay="<?php echo esc_attr( $delay ); ?>ms" class="bg-white rounded shadow-sm border border-gray-100 overflow-hidden group hover:shadow-md transition-shadow <?php echo esc_attr( $article_class ); ?>">
						
						<a href="<?php echo esc_url( get_permalink() ); ?>" class="block relative aspect-[4/3] md:aspect-[3/2] overflow-hidden <?php echo esc_attr( $img_class ); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-105' ) ); ?>
							<?php else : ?>
								<div class="w-full h-full bg-[#124263] transition-transform duration-500 group-hover:scale-105"></div>
							<?php endif; ?>
							<span class="absolute bottom-4 left-4 bg-blue-900/90 backdrop-blur-sm text-white text-[10px] font-bold uppercase tracking-wider py-1 px-2.5 rounded-sm">
								<?php echo esc_html( $cat_name ); ?>
							</span>
						</a>

						<div class="p-6 <?php echo esc_attr( $content_class ); ?>">
							<div>
								<div class="flex items-center gap-3 text-xs text-gray-500 mb-3">
									<span><?php echo get_the_date(); ?></span>
									<span>&bull;</span>
									<span>5 min read</span>
								</div>
								<a href="<?php echo esc_url( get_permalink() ); ?>" class="block group-hover:text-blue-700 transition-colors">
									<h3 class="text-lg md:text-xl font-bold text-blue-950 mb-3 leading-snug">
										<?php the_title(); ?>
									</h3>
								</a>
								<p class="text-sm text-gray-600 mb-6 line-clamp-3">
									<?php echo wp_trim_words( get_the_excerpt(), 20, '...' ); ?>
								</p>
							</div>
							
							<div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100">
								<div class="flex items-center gap-2">
									<?php echo get_avatar( get_the_author_meta( 'ID' ), 32, '', '', array( 'class' => 'rounded-full' ) ); ?>
									<span class="text-sm font-semibold text-blue-950"><?php the_author(); ?></span>
								</div>
								<a href="<?php echo esc_url( get_permalink() ); ?>" class="text-blue-900 text-xs font-bold uppercase flex items-center gap-1 hover:gap-2 transition-all">
									Read <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
								</a>
							</div>
						</div>
					</article>

					<?php
					++$loop_index;
				endwhile;
				?>
			</div>

			<!-- Pagination -->
			<div class="mt-12 flex justify-center custom-pagination [&_.page-numbers]:px-4 [&_.page-numbers]:py-2 [&_.page-numbers]:border [&_.page-numbers]:border-gray-200 [&_.page-numbers]:rounded-md [&_.page-numbers]:bg-white [&_.page-numbers]:text-blue-950 [&_.page-numbers]:text-sm [&_.page-numbers]:font-medium [&_.page-numbers.current]:bg-blue-900 [&_.page-numbers.current]:text-white [&_.page-numbers.current]:border-blue-900 [&_.page-numbers]:mx-1 [&_.page-numbers:hover]:bg-blue-50">
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 2,
						'prev_text' => __( '&laquo; Prev', 'textdomain' ),
						'next_text' => __( 'Next &raquo;', 'textdomain' ),
					)
				);
				?>
			</div>

		<?php else : ?>
			<div class="bg-white p-10 rounded shadow-sm text-center flex flex-col justify-center items-center">
				<h3 class="text-2xl font-bold text-blue-950 mb-3">No results found for your query: <?php echo the_search_query(); ?> </h3>
				<p class="text-gray-600 mb-6">It looks like nothing was found at this location. Maybe try a search?</p>
				<?php get_template_part( 'template-parts/components/search-form' ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
