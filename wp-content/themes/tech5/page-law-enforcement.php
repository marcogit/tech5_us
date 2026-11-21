<?php
/**
 * Template Name: Law Enforcement Solutions
 * Figma: 00 Source Website · LE-SOLUTIONS (765:7951)
 *
 * @package Tech5
 */

get_header();

$theme_uri = get_template_directory_uri();

$highlights = array(
	array( 'icon' => 'ui/globe', 'title' => 'Browser-Based', 'desc' => 'Modern. Unified. No Client Application Software.' ),
	array( 'icon' => 'ui/brick-wall-shield', 'title' => 'AWS GovCloud', 'desc' => 'Mission-critical availability, reliability, scalability, resiliency, and security.' ),
	array( 'icon' => 'ui/trophy', 'title' => 'Proven Solution', 'desc' => 'Trusted by agencies worldwide with hundreds of deployments.' ),
	array( 'icon' => 'ui/shield-check', 'title' => 'NIST Top-Tier', 'desc' => 'Fingerprint, Face, Iris, and Tattoo Performance.' ),
);
?>

<main id="primary" class="site-main bg-surface">

	<?php
	get_template_part(
		'template-parts/sections/page-hero',
		null,
		array(
			'overline'   => 'LAW ENFORCEMENT SOLUTIONS',
			'title'      => 'A Complete Biometric Workflow. A Single Unified Platform.',
			'subtitle'   => 'TECH5 products map directly to the way law enforcement agencies work—unifying biometric capture, high-speed identification, and digital investigations in one browser-based platform.',
			'cta1_label' => 'Request a Demo',
			'cta1_url'   => '#cta-contact',
			'cta2_label' => 'Explore Products',
			'cta2_url'   => '#identify-candidates',
			'graphic'    => 'hero/biometric-ecosystem',
			'highlights' => $highlights,
		)
	);

	// 1. Identify Top Candidates (T5-Identify).
	get_template_part(
		'template-parts/sections/capabilities-grid',
		null,
		array(
			'id'          => 'identify-candidates',
			'overline'    => 'T5-IDENTIFY · KEY CAPABILITIES',
			'title'       => 'Identify Top Candidates',
			'description' => 'Fast, accurate biometric identification built for law enforcement operations. T5-Identify searches biometric databases using AI-powered multimodal algorithms.',
			'cols'        => 3,
			'bg_class'    => 'bg-surface',
			'items'       => array(
				array( 'icon' => 'ui/fingerprint-pattern', 'title' => 'AFIS Fingerprint Matching', 'desc' => 'Fingerprint matching system for identifying rolled and flat searches against AFIS.' ),
				array( 'icon' => 'ui/user-search', 'title' => '1:N & 1:1 Facial Recognition', 'desc' => 'Facial recognition for law enforcement with 1:N and 1:1 searching across criminal databases.' ),
				array( 'icon' => 'ui/eye', 'title' => 'Iris & Tattoo Recognition', 'desc' => 'High-accuracy iris and tattoo matching across large-scale criminal repositories.' ),
				array( 'icon' => 'ui/gauge', 'title' => 'Real-Time Search Results', 'desc' => 'Sub-second candidate generation to accelerate time-critical agency operations.' ),
				array( 'icon' => 'ui/brick-wall-shield', 'title' => 'CJIS-Compliant Architecture', 'desc' => 'Built for AWS GovCloud and on-premise deployments with strict audit controls.' ),
				array( 'icon' => 'ui/globe', 'title' => 'Zero Client Software', 'desc' => 'Accessible from any modern browser with no proprietary workstation lock-in.' ),
			),
		)
	);

	// 2. Advance Your Investigations (T5-Investigate).
	get_template_part(
		'template-parts/home/section-solution-split',
		null,
		array(
			'id'          => 'advance-investigations',
			'title'       => 'Advance Your <span class="text-primary">Investigations</span>',
			'subtitle'    => 'T5-Investigate · Turn Biometric Data into Actionable Leads',
			'description' => 'Build FBI-compliant digital lineups, manage mugbooks, and conduct remote or in-person witness viewings with full courtroom-ready audit trails.',
			'items'       => array(
				array( 'icon' => 'ui/folder-search', 'text' => 'Digital lineups & mugbooks in online and printed formats' ),
				array( 'icon' => 'ui/file-check-corner', 'text' => 'Sequential or simultaneous witness presentation with full audit log' ),
				array( 'icon' => 'ui/user-group', 'text' => 'Seamless candidate handoff from T5-Identify' ),
				array( 'icon' => 'ui/printer-check', 'text' => 'Courtroom-ready lead reports and comparison packages' ),
			),
			'cta_label'   => 'Explore T5-Investigate',
			'cta_url'     => tech5_page_url( 't5-investigative', '#' ),
			'image_url'   => $theme_uri . '/assets/images/pages/home/t5-investigate.png',
			'reverse'     => false,
			'bg_class'    => 'bg-surface-secondary',
		)
	);

	// 3. Biometric Capture (T5-Capture).
	get_template_part(
		'template-parts/home/section-solution-split',
		null,
		array(
			'id'          => 'biometric-capture',
			'title'       => 'Biometric <span class="text-primary">Capture</span>',
			'subtitle'    => 'T5-Capture · Hardware-Agnostic Criminal Booking & Enrollment',
			'description' => 'Collect rolled and flat fingerprints, palm prints, mugshots, iris, scars/marks/tattoos, and biographic data from one intuitive browser interface.',
			'items'       => array(
				array( 'icon' => 'ui/fingerprint-pattern', 'text' => 'Guided criminal booking, prison intake, and applicant enrollment' ),
				array( 'icon' => 'ui/shield-check', 'text' => 'Real-time NIST/FBI quality assurance before submission' ),
				array( 'icon' => 'ui/network', 'text' => 'Hardware-agnostic support for certified livescan devices' ),
				array( 'icon' => 'ui/file-up', 'text' => 'Direct electronic submission to state and federal systems' ),
			),
			'cta_label'   => 'Explore T5-Capture',
			'cta_url'     => tech5_page_url( 't5-capture', '#' ),
			'image_url'   => $theme_uri . '/assets/images/pages/home/t5-capture.png',
			'reverse'     => true,
			'bg_class'    => 'bg-surface',
		)
	);

	get_template_part(
		'template-parts/home/section-cta',
		null,
		array(
			'title'     => 'Ready to Modernize Your Criminal Justice Solutions?',
			'subtitle'  => 'Talk to a TECH5 USA specialist about deploying a modern criminal justice platform for your agency.',
			'btn_label' => 'Contact TECH5',
		)
	);
	?>

</main>

<?php
get_footer();
