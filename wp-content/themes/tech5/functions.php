<?php
/**
 * Tech5 US theme setup and asset loading.
 *
 * @package Tech5
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register minimal theme supports.
 */
function tech5_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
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
}
add_action( 'after_setup_theme', 'tech5_setup' );

/**
 * Enqueue Google Fonts (Montserrat, Inter, Roboto) and compiled Tailwind CSS.
 */
function tech5_enqueue_assets() {
	// Google Fonts defined in Figma (01 Foundations / 07 Developer Handoff).
	wp_enqueue_style(
		'tech5-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@400;600;700;800&family=Roboto:wght@400;500;700;800&display=swap',
		array(),
		null
	);

	// Compiled Tailwind CSS v4 bundle.
	$css_rel_path = '/assets/dist/css/main.css';
	$css_abs_path = get_template_directory() . $css_rel_path;
	$css_version  = file_exists( $css_abs_path ) ? filemtime( $css_abs_path ) : wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'tech5-main',
		get_template_directory_uri() . $css_rel_path,
		array( 'tech5-google-fonts' ),
		$css_version
	);
}
add_action( 'wp_enqueue_scripts', 'tech5_enqueue_assets' );
