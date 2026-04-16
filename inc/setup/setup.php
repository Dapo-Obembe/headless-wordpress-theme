<?php
/**
 * Theme setup files.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tailpress_tw_plate_setup' ) ) :

	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function tailpress_tw_plate_setup() {

		/*
		 * Let WordPress manage the document title.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 */
		add_theme_support( 'post-thumbnails' );

		/*
		 * Register navigation menus.
		 */
		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary Menu', 'tailpress' ),
				'footer'  => esc_html__( 'Footer Menu', 'tailpress' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, etc., to HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		/*
		 * Custom logo support.
		 */
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 250,
				'width'       => 500,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		/*
		 * Add theme support for selective refresh for widgets.
		 */
		add_theme_support( 'customize-selective-refresh-widgets' );
	}

endif;
add_action( 'after_setup_theme', 'tailpress_tw_plate_setup' );
