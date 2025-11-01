<?php
/**
 * Share Buttons UI
 *
 * @param   array $social_platforms  The social buttons proprties.
 * @package  TailPress
 *
 * @author Dapo Obembe
 *
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get post data once.
$post_link  = rawurlencode( get_permalink() );
$post_title = rawurlencode( get_the_title() );

// Social platforms configuration.
$social_platforms = array(
	'twitter'  => array(
		'url'   => "https://twitter.com/share?url={$post_link}&text={$post_title}",
		'class' => 'bg-twitter text-white',
		'title' => 'Share to Twitter',
	),
	'facebook' => array(
		'url'   => "https://www.facebook.com/sharer/sharer.php?u={$post_link}",
		'class' => 'bg-facebook text-white',
		'title' => 'Share to Facebook',
	),
	'whatsapp' => array(
		'url'   => "https://api.whatsapp.com/send?text={$post_title} {$post_link}",
		'class' => 'bg-whatsapp !text-white',
		'title' => 'Share to WhatsApp',
	),
	'linkedin' => array(
		'url'   => "https://www.linkedin.com/sharing/share-offsite/?url={$post_link}",
		'class' => 'bg-linkedin text-white',
		'title' => 'Share to LinkedIn',
	),
);
?>

<div class="post-share flex flex-nowrap items-center gap-8">
	<div class="post-share__toggle">
		<span class="font-bold"><?php esc_html_e( 'SHARE:', 'tailpress' ); ?></span>
	</div>
	<div class="post-share__buttons flex flex-wrap gap-4 items-center">
		<?php foreach ( $social_platforms as $platform => $data ) : ?>
			<a href="<?php echo esc_url( $data['url'] ); ?>" 
				target="_blank" 
				rel="nofollow noopener noreferrer" 
				class="<?php echo esc_attr( "{$platform} {$data['class']} p-1 rounded-lg" ); ?>" 
				title="<?php echo esc_attr( $data['title'] ); ?>">
				<?php
				echo the_svg(
					$platform,
					array(
						'title'  => 'Share to ' . $platform,
						'width'  => 24,
						'height' => 24,
					)
				);
				?>
			</a>
		<?php endforeach; ?>
	</div>
</div>
