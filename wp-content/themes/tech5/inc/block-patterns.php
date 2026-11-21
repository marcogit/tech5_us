<?php
/**
 * Modular Native WordPress Block Styles & Block Patterns for Tech5 US.
 *
 * Arquitectura en 2 niveles (100% nativa de WordPress, sin campos personalizados):
 * 1. Componentes reutilizables (categoría `tech5-components`): Icono + Texto, Credencial, Cabecera de Sección.
 * 2. Secciones modulares (categoría `tech5-sections`): compuestas por los componentes anteriores.
 *
 * @package Tech5
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Tech5 block styles on core blocks.
 */
function tech5_register_block_styles() {
	// Core Button variants (Montserrat Bold 16px, radius 8px).
	register_block_style(
		'core/button',
		array(
			'name'  => 'tech5-primary',
			'label' => __( 'Tech5 Primary (Orange)', 'tech5' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'tech5-secondary',
			'label' => __( 'Tech5 Secondary (Navy)', 'tech5' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'tech5-outline-navy',
			'label' => __( 'Tech5 Outline Navy', 'tech5' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'tech5-white',
			'label' => __( 'Tech5 White Solid', 'tech5' ),
		)
	);

	// Core Group card & section surface styles.
	register_block_style(
		'core/group',
		array(
			'name'  => 'tech5-card',
			'label' => __( 'Tech5 Card (White)', 'tech5' ),
		)
	);
	register_block_style(
		'core/group',
		array(
			'name'  => 'tech5-card-muted',
			'label' => __( 'Tech5 Card (Soft Gray)', 'tech5' ),
		)
	);
	register_block_style(
		'core/group',
		array(
			'name'  => 'tech5-cta-banner',
			'label' => __( 'Tech5 CTA Banner (Gradient)', 'tech5' ),
		)
	);
}
add_action( 'init', 'tech5_register_block_styles' );

/**
 * Helper to return an icon URL from Phase A local assets.
 *
 * @param string $relative_path Path inside assets/icons/ (e.g. 'ui/shield-check.svg').
 * @return string
 */
function tech5_get_icon_url( $relative_path ) {
	return esc_url( get_template_directory_uri() . '/assets/icons/' . ltrim( $relative_path, '/' ) );
}

/**
 * Helper: Reusable Icon + Text native block markup (used inside component pattern & sections).
 *
 * @param string $icon_path   Relative path inside assets/icons/.
 * @param string $title       Card/item heading.
 * @param string $description Card/item description.
 * @param string $card_style  Block style class (e.g. 'is-style-tech5-card' or '').
 * @return string Gutenberg block markup.
 */
function tech5_markup_icon_text( $icon_path, $title, $description, $card_style = 'is-style-tech5-card' ) {
	$icon_url   = tech5_get_icon_url( $icon_path );
	$class_attr = trim( 'tech5-icon-text ' . $card_style );

	return sprintf(
		'<!-- wp:group {"className":"%1$s","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group %1$s">
	<!-- wp:image {"width":"40px","height":"40px","scale":"contain","sizeSlug":"full","className":"tech5-icon-box shrink-0"} -->
	<figure class="wp-block-image size-full is-resized tech5-icon-box shrink-0"><img src="%2$s" alt="" style="object-fit:contain;width:40px;height:40px"/></figure>
	<!-- /wp:image -->
	<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":4,"style":{"typography":{"fontSize":"18px","fontWeight":"700"}},"textColor":"secondary-dark"} -->
		<h4 class="wp-block-heading has-secondary-dark-color has-text-color" style="font-size:18px;font-weight:700">%3$s</h4>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"16px"}},"textColor":"text-secondary"} -->
		<p class="has-text-secondary-color has-text-color" style="font-size:16px">%4$s</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->',
		esc_attr( $class_attr ),
		$icon_url,
		esc_html( $title ),
		esc_html( $description )
	);
}

/**
 * Helper: Reusable Credential Badge block markup (Platform Credentials 4-up).
 *
 * @param string $icon_path Relative path inside assets/icons/.
 * @param string $title     Badge title.
 * @param string $subtitle  Short supporting copy.
 * @return string
 */
