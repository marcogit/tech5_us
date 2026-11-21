<?php
/**
 * Automatically seeds the native WordPress Guide Page ("Guía de Bloques y Secciones Modulares")
 * once if it does not exist yet, so the team can inspect and edit all modular native blocks
 * directly in Gutenberg without any custom fields.
 *
 * @package Tech5
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create the Modular Blocks & Sections Guide page if missing.
 */
function tech5_maybe_create_modular_guide_page() {
	if ( get_option( 'tech5_modular_guide_page_v1' ) ) {
		return;
	}

	$existing = get_page_by_path( 'guia-bloques' );
	if ( $existing ) {
		update_option( 'tech5_modular_guide_page_v1', (int) $existing->ID );
		return;
	}

	// Build page content strictly from our registered native block patterns.
	$registry = WP_Block_Patterns_Registry::get_instance();

	$get_pattern = static function ( $slug ) use ( $registry ) {
		$pattern = $registry->get_registered( $slug );
		return ( $pattern && ! empty( $pattern['content'] ) ) ? $pattern['content'] : '';
	};

	$intro = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"32px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:48px;padding-bottom:32px">
	<!-- wp:paragraph {"className":"overline","textColor":"accent"} -->
	<p class="overline has-accent-color has-text-color">Tech5 US · Arquitectura Modular Nativa</p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"level":1,"className":"display-lg","textColor":"secondary-dark"} -->
	<h1 class="wp-block-heading display-lg has-secondary-dark-color has-text-color">Guía de Bloques y Secciones Modulares</h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","lineHeight":"1.6"}},"textColor":"text-secondary"} -->
	<p class="has-text-secondary-color has-text-color" style="font-size:18px;line-height:1.6">Esta página está construida al 100% con <strong>bloques nativos de WordPress (Gutenberg)</strong> sin campos personalizados. Puedes abrirla en <em>Editar página</em> para modificar cualquier texto, icono o botón, insertar nuevos bloques desde <strong>+ → Patrones → Tech5</strong>, o convertir cualquier bloque/sección en un <strong>Patrón Sincronizado</strong> reutilizable en todo el sitio.</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->';

	$section_label = static function ( $eyebrow, $title, $note ) {
		return sprintf(
			'<!-- wp:group {"style":{"spacing":{"padding":{"top":"32px","bottom":"8px"},"blockGap":"6px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:32px;padding-bottom:8px">
	<!-- wp:paragraph {"className":"overline","textColor":"secondary"} -->
	<p class="overline has-secondary-color has-text-color">%1$s</p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"24px","fontWeight":"700"}},"textColor":"primary"} -->
	<h3 class="wp-block-heading has-primary-color has-text-color" style="font-size:24px;font-weight:700">%2$s</h3>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"style":{"typography":{"fontSize":"14px"}},"textColor":"text-secondary"} -->
	<p class="has-text-secondary-color has-text-color" style="font-size:14px">%3$s</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->',
			esc_html( $eyebrow ),
			esc_html( $title ),
			esc_html( $note )
		);
	};

	$components_demo = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"16px","bottom":"32px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:16px;padding-bottom:32px">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"24px","left":"24px"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column {"width":"66.66%"} -->
		<div class="wp-block-column" style="flex-basis:66.66%">' . $get_pattern( 'tech5/component-icon-text' ) . '</div>
		<!-- /wp:column -->
		<!-- wp:column {"width":"33.33%"} -->
		<div class="wp-block-column" style="flex-basis:33.33%">' . $get_pattern( 'tech5/component-credential-badge' ) . '</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->';

	$content = implode(
		"\n\n",
		array(
			$intro,
			$section_label(
				'Nivel 1 · Componentes Reutilizables (Patrones → Tech5 · Componentes Reutilizables)',
				'Átomos base: Icono + Texto y Tarjeta de Credencial',
				'Cada componente es un grupo nativo de WordPress. Se pueden duplicar, reordenar o guardar como Patrón Sincronizado.'
			),
			$components_demo,
			$section_label(
				'Nivel 2 · Sección 01 (tech5/section-credentials-grid)',
				'Grid de Credenciales (4 columnas)',
				'Compuesta por 4 instancias del componente Tarjeta de Credencial dentro de un bloque Columnas nativo.'
			),
			$get_pattern( 'tech5/section-credentials-grid' ),
			$section_label(
				'Nivel 2 · Sección 02 (tech5/section-capabilities-grid)',
				'Grid de Capacidades (Cabecera + Icono + Texto 2×2)',
				'Combina el componente Cabecera de Sección con 4 componentes Icono + Texto.'
			),
			$get_pattern( 'tech5/section-capabilities-grid' ),
			$section_label(
				'Nivel 2 · Sección 03 (tech5/section-split-feature)',
				'Sección Split 2 Columnas (Contenido + Lista de Iconos)',
				'Columna izquierda con narrativa + botón CTA y columna derecha con componentes Icono + Texto usando iconos de dominio.'
			),
			$get_pattern( 'tech5/section-split-feature' ),
			$section_label(
				'Nivel 2 · Sección 04 (tech5/section-cta-banner)',
				'Banner CTA Corporativo (Figma 765:5483)',
				'Bloque de cierre reutilizable en todas las páginas (ideal para convertir en Patrón Sincronizado global).'
			),
			$get_pattern( 'tech5/section-cta-banner' ),
		)
	);

	$page_id = wp_insert_post(
		array(
			'post_title'   => 'Guía de Bloques y Secciones Modulares',
			'post_name'    => 'guia-bloques',
			'post_content' => $content,
			'post_status'  => 'publish',
			'post_type'    => 'page',
		)
	);

	if ( $page_id && ! is_wp_error( $page_id ) ) {
		update_option( 'tech5_modular_guide_page_v1', (int) $page_id );
	}
}
add_action( 'init', 'tech5_maybe_create_modular_guide_page', 20 );

