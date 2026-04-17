<?php
/**
 * THeme Update CHecker
 *
 * The only thing you should change: Your Server URL and Your-Theme-Slug in the URL and the 3rd parameter of the buildUpdateChecker function.
 *
 * @package VeloceWP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/theme-update-checker/theme-update-checker.php';

use YahnisElsts\PluginUpdateChecker\v5\PucFactory;

$my_update_checker = PucFactory::buildUpdateChecker(
	'https://www.your-server.com/updates/?action=get_metadata&slug=your-theme-slug',
	get_template_directory() . '/functions.php',
	'your-theme-slug'
);
