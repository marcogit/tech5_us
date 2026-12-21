<?php
/**
 * Site Header component — aligned with Figma 00 Source Website production Header (724:4072 / 765:5474).
 *
 * - Dark navy bar (#0F172A), height 120px on desktop (80px mobile/tablet)
 * - White TECH5 USA logo (118x33)
 * - Montserrat Bold 16px white nav links
 * - Outline white CTA buttons (Montserrat Regular 16px, 1px solid #FFFFFF, 8px radius, min-w 145px, h 40px)
 * - Search icon button
 *
 * @package Tech5
 */

$theme_uri = get_template_directory_uri();

$default_nav_items = array(
	array(
		'label' => 'Law Enforcement',
		'url'   => '#law-enforcement',
	),
	array(
		'label' => 'Civil',
		'url'   => '#civil',
	),
	array(
		'label'    => 'Products',
		'url'      => '#products',
		'children' => array(
			array( 'label' => 'T5-Capture', 'url' => '#t5-capture' ),
			array( 'label' => 'T5-Identify', 'url' => '#t5-identify' ),
			array( 'label' => 'T5-Investigative', 'url' => '#t5-investigative' ),
		),
	),
	array(
		'label' => 'Use Cases',
		'url'   => '#use-cases',
	),
	array(
		'label'    => 'Resources',
		'url'      => tech5_page_url( 'guia-bloques', '#resources' ),
		'children' => array(
			array( 'label' => 'Guía de Bloques', 'url' => tech5_page_url( 'guia-bloques', '#guia-bloques' ) ),
			array( 'label' => 'Design Foundations', 'url' => tech5_page_url( 'foundations', '#foundations' ) ),
		),
	),
	array(
		'label'    => 'Company',
		'url'      => '#company',
		'children' => array(
			array( 'label' => 'About TECH5 USA', 'url' => tech5_page_url( 'about-tech5-usa', '#about' ) ),
			array( 'label' => 'Certifications', 'url' => tech5_page_url( 'certifications', home_url( '/certifications/' ) ) ),
			array( 'label' => 'Careers', 'url' => tech5_page_url( 'careers', home_url( '/careers/' ) ) ),
			array( 'label' => 'Events', 'url' => tech5_page_url( 'events', home_url( '/events/' ) ) ),
			array( 'label' => 'Blog', 'url' => tech5_page_url( 'blog', home_url( '/blog/' ) ) ),
		),
	),
);

$nav_items = tech5_get_menu_tree( 'primary', $default_nav_items );
?>

