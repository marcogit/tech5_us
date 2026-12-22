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
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/dist/css/main.css' );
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
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@400;500;600;700;800&family=Roboto:wght@400;500;700;800&display=swap',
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

	$anim_rel_path = '/assets/js/animations.js';
	$anim_abs_path = get_template_directory() . $anim_rel_path;
	$anim_version  = file_exists( $anim_abs_path ) ? filemtime( $anim_abs_path ) : wp_get_theme()->get( 'Version' );

	wp_enqueue_script(
		'tech5-animations',
		get_template_directory_uri() . $anim_rel_path,
		array(),
		$anim_version,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'tech5_enqueue_assets' );

/**
 * Render an inline SVG icon from wp-content/themes/tech5/assets/icons/.
 *
 * Example: echo tech5_icon( 'ui/shield-check', 'w-6 h-6 text-accent' );
 *
 * @param string $name  Relative icon path without .svg extension (e.g. 'ui/search', 'domain/officer', 'social/linkedin').
 * @param string $class Optional Tailwind CSS classes added to the <svg> element.
 * @param array  $attrs Optional extra HTML attributes (e.g. array( 'aria-label' => 'Search' )).
 * @return string Inline SVG markup or empty string if not found.
 */
function tech5_icon( $name, $class = 'w-6 h-6', $attrs = array() ) {
	$clean_name = preg_replace( '/[^a-zA-Z0-9\/_-]/', '', (string) $name );
	$clean_name = ltrim( str_replace( '..', '', $clean_name ), '/' );
	$icon_path  = get_template_directory() . '/assets/icons/' . $clean_name . '.svg';

	if ( ! file_exists( $icon_path ) ) {
		return '';
	}

	$svg = file_get_contents( $icon_path );
	if ( ! $svg ) {
		return '';
	}

	// Strip XML declaration and comments if present.
	$svg = preg_replace( '/<\?xml[^>]*\?>|<!--[\s\S]*?-->/', '', $svg );

	$extra_attrs = '';
	if ( ! empty( $class ) ) {
		$extra_attrs .= ' class="' . esc_attr( $class ) . '"';
	}
	if ( ! isset( $attrs['aria-label'] ) && ! isset( $attrs['aria-hidden'] ) ) {
		$attrs['aria-hidden'] = 'true';
	}
	foreach ( $attrs as $key => $value ) {
		$extra_attrs .= ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
	}

	// Inject classes and attributes onto the root <svg> tag.
	$svg = preg_replace( '/<svg\b([^>]*)>/i', '<svg$1' . $extra_attrs . '>', $svg, 1 );

	return trim( $svg );
}

/**
 * Return the URL of a Phase B vector graphic from wp-content/themes/tech5/assets/graphics/.
 *
 * Example: echo esc_url( tech5_graphic_url( 'biometrics/fingerprint' ) );
 *
 * @param string $name Relative graphic path without .svg extension (e.g. 'biometrics/fingerprint', 'hero/biometric-ecosystem').
 * @return string URL or empty string if file does not exist.
 */
function tech5_graphic_url( $name ) {
	$clean_name   = preg_replace( '/[^a-zA-Z0-9\/_-]/', '', (string) $name );
	$clean_name   = ltrim( str_replace( '..', '', $clean_name ), '/' );
	$graphic_path = get_template_directory() . '/assets/graphics/' . $clean_name . '.svg';

	if ( ! file_exists( $graphic_path ) ) {
		return '';
	}

	return get_template_directory_uri() . '/assets/graphics/' . $clean_name . '.svg';
}

/**
 * Enqueue Google Fonts inside the Gutenberg block editor so editor typography matches frontend.
 */
function tech5_enqueue_editor_fonts() {
	wp_enqueue_style(
		'tech5-editor-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@400;500;600;700;800&family=Roboto:wght@400;500;700;800&display=swap',
		array(),
		null
	);
}
add_action( 'enqueue_block_editor_assets', 'tech5_enqueue_editor_fonts' );

/**
 * Resolve a page permalink by slug safely (works with both Plain and Pretty permalinks).
 *
 * @param string $slug     Page slug (e.g. 'guia-bloques', 'foundations').
 * @param string $fallback Fallback URL/anchor if page is not found.
 * @return string
 */
function tech5_page_url( $slug, $fallback = '#' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return $fallback;
}

/**
 * Allow SVG uploads in the WordPress Media Library for Tech5 icons and graphics.
 *
 * @param array $mimes Allowed MIME types.
 * @return array
 */
function tech5_allow_svg_uploads( $mimes ) {
	$mimes['svg']  = 'image/svg+xml';
	$mimes['svgz'] = 'image/svg+xml';
	return $mimes;
}
add_filter( 'upload_mimes', 'tech5_allow_svg_uploads' );

