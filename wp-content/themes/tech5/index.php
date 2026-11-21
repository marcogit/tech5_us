<?php
/**
 * Base template — Tech5 US Design Foundations & Style Guide.
 *
 * Documenta en vivo los tokens base extraídos de Figma (Tech5-Website2026):
 * colores, escala tipográfica, botones (variantes y estados), espaciados,
 * radios, sombras y grid/breakpoints.
 *
 * @package Tech5
 */

get_header();

$color_groups = array(
	'Primary' => array(
		array( 'name' => 'Default', 'hex' => '#1B3A6A', 'var' => '--color-primary', 'tw' => 'bg-primary' ),
		array( 'name' => 'Dark', 'hex' => '#0F172A', 'var' => '--color-primary-dark', 'tw' => 'bg-primary-dark' ),
		array( 'name' => 'Light', 'hex' => '#173A67', 'var' => '--color-primary-light', 'tw' => 'bg-primary-light' ),
		array( 'name' => '50', 'hex' => '#DDE7F2', 'var' => '--color-primary-50', 'tw' => 'bg-primary-50', 'bordered' => true ),
	),
	'Secondary' => array(
		array( 'name' => 'Default', 'hex' => '#006767', 'var' => '--color-secondary', 'tw' => 'bg-secondary' ),
		array( 'name' => 'Dark', 'hex' => '#003148', 'var' => '--color-secondary-dark', 'tw' => 'bg-secondary-dark' ),
		array( 'name' => 'Light', 'hex' => '#00A6A6', 'var' => '--color-secondary-light', 'tw' => 'bg-secondary-light' ),
	),
	'Accent' => array(
		array( 'name' => 'Default', 'hex' => '#FF6A13', 'var' => '--color-accent', 'tw' => 'bg-accent' ),
		array( 'name' => 'Dark (Hover)', 'hex' => '#F26522', 'var' => '--color-accent-dark', 'tw' => 'bg-accent-dark' ),
		array( 'name' => 'Pressed', 'hex' => '#CB673A', 'var' => '--color-accent-pressed', 'tw' => 'bg-accent-pressed' ),
	),
	'Interactive' => array(
		array( 'name' => 'Default', 'hex' => '#2563EB', 'var' => '--color-interactive', 'tw' => 'bg-interactive' ),
		array( 'name' => 'Dark', 'hex' => '#1F4A8A', 'var' => '--color-interactive-dark', 'tw' => 'bg-interactive-dark' ),
		array( 'name' => 'Light', 'hex' => '#2D7FF9', 'var' => '--color-interactive-light', 'tw' => 'bg-interactive-light' ),
	),
	'Semantic' => array(
		array( 'name' => 'Success', 'hex' => '#006767', 'var' => '--color-success', 'tw' => 'bg-success' ),
		array( 'name' => 'Warning', 'hex' => '#FF6A13', 'var' => '--color-warning', 'tw' => 'bg-warning' ),
		array( 'name' => 'Error', 'hex' => '#DC2626', 'var' => '--color-error', 'tw' => 'bg-error' ),
		array( 'name' => 'Info', 'hex' => '#2563EB', 'var' => '--color-info', 'tw' => 'bg-info' ),
	),
	'Surface' => array(
		array( 'name' => 'Default', 'hex' => '#FFFFFF', 'var' => '--color-surface', 'tw' => 'bg-surface', 'bordered' => true ),
		array( 'name' => 'Secondary', 'hex' => '#FBFBFD', 'var' => '--color-surface-secondary', 'tw' => 'bg-surface-secondary', 'bordered' => true ),
		array( 'name' => 'Tertiary', 'hex' => '#F6F8FA', 'var' => '--color-surface-tertiary', 'tw' => 'bg-surface-tertiary', 'bordered' => true ),
		array( 'name' => 'Muted', 'hex' => '#F5F5F5', 'var' => '--color-surface-muted', 'tw' => 'bg-surface-muted', 'bordered' => true ),
	),
	'Text' => array(
		array( 'name' => 'Primary', 'hex' => '#0F172A', 'var' => '--color-text-primary', 'tw' => 'bg-text-primary' ),
		array( 'name' => 'Secondary', 'hex' => '#334155', 'var' => '--color-text-secondary', 'tw' => 'bg-text-secondary' ),
		array( 'name' => 'Tertiary', 'hex' => '#3C3C3B', 'var' => '--color-text-tertiary', 'tw' => 'bg-text-tertiary' ),
		array( 'name' => 'Disabled', 'hex' => '#848A8A', 'var' => '--color-text-disabled', 'tw' => 'bg-text-disabled' ),
		array( 'name' => 'Inverse', 'hex' => '#FFFFFF', 'var' => '--color-text-inverse', 'tw' => 'bg-text-inverse', 'bordered' => true ),
	),
	'Border & Divider' => array(
		array( 'name' => 'Default', 'hex' => '#E2E2E2', 'var' => '--color-border', 'tw' => 'bg-border', 'bordered' => true ),
		array( 'name' => 'Subtle', 'hex' => '#DDE7F2', 'var' => '--color-border-subtle', 'tw' => 'bg-border-subtle', 'bordered' => true ),
		array( 'name' => 'Strong', 'hex' => '#D9D9D9', 'var' => '--color-border-strong', 'tw' => 'bg-border-strong', 'bordered' => true ),
		array( 'name' => 'Divider', 'hex' => '#DFDFDF', 'var' => '--color-divider', 'tw' => 'bg-divider', 'bordered' => true ),
	),
);

