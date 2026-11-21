<?php
/**
 * Template Name: Company — Certifications
 * Figma: 00 Source Website · T5_CERTIFICATIONS (737:4193)
 *
 * @package Tech5
 */

get_header();

$certifications = array(
	array(
		'icon'  => 'ui/shield-check',
		'badge' => 'NIST Top-Tier',
		'title' => 'NIST Biometric Evaluations (FRTE / MINEX / IREX / PFT)',
		'desc'  => 'TECH5’s AI-powered face, fingerprint, iris, and palm algorithms consistently achieve top-tier performance in independent NIST benchmarks.',
	),
	array(
		'icon'  => 'ui/brick-wall-shield',
		'badge' => 'CJIS & GovCloud',
		'title' => 'FBI CJIS & AWS GovCloud Readiness',
		'desc'  => 'Architected for law enforcement security policies, end-to-end encryption, role-based access controls, and full auditability.',
	),
	array(
		'icon'  => 'ui/file-check-corner',
		'badge' => 'FBI EBTS / NIST',
		'title' => 'FBI EBTS & ANSI/NIST-ITL Compliance',
		'desc'  => 'Native support for criminal booking and civil applicant electronic biometric transmission standards.',
	),
	array(
		'icon'  => 'ui/trophy',
		'badge' => 'ISO / IEC',
		'title' => 'ISO/IEC Biometric Quality & Interoperability Standards',
		'desc'  => 'Strict adherence to international biometric data interchange, liveness, and image quality assurance specifications.',
	),
);
?>

<main id="primary" class="site-main bg-surface">

	<?php
	get_template_part(
		'template-parts/sections/page-hero',
		null,
		array(
			'overline' => 'COMPANY · TRUST & COMPLIANCE',
			'title'    => 'Certifications',
			'subtitle' => 'At TECH5 USA we continuously invest in research and development of our core technologies for biometric capture and matching—backed by independent evaluations and government standards.',
			'compact'  => true,
		)
	);
	?>

	<section class="bg-surface py-14 lg:py-20">
		<div class="tech5-container space-y-10">
			<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
				<?php foreach ( $certifications as $cert ) : ?>
					<div class="rounded-2xl border border-border bg-surface p-7 shadow-xs space-y-4 hover:border-primary transition-colors">
						<div class="flex items-center justify-between gap-4">
							<span class="inline-flex h-12 w-12 items-center justify-center rounded-lg bg-primary text-white">
								<?php echo tech5_icon( $cert['icon'], 'w-6 h-6 text-white' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
							<span class="rounded-full bg-primary-50 px-3 py-1 overline text-primary">
								<?php echo esc_html( $cert['badge'] ); ?>
							</span>
						</div>
						<h2 class="h4 text-secondary-dark"><?php echo esc_html( $cert['title'] ); ?></h2>
						<p class="body-sm text-text-secondary"><?php echo esc_html( $cert['desc'] ); ?></p>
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
			'title'     => 'Would You Like to Learn More?',
			'subtitle'  => 'Contact us to speak to an expert in the identity management field.',
			'btn_label' => 'Contact TECH5',
		)
	);
	?>

</main>

<?php
get_footer();
