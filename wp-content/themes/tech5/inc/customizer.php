<?php
/**
 * Theme Customizer settings for Footer copy, Privacy link, and Social URLs.
 *
 * Accessible in WP Admin via Appearance -> Customize -> Footer Settings.
 *
 * @package Tech5
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Footer Customizer section and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 */
function tech5_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'tech5_footer_settings',
		array(
			'title'       => __( 'Footer Settings', 'tech5' ),
			'description' => __( 'Manage the footer copyright line, privacy policy link text/URL, and social media URLs. Leave a social URL blank to hide that icon.', 'tech5' ),
			'priority'    => 160,
		)
	);

	$wp_customize->add_setting(
		'tech5_footer_copyright',
		array(
			'default'           => '© {year} TECH5®. All Rights Reserved.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'tech5_footer_copyright',
		array(
			'label'       => __( 'Copyright Text', 'tech5' ),
			'description' => __( 'Use {year} to output the current year automatically.', 'tech5' ),
			'section'     => 'tech5_footer_settings',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'tech5_footer_privacy_label',
		array(
			'default'           => 'TECH5 Privacy and Cookies Policy',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'tech5_footer_privacy_label',
		array(
			'label'   => __( 'Privacy Link Text', 'tech5' ),
			'section' => 'tech5_footer_settings',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'tech5_footer_privacy_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'tech5_footer_privacy_url',
		array(
			'label'       => __( 'Privacy Link URL (optional)', 'tech5' ),
			'description' => __( 'Leave blank to link automatically to the Privacy Policy page (/privacy-policy/).', 'tech5' ),
			'section'     => 'tech5_footer_settings',
			'type'        => 'url',
		)
	);

	$social_controls = array(
		'tech5_footer_social_alerts'   => array( __( 'Updates & Alerts URL', 'tech5' ), '#alerts' ),
		'tech5_footer_social_youtube'  => array( __( 'YouTube URL', 'tech5' ), 'https://www.youtube.com/' ),
		'tech5_footer_social_linkedin' => array( __( 'LinkedIn URL', 'tech5' ), 'https://www.linkedin.com/' ),
		'tech5_footer_social_x'        => array( __( 'X (Twitter) URL', 'tech5' ), 'https://x.com/' ),
		'tech5_footer_social_facebook' => array( __( 'Facebook URL', 'tech5' ), 'https://www.facebook.com/' ),
	);

	foreach ( $social_controls as $setting_id => $meta ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $meta[1],
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $meta[0],
				'section' => 'tech5_footer_settings',
				'type'    => 'text',
			)
		);
	}
}
add_action( 'customize_register', 'tech5_customize_register' );