/**
 * Ensure SCF is active (when present in wp-content/plugins) and seed the static Home page
 * so front-page.php renders immediately and is editable via SCF in WP Admin.
 */
function tech5_maybe_setup_home_and_scf() {
	// Auto-activate Secure Custom Fields if installed and not yet active.
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	$scf_plugin = 'secure-custom-fields/secure-custom-fields.php';
	if ( file_exists( WP_PLUGIN_DIR . '/' . $scf_plugin ) && ! is_plugin_active( $scf_plugin ) ) {
		activate_plugin( $scf_plugin );
	}

	if ( get_option( 'tech5_home_page_seeded_v1' ) ) {
		return;
	}

	$home_page = get_page_by_path( 'home' );
	if ( ! $home_page ) {
		$home_id = wp_insert_post(
			array(
				'post_title'   => 'Home',
				'post_name'    => 'home',
				'post_content' => '',
				'post_status'  => 'publish',
				'post_type'    => 'page',
			)
		);
	} else {
		$home_id = (int) $home_page->ID;
	}

	if ( $home_id && ! is_wp_error( $home_id ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
		update_option( 'tech5_home_page_seeded_v1', $home_id );
	}
}
add_action( 'init', 'tech5_maybe_setup_home_and_scf', 15 );

/**
 * Seed all 11 Figma interior pages + Design Foundations page (idempotent, runs once).
 */
function tech5_maybe_seed_figma_pages() {
	if ( get_option( 'tech5_all_figma_pages_seeded_v1' ) ) {
		return;
	}

	$pages = array(
		array( 'slug' => 'law-enforcement', 'title' => 'Law Enforcement Solutions', 'template' => 'page-law-enforcement.php' ),
		array( 'slug' => 't5-capture', 'title' => 'T5-Capture', 'template' => 'page-t5-capture.php' ),
		array( 'slug' => 't5-identify', 'title' => 'T5-Identify', 'template' => 'page-t5-identify.php' ),
		array( 'slug' => 't5-investigative', 'title' => 'T5-Investigative', 'template' => 'page-t5-investigative.php' ),
		array( 'slug' => 'civil-applicant', 'title' => 'Civil Applicant Processing', 'template' => 'page-civil-applicant.php' ),
		array( 'slug' => 'about-us', 'title' => 'About TECH5 USA', 'template' => 'page-about-us.php' ),
		array( 'slug' => 'support', 'title' => 'Technical Support', 'template' => 'page-support.php' ),
		array( 'slug' => 'careers', 'title' => 'Careers', 'template' => 'page-careers.php' ),
		array( 'slug' => 'certifications', 'title' => 'Certifications', 'template' => 'page-certifications.php' ),
		array( 'slug' => 'events', 'title' => 'Events', 'template' => 'page-events.php' ),
		array( 'slug' => 'blog', 'title' => 'News and Blog', 'template' => 'page-blog.php' ),
		array( 'slug' => 'foundations', 'title' => 'Design Foundations & Assets', 'template' => 'page-foundations.php' ),
	);

	foreach ( $pages as $spec ) {
		$existing = get_page_by_path( $spec['slug'] );
		if ( $existing ) {
			$pid = (int) $existing->ID;
		} else {
			$pid = wp_insert_post(
				array(
					'post_title'   => $spec['title'],
					'post_name'    => $spec['slug'],
					'post_content' => '',
					'post_status'  => 'publish',
					'post_type'    => 'page',
				)
			);
		}
		if ( $pid && ! is_wp_error( $pid ) ) {
			update_post_meta( $pid, '_wp_page_template', $spec['template'] );
		}
	}

	update_option( 'tech5_all_figma_pages_seeded_v1', 1 );
}
add_action( 'init', 'tech5_maybe_seed_figma_pages', 25 );
