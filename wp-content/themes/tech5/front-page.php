<?php
/**
 * Front Page template — TECH5 USA HOME (Figma 00 Source Website · 765:5471).
 *
 * Composed modularly from reusable template-parts and powered by
 * Secure Custom Fields (SCF) registered in inc/scf-home.php.
 *
 * @package Tech5
 */

get_header();

$theme_uri = get_template_directory_uri();

$split_paragraphs = static function ( $text ) {
	return preg_split( '/\r\n\r\n|\n\n/', trim( (string) $text ) );
};
?>

<main id="primary" class="site-main bg-surface">

	<?php
	// 1. Hero + Floating Highlights Bar (765:5474 + 765:5485).
	get_template_part( 'template-parts/home/section-hero' );

	// 2. Complete Biometric Workflow (765:5475).
	get_template_part( 'template-parts/home/section-workflow' );

	// 3. Core Product · T5-Capture (765:5476).
	get_template_part(
		'template-parts/home/section-product-split',
		null,
		array(
			'id'          => 't5-capture',
			'title'       => tech5_scf( 'home_capture_title', 'T5-Capture' ),
			'lead'        => tech5_scf( 'home_capture_lead', 'Biometric enrollment and data capture built for the realities of modern law enforcement.' ),
			'paragraphs'  => $split_paragraphs(
				tech5_scf(
					'home_capture_body',
					"Streamline booking and applicant workflows with fast, accurate capture of fingerprints, face, iris, tattoos, and biographic data—all from a browser-based platform.\n\nReduce errors, speed processing, and ensure compliance while keeping officers focused on the job, not the technology."
				)
			),
			'cta_label'   => 'Learn More',
			'cta_url'     => tech5_page_url( 't5-capture', '#t5-capture' ),
			'visual_type' => 'image',
			'image_url'   => $theme_uri . '/assets/images/pages/home/t5-capture.png',
			'image_alt'   => 'T5-Capture biometric enrollment on tablet with +50% faster processing, 99% higher accuracy, 100% compliance',
			'reverse'     => false,
			'card_bg'     => true,
		)
	);

	// 4. Core Product · T5-Identify (765:5477).
	get_template_part(
		'template-parts/home/section-product-split',
		null,
		array(
			'id'          => 't5-identify',
			'title'       => tech5_scf( 'home_identify_title', 'T5-Identify' ),
			'lead'        => tech5_scf( 'home_identify_lead', 'Fast, accurate biometric identification built for time-critical law enforcement operations.' ),
			'paragraphs'  => $split_paragraphs(
				tech5_scf(
					'home_identify_body',
					"Match faces, fingerprints, and more against large-scale databases in seconds using advanced AI-driven algorithms.\n\nGenerate actionable leads faster, reduce investigative backlogs, and give officers the confidence to act decisively."
				)
			),
			'cta_label'   => 'Learn More',
			'cta_url'     => tech5_page_url( 't5-identify', '#t5-identify' ),
			'visual_type' => 'metrics',
			'reverse'     => true,
			'card_bg'     => true,
		)
	);

	// 5. Core Product · T5-Investigate (765:5478).
	get_template_part(
		'template-parts/home/section-product-split',
		null,
		array(
			'id'          => 't5-investigative',
			'title'       => tech5_scf( 'home_investigate_title', 'T5-Investigate' ),
			'lead'        => tech5_scf( 'home_investigate_lead', 'Investigative tools built to turn biometric data into real leads.' ),
			'paragraphs'  => $split_paragraphs(
				tech5_scf(
					'home_investigate_body',
					"Create digital lineups, manage mugbooks, and enable secure witness viewing from anywhere.\n\nAccelerate suspect identification, strengthen casework, and give investigators the tools they need to move faster with confidence."
				)
			),
			'cta_label'   => 'Learn More',
			'cta_url'     => tech5_page_url( 't5-investigative', '#t5-investigative' ),
			'visual_type' => 'image',
			'image_url'   => $theme_uri . '/assets/images/pages/home/t5-investigate.png',
			'image_alt'   => 'T5-Investigate workflow: Capture, Analyze, Identify with related records, candidates, and evidences',
			'reverse'     => false,
			'card_bg'     => false,
		)
	);

	// 6. Solutions · Law Enforcement (765:5479).
	get_template_part(
		'template-parts/home/section-solution-split',
		null,
		array(
			'id'          => 'law-enforcement',
			'title'       => '<span class="text-primary">' . esc_html( tech5_scf( 'home_law_title', 'Law Enforcement' ) ) . '</span>',
			'subtitle'    => tech5_scf( 'home_law_subtitle', 'Biometric Identification for Law Enforcement' ),
			'description' => tech5_scf( 'home_law_desc', 'Capture, identify, and investigate with a unified biometric workflow designed for real-world policing and criminal identification.' ),
			'items'       => array(
				array( 'icon' => 'ui/book-open-check', 'text' => 'Criminal booking and biometric enrollment' ),
				array( 'icon' => 'ui/user-search', 'text' => 'Suspect identification and biometric matching' ),
				array( 'icon' => 'ui/shield-user', 'text' => 'Facial and fingerprint recognition' ),
				array( 'icon' => 'ui/file-user', 'text' => 'Investigative tools including digital lineups' ),
			),
			'cta_label'   => 'Learn More',
			'cta_url'     => tech5_page_url( 'law-enforcement', '#law-enforcement' ),
			'cta_full'    => true,
			'image_url'   => $theme_uri . '/assets/images/pages/home/law-enforcement.png',
			'image_alt'   => 'Biometric identification for Law Enforcement',
			'reverse'     => true,
			'bg_class'    => 'bg-surface-secondary',
		)
	);

	// 7. Solutions · Applicant Background Check / Civil (765:5480).
	get_template_part(
		'template-parts/home/section-solution-split',
		null,
		array(
			'id'          => 'civil',
			'title'       => esc_html( tech5_scf( 'home_civil_title', 'Applicant Background Check' ) ),
			'subtitle'    => tech5_scf( 'home_civil_subtitle', 'Biometric Capture for Criminal Record Checks' ),
			'description' => tech5_scf( 'home_civil_desc', 'Capture biometric and biographic data for submission to authorized background check providers and agencies.' ),
			'items'       => array(
				array( 'icon' => 'ui/fingerprint-pattern', 'text' => 'Electronic fingerprint capture' ),
				array( 'icon' => 'ui/building-complex', 'text' => 'Turnkey software and hardware solution' ),
				array( 'icon' => 'ui/book-open-check', 'text' => 'Integration with state agencies for submission to the FBI' ),
				array( 'icon' => 'ui/file-check', 'text' => 'High-quality image assurance' ),
			),
			'cta_label'   => 'Explore Applicant Processing Solutions',
			'cta_url'     => tech5_page_url( 'civil-applicant', '#civil' ),
			'cta_full'    => true,
			'image_url'   => $theme_uri . '/assets/images/pages/home/applicant-background-check.png',
			'image_alt'   => 'Multimodal biometric capture for Applicant Background Check',
			'reverse'     => false,
			'bg_class'    => 'bg-surface',
		)
	);

	// 8. Technology · Industry-Leading Biometric Algorithms (765:5481).
	get_template_part(
		'template-parts/home/section-solution-split',
		null,
		array(
			'id'          => 'technology',
			'title'       => 'Industry-Leading<br><span class="text-primary">Biometric Algorithms</span>',
			'subtitle'    => '',
			'description' => tech5_scf( 'home_tech_desc', 'TECH5’s AI-powered biometric algorithms are consistently ranked among the top performers in NIST evaluations across multiple modalities.' ),
			'items'       => array(
				array( 'icon' => 'ui/shield-user', 'text' => 'Multimodal biometrics (face, fingerprint, tattoo, palm, iris)' ),
				array( 'icon' => 'ui/waypoints', 'text' => 'AI-powered biometric matching' ),
				array( 'icon' => 'ui/brick-wall-shield', 'text' => 'High-accuracy identification at scale' ),
				array( 'icon' => 'ui/folder-search', 'text' => 'Real-time biometric search' ),
			),
			'cta_label'   => 'Learn More',
			'cta_url'     => '#technology',
			'cta_full'    => false,
			'image_url'   => $theme_uri . '/assets/images/pages/home/biometric-algorithms.png',
			'image_alt'   => 'AI-powered multimodal biometric algorithms',
			'reverse'     => true,
			'bg_class'    => 'bg-surface',
		)
	);

	// 9. Real-World Applications & Built for Scale (765:5482).
	get_template_part( 'template-parts/home/section-use-cases' );

	// 10. Corporate CTA Banner (765:5483).
	get_template_part( 'template-parts/home/section-cta' );
	?>

</main>

<?php
get_footer();
