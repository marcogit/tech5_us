<?php
/**
 * Native WordPress Block Styles & Block Patterns for Tech5 US.
 *
 * Protocol:
 * - All reusable blocks are registered under the `Tech5` pattern category (`tech5`).
 * - Typography and styling follow Figma specs directly without custom fields.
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
	register_block_style(
		'core/group',
		array(
			'name'  => 'tech5-glass-card',
			'label' => __( 'Tech5 Glass Card', 'tech5' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'tech5-inset',
			'label' => __( 'Tech5 Side Padding', 'tech5' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'tech5-gray-box',
			'label' => __( 'Tech5 Gray Box', 'tech5' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'tech5-elevated-card',
			'label' => __( 'Tech5 Elevated Card', 'tech5' ),
		)
	);

	register_block_style(
		'core/media-text',
		array(
			'name'  => 'tech5-media-text',
			'label' => __( 'Tech5 Media & Text', 'tech5' ),
		)
	);

	register_block_style(
		'core/cover',
		array(
			'name'  => 'tech5-hero-cover',
			'label' => __( 'Tech5 Hero Cover', 'tech5' ),
		)
	);

	register_block_style(
		'core/cover',
		array(
			'name'  => 'tech5-hero-banner',
			'label' => __( 'Tech5 Hero Banner', 'tech5' ),
		)
	);
}
add_action( 'init', 'tech5_register_block_styles' );

/**
 * Helper to return an icon URL from local theme assets.
 *
 * @param string $relative_path Path inside assets/icons/ (e.g. 'domain/digital-lineup.svg').
 * @return string
 */
function tech5_get_icon_url( $relative_path ) {
	return esc_url( get_template_directory_uri() . '/assets/icons/' . ltrim( $relative_path, '/' ) );
}

/**
 * Helper: Reusable Glass Card native block markup (Figma 07 — Glass Cards / 765:8839).
 *
 * Typography (Figma):
 * - Title: Text - 16/auto (B) -> Montserrat Bold (700), 16px, line-height: normal
 * - Text:  Button/Small - 14/150 (B) -> Montserrat Bold (700), 14px, line-height: 1.5
 *
 * @param string $icon_path   Relative path inside assets/icons/ (e.g. 'domain/digital-lineup.svg').
 * @param string $title       Card heading.
 * @param string $description Card body text.
 * @return string Gutenberg block markup.
 */
function tech5_markup_glass_card( $icon_path, $title, $description ) {
	$icon_url = tech5_get_icon_url( $icon_path );

	return sprintf(
		'<!-- wp:group {"className":"tech5-glass-card is-style-tech5-glass-card","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
<div class="wp-block-group tech5-glass-card is-style-tech5-glass-card">
	<!-- wp:image {"height":"65px","scale":"contain","sizeSlug":"full","className":"tech5-glass-card-icon"} -->
	<figure class="wp-block-image size-full is-resized tech5-glass-card-icon"><img src="%1$s" alt="" style="object-fit:contain;height:65px;width:auto"/></figure>
	<!-- /wp:image -->
	<!-- wp:heading {"level":4,"className":"tech5-glass-card-title","fontFamily":"display","style":{"typography":{"fontSize":"16px","fontWeight":"700","lineHeight":"normal"}},"textColor":"secondary"} -->
	<h4 class="wp-block-heading tech5-glass-card-title has-secondary-color has-text-color has-display-font-family" style="font-size:16px;font-weight:700;line-height:normal">%2$s</h4>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"className":"tech5-glass-card-text","fontFamily":"utility","style":{"typography":{"fontSize":"14px","fontWeight":"400","lineHeight":"1.5"}},"textColor":"text-secondary"} -->
	<p class="tech5-glass-card-text has-text-secondary-color has-text-color has-utility-font-family" style="font-size:14px;font-weight:400;line-height:1.5">%3$s</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->',
		$icon_url,
		esc_html( $title ),
		esc_html( $description )
	);
}

/**
 * Register the `Tech5` pattern category and the Glass Card block pattern.
 */
