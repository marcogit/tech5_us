<?php
/**
 * HOME · Reusable Product Split Section (T5-Capture, T5-Identify, T5-Investigate).
 *
 * Expected $args:
 * - id           (string) Section anchor ID
 * - title        (string) Product name (e.g. 'T5-Capture')
 * - lead         (string) Bold lead paragraph
 * - paragraphs   (array)  Regular body paragraphs
 * - cta_label    (string) Button text
 * - cta_url      (string) Button link
 * - visual_type  (string) 'image' | 'metrics'
 * - image_url    (string) For 'image' mode
 * - image_alt    (string) Alt text
 * - reverse      (bool)   True places visual on the left on desktop
 * - card_bg      (bool)   Wrap in soft elevated white card on #FBFBFD band
 *
 * @package Tech5
 */

$section_id  = $args['id'] ?? '';
$title       = $args['title'] ?? '';
$lead        = $args['lead'] ?? '';
$paragraphs  = $args['paragraphs'] ?? array();
$cta_label   = $args['cta_label'] ?? 'Learn More';
$cta_url     = $args['cta_url'] ?? '#';
$visual_type = $args['visual_type'] ?? 'image';
$image_url   = $args['image_url'] ?? '';
$image_alt   = $args['image_alt'] ?? $title;
$reverse     = ! empty( $args['reverse'] );
$card_bg     = ! empty( $args['card_bg'] );

$metrics = array(
	array( 'icon' => 'ui/user-search', 'sign' => '+', 'value' => '42%', 'label' => 'More Identities Resolved' ),
	array( 'icon' => 'ui/gauge', 'sign' => '+', 'value' => '35%', 'label' => 'Faster Case Progression' ),
	array( 'icon' => 'ui/folder-bookmark', 'sign' => '-', 'value' => '28%', 'label' => 'Reduction in Backlog' ),
	array( 'icon' => 'ui/shield-check', 'sign' => '+', 'value' => '31%', 'label' => 'Increase in Investigative Leads' ),
);
?>

<section id="<?php echo esc_attr( $section_id ); ?>" class="<?php echo $card_bg ? 'bg-surface-secondary py-10 lg:py-16' : 'bg-surface py-12 lg:py-20'; ?>">
	<div class="tech5-container">
		<div class="<?php echo $card_bg ? 'rounded-[24px] bg-surface p-6 sm:p-10 lg:p-14 shadow-xs border border-border/60' : ''; ?>">
			<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
				<!-- Content Column -->
				<div class="lg:col-span-6 space-y-5 <?php echo $reverse ? 'lg:order-2' : 'lg:order-1'; ?>">
					<h2 class="h1 text-primary"><?php echo esc_html( $title ); ?></h2>

					<?php if ( ! empty( $lead ) ) : ?>
						<p class="font-display font-bold text-[16px] leading-[1.5] text-primary-dark">
							<?php echo esc_html( $lead ); ?>
						</p>
					<?php endif; ?>

					<?php foreach ( $paragraphs as $p ) : ?>
						<?php if ( trim( $p ) !== '' ) : ?>
							<p class="body-sm text-text-secondary">
								<?php echo esc_html( trim( $p ) ); ?>
							</p>
						<?php endif; ?>
					<?php endforeach; ?>

					<div class="pt-3">
						<a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn-primary min-w-[165px]">
							<?php echo esc_html( $cta_label ); ?>
						</a>
					</div>
				</div>

				<!-- Visual Column -->
				<div class="lg:col-span-6 <?php echo $reverse ? 'lg:order-1' : 'lg:order-2'; ?>">
					<?php if ( 'metrics' === $visual_type ) : ?>
						<!-- T5-Identify 2x2 Metrics Panel (Figma 765:5477) -->
						<div class="rounded-[24px] bg-gradient-to-br from-surface-tertiary via-primary-50/40 to-surface-secondary border border-border/70 p-6 sm:p-8 lg:p-10">
							<p class="text-center font-display font-extrabold text-[14px] tracking-[0.04em] uppercase text-primary-dark mb-8">
								REDUCE BACKLOG, <span class="text-secondary">DELIVER RESULTS</span>
							</p>
							<div class="grid grid-cols-2 divide-x divide-y divide-divider/80">
								<?php foreach ( $metrics as $idx => $metric ) : ?>
									<div class="flex flex-col items-center text-center p-4 sm:p-6">
										<div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-secondary-dark text-white shadow-sm">
											<?php echo tech5_icon( $metric['icon'], 'w-6 h-6 text-white' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</div>
										<p class="font-display font-extrabold text-[28px] sm:text-[34px] leading-tight text-primary">
											<span class="text-accent"><?php echo esc_html( $metric['sign'] ); ?></span><?php echo esc_html( $metric['value'] ); ?>
										</p>
										<p class="font-display font-semibold text-[13px] sm:text-[14px] leading-[1.35] text-primary-dark mt-1 max-w-[150px]">
											<?php echo esc_html( $metric['label'] ); ?>
										</p>
									</div>
								<?php endforeach; ?>
							</div>
							<p class="mt-6 text-center caption text-text-secondary">
								Performance improvement over the last 6 months.
							</p>
						</div>
					<?php elseif ( ! empty( $image_url ) ) : ?>
						<div class="flex items-center justify-center">
							<img
								src="<?php echo esc_url( $image_url ); ?>"
								alt="<?php echo esc_attr( $image_alt ); ?>"
								loading="lazy"
								class="h-auto w-full max-w-[540px] object-contain"
							>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