/**
 * Rewrite hardcoded local/staging asset & upload URLs to the active environment's home_url().
 * Allows the shared remote database to serve images cleanly on both localhost and Railway staging.
 *
 * @param string $content Content or URL string.
 * @return string
 */
function tech5_normalize_environment_urls( $content ) {
	if ( ! is_string( $content ) || '' === $content ) {
		return $content;
	}

	$current_base = rtrim( home_url(), '/' );
	$known_bases  = array(
		'http://localhost:8080',
		'https://localhost:8080',
		'http://127.0.0.1:8080',
		'https://127.0.0.1:8080',
		'http://wordpress-staging-a43357b3.up.railway.app',
		'https://wordpress-staging-a43357b3.up.railway.app',
	);

	foreach ( $known_bases as $base ) {
		if ( $base !== $current_base && false !== strpos( $content, $base . '/wp-content/' ) ) {
			$content = str_replace( $base . '/wp-content/', $current_base . '/wp-content/', $content );
		}
	}

	return $content;
}
add_filter( 'the_content', 'tech5_normalize_environment_urls', 20 );
add_filter( 'render_block', 'tech5_normalize_environment_urls', 20 );
add_filter( 'wp_get_attachment_url', 'tech5_normalize_environment_urls', 20 );
add_filter(
	'wp_calculate_image_srcset',
	function ( $sources ) {
		if ( is_array( $sources ) ) {
			foreach ( $sources as &$source ) {
				if ( isset( $source['url'] ) ) {
					$source['url'] = tech5_normalize_environment_urls( $source['url'] );
				}
			}
		}
		return $sources;
	},
	20
);

// Modular native block styles, patterns, blog feed, and private site gate.
require_once get_template_directory() . '/inc/private-site.php';
require_once get_template_directory() . '/inc/blocks.php';
require_once get_template_directory() . '/inc/block-patterns.php';
require_once get_template_directory() . '/inc/blog.php';
require_once get_template_directory() . '/inc/events.php';
require_once get_template_directory() . '/inc/careers.php';

/**
 * Output TECH5 favicons across frontend, login, and admin screens.
 */
function tech5_output_favicons() {
	$fav_uri = get_template_directory_uri() . '/assets/images/favicon';
	?>
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( $fav_uri . '/apple-touch-icon.png' ); ?>">
	<link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url( $fav_uri . '/favicon-32x32.png' ); ?>">
	<link rel="icon" type="image/png" sizes="16x16" href="<?php echo esc_url( $fav_uri . '/favicon-16x16.png' ); ?>">
	<link rel="manifest" href="<?php echo esc_url( $fav_uri . '/site.webmanifest' ); ?>">
	<link rel="mask-icon" href="<?php echo esc_url( $fav_uri . '/safari-pinned-tab.svg' ); ?>" color="#173a67">
	<link rel="shortcut icon" href="<?php echo esc_url( $fav_uri . '/favicon.ico' ); ?>">
	<meta name="theme-color" content="#ffffff">
	<?php
}
add_action( 'wp_head', 'tech5_output_favicons', 2 );
add_action( 'admin_head', 'tech5_output_favicons', 2 );
add_action( 'login_head', 'tech5_output_favicons', 2 );

/**
 * Build a 2-level navigation array from a WordPress Menu location, with fallback.
 *
 * @param string $location Registered menu location slug ('primary' or 'footer').
 * @param array  $fallback Fallback array of ['label' => ..., 'url' => ..., 'children' => ...].
 * @return array
 */
function tech5_get_menu_tree( $location, $fallback = array() ) {
	if ( ! has_nav_menu( $location ) ) {
		return $fallback;
	}

	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return $fallback;
	}

	$raw_items = wp_get_nav_menu_items( $locations[ $location ] );
	if ( empty( $raw_items ) || is_wp_error( $raw_items ) ) {
		return $fallback;
	}

	$by_id = array();
	$tree  = array();

	foreach ( $raw_items as $item ) {
		$by_id[ $item->ID ] = array(
			'label'    => $item->title,
			'url'      => $item->url,
			'target'   => ! empty( $item->target ) ? $item->target : '',
			'children' => array(),
			'parent'   => (int) $item->menu_item_parent,
		);
	}

	foreach ( $by_id as $id => &$node ) {
		$parent_id = $node['parent'];
		if ( $parent_id && isset( $by_id[ $parent_id ] ) ) {
			$by_id[ $parent_id ]['children'][] = &$node;
		} else {
			$tree[] = &$node;
		}
	}
	unset( $node );

	return ! empty( $tree ) ? $tree : $fallback;
}

require_once get_template_directory() . '/inc/customizer.php';
