<?php
/**
 * Custom native Gutenberg blocks for Tech5 US under the `Tech5` block category.
 *
 * @package Tech5
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the `Tech5` block category at the top of the Blocks inserter tab.
 *
 * @param array[] $categories Existing block categories.
 * @return array[]
 */
function tech5_register_block_category( $categories ) {
	$tech5_category = array(
		'slug'  => 'tech5',
		'title' => __( 'Tech5', 'tech5' ),
		'icon'  => null,
	);

	return array_merge( array( $tech5_category ), $categories );
}
add_filter( 'block_categories_all', 'tech5_register_block_category', 10, 1 );

/**
 * Register Tech5 custom blocks and their editor script.
 */
function tech5_register_custom_blocks() {
	$js_rel_path = '/assets/js/blocks.js';
	$js_abs_path = get_template_directory() . $js_rel_path;
	$js_version  = file_exists( $js_abs_path ) ? filemtime( $js_abs_path ) : wp_get_theme()->get( 'Version' );

	wp_register_script(
		'tech5-blocks-editor',
		get_template_directory_uri() . $js_rel_path,
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components' ),
		$js_version,
		true
	);

	wp_localize_script(
		'tech5-blocks-editor',
		'tech5BlockData',
		array(
			'themeUri' => get_template_directory_uri(),
		)
	);

	register_block_type(
		'tech5/glass-card',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);

	register_block_type(
		'tech5/icon-text-item',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);

	register_block_type(
		'tech5/credential-card',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);

	register_block_type(
		'tech5/numbered-text-item',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);

	register_block_type(
		'tech5/glass-card-link',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);

	register_block_type(
		'tech5/timeline',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);

	register_block_type(
		'tech5/timeline-item',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);

	register_block_type(
		'tech5/showcase-card',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);

	register_block_type(
		'tech5/cta',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);

	register_block_type(
		'tech5/hero-credentials',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);

	register_block_type(
		'tech5/header-box',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);

	register_block_type(
		'tech5/contact-flash',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);

	register_block_type(
		'tech5/quote-box',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);

	register_block_type(
		'tech5/certification-card',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);

	register_block_type(
		'tech5/special-block-01-t5-capture',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);

	register_block_type(
		'tech5/special-block-02-t5-investigative',
		array(
			'api_version'   => 3,
			'editor_script' => 'tech5-blocks-editor',
		)
	);
}
add_action( 'init', 'tech5_register_custom_blocks' );
