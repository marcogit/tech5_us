<?php
/**
 * Template Name: Resources — Technical Support
 * Figma: 00 Source Website · T5_SUPPORT (724:4063)
 *
 * @package Tech5
 */

get_header();

$epi_docs = array(
	array( 'icon' => 'ui/book-open', 'title' => 'EPI Suite', 'desc' => 'Complete technical documentation, installation guides, and release notes for EPI Suite.' ),
	array( 'icon' => 'ui/file-up', 'title' => 'EPI Download', 'desc' => 'Access authorized software packages, patches, and client updates.' ),
	array( 'icon' => 'ui/network', 'title' => 'EPI-Compatible Hardware', 'desc' => 'Certified livescan scanners, cameras, and peripheral hardware compatibility list.' ),
);

$platforms = array(
	array( 'icon' => 'ui/folder-search', 'title' => 'T5-Investigate', 'url' => tech5_page_url( 't5-investigative', '#' ), 'desc' => 'Investigative lineups, mugbooks, and audit reporting documentation.' ),
	array( 'icon' => 'ui/user-search', 'title' => 'T5-Identify', 'url' => tech5_page_url( 't5-identify', '#' ), 'desc' => 'Multimodal identification, AFIS matching, and API integration guides.' ),
	array( 'icon' => 'ui/fingerprint-pattern', 'title' => 'T5-Capture', 'url' => tech5_page_url( 't5-capture', '#' ), 'desc' => 'Browser-based booking, livescan capture, and quality assurance manuals.' ),
	array( 'icon' => 'ui/shield-user', 'title' => 'Law Enforcement', 'url' => tech5_page_url( 'law-enforcement', '#' ), 'desc' => 'Agency deployment guides and CJIS-compliant architecture resources.' ),
	array( 'icon' => 'ui/file-check', 'title' => 'Civil Applicant Capture', 'url' => tech5_page_url( 'civil-applicant', '#' ), 'desc' => 'Applicant workstation setup and state/FBI submission standards.' ),
);
?>

<main id="primary" class="site-main bg-surface">

	<?php
	get_template_part(
		'template-parts/sections/page-hero',
		null,
		array(
			'overline' => 'RESOURCES · SUPPORT',
			'title'    => 'Technical Support',
			'subtitle' => 'Access documentation, downloads, hardware compatibility lists, and dedicated technical assistance for TECH5 USA platforms.',
			'compact'  => true,
		)
	);
	?>

	<section class="bg-surface py-14 lg:py-20">
		<div class="tech5-container space-y-14">
			<!-- Documentation: EPI -->
			<div class="space-y-6">
				<div>
					<p class="overline text-accent mb-2">DOCUMENTATION</p>
					<h2 class="h2 text-secondary-dark">EPI Documentation &amp; Downloads</h2>
				</div>
				<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
					<?php foreach ( $epi_docs as $doc ) : ?>
						<div class="flex flex-col justify-between rounded-xl border border-border bg-surface-tertiary p-6 space-y-4 hover:border-primary transition-colors">
							<div class="space-y-3">
								<span class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-primary text-white">
									<?php echo tech5_icon( $doc['icon'], 'w-5 h-5 text-white' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<h3 class="h5 text-secondary-dark"><?php echo esc_html( $doc['title'] ); ?></h3>
								<p class="body-sm text-text-secondary"><?php echo esc_html( $doc['desc'] ); ?></p>
							</div>
							<a href="#cta-contact" class="font-display text-[14px] font-bold text-secondary hover:text-accent transition-colors no-underline">
								Request Access &rarr;
							</a>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- Other Supported Platforms -->
			<div class="space-y-6 border-t border-border pt-12">
				<div>
					<p class="overline text-secondary mb-2">SUPPORTED PLATFORMS</p>
					<h2 class="h2 text-secondary-dark">Other Supported Platforms and Solutions</h2>
				</div>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
					<?php foreach ( $platforms as $plat ) : ?>
						<a href="<?php echo esc_url( $plat['url'] ); ?>" class="group flex items-start gap-4 rounded-xl border border-border bg-surface p-6 shadow-xs hover:border-primary transition-colors no-underline">
							<span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary group-hover:bg-primary group-hover:text-white transition-colors">
								<?php echo tech5_icon( $plat['icon'], 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
							<div class="space-y-1">
								<h3 class="h5 text-secondary-dark group-hover:text-primary transition-colors"><?php echo esc_html( $plat['title'] ); ?></h3>
								<p class="body-sm text-text-secondary"><?php echo esc_html( $plat['desc'] ); ?></p>
							</div>
						</a>
					<?php endforeach; ?>
				</div>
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
			'btn_label' => 'Contact Support',
		)
	);
	?>

</main>

<?php
get_footer();
