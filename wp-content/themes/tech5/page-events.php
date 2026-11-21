<?php
/**
 * Template Name: Company — Events
 * Figma: 00 Source Website · T5_EVENTS (738:10630)
 *
 * @package Tech5
 */

get_header();

$past_events = array(
	array(
		'date'     => 'October 2026',
		'location' => 'Orlando, FL',
		'title'    => 'IACP Annual Conference & Exposition',
		'desc'     => 'Live demonstrations of T5-Capture, T5-Identify, and T5-Investigate for North American law enforcement agencies.',
	),
	array(
		'date'     => 'September 2026',
		'location' => 'Tampa, FL',
		'title'    => 'Identity Week America',
		'desc'     => 'Showcasing NIST top-tier multimodal biometrics and browser-based civil applicant enrollment workflows.',
	),
	array(
		'date'     => 'May 2026',
		'location' => 'Washington, D.C.',
		'title'    => 'Federal Identity Forum & Expo (FedID)',
		'desc'     => 'Connecting with public-sector identity leaders on CJIS-ready cloud biometrics and standards compliance.',
	),
);
?>

<main id="primary" class="site-main bg-surface">

	<?php
	get_template_part(
		'template-parts/sections/page-hero',
		null,
		array(
			'overline' => 'COMPANY · EVENTS',
			'title'    => 'TECH5 USA Events',
			'subtitle' => 'Explore the variety of industry and technology events that TECH5 organizes or participates in, featuring our latest biometric and digital identity innovations.',
			'compact'  => true,
		)
	);
	?>

	<section class="bg-surface py-14 lg:py-20">
		<div class="tech5-container space-y-14">
			<!-- Upcoming Events (Figma 738:10753) -->
			<div class="space-y-4">
				<p class="overline text-accent">CALENDAR</p>
				<h2 class="h2 text-secondary-dark">Upcoming Events</h2>
				<div class="rounded-2xl border border-border bg-surface-tertiary p-8 text-center space-y-2">
					<p class="h5 text-secondary-dark">No upcoming events found.</p>
					<p class="body-sm text-text-secondary">
						Don’t miss the chance to connect with our team—contact us to schedule a private demonstration or briefing.
					</p>
				</div>
			</div>

			<!-- Past Events (Figma 738:10760) -->
			<div class="space-y-6 border-t border-border pt-12">
				<div>
					<p class="overline text-secondary mb-2">ARCHIVE</p>
					<h2 class="h2 text-secondary-dark">Past Events</h2>
				</div>
				<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
					<?php foreach ( $past_events as $ev ) : ?>
						<article class="flex flex-col justify-between rounded-2xl border border-border bg-surface p-6 shadow-xs space-y-4">
							<div class="space-y-3">
								<div class="flex items-center justify-between gap-2 caption text-text-disabled">
									<span class="font-semibold text-accent"><?php echo esc_html( $ev['date'] ); ?></span>
									<span class="inline-flex items-center gap-1">
										<?php echo tech5_icon( 'ui/map-pin', 'w-3.5 h-3.5 text-text-disabled' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<?php echo esc_html( $ev['location'] ); ?>
									</span>
								</div>
								<h3 class="h5 text-secondary-dark"><?php echo esc_html( $ev['title'] ); ?></h3>
								<p class="body-sm text-text-secondary"><?php echo esc_html( $ev['desc'] ); ?></p>
							</div>
						</article>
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
			'btn_label' => 'Contact TECH5',
		)
	);
	?>

</main>

<?php
get_footer();
