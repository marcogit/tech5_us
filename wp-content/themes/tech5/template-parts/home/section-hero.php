<?php
/**
 * HOME · Section 01: Hero + Floating Highlights Bar (Figma 765:5474 + 765:5485).
 *
 * @package Tech5
 */

$theme_uri  = get_template_directory_uri();
$hero_bg    = tech5_scf( 'home_hero_image', $theme_uri . '/assets/images/pages/home/hero-bg.png' );
$subtitle   = tech5_scf(
	'home_hero_subtitle',
	'AI-powered biometric capture, identification, and investigation solutions for law enforcement and applicant processing workflows.'
);
$cta1_label = tech5_scf( 'home_hero_cta1_label', 'Explore Solutions' );
$cta1_url   = tech5_scf( 'home_hero_cta1_url', '#law-enforcement' );
$cta2_label = tech5_scf( 'home_hero_cta2_label', 'Request a Demo' );
$cta2_url   = tech5_scf( 'home_hero_cta2_url', '#cta-contact' );

$highlights = array(
	array(
		'icon'  => 'ui/fingerprint-pattern',
		'title' => 'BIOMETRIC CAPTURE',
		'desc'  => 'Anytime, anywhere',
	),
	array(
		'icon'  => 'domain/ai',
		'title' => 'AI-POWERED ID',
		'desc'  => 'Fast, Accurate, Reliable',
	),
	array(
		'icon'  => 'domain/investigation',
		'title' => 'INVESTIGATIVE WORKFLOWS',
		'desc'  => 'Built for real cases',
	),
	array(
		'icon'  => 'ui/brick-wall-shield',
		'title' => 'SECURE & COMPLIANT',
		'desc'  => 'Privacy by design',
	),
);
?>

<section class="relative bg-primary-dark text-white">
	<!-- Hero Background Canvas -->
	<div class="relative overflow-hidden min-h-[560px] lg:min-h-[712px] flex items-center">
		<img
			src="<?php echo esc_url( $hero_bg ); ?>"
			alt=""
			aria-hidden="true"
			class="absolute inset-0 h-full w-full object-cover object-center lg:object-right pointer-events-none select-none"
		>
		<!-- Left-to-right readability gradient matching Figma dark hero -->
		<div class="absolute inset-0 bg-gradient-to-r from-[#0B1420]/95 via-[#0B1420]/75 to-transparent"></div>

		<div class="tech5-container relative z-10 py-20 lg:py-28">
			<div class="max-w-[600px] space-y-6">
				<h1 class="font-display font-bold text-[34px] sm:text-[40px] leading-[1.2] text-white">
					Capture<span class="text-accent">.</span>
					Identify<span class="text-accent">.</span>
					Investigate<span class="text-accent">.</span>
				</h1>

				<p class="font-display font-normal text-[18px] sm:text-[20px] leading-[1.45] text-white/90 max-w-[540px]">
					<?php echo esc_html( $subtitle ); ?>
				</p>

				<div class="flex flex-wrap items-center gap-4 pt-2">
					<a href="<?php echo esc_url( $cta1_url ); ?>" class="btn btn-header-outline min-w-[165px]">
						<?php echo esc_html( $cta1_label ); ?>
					</a>
					<a href="<?php echo esc_url( $cta2_url ); ?>" class="btn btn-primary min-w-[165px]">
						<?php echo esc_html( $cta2_label ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>

	<!-- Floating Highlights Bar (Figma 765:5485: 1178px white rounded-24 shadow-lg) -->
	<div class="relative z-20 -mt-12 lg:-mt-[72px] pb-8 bg-gradient-to-b from-transparent from-50% to-surface to-50%">
		<div class="tech5-container">
			<div class="rounded-[24px] bg-surface shadow-lg px-6 py-7 lg:px-8 lg:py-9">
				<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-0 lg:divide-x lg:divide-divider">
					<?php foreach ( $highlights as $item ) : ?>
						<div class="flex items-center gap-4 lg:px-6 first:lg:pl-2 last:lg:pr-2">
							<div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-primary-50/70 text-primary">
								<?php echo tech5_icon( $item['icon'], 'w-8 h-8 text-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<div class="min-w-0">
								<p class="overline text-primary tracking-[0.05em]"><?php echo esc_html( $item['title'] ); ?></p>
								<p class="font-display text-[12px] font-normal leading-[1.4] tracking-[0.04em] text-text-tertiary mt-0.5">
									<?php echo esc_html( $item['desc'] ); ?>
								</p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
