<?php
/**
 * Component: Button
 *
 * @package TailPress
 *
 * @author Dapo Obembe <https://www.dapoobembe.com>
 * @since 2025
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Outputs a styled HTML anchor tag functioning as a button with optional icon support.
 *
 * Supports predefined styling variants (`primary`, `secondary`, `custom`) and allows
 * appending additional custom classes. Escapes both URL and text content for safety.
 * Optionally includes SVG icons before or after the button text.
 *
 * @param string $text          The button text to display.
 * @param string $url           The URL the button should link to. Defaults to '#'.
 * @param string $variant       The style variant of the button. Accepts 'primary', 'secondary', or 'custom'. Defaults to 'primary'.
 * @param string $classes       Additional CSS classes to append. Optional.
 * @param array  $icon_args     Optional. Array of icon configuration:
 *                              - 'name' (string): The icon filename (without .svg extension)
 *                              - 'position' (string): 'before' or 'after'. Defaults to 'before'
 *                              - 'class' (string): Additional CSS classes for the icon.
 *                              - 'width' (string): Icon width.
 *                              - 'height' (string): Icon height.
 *
 * @return string HTML markup for the button.
 */
function tailpress_button( $text, $url = '#', $variant = 'primary', $classes = '', $icon_args = array() ) {
	// Button variants.
	$variants = array(
		'primary'   => 'primary-button',
		'secondary' => 'secondary-button',
		'custom'    => 'py-2 px-8 rounded-full whitespace-nowrap relative z-0',
	);

	// Use admin-safe URL if in the admin area.
	if ( is_admin() ) {
		$url = '#';
	}

	// Check if variant exists, otherwise use the primary as default.
	$variant_classes = $variants[ $variant ] ?? $variants['primary'];

	// Parse icon arguments.
	$icon_defaults = array(
		'name'     => '',
		'position' => 'before',
		'class'    => '',
		'width'    => '',
		'height'   => '',
	);

	$icon_args = wp_parse_args( $icon_args, $icon_defaults );

	// Generate icon markup if icon name is provided.
	$icon_html = '';
	if ( ! empty( $icon_args['name'] ) ) {
		$svg_args = array(
			'class'  => $icon_args['class'],
			'width'  => $icon_args['width'],
			'height' => $icon_args['height'],
			'role'   => 'img',
		);

		$icon_html = the_svg( $icon_args['name'], $svg_args );
	}

	// Build button content based on icon position.
	$button_content = '';
	if ( ! empty( $icon_html ) ) {
		if ( 'after' === $icon_args['position'] ) {
			$button_content = esc_html( $text ) . ' ' . $icon_html;
		} else {
			$button_content = $icon_html . ' ' . esc_html( $text );
		}
	} else {
		$button_content = esc_html( $text );
	}

	return sprintf(
		"<a href='%s' role='button' class='%s %s'>%s</a>",
		esc_url( $url ),
		$variant_classes,
		esc_attr( $classes ),
		$button_content
	);
}

/**
 * HOW TO USE:
 *
 * BASIC USAGE (without icon):
 * <?php echo tailpress_button( 'Click Me', 'https://example.com', 'primary', 'custom-class' ); ?>
 *
 * WITH ICON BEFORE TEXT:
 * <?php
 * echo tailpress_button(
 *     'Download',
 *     'https://example.com/download',
 *     'primary',
 *     'inline-flex items-center gap-2',
 *     array(
 *         'name'   => 'download',
 *         'class'  => 'w-5 h-5',
 *         'width'  => '20',
 *         'height' => '20',
 *     )
 * );
 * ?>
 *
 * WITH ICON AFTER TEXT:
 * <?php
 * echo tailpress_button(
 *     'Next',
 *     '/next-page',
 *     'secondary',
 *     'inline-flex items-center gap-2',
 *     array(
 *         'name'     => 'arrow-right',
 *         'position' => 'after',
 *         'class'    => 'w-4 h-4',
 *     )
 * );
 * ?>
 *
 * ICON ONLY (empty text):
 * <?php
 * echo tailpress_button(
 *     '',
 *     '/settings',
 *     'custom',
 *     'p-2',
 *     array(
 *         'name'   => 'settings',
 *         'class'  => 'w-6 h-6',
 *     )
 * );
 * ?>
 *
 * Happy coding!!!
 */