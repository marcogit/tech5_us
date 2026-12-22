<?php
/**
 * Site Footer component (Figma 00 Source Website / Footer Desktop 765:5484 & FooterMobile 765:5690).
 *
 * @package Tech5
 */

$theme_uri = get_template_directory_uri();

$default_footer_links = array(
	array( 'label' => 'Law Enforcement', 'url' => tech5_page_url( 'le-solutions', '#law-enforcement' ) ),
	array( 'label' => 'Civil Applicant', 'url' => tech5_page_url( 'le-civil-applicant', '#civil-applicant' ) ),
	array( 'label' => 'T5-Capture', 'url' => tech5_page_url( 'le-capture', '#t5-capture' ) ),
	array( 'label' => 'T5-Identify', 'url' => tech5_page_url( 'le-identify', '#t5-identify' ) ),
	array( 'label' => 'T5-Investigative', 'url' => tech5_page_url( 'le-investigative', '#t5-investigative' ) ),
	array( 'label' => 'About Us', 'url' => tech5_page_url( 'about-tech5-usa', '#about-us' ) ),
);

$footer_links = tech5_get_menu_tree( 'footer', $default_footer_links );

$footer_copyright = get_theme_mod( 'tech5_footer_copyright', '© {year} TECH5®. All Rights Reserved.' );
$footer_copyright = str_replace( '{year}', gmdate( 'Y' ), $footer_copyright );

$footer_privacy_label = get_theme_mod( 'tech5_footer_privacy_label', 'TECH5 Privacy and Cookies Policy' );
$footer_privacy_url   = get_theme_mod( 'tech5_footer_privacy_url', '' );
if ( '' === trim( (string) $footer_privacy_url ) ) {
	$footer_privacy_url = tech5_page_url( 'privacy-policy', home_url( '/privacy-policy/' ) );
}

$social_links = array(
	array(
		'label' => 'TECH5 Updates & Alerts',
		'url'   => get_theme_mod( 'tech5_footer_social_alerts', '#alerts' ),
		'icon'  => 'bell.svg',
	),
	array(
		'label' => 'TECH5 on YouTube',
		'url'   => get_theme_mod( 'tech5_footer_social_youtube', 'https://www.youtube.com/' ),
		'icon'  => 'youtube.svg',
	),
	array(
		'label' => 'TECH5 on LinkedIn',
		'url'   => get_theme_mod( 'tech5_footer_social_linkedin', 'https://www.linkedin.com/' ),
		'icon'  => 'linkedin.svg',
	),
	array(
		'label' => 'TECH5 on X',
		'url'   => get_theme_mod( 'tech5_footer_social_x', 'https://x.com/' ),
		'icon'  => 'x.svg',
	),
	array(
		'label' => 'TECH5 on Facebook',
		'url'   => get_theme_mod( 'tech5_footer_social_facebook', 'https://www.facebook.com/' ),
		'icon'  => 'facebook.svg',
	),
);
?>

<footer class="bg-surface">
	<div class="tech5-container-footer py-10 lg:py-16">
		<!-- Top Row: Logo + Navigation Links -->
		<div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
			<a href="<?php echo esc_url( tech5_page_url( 'home', home_url( '/' ) ) ); ?>" class="inline-flex shrink-0 items-center no-underline" aria-label="<?php esc_attr_e( 'TECH5 USA Home', 'tech5' ); ?>">
				<img
					src="<?php echo esc_url( $theme_uri . '/assets/images/brand/logo-tech5-usa-color.png' ); ?>"
					alt="TECH5 USA"
					width="188"
					height="53"
					class="h-[45px] w-auto lg:h-[53px] object-contain"
				>
			</a>

			<nav aria-label="<?php esc_attr_e( 'Footer Navigation', 'tech5' ); ?>" class="w-full lg:w-auto">
				<ul class="grid grid-cols-2 gap-4 lg:flex lg:flex-wrap lg:items-center lg:gap-x-10 lg:gap-y-3 list-none m-0 p-0">
					<?php foreach ( $footer_links as $link ) : ?>
						<li>
							<a
								href="<?php echo esc_url( $link['url'] ); ?>"
								class="font-display text-[16px] font-semibold leading-[1.4] text-secondary-dark hover:text-accent transition-colors no-underline"
							>
								<?php echo esc_html( $link['label'] ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		</div>

		<!-- Divider -->
		<div class="my-8 lg:my-10 h-px w-full bg-divider" role="separator"></div>

		<!-- Bottom Centered Legal + Social Row -->
		<div class="flex flex-col items-center text-center">
			<?php if ( '' !== trim( (string) $footer_copyright ) ) : ?>
				<p class="m-0 font-display text-[16px] font-normal leading-[1.5] text-text-tertiary">
					<?php echo esc_html( $footer_copyright ); ?>
				</p>
			<?php endif; ?>
			<?php if ( '' !== trim( (string) $footer_privacy_label ) ) : ?>
				<a
					href="<?php echo esc_url( $footer_privacy_url ); ?>"
					class="mt-0.5 font-display text-[16px] lg:text-[18px] font-bold leading-[1.5] text-secondary-dark hover:text-accent transition-colors no-underline"
				>
					<?php echo esc_html( $footer_privacy_label ); ?>
				</a>
			<?php endif; ?>

			<div class="mt-6 flex items-center justify-center gap-4">
				<?php foreach ( $social_links as $social ) : ?>
					<?php if ( '' === trim( (string) $social['url'] ) ) : continue; endif; ?>
					<a
						href="<?php echo esc_url( $social['url'] ); ?>"
						aria-label="<?php echo esc_attr( $social['label'] ); ?>"
						target="<?php echo str_starts_with( $social['url'], 'http' ) ? '_blank' : '_self'; ?>"
						rel="<?php echo str_starts_with( $social['url'], 'http' ) ? 'noopener noreferrer' : ''; ?>"
						class="inline-flex h-[40px] w-[40px] items-center justify-center rounded-full transition-opacity hover:opacity-80"
					>
						<img
							src="<?php echo esc_url( $theme_uri . '/assets/icons/social/' . $social['icon'] ); ?>"
							alt=""
							width="40"
							height="40"
						>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</footer>