function tech5_register_block_patterns() {
	register_block_pattern_category(
		'tech5',
		array( 'label' => __( 'Tech5', 'tech5' ) )
	);

	register_block_pattern(
		'tech5/glass-card',
		array(
			'title'       => __( 'Glass Card', 'tech5' ),
			'description' => __( 'Figma Glass Card (Icon + Montserrat 16px Bold Title + Roboto 14px Regular Text). 100% native editable.', 'tech5' ),
			'categories'  => array( 'tech5' ),
			'keywords'    => array( 'tech5', 'glass', 'card', 'icon', 'digital lineup' ),
			'content'     => tech5_markup_glass_card(
				'domain/digital-lineup.svg',
				'Digital Lineup:',
				'Witnesses can identify or corroborate a person of interest based on facial appearance.'
			),
		)
	);

	$placeholder_img = esc_url( get_template_directory_uri() . '/assets/icons/domain/glass-card-placeholder.svg' );

	$credential_item = function ( $title, $subtitle ) use ( $placeholder_img ) {
		return sprintf(
			'<!-- wp:tech5/credential-card -->
<div class="wp-block-tech5-credential-card tech5-credential-card"><!-- wp:image {"width":"49px","height":"48px","scale":"contain","sizeSlug":"full","className":"tech5-credential-icon"} -->
<figure class="wp-block-image size-full is-resized tech5-credential-icon"><img src="%1$s" alt="" style="object-fit:contain;width:49px;height:48px"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"tech5-credential-copy","style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
<div class="wp-block-group tech5-credential-copy"><!-- wp:heading {"level":4,"className":"tech5-credential-title","style":{"typography":{"fontSize":"12px","fontWeight":"800","lineHeight":"1.5","letterSpacing":"0.6px","textTransform":"uppercase"}},"textColor":"primary-dark","fontFamily":"display"} -->
<h4 class="wp-block-heading tech5-credential-title has-primary-dark-color has-text-color has-display-font-family" style="font-size:12px;font-weight:800;letter-spacing:0.6px;line-height:1.5;text-transform:uppercase">%2$s</h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"tech5-credential-subtitle","style":{"typography":{"fontSize":"12px","fontWeight":"400","lineHeight":"1.5","letterSpacing":"0.6px"}},"textColor":"text-secondary","fontFamily":"display"} -->
<p class="tech5-credential-subtitle has-text-secondary-color has-text-color has-display-font-family" style="font-size:12px;font-weight:400;letter-spacing:0.6px;line-height:1.5">%3$s</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:tech5/credential-card -->',
			$placeholder_img,
			esc_html( $title ),
			esc_html( $subtitle )
		);
	};

	$hero_pattern_content = sprintf(
		'<!-- wp:cover {"url":"%1$s","dimRatio":70,"align":"full","className":"is-style-tech5-hero-banner","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-style-tech5-hero-banner"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-70 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="%1$s" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"tech5-hero-banner__copy","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
<div class="wp-block-group tech5-hero-banner__copy"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Simplify the Biometric Applicant Capture Process.</h1>
<!-- /wp:heading -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">High-quality biometric enrollment technology for civil applicant processing — built for accuracy, compliance, and seamless electronic fingerprint submission.</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>TECH5 provides the biometric hardware and software behind modern applicant processing workflows. Capture livescan fingerprints, facial images, and biographic data via a guided, browser-based interface.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Contact Sales</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:tech5/hero-credentials {"align":"wide"} -->
<div class="wp-block-tech5-hero-credentials alignwide tech5-hero-credentials">%2$s%3$s%4$s%5$s</div>
<!-- /wp:tech5/hero-credentials -->',
		$placeholder_img,
		$credential_item( 'Browser-Based', 'Modern. Unified. No Client Application Software.' ),
		$credential_item( 'AWS GovCloud', 'Mission-critical availability, reliability, and security' ),
		$credential_item( 'Proven solution', 'Trusted by agencies worldwide with hundreds of deployments' ),
		$credential_item( 'NIST Top-Tier', 'Fingerprint, Face, Iris, and Tattoo Performance' )
	);

	register_block_pattern(
		'tech5/hero-banner',
		array(
			'title'       => __( 'Hero Banner', 'tech5' ),
			'description' => __( 'Full-bleed Hero Banner (Title, Subtitle, Text, Button & Background Image) + floating 4-Credential Bar.', 'tech5' ),
			'categories'  => array( 'tech5' ),
			'keywords'    => array( 'tech5', 'hero', 'banner', 'credentials', 'cover' ),
			'content'     => $hero_pattern_content,
		)
	);
}
add_action( 'init', 'tech5_register_block_patterns' );
