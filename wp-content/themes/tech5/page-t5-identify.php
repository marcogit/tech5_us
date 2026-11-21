<?php
/**
 * Template Name: Product — T5-Identify
 * Figma: 00 Source Website · LE-IDENTIFY (765:9827)
 *
 * @package Tech5
 */

get_header();

$highlights = array(
	array( 'icon' => 'ui/globe', 'title' => 'Browser-Based', 'desc' => 'Modern. Unified. No Client Application Software.' ),
	array( 'icon' => 'ui/brick-wall-shield', 'title' => 'AWS GovCloud', 'desc' => 'Mission-critical availability, reliability, scalability, resiliency, and security.' ),
	array( 'icon' => 'ui/shield-check', 'title' => 'NIST TOP-TIER', 'desc' => 'Fingerprint, Palm Print, Face, Iris, and Tattoo Algorithm Performance Evaluated and Rated by NIST.' ),
	array( 'icon' => 'ui/waypoints', 'title' => 'MORE MODALITIES', 'desc' => 'Fingerprint · Palm · Face · Iris · Tattoo · Biographic Data' ),
);
?>

<main id="primary" class="site-main bg-surface">

	<?php
	get_template_part(
		'template-parts/sections/page-hero',
		null,
		array(
			'overline'   => 'T5-IDENTIFY',
			'title'      => 'Quickly and Accurately Identify Individuals',
			'subtitle'   => 'Fast, accurate biometric identification built for law enforcement and criminal justice operations. Search faces, fingerprints, palms, iris, and tattoos across large-scale databases in seconds.',
			'cta1_label' => 'Request a Demo',
			'cta1_url'   => '#cta-contact',
			'cta2_label' => 'Key Capabilities',
			'cta2_url'   => '#capabilities',
			'graphic'    => 'hero/radar-visualization',
			'highlights' => $highlights,
		)
	);

	get_template_part(
		'template-parts/sections/capabilities-grid',
		null,
		array(
			'id'          => 'capabilities',
			'overline'    => 'KEY CAPABILITIES',
			'title'       => 'Browser-Based. No Client Software. Accessible Anywhere.',
			'description' => 'T5-Identify delivers browser-based biometric identification with no client application software to install and no proprietary hardware lock-in.',
			'cols'        => 3,
			'items'       => array(
				array( 'icon' => 'ui/user-search', 'title' => '1:N & 1:1 Multimodal Search', 'desc' => 'Run rapid searches across fingerprint, palm, face, iris, and tattoo repositories simultaneously.' ),
				array( 'icon' => 'ui/gauge', 'title' => 'Sub-Second Matching Speed', 'desc' => 'AI-driven matching engine engineered for high-throughput, time-critical operations.' ),
				array( 'icon' => 'ui/shield-check', 'title' => 'NIST Top-Tier Accuracy', 'desc' => 'Consistently ranked among top global performers across multiple NIST biometric evaluations.' ),
				array( 'icon' => 'ui/folder-bookmark', 'title' => 'Unified Candidate Review', 'desc' => 'Side-by-side comparison workspace with confidence scores and complete audit history.' ),
				array( 'icon' => 'ui/network', 'title' => 'Flexible Cloud or On-Premise', 'desc' => 'Deploy in AWS GovCloud or agency-managed data centers with full data sovereignty.' ),
				array( 'icon' => 'ui/waypoints', 'title' => 'Seamless Workflow Integration', 'desc' => 'Direct integration with T5-Capture and T5-Investigate plus open REST APIs.' ),
			),
		)
	);

	get_template_part(
		'template-parts/sections/modalities-strip',
		null,
		array(
			'title'       => 'Every Modality. One Platform.',
			'description' => 'T5-Identify supports the complete range of law enforcement biometrics, delivering multimodal accuracy across every enrollment and investigative database.',
		)
	);

	get_template_part(
		'template-parts/sections/steps-workflow',
		null,
		array(
			'overline'    => 'KEY STEPS',
			'title'       => 'How T5-Identify Works',
			'description' => 'A streamlined four-step identification workflow from evidence upload to verified candidate leads.',
			'steps'       => array(
				array( 'step' => '01', 'icon' => 'ui/file-up', 'title' => 'Submit a Search', 'desc' => 'Collect biometric and biographic data or upload evidence directly to initiate a search across one or more databases.' ),
				array( 'step' => '02', 'icon' => 'ui/waypoints', 'title' => 'Search Multiple Modalities', 'desc' => 'Run searches across multiple modalities (fingerprint + face, for example) for greater identification confidence.' ),
				array( 'step' => '03', 'icon' => 'ui/user-search', 'title' => 'Review Ranked Candidates', 'desc' => 'Inspect top-ranked matches side by side with quality metrics and examiner verification tools.' ),
				array( 'step' => '04', 'icon' => 'ui/folder-search', 'title' => 'Advance to Investigation', 'desc' => 'Send verified candidate lists directly into T5-Investigate for lineups, mugbooks, and case reporting.' ),
			),
		)
	);

	get_template_part(
		'template-parts/home/section-cta',
		null,
		array(
			'title'     => 'Ready to Accelerate Biometric Identification?',
			'subtitle'  => 'See how T5-Identify reduces backlogs and delivers faster case progression for your agency.',
			'btn_label' => 'Contact TECH5',
		)
	);
	?>

</main>

<?php
get_footer();