$typography_scale = array(
	array( 'name' => 'Display XL', 'class' => 'display-xl', 'spec' => 'Montserrat · 800 · 56px / 1.2 · -0.02em', 'sample' => 'The quick brown fox' ),
	array( 'name' => 'Display Large', 'class' => 'display-lg', 'spec' => 'Montserrat · 800 · 48px / 1.2 · -0.015em', 'sample' => 'The quick brown fox' ),
	array( 'name' => 'Display Medium', 'class' => 'display-md', 'spec' => 'Montserrat · 700 · 44px / 1.2 · -0.01em', 'sample' => 'The quick brown fox' ),
	array( 'name' => 'Heading 1 (Production)', 'class' => 'h1', 'spec' => 'Montserrat · 700 · 40px / 1.2', 'sample' => 'The quick brown fox' ),
	array( 'name' => 'Heading 1 ExtraBold (CTA)', 'class' => 'h1-extrabold', 'spec' => 'Montserrat · 800 · 40px / 1.2', 'sample' => 'The quick brown fox' ),
	array( 'name' => 'Heading 2', 'class' => 'h2', 'spec' => 'Montserrat · 700 · 36px / 1.3', 'sample' => 'The quick brown fox' ),
	array( 'name' => 'Heading 3', 'class' => 'h3', 'spec' => 'Inter · 800 · 32px / 1.3', 'sample' => 'The quick brown fox' ),
	array( 'name' => 'Heading 4', 'class' => 'h4', 'spec' => 'Montserrat · 700 · 22px / 1.4', 'sample' => 'The quick brown fox' ),
	array( 'name' => 'Heading 5', 'class' => 'h5', 'spec' => 'Montserrat · 700 · 18px / 1.4', 'sample' => 'The quick brown fox' ),
	array( 'name' => 'Heading 6', 'class' => 'h6', 'spec' => 'Montserrat · 600 · 16px / 1.4', 'sample' => 'The quick brown fox' ),
	array( 'name' => 'Subheader / Body Large', 'class' => 'body-lg', 'spec' => 'Montserrat · 400 · 20px / 1.5', 'sample' => 'The quick brown fox jumps over the lazy dog.' ),
	array( 'name' => 'Titles / Body Lead', 'class' => 'body', 'spec' => 'Montserrat · 400 · 18px / 1.6', 'sample' => 'The quick brown fox jumps over the lazy dog.' ),
	array( 'name' => 'Body Default (Text)', 'class' => 'body-sm', 'spec' => 'Montserrat · 400 · 16px / 1.5', 'sample' => 'The quick brown fox jumps over the lazy dog.' ),
	array( 'name' => 'Caption', 'class' => 'caption', 'spec' => 'Montserrat · 400 · 14px / 1.5', 'sample' => 'The quick brown fox jumps over the lazy dog.' ),
	array( 'name' => 'Button', 'class' => 'btn-text', 'spec' => 'Montserrat · 700 · 16px / 1.25 (Header outline: 400)', 'sample' => 'Button Label' ),
	array( 'name' => 'Overline', 'class' => 'overline', 'spec' => 'Montserrat · 800 · 12px / 1.4 · +0.05em · UPPERCASE', 'sample' => 'Overline text' ),
);

