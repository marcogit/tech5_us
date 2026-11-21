<?php
/**
 * Template Name: Product — T5-Capture
 * Figma: 00 Source Website · LE-CAPTURE (766:5514)
 *
 * @package Tech5
 */

get_header();

$highlights = array(
	array( 'icon' => 'ui/globe', 'title' => 'Browser-Based', 'desc' => 'No client application software to install on booking stations.' ),
	array( 'icon' => 'ui/network', 'title' => 'Hardware-Agnostic', 'desc' => 'Works with FBI-certified livescan scanners, cameras, and mobile devices.' ),
	array( 'icon' => 'ui/shield-check', 'title' => '100% Compliance', 'desc' => 'Automated NIST/FBI EBTS quality checks before submission.' ),
	array( 'icon' => 'ui/gauge', 'title' => '+50% Faster', 'desc' => 'Guided enrollment workflows that reduce booking time and rejections.' ),
);
?>

<main id="primary" class="site-main bg-surface">

	<?php
	get_template_part(
		'template-parts/sections/page-hero',
		null,
		array(
			'overline'   => 'T5-CAPTURE',
			'title'      => 'Biometric Capture. Simplified.',
			'subtitle'   => 'A modern, browser-based, hardware-agnostic enrollment platform built for criminal booking, prison intake, and applicant processing—collecting fingerprints, palm prints, face, iris, and tattoos from one unified workspace.',
			'cta1_label' => 'Request a Demo',
			'cta1_url'   => '#cta-contact',
			'cta2_label' => 'Key Steps',
			'cta2_url'   => '#workflow-steps',
			'graphic'    => 'hero/circular-workflow',
			'highlights' => $highlights,
		)
	);

	get_template_part(
		'template-parts/sections/capabilities-grid',
		null,
		array(
			'id'          => 'capabilities',
			'overline'    => 'KEY CAPABILITIES',
			'title'       => 'Capture the Right Data. The First Time.',
			'description' => 'T5-Capture is modern, browser-based biometric enrollment software built for the way law enforcement works—fast, flexible, and compliant.',
			'cols'        => 3,
			'items'       => array(
				array( 'icon' => 'ui/fingerprint-pattern', 'title' => 'Multi-Modal Enrollment', 'desc' => 'Capture rolled and flat fingerprints, palm prints, facial mugshots, iris, scars, marks, and tattoos.' ),
				array( 'icon' => 'ui/file-check-corner', 'title' => 'Real-Time Quality Assurance', 'desc' => 'Automated checks flag low-quality captures before finalizing records, minimizing state/FBI rejections.' ),
				array( 'icon' => 'ui/globe', 'title' => 'Zero-Install Browser UI', 'desc' => 'Deploy updates centrally and run on any modern workstation without local software installations.' ),
				array( 'icon' => 'ui/network', 'title' => 'Hardware-Agnostic Capture', 'desc' => 'Connect certified livescan hardware, webcams, and peripheral devices without vendor lock-in.' ),
				array( 'icon' => 'ui/file-up', 'title' => 'Standards-Compliant Submission', 'desc' => 'Native NIST and FBI EBTS packaging for direct electronic transmission to state AFIS and federal systems.' ),
				array( 'icon' => 'ui/brick-wall-shield', 'title' => 'CJIS & Privacy Ready', 'desc' => 'Encrypted transmission, role-based access, and complete operator audit logging.' ),
			),
		)
	);

	get_template_part(
		'template-parts/sections/modalities-strip',
		null,
		array(
			'title'       => 'More Modalities. One Capture Platform.',
			'description' => 'Support every booking and civil applicant capture requirement from a single guided interface.',
		)
	);

	get_template_part(
		'template-parts/sections/steps-workflow',
		null,
		array(
			'overline'    => 'KEY STEPS',
			'title'       => 'Streamlined Booking & Enrollment Workflow',
			'description' => 'Guided step-by-step capture keeps officers focused on the job, not the technology.',
			'steps'       => array(
				array( 'step' => '01', 'icon' => 'ui/file-user', 'title' => 'Begin Enrollment', 'desc' => 'Open T5-Capture in any modern browser and initiate a new subject record with biographic information.' ),
				array( 'step' => '02', 'icon' => 'ui/fingerprint-pattern', 'title' => 'Collect Biometrics', 'desc' => 'Follow guided prompts to collect fingerprints, palm prints, face, iris, tattoos, and signatures.' ),
				array( 'step' => '03', 'icon' => 'ui/shield-check', 'title' => 'Validate Quality', 'desc' => 'Quality assurance checks flag images that do not meet submission standards before the record is finalized.' ),
				array( 'step' => '04', 'icon' => 'ui/file-up', 'title' => 'Submit Electronically', 'desc' => 'Transmit NIST-compliant records seamlessly to state AFIS, FBI, or T5-Identify databases.' ),
			),
		)
	);

	get_template_part(
		'template-parts/home/section-cta',
		null,
		array(
			'title'     => 'Ready to Simplify Your Biometric Capture?',
			'subtitle'  => 'Talk with a TECH5 USA specialist to schedule a live walkthrough of T5-Capture.',
			'btn_label' => 'Contact TECH5',
		)
	);
	?>

</main>

<?php
get_footer();
