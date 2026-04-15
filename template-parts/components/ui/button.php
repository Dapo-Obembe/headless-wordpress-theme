<?php
/**
 * VeloceWP Button Component
 * Handles both Anchor Tags and Buttons
 *
 * This template part is designed to be flexible for use in both static UI components and dynamic HTMX fragments. It accepts parameters for label, URL, type, additional classes, and custom attributes, allowing it to adapt to various use cases across the theme. Whether you're rendering a button on the initial page load or including it within an HTMX response, this component can handle both scenarios seamlessly.
 *
 * Parameters:
 * - label (string): The text to display on the button.
 * - url (string, optional): If provided, the component will render as an anchor tag (<a>) instead of a button.
 * - type (string, optional): The style variant of the button (e.g., 'primary', 'secondary', 'outline', 'ghost'). Defaults to 'primary'.
 * - class (string, optional): Additional Tailwind CSS classes to apply to the button for further customization.
 * - attr (string, optional): Custom attributes for HTMX or ARIA, allowing for enhanced interactivity and accessibility.
 * Style Map:
 * - primary: Blue background with white text, suitable for main actions.
 * - secondary: Dark background with white text, suitable for secondary actions.
 * - outline: Transparent background with colored border and text.
 * - ghost: Transparent background with subtle hover effect.
 * Usage:
 * - Static UI: `veloce_ui( 'ui/button', array( 'label' => 'Click Me', 'type' => 'primary' ) );`
 * - HTMX Fragment: `veloce_fragment( 'ui/button', array( 'label' => 'Load More', 'type' => 'outline', 'attr' => 'hx-get="/load-more" hx-target="#content"' ), false );`
 * This component is designed to be reusable and adaptable, making it a core part of the VeloceWP design system for buttons and links throughout the theme.
 *
 * @package VeloceWP
 * @author Dapo Obembe <https://www.dapoobembe.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$label       = $args['label'] ?? 'Click Me';
$url         = $args['url'] ?? null; // If this exists, it's an <a> tag.
$button_type = $args['type'] ?? 'primary'; // primary, secondary, outline.
$classes     = $args['class'] ?? ''; // Extra Tailwind classes.
$attr        = $args['attr'] ?? ''; // For HTMX or Aria attributes.
$icon        = $args['icon'] ?? null; // Name of the SVG file/icon.
$icon_pos    = $args['icon_pos'] ?? 'left'; // left or right.


// Define Style Map.
$styles = array(
	'primary'   => 'bg-blue-600 text-white hover:bg-blue-700 border-transparent',
	'secondary' => 'bg-slate-800 text-white hover:bg-slate-900 border-transparent',
	'outline'   => 'bg-transparent text-blue-600 border-blue-600 hover:bg-blue-50',
	'ghost'     => 'bg-transparent text-slate-600 hover:bg-slate-100 border-transparent',
);

$base_styles = 'inline-flex items-center justify-center px-6 py-2 rounded-lg font-bold border-2 transition-all duration-200 gap-2 ' . $styles[ $button_type ];

$button_tag = $url ? 'a' : 'button';
$href       = $url ? 'href="' . esc_url( $url ) . '"' : 'type="button"';

?>

<<?php echo $button_tag; ?> 
	<?php echo $href; ?> 
	class="<?php echo esc_attr( $base_styles . ' ' . $classes ); ?>"
	<?php echo $attr; ?>
>
	<?php
	// Render icon on the left.
	if ( $icon && 'left' === $icon_pos ) {
		// We MUST echo it because the_svg() returns a string.
		echo the_svg( $icon, array( 'class' => 'w-5 h-5' ) );
	}
	?>

	<span><?php echo esc_html( $label ); ?></span>

	<?php
	// Render icon on the right.
	if ( $icon && 'right' === $icon_pos ) {
		echo the_svg( $icon, array( 'class' => 'w-5 h-5' ) );
	}
	?>
</<?php echo $button_tag; ?>>