<header id="masthead" class="site-header fixed top-0 left-0 right-0 z-40 text-text-inverse">
	<div class="tech5-container tech5-header-inner flex items-center justify-between gap-6">
		<!-- Brand Logo (White on Dark Header) -->
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex shrink-0 items-center no-underline" aria-label="<?php esc_attr_e( 'TECH5 USA Home', 'tech5' ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<img
					src="<?php echo esc_url( $theme_uri . '/assets/images/brand/logo-tech5-usa-white.png' ); ?>"
					alt="TECH5 USA"
					width="118"
					height="33"
					class="h-[33px] w-auto object-contain"
				>
			<?php endif; ?>
		</a>

		<!-- Desktop Navigation -->
		<nav aria-label="<?php esc_attr_e( 'Primary Navigation', 'tech5' ); ?>" class="hidden xl:flex items-center gap-[18px] ml-auto whitespace-nowrap">
			<?php
			foreach ( $nav_items as $index => $item ) :
				if ( ! empty( $item['children'] ) ) :
					$panel_id = 'tech5-dropdown-' . $index;
					?>
					<div class="relative" data-tech5-dropdown>
						<button
							type="button"
							class="nav-link-inverse inline-flex items-center gap-1.5 cursor-pointer bg-transparent border-0 p-0"
							aria-expanded="false"
							aria-controls="<?php echo esc_attr( $panel_id ); ?>"
							data-tech5-dropdown-trigger
						>
							<span><?php echo esc_html( $item['label'] ); ?></span>
							<?php echo tech5_icon( 'ui/chevron-down', 'w-3.5 h-3.5 text-white' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
						<div
							id="<?php echo esc_attr( $panel_id ); ?>"
							class="hidden absolute left-0 top-full mt-3 min-w-[210px] rounded-md border border-border bg-surface p-2 shadow-md"
						>
							<?php foreach ( $item['children'] as $child ) : ?>
								<a
									href="<?php echo esc_url( $child['url'] ); ?>"
									class="block rounded-sm px-3 py-2 font-display text-[14px] font-semibold text-secondary-dark hover:bg-surface-tertiary hover:text-primary transition-colors no-underline"
								>
									<?php echo esc_html( $child['label'] ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php else : ?>
					<a href="<?php echo esc_url( $item['url'] ); ?>" class="nav-link-inverse">
						<?php echo esc_html( $item['label'] ); ?>
					</a>
				<?php endif;
			endforeach;
			?>
		</nav>

		<!-- Desktop Actions (Outline White Buttons + Search Icon, matching Figma 724:4072) -->
		<div class="hidden xl:flex shrink-0 items-center gap-3">
			<a href="#contact-sales" class="btn btn-header-outline min-w-[145px]">Contact Sales</a>
			<a href="<?php echo esc_url( tech5_page_url( 'technical-support', home_url( '/technical-support/' ) ) ); ?>" class="btn btn-header-outline min-w-[145px]">Contact Support</a>
			<button
				type="button"
				class="inline-flex h-10 w-10 items-center justify-center rounded-md text-white hover:bg-white/10 transition-colors cursor-pointer bg-transparent border-0"
				aria-label="<?php esc_attr_e( 'Search', 'tech5' ); ?>"
			>
				<?php echo tech5_icon( 'ui/search', 'w-6 h-6 text-white' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>

		<!-- Mobile Hamburger Trigger (44x44 minimum touch target) -->
		<button
			type="button"
			class="xl:hidden inline-flex h-11 w-11 items-center justify-center rounded-md text-white hover:bg-white/10 transition-colors cursor-pointer bg-transparent border-0"
			aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'tech5' ); ?>"
			aria-expanded="false"
			aria-controls="tech5-mobile-drawer"
			data-tech5-menu-toggle
		>
			<svg data-icon-open width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<line x1="4" y1="6" x2="20" y2="6" />
				<line x1="4" y1="12" x2="20" y2="12" />
				<line x1="4" y1="18" x2="20" y2="18" />
			</svg>
			<svg data-icon-close class="hidden" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<line x1="18" y1="6" x2="6" y2="18" />
				<line x1="6" y1="6" x2="18" y2="18" />
			</svg>
		</button>
	</div>

	<!-- Mobile Navigation Drawer -->
	<div id="tech5-mobile-drawer" data-tech5-mobile-menu class="hidden xl:hidden border-t border-white/15 bg-primary-dark shadow-md">
		<div class="tech5-container py-6 space-y-6">
			<nav aria-label="<?php esc_attr_e( 'Mobile Navigation', 'tech5' ); ?>" class="flex flex-col gap-4">
				<?php foreach ( $nav_items as $index => $item ) : ?>
					<?php if ( ! empty( $item['children'] ) ) : ?>
						<?php $mobile_panel_id = 'tech5-mobile-dropdown-' . $index; ?>
						<div data-tech5-dropdown>
							<button
								type="button"
								class="nav-link-inverse flex w-full items-center justify-between py-1 bg-transparent border-0 cursor-pointer"
								aria-expanded="false"
								aria-controls="<?php echo esc_attr( $mobile_panel_id ); ?>"
								data-tech5-dropdown-trigger
							>
								<span><?php echo esc_html( $item['label'] ); ?></span>
								<?php echo tech5_icon( 'ui/chevron-down', 'w-4 h-4 text-white' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
							<div id="<?php echo esc_attr( $mobile_panel_id ); ?>" class="hidden mt-2 ml-4 flex flex-col gap-2 border-l border-white/20 pl-4">
								<?php foreach ( $item['children'] as $child ) : ?>
									<a href="<?php echo esc_url( $child['url'] ); ?>" class="body-sm text-white/80 hover:text-white py-1 no-underline">
										<?php echo esc_html( $child['label'] ); ?>
									</a>
								<?php endforeach; ?>
							</div>
						</div>
					<?php else : ?>
						<a href="<?php echo esc_url( $item['url'] ); ?>" class="nav-link-inverse py-1">
							<?php echo esc_html( $item['label'] ); ?>
						</a>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>

			<div class="flex flex-col sm:flex-row gap-3 border-t border-white/15 pt-5">
				<a href="#contact-sales" class="btn btn-header-outline w-full sm:w-auto">Contact Sales</a>
				<a href="<?php echo esc_url( tech5_page_url( 'technical-support', home_url( '/technical-support/' ) ) ); ?>" class="btn btn-header-outline w-full sm:w-auto">Contact Support</a>
			</div>
		</div>
	</div>
</header>
