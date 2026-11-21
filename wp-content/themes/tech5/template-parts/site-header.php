<?php
/**
 * Site Header component (Figma 03 Components / Navigation/Navbar & 00 Source Website / Header).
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
		'label' => 'Resources',
		'url'   => '#resources',
	),
	array(
		'label'    => 'Company',
		'url'      => '#company',
		'children' => array(
			array( 'label' => 'About TECH5 USA', 'url' => '#about' ),
			array( 'label' => 'Certifications', 'url' => '#certifications' ),
			array( 'label' => 'Careers', 'url' => '#careers' ),
			array( 'label' => 'Events', 'url' => '#events' ),
			array( 'label' => 'Blog', 'url' => '#blog' ),
		),
	),
);
?>

<header class="sticky top-0 z-30 border-b border-border bg-surface">
	<div class="tech5-container flex items-center justify-between gap-6 py-4 lg:py-5">
		<!-- Brand Logo -->
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex shrink-0 items-center no-underline" aria-label="<?php esc_attr_e( 'TECH5 USA Home', 'tech5' ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<img
					src="<?php echo esc_url( $theme_uri . '/assets/images/logo-tech5-usa-color.png' ); ?>"
					alt="TECH5 USA"
					width="120"
					height="34"
					class="h-[34px] w-auto object-contain"
				>
			<?php endif; ?>
		</a>

		<!-- Desktop Navigation -->
		<nav aria-label="<?php esc_attr_e( 'Primary Navigation', 'tech5' ); ?>" class="hidden xl:flex items-center gap-7">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'flex items-center gap-7 list-none m-0 p-0',
						'depth'          => 2,
					)
				);
			} else {
				foreach ( $default_nav_items as $index => $item ) :
					if ( ! empty( $item['children'] ) ) :
						$panel_id = 'tech5-dropdown-' . $index;
						?>
						<div class="relative" data-tech5-dropdown>
							<button
								type="button"
								class="nav-link inline-flex items-center gap-1.5 cursor-pointer bg-transparent border-0 p-0"
								aria-expanded="false"
								aria-controls="<?php echo esc_attr( $panel_id ); ?>"
								data-tech5-dropdown-trigger
							>
								<span><?php echo esc_html( $item['label'] ); ?></span>
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="m6 9 6 6 6-6" />
								</svg>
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
						<a href="<?php echo esc_url( $item['url'] ); ?>" class="nav-link">
							<?php echo esc_html( $item['label'] ); ?>
						</a>
					<?php endif;
				endforeach;
			}
			?>
		</nav>

		<!-- Desktop Actions -->
		<div class="hidden xl:flex shrink-0 items-center gap-3">
			<a href="#contact-sales" class="btn btn-primary px-4 py-2">Contact Sales</a>
			<a href="#contact-support" class="btn btn-secondary px-4 py-2">Contact Support</a>
		</div>

		<!-- Mobile Hamburger Trigger (44x44 minimum touch target) -->
		<button
			type="button"
			class="xl:hidden inline-flex h-11 w-11 items-center justify-center rounded-default text-secondary-dark hover:bg-surface-tertiary hover:text-primary transition-colors cursor-pointer"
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
	<div id="tech5-mobile-drawer" data-tech5-mobile-menu class="hidden xl:hidden border-t border-border bg-surface shadow-sm">
		<div class="tech5-container py-6 space-y-6">
			<nav aria-label="<?php esc_attr_e( 'Mobile Navigation', 'tech5' ); ?>" class="flex flex-col gap-4">
				<?php foreach ( $default_nav_items as $index => $item ) : ?>
					<?php if ( ! empty( $item['children'] ) ) : ?>
						<?php $mobile_panel_id = 'tech5-mobile-dropdown-' . $index; ?>
						<div data-tech5-dropdown>
							<button
								type="button"
								class="nav-link flex w-full items-center justify-between py-1 bg-transparent border-0 cursor-pointer"
								aria-expanded="false"
								aria-controls="<?php echo esc_attr( $mobile_panel_id ); ?>"
								data-tech5-dropdown-trigger
							>
								<span><?php echo esc_html( $item['label'] ); ?></span>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="m6 9 6 6 6-6" />
								</svg>
							</button>
							<div id="<?php echo esc_attr( $mobile_panel_id ); ?>" class="hidden mt-2 ml-4 flex flex-col gap-2 border-l border-border pl-4">
								<?php foreach ( $item['children'] as $child ) : ?>
									<a href="<?php echo esc_url( $child['url'] ); ?>" class="body-sm text-secondary-dark hover:text-primary py-1 no-underline">
										<?php echo esc_html( $child['label'] ); ?>
									</a>
								<?php endforeach; ?>
							</div>
						</div>
					<?php else : ?>
						<a href="<?php echo esc_url( $item['url'] ); ?>" class="nav-link py-1">
							<?php echo esc_html( $item['label'] ); ?>
						</a>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>

			<div class="flex flex-col sm:flex-row gap-3 border-t border-divider pt-5">
				<a href="#contact-sales" class="btn btn-primary w-full sm:w-auto">Contact Sales</a>
				<a href="#contact-support" class="btn btn-secondary w-full sm:w-auto">Contact Support</a>
			</div>
		</div>
	</div>
</header>