function tech5_markup_credential_badge( $icon_path, $title, $subtitle ) {
	$icon_url = tech5_get_icon_url( $icon_path );

	return sprintf(
		'<!-- wp:group {"className":"tech5-credential-card is-style-tech5-card-muted","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
<div class="wp-block-group tech5-credential-card is-style-tech5-card-muted">
	<!-- wp:image {"width":"32px","height":"32px","scale":"contain","sizeSlug":"full","className":"tech5-icon-box-sm"} -->
	<figure class="wp-block-image size-full is-resized tech5-icon-box-sm"><img src="%1$s" alt="" style="object-fit:contain;width:32px;height:32px"/></figure>
	<!-- /wp:image -->
	<!-- wp:heading {"level":4,"style":{"typography":{"fontSize":"18px","fontWeight":"700"}},"textColor":"secondary-dark"} -->
	<h4 class="wp-block-heading has-secondary-dark-color has-text-color" style="font-size:18px;font-weight:700">%2$s</h4>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"style":{"typography":{"fontSize":"14px"}},"textColor":"text-secondary"} -->
	<p class="has-text-secondary-color has-text-color" style="font-size:14px">%3$s</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->',
		$icon_url,
		esc_html( $title ),
		esc_html( $subtitle )
	);
}

/**
 * Helper: Reusable Section Header block markup.
 *
 * @param string $overline Overline eyebrow text.
 * @param string $heading  Main H2 heading.
 * @param string $lead     Supporting paragraph.
 * @return string
 */
function tech5_markup_section_header( $overline, $heading, $lead ) {
	return sprintf(
		'<!-- wp:group {"className":"tech5-section-header","style":{"spacing":{"blockGap":"12px","margin":{"bottom":"32px"}}},"layout":{"type":"constrained","contentSize":"760px","justifyContent":"left"}} -->
<div class="wp-block-group tech5-section-header" style="margin-bottom:32px">
	<!-- wp:paragraph {"className":"overline","textColor":"accent"} -->
	<p class="overline has-accent-color has-text-color">%1$s</p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"40px","fontWeight":"700","lineHeight":"1.2"}},"textColor":"secondary-dark"} -->
	<h2 class="wp-block-heading has-secondary-dark-color has-text-color" style="font-size:40px;font-weight:700;line-height:1.2">%2$s</h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","lineHeight":"1.6"}},"textColor":"text-secondary"} -->
	<p class="has-text-secondary-color has-text-color" style="font-size:18px;line-height:1.6">%3$s</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->',
		esc_html( $overline ),
		esc_html( $heading ),
		esc_html( $lead )
	);
}

/**
 * Register Tech5 pattern categories and modular patterns.
 */
