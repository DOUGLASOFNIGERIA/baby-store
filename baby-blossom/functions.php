<?php
/**
 * Little Sprout theme setup.
 */

function little_sprout_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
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

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'little-sprout' ),
		)
	);
}
add_action( 'after_setup_theme', 'little_sprout_setup' );

function little_sprout_enqueue_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'little-sprout-style',
		get_stylesheet_uri(),
		array(),
		$theme_version
	);

	wp_enqueue_script(
		'little-sprout-storefront',
		get_template_directory_uri() . '/assets/storefront.js',
		array(),
		$theme_version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'little_sprout_enqueue_assets' );
