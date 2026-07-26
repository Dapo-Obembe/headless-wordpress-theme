<?php
/**
 * Tags and Scripts Managers
 *
 * @package VeloceWP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'wp_head',
	function () {
		$gtm_id        = get_field( 'gtm_container_id', 'option' );
		$google_tag_id = get_field( 'google_analytics_tag_id', 'option' );
		$clarity_id    = get_field( 'microsoft_clarity_id', 'option' );

		// Quick exit if neither field is populated.
		if ( empty( $gtm_id ) && empty( $google_tag_id ) && empty( $clarity_id ) ) {
			return;
		}

		// Google Tag Manager (GTM).
		if ( ! empty( $gtm_id ) ) : ?>
		<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
		new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
		j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
		'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
		})(window,document,'script','dataLayer','<?php echo esc_js( $gtm_id ); ?>');</script>
			<?php
		endif;

		// Google Tag (gtag.js for AdWords/GA4)
		if ( ! empty( $google_tag_id ) ) :
			?>
		<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_js( $google_tag_id ); ?>"></script>

		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag(){dataLayer.push(arguments);}
			gtag('js', new Date());
			gtag('config', '<?php echo esc_js( $google_tag_id ); ?>');
		</script>
			<?php
	endif;

		// Microsoft Clarity ID.
		if ( ! empty( $clarity_id ) ) :
			?>
			<script type="text/javascript">
				(function(c,l,a,r,i,t,y){
					c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
					t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
					y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
				})(window, document, "clarity", "script", "<?php echo esc_js( $clarity_id ); ?>");
			</script>
			<?php
	endif;
	},
	1
);

/**
 * Add noscript for when a user disables JS.
 */
add_action(
	'wp_body_open',
	function () {
		// Fetch the GTM ID.
		$gtm_id = get_field( 'gtm_container_id', 'option' );

		// Bail early if it's not set
		if ( empty( $gtm_id ) ) {
			return;
		}
		?>
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo esc_attr( $gtm_id ); ?>"
	height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
		<?php
	}
);