function tech5_register_block_patterns() {
	register_block_pattern_category(
		'tech5-components',
		array( 'label' => __( 'Tech5 · Componentes Reutilizables', 'tech5' ) )
	);

	register_block_pattern_category(
		'tech5-sections',
		array( 'label' => __( 'Tech5 · Secciones Modulares', 'tech5' ) )
	);

	// =========================================================================
	// NIVEL 1: COMPONENTES REUTILIZABLES (Átomos / Moléculas)
	// =========================================================================

	register_block_pattern(
		'tech5/component-icon-text',
		array(
			'title'       => __( 'Componente: Icono + Texto', 'tech5' ),
			'description' => __( 'Bloque modular reutilizable de icono SVG + título + descripción. 100% editable de forma nativa.', 'tech5' ),
			'categories'  => array( 'tech5-components' ),
			'keywords'    => array( 'icono', 'texto', 'feature', 'capability', 'card' ),
			'content'     => tech5_markup_icon_text(
				'ui/fingerprint-pattern.svg',
				'Multimodal Biometric Capture',
				'Capture fingerprints, face, and iris seamlessly from any modern browser or mobile device.'
			),
		)
	);

	register_block_pattern(
		'tech5/component-credential-badge',
		array(
			'title'       => __( 'Componente: Tarjeta de Credencial', 'tech5' ),
			'description' => __( 'Tarjeta compacta vertical de icono + título + texto corto para credenciales o métricas.', 'tech5' ),
			'categories'  => array( 'tech5-components' ),
			'keywords'    => array( 'credencial', 'badge', 'nist', 'metric' ),
			'content'     => tech5_markup_credential_badge(
				'ui/shield-check.svg',
				'NIST Top-Tier',
				'Independently evaluated top-tier accuracy across face, fingerprint, and iris.'
			),
		)
	);

	register_block_pattern(
		'tech5/component-section-header',
		array(
			'title'       => __( 'Componente: Cabecera de Sección', 'tech5' ),
			'description' => __( 'Overline + Título H2 (40px Bold) + párrafo introductorio.', 'tech5' ),
			'categories'  => array( 'tech5-components' ),
			'keywords'    => array( 'cabecera', 'titulo', 'overline', 'header' ),
			'content'     => tech5_markup_section_header(
				'Core Capabilities',
				'Built for Mission-Critical Identification',
				'Modular, browser-based biometric workflows engineered for speed, accuracy, and scale.'
			),
		)
	);

	// =========================================================================
	// NIVEL 2: SECCIONES REUTILIZABLES (Compuestas por Componentes)
	// =========================================================================

	// 1. Platform Credentials Strip (4 columns).
	$credentials_content = '<!-- wp:group {"className":"tech5-section","style":{"spacing":{"padding":{"top":"48px","bottom":"48px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group tech5-section" style="padding-top:48px;padding-bottom:48px">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"20px","left":"20px"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">' . tech5_markup_credential_badge( 'ui/globe.svg', 'Browser-Based', 'Zero client software installation required across agencies.' ) . '</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">' . tech5_markup_credential_badge( 'ui/brick-wall-shield.svg', 'AWS GovCloud', 'CJIS-ready cloud infrastructure built for public safety.' ) . '</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">' . tech5_markup_credential_badge( 'ui/trophy.svg', 'Proven Solution', 'Deployed globally for high-volume civil and criminal ID.' ) . '</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">' . tech5_markup_credential_badge( 'ui/shield-check.svg', 'NIST Top-Tier', 'Top-ranked multimodal biometric matching algorithms.' ) . '</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->';

	register_block_pattern(
		'tech5/section-credentials-grid',
		array(
			'title'       => __( 'Sección: Grid de Credenciales (4 columnas)', 'tech5' ),
			'description' => __( 'Banda de 4 credenciales basada en el componente Tarjeta de Credencial (HOME · Platform credentials).', 'tech5' ),
			'categories'  => array( 'tech5-sections' ),
			'keywords'    => array( 'credenciales', 'grid', '4 columnas', 'home' ),
			'content'     => $credentials_content,
		)
	);

	// 2. Capabilities Grid (Section Header + 2x2 Icon + Text components).
	$capabilities_content = '<!-- wp:group {"className":"tech5-section","style":{"spacing":{"padding":{"top":"64px","bottom":"64px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group tech5-section" style="padding-top:64px;padding-bottom:64px">'
		. tech5_markup_section_header(
			'Biometric Capabilities',
			'One Platform for Every Identification Workflow',
			'Compose any capabilities grid by duplicating or swapping individual Icon + Text components directly inside WordPress.'
		)
		. '<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"24px","left":"24px"},"margin":{"bottom":"24px"}}}} -->
	<div class="wp-block-columns" style="margin-bottom:24px">
		<!-- wp:column -->
		<div class="wp-block-column">' . tech5_markup_icon_text( 'ui/fingerprint-pattern.svg', 'Fast Multimodal Matching', 'Sub-second 1:N search across millions of fingerprint, face, and iris records.' ) . '</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">' . tech5_markup_icon_text( 'ui/folder-search.svg', 'Streamlined Case Review', 'Unified investigative workspace with audit trails and side-by-side verification.' ) . '</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"24px","left":"24px"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">' . tech5_markup_icon_text( 'ui/user-group.svg', 'Civil & Applicant Processing', 'High-throughput background checks and deduplication with minimal manual review.' ) . '</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">' . tech5_markup_icon_text( 'ui/file-check-corner.svg', 'Standards & Compliance', 'Built to NIST, FBI EBTS, and ISO biometric exchange standards out of the box.' ) . '</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->';

	register_block_pattern(
		'tech5/section-capabilities-grid',
		array(
			'title'       => __( 'Sección: Grid de Capacidades (Icono + Texto)', 'tech5' ),
			'description' => __( 'Cabecera de sección + cuadrícula 2×2 compuesta con el componente reutilizable Icono + Texto.', 'tech5' ),
			'categories'  => array( 'tech5-sections' ),
			'keywords'    => array( 'capacidades', 'icono', 'grid', 'features' ),
			'content'     => $capabilities_content,
		)
	);

	// 3. Split Feature Section (2 columns: Content + Stacked Icon+Text list + CTA).
	$split_content = '<!-- wp:group {"className":"tech5-section","style":{"spacing":{"padding":{"top":"64px","bottom":"64px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group tech5-section" style="padding-top:64px;padding-bottom:64px">
	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"32px","left":"48px"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:paragraph {"className":"overline","textColor":"accent"} -->
			<p class="overline has-accent-color has-text-color">Solutions · Law Enforcement</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"40px","fontWeight":"700","lineHeight":"1.2"}},"textColor":"secondary-dark"} -->
			<h2 class="wp-block-heading has-secondary-dark-color has-text-color" style="font-size:40px;font-weight:700;line-height:1.2">Accelerate Investigations with Precision</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"16px","lineHeight":"1.6"}},"textColor":"text-secondary"} -->
			<p class="has-text-secondary-color has-text-color" style="font-size:16px;line-height:1.6">Empower examiners and investigators with browser-based biometric capture, identification, and latent search tools designed for modern agencies.</p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"24px"}}}} -->
			<div class="wp-block-buttons" style="margin-top:24px">
				<!-- wp:button {"className":"is-style-tech5-primary"} -->
				<div class="wp-block-button is-style-tech5-primary"><a class="wp-block-button__link wp-element-button" href="#law-enforcement">Learn More</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group">'
		. tech5_markup_icon_text( 'domain/officer.svg', 'Officer-Ready Field Capture', 'Rapid mobile and desktop biometric enrollment without proprietary hardware lock-in.', 'is-style-tech5-card-muted' )
		. tech5_markup_icon_text( 'domain/investigation.svg', 'Latent & Investigative Search', 'Uncover leads faster with high-accuracy multi-biometric candidate lists.', 'is-style-tech5-card-muted' )
		. tech5_markup_icon_text( 'domain/database.svg', 'Scalable Agency Databases', 'Deploy on-premise or in AWS GovCloud with full agency data sovereignty.', 'is-style-tech5-card-muted' )
		. '</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->';

	register_block_pattern(
		'tech5/section-split-feature',
		array(
			'title'       => __( 'Sección: Split 2 Columnas (Contenido + Lista de Iconos)', 'tech5' ),
			'description' => __( 'Sección modular de 2 columnas combinando texto/CTA y componentes reutilizables de Icono + Texto.', 'tech5' ),
			'categories'  => array( 'tech5-sections' ),
			'keywords'    => array( 'split', 'dos columnas', 'soluciones', 'law enforcement' ),
			'content'     => $split_content,
		)
	);

	// 4. Corporate CTA Banner (exact Figma 765:5483: 1184px max, rounded 24px, #003148 -> #006767 gradient).
	$cta_content = '<!-- wp:group {"className":"tech5-section","style":{"spacing":{"padding":{"top":"40px","bottom":"40px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group tech5-section" style="padding-top:40px;padding-bottom:40px">
	<!-- wp:group {"className":"is-style-tech5-cta-banner","layout":{"type":"constrained","contentSize":"760px","justifyContent":"left"}} -->
	<div class="wp-block-group is-style-tech5-cta-banner">
		<!-- wp:heading {"level":2,"className":"h1-extrabold","textColor":"surface"} -->
		<h2 class="wp-block-heading h1-extrabold has-surface-color has-text-color">Ready to Modernize Your Biometric Workflow?</h2>
		<!-- /wp:heading -->
		<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"28px"}}}} -->
		<div class="wp-block-buttons" style="margin-top:28px">
			<!-- wp:button {"className":"is-style-tech5-secondary"} -->
			<div class="wp-block-button is-style-tech5-secondary"><a class="wp-block-button__link wp-element-button" href="#contact-sales">Contact TECH5</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->';

	register_block_pattern(
		'tech5/section-cta-banner',
		array(
			'title'       => __( 'Sección: Banner CTA Corporativo', 'tech5' ),
			'description' => __( 'Banner CTA oficial de Figma (765:5483) con gradiente Navy → Teal, bordes 24px y botón editable.', 'tech5' ),
			'categories'  => array( 'tech5-sections' ),
			'keywords'    => array( 'cta', 'banner', 'contacto', 'gradiente' ),
			'content'     => $cta_content,
		)
	);
}
add_action( 'init', 'tech5_register_block_patterns' );
