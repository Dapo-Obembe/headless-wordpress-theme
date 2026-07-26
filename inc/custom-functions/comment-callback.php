<?php
/**
 * Custom Comment Template
 */
function npa_comment_callback( $comment, $args, $depth ) {
	$tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
	?>
	<<?php echo $tag; ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( $args['has_children'] ? 'parent mb-6' : 'mb-6' ); ?>>
		<article id="div-comment-<?php comment_ID(); ?>" class="comment-body flex gap-4 p-4 bg-gray-50 rounded-xl border border-gray-100 transition-all hover:border-blue-200">
			
			<div class="shrink-0">
				<?php
				if ( 0 != $args['avatar_size'] ) {
					echo get_avatar( $comment, $args['avatar_size'], '', '', array( 'class' => 'rounded-full border-2 border-white shadow-sm' ) );}
				?>
			</div>

			<div class="grow">
				<header class="flex justify-between items-center mb-2">
					<div>
						<b class="text-gray-900 font-bold"><?php echo get_comment_author_link(); ?></b>
						<div class="text-xs text-gray-500">
							<a href="<?php echo esc_url( get_comment_link( $comment, $args ) ); ?>">
								<time datetime="<?php comment_time( 'c' ); ?>">
									<?php printf( __( '%1$s at %2$s', 'velocewp' ), get_comment_date(), get_comment_time() ); ?>
								</time>
							</a>
						</div>
					</div>
					
					<div class="reply">
						<?php
						comment_reply_link(
							array_merge(
								$args,
								array(
									'add_below' => 'div-comment',
									'depth'     => $depth,
									'max_depth' => $args['max_depth'],
									'before'    => '<span class="text-xs font-semibold px-3 py-1 bg-white border border-gray-200 rounded-full text-primary hover:bg-primary/80 hover:text-white transition-colors">',
									'after'     => '</span>',
								)
							)
						);
						?>
					</div>
				</header>

				<div class="comment-content text-gray-700 leading-relaxed text-sm">
					<?php if ( '0' == $comment->comment_approved ) : ?>
						<em class="text-orange-500 text-xs"><?php esc_html_e( 'Your comment is awaiting moderation.', 'velocewp' ); ?></em>
					<?php endif; ?>
					<?php comment_text(); ?>
				</div>
			</div>
		</article>
	<?php
}