$button_variants = array(
	array(
		'name'  => 'Primary (Orange)',
		'class' => 'btn-primary',
		'dark'  => false,
		'notes' => 'Montserrat Bold 16px · Radius 8px · Default #FF6A13 · Hover #F26522 · Pressed #CB673A',
	),
	array(
		'name'  => 'Secondary (Navy)',
		'class' => 'btn-secondary',
		'dark'  => false,
		'notes' => 'Montserrat Bold 16px · Radius 8px · Default #003148 · Hover #1B3A6A · Pressed #0F172A',
	),
	array(
		'name'  => 'Outline Navy',
		'class' => 'btn-outline',
		'dark'  => false,
		'notes' => 'Montserrat Bold 16px · Radius 8px · Border 1px #003148 · Hover #F6F8FA · Pressed #DDE7F2',
	),
	array(
		'name'  => 'Outline Orange',
		'class' => 'btn-outline-orange',
		'dark'  => false,
		'notes' => 'Montserrat Bold 16px · Radius 8px · Border 1px #FF6A13 (suborange en Figma 3:70)',
	),
	array(
		'name'  => 'Header Outline (Dark)',
		'class' => 'btn-header-outline',
		'dark'  => true,
		'notes' => 'Montserrat Regular 16px · Radius 8px · Border 1px #FFFFFF · Usado en Header 724:4072',
	),
	array(
		'name'  => 'White Solid (Dark)',
		'class' => 'btn-white',
		'dark'  => true,
		'notes' => 'Montserrat Bold 16px · Radius 8px · Fondo #FFFFFF · Texto #003148 (Figma 3:70 white)',
	),
	array(
		'name'  => 'Ghost',
		'class' => 'btn-ghost',
		'dark'  => false,
		'notes' => 'Montserrat Bold 16px · Transparente (#003148) · Hover #F6F8FA · Pressed #DDE7F2',
	),
);

$spacing_scale = array( 4, 8, 12, 16, 20, 24, 32, 40, 48, 56, 64, 80, 96 );

$radius_scale = array(
	array( 'label' => 'xs', 'value' => '2px', 'class' => 'rounded-xs' ),
	array( 'label' => 'sm', 'value' => '4px', 'class' => 'rounded-sm' ),
	array( 'label' => 'default', 'value' => '6px', 'class' => 'rounded-default' ),
	array( 'label' => 'md', 'value' => '8px', 'class' => 'rounded-md' ),
	array( 'label' => 'lg', 'value' => '12px', 'class' => 'rounded-lg' ),
	array( 'label' => 'xl', 'value' => '16px', 'class' => 'rounded-xl' ),
	array( 'label' => '2xl', 'value' => '20px', 'class' => 'rounded-2xl' ),
	array( 'label' => '3xl', 'value' => '24px', 'class' => 'rounded-3xl' ),
	array( 'label' => '4xl', 'value' => '32px', 'class' => 'rounded-4xl' ),
	array( 'label' => 'full', 'value' => '9999px', 'class' => 'rounded-full' ),
);

$shadow_scale = array(
	array( 'label' => 'Shadow XS', 'class' => 'shadow-xs', 'value' => '0 1px 2px rgba(0,0,0,0.05)' ),
	array( 'label' => 'Shadow SM', 'class' => 'shadow-sm', 'value' => '0 2px 8px rgba(0,0,0,0.08)' ),
	array( 'label' => 'Shadow MD', 'class' => 'shadow-md', 'value' => '0 4px 16px rgba(0,0,0,0.10)' ),
	array( 'label' => 'Shadow LG', 'class' => 'shadow-lg', 'value' => '0 4px 40px rgba(0,0,0,0.08)' ),
	array( 'label' => 'Shadow XL', 'class' => 'shadow-xl', 'value' => '0 8px 64px rgba(0,0,0,0.15)' ),
);
?>

