<?php
/**
 * Template Name: Product — T5-Investigative
 * Figma: 00 Source Website · LE-INVESTIGATIVE (765:11742)
 *
 * @package Tech5
 */

get_header();

$highlights = array(
	array( 'icon' => 'ui/globe', 'title' => 'Browser-Based', 'desc' => 'No client application software to install or maintain.' ),
	array( 'icon' => 'ui/folder-search', 'title' => 'Digital Lineups', 'desc' => 'FBI-compliant sequential or simultaneous witness presentation.' ),
	array( 'icon' => 'ui/book-open-check', 'title' => 'Digital Mugbooks', 'desc' => 'Online and printed formats with configurable demographic filters.' ),
	array( 'icon' => 'ui/printer-check', 'title' => 'Courtroom Ready', 'desc' => 'Complete audit trails, timestamps, and printable case packages.' ),
);
?>

<main id="primary" class="site-main bg-surface">

	<?php
	get_template_part(
		'template-parts/sections/page-hero',
		null,
		array(
			'overline'   => 'T5-INVESTIGATE',
			'title'      => 'Turn Witness Recall into Actionable Leads',
			'subtitle'   => 'Purpose-built investigative biometric software for the critical stage after identification—when leads need to be validated, shared with witnesses, and documented for court.',
			'cta1_label' => 'Request a Demo',
			'cta1_url'   => '#cta-contact',
			'cta2_label' => 'See Key Steps',
			'cta2_url'   => '#workflow-steps',
			'graphic'    => 'hero/ai-core-workflow',
			'highlights' => $highlights,
		)
	);

	get_template_part(
		'template-parts/sections/capabilities-grid',
		null,
		array(
			'id'          => 'capabilities',
			'overline'    => 'KEY CAPABILITIES',
			'title'       => 'A Suite of Biometric Investigative Tools. One Platform.',
			'description' => 'T5-Investigate provides digital lineups and mugbooks in both printed and online formats for secure witness viewing from anywhere.',
			'cols'        => 3,
			'items'       => array(
				array( 'icon' => 'ui/user-group', 'title' => 'FBI-Compliant Digital Lineups', 'desc' => 'Double-blind, sequential, or simultaneous photo arrays with automatic filler selection.' ),
				array( 'icon' => 'ui/book-open', 'title' => 'Interactive Mugbooks', 'desc' => 'Filter agency booking repositories by physical descriptors, location, and incident criteria.' ),
				array( 'icon' => 'ui/shield-user', 'title' => 'Secure Remote Witness Viewing', 'desc' => 'Administer controlled witness sessions from any authorized browser with full session logging.' ),
				array( 'icon' => 'ui/file-pen-line', 'title' => 'Complete Audit Trail', 'desc' => 'Capture timestamps, administrator notes, witness selections, and confidence statements automatically.' ),
				array( 'icon' => 'ui/printer-check', 'title' => 'Document & Print Packages', 'desc' => 'Generate formatted lead reports and courtroom-ready exhibits in seconds.' ),
				array( 'icon' => 'ui/waypoints', 'title' => 'Direct T5-Identify Handoff', 'desc' => 'Biometric candidates flow straight into investigative packages without manual file exports.' ),
			),
		)
	);

	get_template_part(
		'template-parts/sections/steps-workflow',
		null,
		array(
			'overline'    => 'KEY STEPS',
			'title'       => 'From Candidate List to Courtroom-Ready Documentation',
			'description' => 'Four structured investigative stages designed for legal defensibility and investigator speed.',
			'steps'       => array(
				array( 'step' => '01', 'icon' => 'ui/folder-input', 'title' => 'Receive Candidates', 'desc' => 'Biometric search results from T5-Identify flow into T5-Investigate without manual file transfers or re-entry.' ),
				array( 'step' => '02', 'icon' => 'ui/folder-open-dot', 'title' => 'Build Your Package', 'desc' => 'Select your investigative tool (digital lineup or mugbook) and apply filters to refine candidate sets.' ),
				array( 'step' => '03', 'icon' => 'ui/eye', 'title' => 'Engage Witnesses', 'desc' => 'Administer lineups or mugbook reviews with full audit trail documentation: sequential or simultaneous presentation and timestamps.' ),
				array( 'step' => '04', 'icon' => 'ui/printer-check', 'title' => 'Document and Print', 'desc' => 'Generate formatted lead reports, comparison packages, and courtroom-ready documentation for case files.' ),
			),
		)
	);

	get_template_part(
		'template-parts/home/section-cta',
		null,
		array(
			'title'     => 'Strengthen Your Casework with T5-Investigate',
			'subtitle'  => 'Give investigators browser-based digital lineups, mugbooks, and automated audit trails.',
			'btn_label' => 'Contact TECH5',
		)
	);
	?>

</main>

<?php
get_footer();
