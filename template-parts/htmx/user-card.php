<?php
/**
 * The template part for displaying a user card in HTMX requests.
 *
 * This file is intended to be included via the `veloce_fragment` helper function, which allows it to be rendered as part of an HTMX response. It expects a `$user` object to be passed in the `$args` array, which contains the user data to display. The card includes the user's avatar, display name, email, and a button to view their profile. This template can be used in various contexts where you want to dynamically load and display user information without a full page reload.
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
	<img src="<?php echo esc_url( get_avatar_url( $user->ID ) ); ?>" class="w-12 h-12 rounded-full">
	<div>
		<h3 class="text-lg font-bold"><?php echo esc_html( $user->display_name ); ?></h3>
		<p class="text-slate-500 text-sm"><?php echo esc_html( $user->user_email ); ?></p>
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
