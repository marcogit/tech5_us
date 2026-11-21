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
 * Register theme supports and navigation menus.
 */
function tech5_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 53,
			'width'       => 188,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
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
			'primary' => __( 'Primary Navigation', 'tech5' ),
			'footer'  => __( 'Footer Navigation', 'tech5' ),
		)
	);
}
add_action( 'after_setup_theme', 'tech5_setup' );

/**
 * Enqueue Google Fonts (Montserrat, Inter, Roboto), compiled Tailwind CSS, and navigation JS.
 */
function tech5_enqueue_assets() {
	wp_enqueue_style(
		'tech5-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@400;600;700;800&family=Roboto:wght@400;500;700;800&display=swap',
		array(),
		null
	);

	$css_rel_path = '/assets/dist/css/main.css';
	$css_abs_path = get_template_directory() . $css_rel_path;
	$css_version  = file_exists( $css_abs_path ) ? filemtime( $css_abs_path ) : wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'tech5-main',
		get_template_directory_uri() . $css_rel_path,
		array( 'tech5-google-fonts' ),
		$css_version
	);

	$js_rel_path = '/assets/js/navigation.js';
	$js_abs_path = get_template_directory() . $js_rel_path;
	$js_version  = file_exists( $js_abs_path ) ? filemtime( $js_abs_path ) : wp_get_theme()->get( 'Version' );

	wp_enqueue_script(
		'tech5-navigation',
		get_template_directory_uri() . $js_rel_path,
		array(),
		$js_version,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'tech5_enqueue_assets' );
