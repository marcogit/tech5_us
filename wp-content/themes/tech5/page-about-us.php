<?php
/**
 * Template Name: Company — About TECH5 USA
 * Figma: 00 Source Website · LE-About TECH5 USA (775:6212)
 *
 * @package Tech5
 */

get_header();

$facts = array(
	array( 'icon' => 'ui/map-pin', 'label' => 'Headquarters', 'value' => 'Troy, Michigan' ),
	array( 'icon' => 'ui/globe', 'label' => 'Staff Located In', 'value' => 'San Diego, California; Minnesota; and Ontario, Canada' ),
	array( 'icon' => 'ui/building-complex', 'label' => 'Parent Company', 'value' => 'TECH5 Group (parent entity TECH5 SA, Geneva, Switzerland)' ),
	array( 'icon' => 'ui/shield-user', 'label' => 'Markets Served', 'value' => 'Law enforcement and civil applicant enrollment' ),
);
?>

<main id="primary" class="site-main bg-surface">

	<?php
	get_template_part(
		'template-parts/sections/page-hero',
		null,
		array(
			'overline'   => 'ABOUT TECH5 USA',
			'title'      => 'Decades of Biometric Expertise. One Workflow.',
			'subtitle'   => 'TECH5 USA builds the biometric platform that helps agencies generate investigative leads, provide positive identification, and streamline civil applicant enrollment.',
			'cta1_label' => 'Contact Our Team',
			'cta1_url'   => '#cta-contact',
			'cta2_label' => 'Explore Solutions',
			'cta2_url'   => tech5_page_url( 'law-enforcement', '#' ),
			'graphic'    => 'hero/network-visualization',
		)
	);
	?>

	<!-- Story + At a Glance (Figma 775:6222) -->
	<section class="bg-surface py-14 lg:py-20">
		<div class="tech5-container">
			<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
				<div class="lg:col-span-7 space-y-5">
					<p class="overline text-accent">WHO WE ARE</p>
					<h2 class="h1 text-secondary-dark">Biometric Experts Who Know Law Enforcement.</h2>
					<p class="body text-text-secondary">
						TECH5 USA, Inc. is the North American business of TECH5 Group, an international biometric identification company founded by seasoned pioneers in the biometrics industry.
					</p>
					<p class="body-sm text-text-secondary">
						Members of our team have delivered some of the first biometric solutions for U.S. law enforcement. Today, we pair that operational experience with NIST top-tier AI algorithms and modern browser-based architecture.
					</p>
				</div>

				<div class="lg:col-span-5 rounded-2xl border border-border bg-surface-tertiary p-6 sm:p-8 space-y-5">
					<p class="overline text-secondary">AT A GLANCE</p>
					<div class="divide-y divide-divider">
						<?php foreach ( $facts as $fact ) : ?>
							<div class="flex items-start gap-3.5 py-4 first:pt-0 last:pb-0">
								<span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-primary-50 text-primary">
									<?php echo tech5_icon( $fact['icon'], 'w-5 h-5 text-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<div>
									<p class="caption font-bold text-secondary-dark"><?php echo esc_html( $fact['label'] ); ?></p>
									<p class="body-sm text-text-secondary"><?php echo esc_html( $fact['value'] ); ?></p>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php
	// The Complete Workflow (3 pillars).
	get_template_part(
		'template-parts/sections/capabilities-grid',
		null,
		array(
			'id'          => 'complete-workflow',
			'overline'    => 'THE COMPLETE WORKFLOW',
			'title'       => 'The Complete Biometric Workflow for Modern Law Enforcement.',
			'description' => 'TECH5 USA unifies every stage in a single biometric workflow platform, so the data an investigator collects flows directly from capture to identification to case resolution.',
			'cols'        => 3,
			'bg_class'    => 'bg-surface-secondary',
			'items'       => array(
				array( 'icon' => 'ui/fingerprint-pattern', 'title' => 'T5-Capture', 'desc' => 'Guided, hardware-agnostic biometric booking and civil applicant enrollment from any modern browser.' ),
				array( 'icon' => 'ui/user-search', 'title' => 'T5-Identify', 'desc' => 'High-speed NIST top-tier multimodal identification across fingerprint, palm, face, iris, and tattoo.' ),
				array( 'icon' => 'ui/folder-search', 'title' => 'T5-Investigate', 'desc' => 'Turn biometric evidence into actionable leads with FBI-compliant digital lineups, mugbooks, and audit trails.' ),
			),
		)
	);

	get_template_part(
		'template-parts/home/section-cta',
		null,
		array(
			'title'     => 'Partner with TECH5 USA',
			'subtitle'  => 'Contact our North American team to discuss your agency or enterprise biometric requirements.',
			'btn_label' => 'Contact TECH5',
		)
	);
	?>

</main>

<?php
get_footer();
