<?php
/**
 * Template Name: Civil — Applicant Background Check
 * Figma: 00 Source Website · LE-CIVIL_APPLICANT (774:5891)
 *
 * @package Tech5
 */

get_header();

$provides = array(
	'Livescan hardware and software for collecting fingerprint, face (when required), and biographic data for criminal background checks',
	'Guided, browser-based applicant intake workflows',
	'Real-time image quality assurance to reduce rejections and re-collections',
	'Standards-compliant biometric capture meeting NIST and FBI specifications',
	'Secure electronic submission to state systems and authorized background check channelers',
	'Scalable platform supporting single-site, multi-site, and enterprise applicant processing deployments',
);

$does_not_provide = array(
	'Background check services',
	'Channeler services or authorized submission access (provided by your authorized partner)',
	'Results interpretation or adjudication',
);
?>

<main id="primary" class="site-main bg-surface">

	<?php
	get_template_part(
		'template-parts/sections/page-hero',
		null,
		array(
			'overline'   => 'CIVIL APPLICANT PROCESSING',
			'title'      => 'Simplify the Biometric Applicant Capture Process.',
			'subtitle'   => 'High-quality biometric enrollment technology for civil applicant processing—built for accuracy, compliance, and seamless electronic submission to state systems and authorized channelers.',
			'cta1_label' => 'Request a Demo',
			'cta1_url'   => '#cta-contact',
			'cta2_label' => 'What TECH5 Provides',
			'cta2_url'   => '#provides',
			'graphic'    => 'hero/data-flow-ai',
		)
	);
	?>

	<!-- What TECH5 Provides vs Does Not Provide (Figma 774:5901) -->
	<section id="provides" class="bg-surface py-14 lg:py-20">
		<div class="tech5-container space-y-10">
			<div class="max-w-[800px] space-y-3">
				<p class="overline text-accent">CLEAR ROLE &amp; COMPLIANCE</p>
				<h2 class="h1 text-secondary-dark">The Enrollment Platform. Not the Background Check.</h2>
				<p class="body text-text-secondary">
					TECH5 provides the applicant fingerprinting software and livescan hardware workstations that agencies, applicant processing centers, and authorized partners rely on. Criminal record checks are performed by the FBI or other government agencies.
				</p>
			</div>

			<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
				<!-- What TECH5 Provides -->
				<div class="lg:col-span-7 rounded-2xl border border-secondary/30 bg-surface-tertiary p-6 sm:p-8 space-y-5">
					<div class="flex items-center gap-3">
						<span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-secondary text-white">
							<?php echo tech5_icon( 'ui/check', 'w-5 h-5 text-white' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<h3 class="h4 text-secondary-dark">What TECH5 Provides</h3>
					</div>
					<ul class="space-y-3 list-none m-0 p-0">
						<?php foreach ( $provides as $item ) : ?>
							<li class="flex items-start gap-3">
								<span class="mt-0.5 text-secondary shrink-0">
									<?php echo tech5_icon( 'ui/shield-check', 'w-5 h-5 text-secondary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<span class="body-sm text-text-secondary"><?php echo esc_html( $item ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>

				<!-- What TECH5 Does Not Provide -->
				<div class="lg:col-span-5 rounded-2xl border border-border bg-surface p-6 sm:p-8 space-y-5">
					<div class="flex items-center gap-3">
						<span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-primary-50 text-primary">
							<?php echo tech5_icon( 'ui/circle-alert', 'w-5 h-5 text-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<h3 class="h4 text-secondary-dark">What TECH5 Does Not Provide</h3>
					</div>
					<ul class="space-y-3 list-none m-0 p-0">
						<?php foreach ( $does_not_provide as $item ) : ?>
							<li class="flex items-start gap-3">
								<span class="mt-0.5 text-text-disabled shrink-0">
									<?php echo tech5_icon( 'ui/triangle-alert', 'w-5 h-5 text-accent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<span class="body-sm text-text-secondary"><?php echo esc_html( $item ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
					<div class="rounded-lg bg-primary-dark p-4 text-white/90 caption">
						<strong>Notice:</strong> TECH5 provides biometric fingerprint capture solutions. Criminal record checks are performed by the FBI or other government agencies.
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php
	get_template_part(
		'template-parts/sections/steps-workflow',
		null,
		array(
			'overline'    => 'APPLICANT ENROLLMENT',
			'title'       => 'A Simple Capture Workflow.',
			'description' => 'T5-Capture guides operators through every step of the applicant enrollment process, from biographic intake to verified electronic submission.',
			'steps'       => array(
				array( 'step' => '01', 'icon' => 'ui/file-user', 'title' => 'Collect Information', 'desc' => 'Begin the session by entering the applicant’s biographic information, identification numbers, and reason for fingerprinting.' ),
				array( 'step' => '02', 'icon' => 'ui/fingerprint-pattern', 'title' => 'Capture Fingerprints', 'desc' => 'Guided livescan capture of rolled and flat prints (plus photo when required) with instant operator feedback.' ),
				array( 'step' => '03', 'icon' => 'ui/shield-check', 'title' => 'Quality Assurance', 'desc' => 'Real-time NIST/FBI image quality scoring prevents rejections and costly applicant re-collections.' ),
				array( 'step' => '04', 'icon' => 'ui/file-up', 'title' => 'Submit Securely', 'desc' => 'Transmit encrypted electronic submissions directly to state repositories or authorized FBI channelers.' ),
			),
		)
	);

	get_template_part(
		'template-parts/home/section-cta',
		null,
		array(
			'title'     => 'Ready to Upgrade Your Applicant Capture Workstations?',
			'subtitle'  => 'Connect with TECH5 USA to explore turnkey software and livescan hardware options.',
			'btn_label' => 'Contact TECH5',
		)
	);
	?>

</main>

<?php
get_footer();
