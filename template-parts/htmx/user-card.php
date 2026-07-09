<?php
/**
 * The template part for displaying a user card in HTMX requests.
 *
 * This file is intended to be included via the `veloce_fragment` helper
 * function. It expects a `$user` ARRAY (not a WP_User object) in the
 * `$args` array, built and hand-picked by the controller that calls it
 * — see inc/htmx-routes/class-htmx-load-user.php.
 *
 * Deliberately array, not object: the controller that renders this
 * fragment is public (no login required), so it only ever passes the
 * exact fields safe to show an anonymous visitor. Passing the raw
 * WP_User object here would risk a future edit accidentally printing
 * user_email or other sensitive meta. If you add a field to this
 * template, add it to the controller's $data array first — don't
 * reach for $user->whatever and assume it exists.
 *
 * @package VeloceWP
 * @author Dapo Obembe <https://www.dapoobembe.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$user = $args['user']; // Declared in the `veloce_fragment` call that includes this template.

?>

<div class="p-6 border rounded-lg shadow-sm flex items-center gap-4 bg-white">
	<img src="<?php echo esc_url( $user['avatar'] ); ?>" class="w-12 h-12 rounded-full">
	<div>
		<h3 class="text-lg font-bold"><?php echo esc_html( $user['display_name'] ); ?></h3>
		<?php if ( ! empty( $user['bio'] ) ) : ?>
			<p class="text-slate-500 text-sm"><?php echo wp_kses_post( $user['bio'] ); ?></p>
		<?php endif; ?>
	</div>

	<?php
	// NESTING: Use the UI helper INSIDE the HTMX fragment!.
	// This allows you to include static UI components (like buttons) within your dynamic HTMX responses, keeping your code organized and reusable.
	veloce_ui(
		'ui/button',
		array(
			'label' => 'View Profile',
			'type'  => 'secondary',
		)
	);
	?>
</div>
