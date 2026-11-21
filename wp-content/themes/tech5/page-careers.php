<?php
/**
 * Template Name: Company — Careers
 * Figma: 00 Source Website · T5_CAREERS (736:4114)
 *
 * @package Tech5
 */

get_header();

$we_are = array(
	'Leaders in the field of identity management solutions.',
	'Pioneering disruptive biometric and digital ID technologies.',
	'Founded by seasoned experts from the biometrics industry.',
);

$workplace = array(
	'Your ideas directly impact the final product.',
	'Collaboration thrives in a remote-first environment.',
	'You get to work alongside industry experts to craft unique solutions that push boundaries.',
);

$positions = array(
	array( 'title' => 'Senior Biometrics Systems Engineer', 'location' => 'Troy, MI / Remote (US)', 'dept' => 'Engineering' ),
	array( 'title' => 'Law Enforcement Solutions Architect', 'location' => 'Remote (North America)', 'dept' => 'Solutions' ),
	array( 'title' => 'Technical Support Specialist (AFIS / Livescan)', 'location' => 'San Diego, CA / Remote', 'dept' => 'Support' ),
);
?>

<main id="primary" class="site-main bg-surface">

	<?php
	get_template_part(
		'template-parts/sections/page-hero',
		null,
		array(
			'overline' => 'COMPANY · CAREERS',
			'title'    => 'Careers at TECH5 USA',
			'subtitle' => 'Join the Innovation Revolution at TECH5 USA. Help shape the future of biometric identity management alongside industry pioneers.',
			'compact'  => true,
		)
	);
	?>

	<!-- Intro + Culture Split (Figma 738:10313 + 738:10320) -->
	<section class="bg-surface py-14 lg:py-20">
		<div class="tech5-container space-y-12">
			<div class="max-w-[820px] space-y-4">
				<p class="overline text-accent">JOIN THE INNOVATION REVOLUTION</p>
				<h2 class="h1 text-secondary-dark">People Behind Innovation</h2>
				<p class="body text-text-secondary">
					Are you a passionate individual who wants to help shape the future of identity management? At TECH5 USA, you will be part of a team of innovators dedicated to building a more secure and inclusive world through cutting-edge biometric technologies.
				</p>
			</div>

			<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
				<div class="rounded-2xl border border-border bg-surface-tertiary p-6 sm:p-8 space-y-4">
					<div class="flex items-center gap-3">
						<span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-primary text-white">
							<?php echo tech5_icon( 'ui/lightbulb', 'w-5 h-5 text-white' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<h3 class="h4 text-secondary-dark">We Are</h3>
					</div>
					<ul class="space-y-3 list-none m-0 p-0">
						<?php foreach ( $we_are as $item ) : ?>
							<li class="flex items-start gap-3">
								<span class="mt-0.5 text-secondary shrink-0">
									<?php echo tech5_icon( 'ui/check', 'w-5 h-5 text-secondary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<span class="body-sm text-text-secondary"><?php echo esc_html( $item ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="rounded-2xl border border-border bg-surface p-6 sm:p-8 space-y-4 shadow-xs">
					<div class="flex items-center gap-3">
						<span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-secondary text-white">
							<?php echo tech5_icon( 'ui/heart-handshake', 'w-5 h-5 text-white' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<h3 class="h4 text-secondary-dark">Imagine a Workplace Where</h3>
					</div>
					<ul class="space-y-3 list-none m-0 p-0">
						<?php foreach ( $workplace as $item ) : ?>
							<li class="flex items-start gap-3">
								<span class="mt-0.5 text-accent shrink-0">
									<?php echo tech5_icon( 'ui/check', 'w-5 h-5 text-accent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<span class="body-sm text-text-secondary"><?php echo esc_html( $item ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<!-- Open Positions (Figma 738:10368) -->
	<section id="open-positions" class="bg-surface-secondary py-14 lg:py-20 border-t border-border">
		<div class="tech5-container space-y-8">
			<div class="max-w-[720px] space-y-2">
				<p class="overline text-secondary">OPEN POSITIONS</p>
				<h2 class="h1 text-secondary-dark">Ready to Join the Revolution?</h2>
				<p class="body text-text-secondary">Explore our open positions today or send your resume to connect with our team.</p>
			</div>

			<div class="divide-y divide-divider rounded-2xl border border-border bg-surface">
				<?php foreach ( $positions as $job ) : ?>
					<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6">
						<div class="space-y-1">
							<span class="inline-block rounded-full bg-primary-50 px-3 py-0.5 text-xs font-semibold text-primary">
								<?php echo esc_html( $job['dept'] ); ?>
							</span>
							<h3 class="h5 text-secondary-dark"><?php echo esc_html( $job['title'] ); ?></h3>
							<p class="caption text-text-secondary flex items-center gap-1.5">
								<?php echo tech5_icon( 'ui/map-pin', 'w-4 h-4 text-text-disabled' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php echo esc_html( $job['location'] ); ?></span>
							</p>
						</div>
						<a href="#cta-contact" class="btn btn-outline shrink-0">Apply Now</a>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php
	get_template_part(
		'template-parts/home/section-cta',
		null,
		array(
			'title'     => 'Want to Build the Future of Biometrics?',
			'subtitle'  => 'If this sounds like your dream job, TECH5 USA is looking for you.',
			'btn_label' => 'Contact Our Team',
		)
	);
	?>

</main>

<?php
get_footer();
