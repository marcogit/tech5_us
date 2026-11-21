<?php
/**
 * Secure Custom Fields (SCF) local field group for the HOME page (front-page.php).
 *
 * Uses the standard SCF/ACF API (`acf_add_local_field_group` + `get_field`).
 * Every field falls back cleanly to the audited Figma production copy/assets when empty.
 *
 * @package Tech5
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper: safely read an SCF field with a fallback default.
 *
 * @param string $field_name SCF field name.
 * @param mixed  $default    Default value when SCF is inactive or field is empty.
 * @return mixed
 */
function tech5_scf( $field_name, $default = '' ) {
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $field_name );
		if ( null !== $value && '' !== $value && false !== $value ) {
			return $value;
		}
	}
	return $default;
}

/**
 * Register SCF field group for HOME (Front Page).
 */
function tech5_register_home_scf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_tech5_home',
			'title'    => 'HOME · Secciones TECH5 USA (SCF)',
			'fields'   => array(
				// TAB 1: Hero & Highlights Bar.
				array(
					'key'   => 'field_home_tab_hero',
					'label' => '1. Hero & Highlights',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_home_hero_subtitle',
					'label'         => 'Hero Subtítulo',
					'name'          => 'home_hero_subtitle',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => 'AI-powered biometric capture, identification, and investigation solutions for law enforcement and applicant processing workflows.',
				),
				array(
					'key'           => 'field_home_hero_cta1_label',
					'label'         => 'Botón 1 (Outline) Texto',
					'name'          => 'home_hero_cta1_label',
					'type'          => 'text',
					'default_value' => 'Explore Solutions',
				),
				array(
					'key'           => 'field_home_hero_cta1_url',
					'label'         => 'Botón 1 URL',
					'name'          => 'home_hero_cta1_url',
					'type'          => 'url',
					'default_value' => '#law-enforcement',
				),
				array(
					'key'           => 'field_home_hero_cta2_label',
					'label'         => 'Botón 2 (Orange) Texto',
					'name'          => 'home_hero_cta2_label',
					'type'          => 'text',
					'default_value' => 'Request a Demo',
				),
				array(
					'key'           => 'field_home_hero_cta2_url',
					'label'         => 'Botón 2 URL',
					'name'          => 'home_hero_cta2_url',
					'type'          => 'url',
					'default_value' => '#cta-contact',
				),
				array(
					'key'           => 'field_home_hero_image',
					'label'         => 'Imagen de fondo Hero (opcional)',
					'name'          => 'home_hero_image',
					'type'          => 'image',
					'return_format' => 'url',
				),

				// TAB 2: Workflow.
				array(
					'key'   => 'field_home_tab_workflow',
					'label' => '2. Workflow',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_home_workflow_title',
					'label'         => 'Título Workflow',
					'name'          => 'home_workflow_title',
					'type'          => 'text',
					'default_value' => 'A Complete Biometric Workflow',
				),
				array(
					'key'           => 'field_home_workflow_image',
					'label'         => 'Diagrama Workflow (opcional)',
					'name'          => 'home_workflow_image',
					'type'          => 'image',
					'return_format' => 'url',
				),

				// TAB 3: Core Products (T5-Capture, T5-Identify, T5-Investigate).
				array(
					'key'   => 'field_home_tab_products',
					'label' => '3. Core Products',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_home_capture_title',
					'label'         => 'T5-Capture · Título',
					'name'          => 'home_capture_title',
					'type'          => 'text',
					'default_value' => 'T5-Capture',
				),
				array(
					'key'           => 'field_home_capture_lead',
					'label'         => 'T5-Capture · Entradilla Bold',
					'name'          => 'home_capture_lead',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => 'Biometric enrollment and data capture built for the realities of modern law enforcement.',
				),
				array(
					'key'           => 'field_home_capture_body',
					'label'         => 'T5-Capture · Descripción',
					'name'          => 'home_capture_body',
					'type'          => 'textarea',
					'rows'          => 4,
					'default_value' => "Streamline booking and applicant workflows with fast, accurate capture of fingerprints, face, iris, tattoos, and biographic data—all from a browser-based platform.\n\nReduce errors, speed processing, and ensure compliance while keeping officers focused on the job, not the technology.",
				),
				array(
					'key'           => 'field_home_identify_title',
					'label'         => 'T5-Identify · Título',
					'name'          => 'home_identify_title',
					'type'          => 'text',
					'default_value' => 'T5-Identify',
				),
				array(
					'key'           => 'field_home_identify_lead',
					'label'         => 'T5-Identify · Entradilla Bold',
					'name'          => 'home_identify_lead',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => 'Fast, accurate biometric identification built for time-critical law enforcement operations.',
				),
				array(
					'key'           => 'field_home_identify_body',
					'label'         => 'T5-Identify · Descripción',
					'name'          => 'home_identify_body',
					'type'          => 'textarea',
					'rows'          => 4,
					'default_value' => "Match faces, fingerprints, and more against large-scale databases in seconds using advanced AI-driven algorithms.\n\nGenerate actionable leads faster, reduce investigative backlogs, and give officers the confidence to act decisively.",
				),
				array(
					'key'           => 'field_home_investigate_title',
					'label'         => 'T5-Investigate · Título',
					'name'          => 'home_investigate_title',
					'type'          => 'text',
					'default_value' => 'T5-Investigate',
				),
				array(
					'key'           => 'field_home_investigate_lead',
					'label'         => 'T5-Investigate · Entradilla Bold',
					'name'          => 'home_investigate_lead',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => 'Investigative tools built to turn biometric data into real leads.',
				),
				array(
					'key'           => 'field_home_investigate_body',
					'label'         => 'T5-Investigate · Descripción',
					'name'          => 'home_investigate_body',
					'type'          => 'textarea',
					'rows'          => 4,
					'default_value' => "Create digital lineups, manage mugbooks, and enable secure witness viewing from anywhere.\n\nAccelerate suspect identification, strengthen casework, and give investigators the tools they need to move faster with confidence.",
				),

				// TAB 4: Solutions (Law Enforcement & Civil Applicant).
				array(
					'key'   => 'field_home_tab_solutions',
					'label' => '4. Solutions',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_home_law_title',
					'label'         => 'Law Enforcement · Título',
					'name'          => 'home_law_title',
					'type'          => 'text',
					'default_value' => 'Law Enforcement',
				),
				array(
					'key'           => 'field_home_law_subtitle',
					'label'         => 'Law Enforcement · Subtítulo Bold',
					'name'          => 'home_law_subtitle',
					'type'          => 'text',
					'default_value' => 'Biometric Identification for Law Enforcement',
				),
				array(
					'key'           => 'field_home_law_desc',
					'label'         => 'Law Enforcement · Descripción',
					'name'          => 'home_law_desc',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => 'Capture, identify, and investigate with a unified biometric workflow designed for real-world policing and criminal identification.',
				),
				array(
					'key'           => 'field_home_civil_title',
					'label'         => 'Civil Applicant · Título',
					'name'          => 'home_civil_title',
					'type'          => 'text',
					'default_value' => 'Applicant Background Check',
				),
				array(
					'key'           => 'field_home_civil_subtitle',
					'label'         => 'Civil Applicant · Subtítulo Bold',
					'name'          => 'home_civil_subtitle',
					'type'          => 'text',
					'default_value' => 'Biometric Capture for Criminal Record Checks',
				),
				array(
					'key'           => 'field_home_civil_desc',
					'label'         => 'Civil Applicant · Descripción',
					'name'          => 'home_civil_desc',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => 'Capture biometric and biographic data for submission to authorized background check providers and agencies.',
				),

				// TAB 5: Technology & Use Cases.
				array(
					'key'   => 'field_home_tab_tech',
					'label' => '5. Technology & Scale',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_home_tech_title',
					'label'         => 'Technology · Título',
					'name'          => 'home_tech_title',
					'type'          => 'text',
					'default_value' => 'Industry-Leading Biometric Algorithms',
				),
				array(
					'key'           => 'field_home_tech_desc',
					'label'         => 'Technology · Descripción',
					'name'          => 'home_tech_desc',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => 'TECH5’s AI-powered biometric algorithms are consistently ranked among the top performers in NIST evaluations across multiple modalities.',
				),
				array(
					'key'           => 'field_home_scale_desc',
					'label'         => 'Built for Scale · Descripción',
					'name'          => 'home_scale_desc',
					'type'          => 'textarea',
					'rows'          => 2,
					'default_value' => 'Deploy biometric systems on-premises or in the cloud with scalable architecture designed for large biometric databases and high-throughput environments.',
				),

				// TAB 6: CTA Banner.
				array(
					'key'   => 'field_home_tab_cta',
					'label' => '6. CTA Banner',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_home_cta_title',
					'label'         => 'CTA · Título',
					'name'          => 'home_cta_title',
					'type'          => 'text',
					'default_value' => 'Ready to Modernize Your Biometric Workflow?',
				),
				array(
					'key'           => 'field_home_cta_btn_label',
					'label'         => 'CTA · Texto Botón',
					'name'          => 'home_cta_btn_label',
					'type'          => 'text',
					'default_value' => 'Contact TECH5',
				),
				array(
					'key'           => 'field_home_cta_btn_url',
					'label'         => 'CTA · URL Botón',
					'name'          => 'home_cta_btn_url',
					'type'          => 'url',
					'default_value' => '#contact-sales',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'position' => 'normal',
			'style'    => 'default',
			'active'   => true,
		)
	);
}
add_action( 'acf/init', 'tech5_register_home_scf_fields' );
