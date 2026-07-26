<?php
/**
 * Comment file
 */

if ( post_password_required() ) {
	return;
}

?>

<div id="comments" class="comments-area mt-4 p-6 rounded-xl border border-gray-100 shadow-sm">

	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title text-xl lg:text-2xl mb-6">
			<?php
			$comment_count = get_comments_number();
			if ( '1' === $comment_count ) {
				printf( esc_html__( 'One thought on &ldquo;%1$s&rdquo;', 'velocewp' ), '<span>' . get_the_title() . '</span>' );
			} else {
				printf(
					esc_html( _nx( '%1$s thoughts on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', $comment_count, 'comments title', 'velocewp' ) ),
					number_format_i18n( $comment_count ),
					'<span class="font-light!">' . get_the_title() . '</span>'
				);
			}
			?>
		</h2>

		<ol class="comment-list space-y-6">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 50,
					'callback'    => 'npa_comment_callback',
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'class' => 'mt-4 flex justify-between text-primary font-medium',
			)
		);
		?>

	<?php endif; ?>

	<?php
	if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) :
		?>
		<p class="no-comments mt-4 text-gray-500 italic"><?php esc_html_e( 'Comments are closed.', 'velocewp' ); ?></p>
	<?php endif; ?>

	<?php
	$current_user = wp_get_current_user();
	$commenter    = wp_get_current_commenter();

	$comment_form_args = array(
		// Styling the "Leave a Reply" heading and the "Cancel" link.
		'title_reply'        => __( 'Join the Discussion' ),
		'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title text-2xl font-semibold mt-4 mb-4 flex items-center justify-between">',
		'title_reply_after'  => '</h3>',
		'cancel_reply_link'  => '<span class="text-xs font-medium text-red-500 hover:bg-red-50 border border-red-200 px-3 py-1 rounded-full transition-colors ml-4">' . __( 'Cancel Reply', 'velocewp' ) . '</span>',

		// Styling the "Logged in as [Admin]. Log out?" message
		'logged_in_as'       => '<p class="logged-in-as text-sm text-white mb-6 bg-primary p-3 rounded-lg border border-blue-100">' .
			sprintf(
				__( 'Logged in as <a href="%1$s" class="font-bold text-white hover:underline">%2$s</a>. <a href="%3$s" title="Log out of this account" class="text-red-600 hover:underline font-medium ml-2 uppercase text-[10px] tracking-wider">Log out?</a>', 'velocewp' ),
				get_edit_user_link(),
				$current_user->display_name,
				wp_logout_url( apply_filters( 'the_permalink', get_permalink() ) )
			) . '</p>',

		// Styling the "You must be logged in" message.
		'must_log_in'        => '<p class="must-log-in text-sm text-white mb-6 p-4 bg-gray-50 border border-gray-200 rounded-lg">' .
			sprintf(
				__( 'You must be <a href="%s" class="text-primary font-bold hover:underline">logged in</a> to post a comment.', 'velocewp' ),
				home_url( apply_filters( 'the_permalink', get_permalink() ) )
			) . '</p>',

		// Styling the Main Form Fields (Textarea and Submit).
		'class_form'         => 'space-y-4',
		'submit_button'      => '<button name="%1$s" type="submit" id="%2$s" class="bg-primary hover:bg-primary/80 text-white font-bold py-2 px-8 rounded-lg transition duration-200 cursor-pointer shadow-md %3$s">%4$s</button>',
		'comment_field'      => '<div class="comment-form-comment">
                                <label class="block text-sm font-medium text-text mb-2" for="comment">' . _x( 'Your Comment', 'noun', 'velocewp' ) . '</label>
                                <textarea id="comment" name="comment" cols="45" rows="5" class="w-full p-4 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-50 focus:border-blue-500 outline-none transition-all placeholder-gray-400" placeholder="Share your thoughts..." aria-required="true" required="required"></textarea>
                            </div>',

		// Styling Author, Email, URL fields (for logged-out users).
		'fields'             => array(
			'author'  => '<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div class="comment-form-author">
                                <label for="author" class="block text-sm font-medium text-text mb-1">' . __( 'Name', 'velocewp' ) . '</label>
                                <input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all" required="required" />
                            </div>',
			'email'   => '<div class="comment-form-email">
                                <label for="email" class="block text-sm font-medium text-text mb-1">' . __( 'Email', 'velocewp' ) . '</label>
                                <input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-bg-primary outline-none transition-all" required="required" />
                            </div>',
			// 'url'     => '<div class="comment-form-url">
			// <label for="url" class="block text-sm font-medium text-text mb-1">' . __( 'Website', 'velocewp' ) . '</label>
			// <input id="url" name="url" type="url" value="' . esc_attr( $commenter['comment_author_url'] ) . '" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-bg-primary outline-none transition-all" />
			// </div>
			// </div>',
			'cookies' => '<div class="comment-form-cookies-consent flex items-start gap-3 mb-6">
                            <input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes" class="mt-1 h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-bg-primary" />
                            <label for="wp-comment-cookies-consent" class="text-sm text-text">Save my name and email in this browser for the next time I comment.</label>
                        </div>',
		),
	);
	// if ( is_user_logged_in() ) {
		comment_form( $comment_form_args );
	// } else {
	// echo '<div class="p-4 border border-gray-500 bg-primary/10 rounded-xl text-sm my-6">';
	// echo 'Please <a href="' . esc_url( home_url( '/login/' ) ) . '" class="font-bold underline">log in</a> to drop a comment';
	// echo '</div>';
	// }

	?>
</div>