<main class="py-12 md:py-16">
	<div class="tech5-container space-y-20">

		<!-- Intro -->
		<section class="border-b border-border pb-12">
			<p class="overline text-accent mb-3">Tech5 US · Design System Base</p>
			<h1 class="display-lg text-primary mb-4">Design Foundations</h1>
			<p class="body-lg text-text-secondary max-w-3xl">
				Plantilla base del tema WordPress con Tailwind CSS v4. Documenta colores, escala tipográfica,
				variantes y estados de botones, espaciados, radios, sombras y grid extraídos de Figma
				(<code>Tech5-Website2026</code>), antes de introducir componentes, bloques o funcionalidad.
			</p>
			<div class="mt-6 flex flex-wrap items-center gap-3">
				<?php
				$guide_page = get_page_by_path( 'guia-bloques' );
				$guide_url  = $guide_page ? get_permalink( $guide_page ) : home_url( '/guia-bloques/' );
				?>
				<a href="<?php echo esc_url( $guide_url ); ?>" class="btn btn-primary">Ver Guía de Bloques y Secciones Modulares</a>
				<a href="#icons" class="btn btn-outline">Catálogo de Iconos (Fase A)</a>
			</div>
		</section>

		<!-- 1. Color Palette -->
		<section id="colors" class="scroll-mt-24 space-y-10">
			<div>
				<p class="overline text-secondary mb-2">01 · Color Palette</p>
				<h2 class="h1 text-primary">Colores</h2>
			</div>

			<div class="space-y-8">
				<?php foreach ( $color_groups as $group_name => $swatches ) : ?>
					<div class="space-y-4">
						<h3 class="h5 text-text-primary"><?php echo esc_html( $group_name ); ?></h3>
						<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
							<?php foreach ( $swatches as $swatch ) : ?>
								<div class="rounded-md border border-border bg-surface p-3 shadow-xs">
									<div class="h-20 w-full rounded-sm <?php echo esc_attr( $swatch['tw'] ); ?><?php echo ! empty( $swatch['bordered'] ) ? ' border border-border' : ''; ?>"></div>
									<div class="mt-3 space-y-1">
										<p class="h6 text-text-primary"><?php echo esc_html( $swatch['name'] ); ?></p>
										<p class="caption text-text-secondary font-mono"><?php echo esc_html( $swatch['hex'] ); ?></p>
										<p class="text-xs text-text-disabled font-mono break-all"><?php echo esc_html( $swatch['var'] ); ?></p>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<!-- 2. Typography Scale -->
		<section id="typography" class="scroll-mt-24 space-y-8 border-t border-border pt-16">
			<div>
				<p class="overline text-secondary mb-2">02 · Typography Scale</p>
				<h2 class="h1 text-primary">Tipografía</h2>
				<p class="body-sm text-text-secondary mt-2">
					Familias: <strong>Montserrat</strong> (Display &amp; Body), <strong>Inter</strong> (UI / H3) y <strong>Roboto</strong> (H4, Caption &amp; Buttons).
				</p>
			</div>

			<div class="divide-y divide-divider rounded-lg border border-border bg-surface">
				<?php foreach ( $typography_scale as $type ) : ?>
					<div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-baseline p-6">
						<div class="lg:col-span-4 space-y-1">
							<p class="h6 text-primary">
								<?php echo esc_html( $type['name'] ); ?>
								<code class="ml-2 rounded-sm bg-surface-tertiary px-2 py-0.5 text-xs font-mono text-text-secondary">.<?php echo esc_html( $type['class'] ); ?></code>
							</p>
							<p class="caption text-text-disabled"><?php echo esc_html( $type['spec'] ); ?></p>
						</div>
						<div class="lg:col-span-8 overflow-x-auto">
							<p class="<?php echo esc_attr( $type['class'] ); ?> text-text-primary">
								<?php echo esc_html( $type['sample'] ); ?>
							</p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<!-- 3. Buttons -->
		<section id="buttons" class="scroll-mt-24 space-y-8 border-t border-border pt-16">
			<div>
				<p class="overline text-secondary mb-2">03 · Buttons</p>
				<h2 class="h1 text-primary">Botones</h2>
				<p class="body-sm text-text-secondary mt-2">
					Base <code>.btn</code>: <code>padding: 8px 24px</code>, <code>min-height: 40px</code>, <code>border-radius: 8px</code>, <code>Montserrat Bold 16px / 1.25</code> (<code>Montserrat Regular 16px</code> en botones outline de cabecera), transición <code>150ms ease-in-out</code>.
				</p>
			</div>

			<!-- Live interactive row -->
			<div class="rounded-lg border border-border bg-surface-secondary p-6 space-y-4">
				<p class="h6 text-text-primary">Interactivos (prueba hover, click y tab focus)</p>
				<div class="flex flex-wrap items-center gap-4">
					<button type="button" class="btn btn-primary">Primary Button</button>
					<button type="button" class="btn btn-secondary">Secondary Button</button>
					<button type="button" class="btn btn-outline">Outline Navy</button>
					<button type="button" class="btn btn-outline-orange">Outline Orange</button>
					<button type="button" class="btn btn-ghost">Ghost Button</button>
				</div>
				<div class="flex flex-wrap items-center gap-4 rounded-md bg-primary-dark p-4">
					<button type="button" class="btn btn-header-outline">Contact Sales</button>
					<button type="button" class="btn btn-white">White Solid</button>
				</div>
			</div>

			<!-- Full Figma state matrix -->
			<div class="space-y-6">
				<?php foreach ( $button_variants as $variant ) : ?>
					<?php $is_dark = ! empty( $variant['dark'] ); ?>
					<div class="rounded-lg border <?php echo $is_dark ? 'border-primary-dark bg-primary-dark text-white' : 'border-border bg-surface'; ?> p-6 space-y-4">
						<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
							<p class="h5 <?php echo $is_dark ? 'text-white' : 'text-primary'; ?>">
								<?php echo esc_html( $variant['name'] ); ?>
								<code class="ml-2 rounded-sm <?php echo $is_dark ? 'bg-white/10 text-white/90' : 'bg-surface-tertiary text-text-secondary'; ?> px-2 py-0.5 text-xs font-mono">.btn .<?php echo esc_html( $variant['class'] ); ?></code>
							</p>
							<p class="caption <?php echo $is_dark ? 'text-white/70' : 'text-text-disabled'; ?>"><?php echo esc_html( $variant['notes'] ); ?></p>
						</div>
						<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
							<div class="space-y-2">
								<span class="caption <?php echo $is_dark ? 'text-white/60' : 'text-text-disabled'; ?> block">Default</span>
								<button type="button" class="btn <?php echo esc_attr( $variant['class'] ); ?>">Button Label</button>
							</div>
							<div class="space-y-2">
								<span class="caption <?php echo $is_dark ? 'text-white/60' : 'text-text-disabled'; ?> block">Hover</span>
								<button type="button" class="btn <?php echo esc_attr( $variant['class'] ); ?> is-hover">Button Label</button>
							</div>
							<div class="space-y-2">
								<span class="caption <?php echo $is_dark ? 'text-white/60' : 'text-text-disabled'; ?> block">Pressed</span>
								<button type="button" class="btn <?php echo esc_attr( $variant['class'] ); ?> is-pressed">Button Label</button>
							</div>
							<div class="space-y-2">
								<span class="caption <?php echo $is_dark ? 'text-white/60' : 'text-text-disabled'; ?> block">Focus</span>
								<button type="button" class="btn <?php echo esc_attr( $variant['class'] ); ?> is-focus">Button Label</button>
							</div>
							<div class="space-y-2">
								<span class="caption <?php echo $is_dark ? 'text-white/60' : 'text-text-disabled'; ?> block">Disabled</span>
								<button type="button" class="btn <?php echo esc_attr( $variant['class'] ); ?> is-disabled" disabled>Button Label</button>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<!-- 4. Spacing Scale -->
		<section id="spacing" class="scroll-mt-24 space-y-8 border-t border-border pt-16">
			<div>
				<p class="overline text-secondary mb-2">04 · Spacing Scale</p>
				<h2 class="h1 text-primary">Tamaños y Espaciados</h2>
				<p class="body-sm text-text-secondary mt-2">Escala base de 4px alineada con Tailwind CSS.</p>
			</div>

			<div class="rounded-lg border border-border bg-surface p-6 space-y-3">
				<?php foreach ( $spacing_scale as $px ) : ?>
					<?php $tw_step = $px / 4; ?>
					<div class="flex items-center gap-4">
						<span class="w-16 caption font-mono text-text-secondary"><?php echo esc_html( $px ); ?>px</span>
						<span class="w-24 caption font-mono text-text-disabled">space-<?php echo esc_html( $tw_step ); ?></span>
						<div class="h-5 rounded-xs bg-primary" style="width: <?php echo esc_attr( $px * 3 ); ?>px;"></div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<!-- 5. Radius, Shadows & Grid -->
		<section id="layout" class="scroll-mt-24 space-y-12 border-t border-border pt-16">
			<div class="space-y-6">
				<div>
					<p class="overline text-secondary mb-2">05 · Border Radius</p>
					<h2 class="h2 text-primary">Radios de borde</h2>
				</div>
				<div class="grid grid-cols-2 sm:grid-cols-5 lg:grid-cols-10 gap-4">
					<?php foreach ( $radius_scale as $r ) : ?>
						<div class="flex flex-col items-center gap-2">
							<div class="h-16 w-16 bg-primary-50 border border-primary <?php echo esc_attr( $r['class'] ); ?>"></div>
							<p class="caption font-mono text-text-primary"><?php echo esc_html( $r['label'] ); ?></p>
							<p class="text-xs text-text-disabled"><?php echo esc_html( $r['value'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="space-y-6">
				<div>
					<p class="overline text-secondary mb-2">06 · Elevation / Shadows</p>
					<h2 class="h2 text-primary">Sombras</h2>
				</div>
				<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
					<?php foreach ( $shadow_scale as $sh ) : ?>
						<div class="rounded-md border border-border bg-surface p-5 <?php echo esc_attr( $sh['class'] ); ?>">
							<p class="h6 text-primary"><?php echo esc_html( $sh['label'] ); ?></p>
							<p class="caption text-text-disabled mt-1 font-mono"><?php echo esc_html( $sh['class'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="space-y-6">
				<div>
					<p class="overline text-secondary mb-2">07 · Responsive &amp; Container</p>
					<h2 class="h2 text-primary">Breakpoints y Grid</h2>
				</div>
				<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
					<div class="rounded-lg border border-border bg-surface-secondary p-6 space-y-2">
						<p class="h5 text-primary">Mobile · 390px</p>
						<p class="body-sm text-text-secondary">4 columnas · padding lateral <code>24px</code> · ancho útil <code>342px</code>.</p>
					</div>
					<div class="rounded-lg border border-border bg-surface-secondary p-6 space-y-2">
						<p class="h5 text-primary">Tablet · 768px</p>
						<p class="body-sm text-text-secondary">8 columnas · padding lateral <code>32px</code> · ancho útil <code>704px</code>.</p>
					</div>
					<div class="rounded-lg border border-border bg-surface-secondary p-6 space-y-2">
						<p class="h5 text-primary">Desktop · 1280px</p>
						<p class="body-sm text-text-secondary">12 columnas · <code>max-width: 1280px</code> · padding <code>48px</code> (<code>1184px</code> útil; footer <code>60px</code> → <code>1160px</code>).</p>
					</div>
				</div>
			</div>
		</section>

		<!-- 6. Icon Library (Phase A) -->
		<?php
		$icon_sets = array(
			'domain' => array(
				'title' => 'Domain Icons (Law Enforcement · 40×40)',
				'desc'  => 'Exportados de Figma 0:1 Graphic Design System → 11 — Icons. Uso: tech5_icon(\'domain/slug\').',
				'size'  => 'w-10 h-10',
			),
			'ui'     => array(
				'title' => 'UI Icons (Lucide · currentColor)',
				'desc'  => 'Todos los iconos lucide/* usados en 00 Source Website. Heredan color Tailwind (text-primary, text-accent...).',
				'size'  => 'w-6 h-6 text-primary',
			),
			'social' => array(
				'title' => 'Social Icons (Footer · 40×40)',
				'desc'  => 'Iconos circulares oficiales del footer. Uso: tech5_icon(\'social/slug\').',
				'size'  => 'w-10 h-10',
			),
		);
		?>
		<section id="icons" class="scroll-mt-24 space-y-10 border-t border-border pt-16">
			<div>
				<p class="overline text-secondary mb-2">08 · Icon Library (Fase A)</p>
				<h2 class="h1 text-primary">Catálogo de Iconos</h2>
				<p class="body-sm text-text-secondary mt-2">
					Iconos SVG locales listos para usar con <code>tech5_icon( 'grupo/nombre', 'clases-tailwind' )</code>.
				</p>
			</div>

			<?php foreach ( $icon_sets as $folder => $meta ) : ?>
				<?php
				$files = glob( get_template_directory() . '/assets/icons/' . $folder . '/*.svg' );
				sort( $files );
				?>
				<div class="space-y-4">
					<div>
						<h3 class="h5 text-primary">
							<?php echo esc_html( $meta['title'] ); ?>
							<span class="ml-2 caption text-text-disabled font-normal">(<?php echo count( $files ); ?>)</span>
						</h3>
						<p class="caption text-text-secondary mt-1"><?php echo esc_html( $meta['desc'] ); ?></p>
					</div>

					<div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-7 gap-3">
						<?php foreach ( $files as $file ) : ?>
							<?php $slug = basename( $file, '.svg' ); ?>
							<div class="flex flex-col items-center justify-center gap-2 rounded-md border border-border bg-surface p-3 text-center hover:border-primary transition-colors">
								<div class="flex h-10 w-10 items-center justify-center">
									<?php echo tech5_icon( $folder . '/' . $slug, $meta['size'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
								<code class="text-[11px] leading-tight font-mono text-text-secondary break-all"><?php echo esc_html( $folder . '/' . $slug ); ?></code>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</section>

		<!-- 7. Graphics Library (Phase B) -->
		<?php
		$graphic_sets = array(
			'biometrics'   => array(
				'title' => 'Biometrics (04 — Biometrics)',
				'cols'  => 'grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6',
			),
			'hero'         => array(
				'title' => 'Hero Graphics (12 — Hero Graphics)',
				'cols'  => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
			),
			'backgrounds'  => array(
				'title' => 'Backgrounds (09 — Backgrounds)',
				'cols'  => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
			),
			'infographics' => array(
				'title' => 'Infographics (13 — Infographics)',
				'cols'  => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
			),
		);
		?>
		<section id="graphics" class="scroll-mt-24 space-y-10 border-t border-border pt-16">
			<div>
				<p class="overline text-secondary mb-2">09 · Graphics Library (Fase B)</p>
				<h2 class="h1 text-primary">Catálogo de Gráficos Vectoriales</h2>
				<p class="body-sm text-text-secondary mt-2">
					33 gráficos SVG locales extraídos de <code>0:1 Graphic Design System</code>. Uso: <code>tech5_graphic_url( 'grupo/slug' )</code>.
				</p>
			</div>

			<?php foreach ( $graphic_sets as $folder => $meta ) : ?>
				<?php
				$files = glob( get_template_directory() . '/assets/graphics/' . $folder . '/*.svg' );
				sort( $files );
				?>
				<div class="space-y-4">
					<h3 class="h5 text-primary">
						<?php echo esc_html( $meta['title'] ); ?>
						<span class="ml-2 caption text-text-disabled font-normal">(<?php echo count( $files ); ?>)</span>
					</h3>
					<div class="grid <?php echo esc_attr( $meta['cols'] ); ?> gap-4">
						<?php foreach ( $files as $file ) : ?>
							<?php
							$slug = basename( $file, '.svg' );
							$url  = tech5_graphic_url( $folder . '/' . $slug );
							?>
							<div class="flex flex-col items-center justify-between gap-3 rounded-lg border border-primary-dark bg-primary-dark p-4 text-center">
								<div class="flex h-36 w-full items-center justify-center overflow-hidden">
									<img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $slug ); ?>" loading="lazy" class="max-h-full max-w-full object-contain">
								</div>
								<code class="text-[11px] leading-tight font-mono text-white/80 break-all"><?php echo esc_html( $folder . '/' . $slug ); ?></code>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</section>

	</div>
</main>

<?php
get_footer();
