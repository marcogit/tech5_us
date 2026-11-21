<?php
/**
 * HOME · Reusable Solution / Feature List Split Section.
 * Used for: Law Enforcement (765:5479), Applicant Background Check (765:5480),
 * and Industry-Leading Biometric Algorithms (765:5481).
 *
 * Expected $args:
 * - id           (string) Anchor ID
 * - title        (string) Section heading (supports span highlight)
 * - subtitle     (string) Optional bold subheading
 * - description  (string) Lead description
 * - items        (array)  List of array( 'icon' => 'ui/...', 'text' => '...' )
 * - cta_label    (string) Button text
 * - cta_url      (string) Button URL
 * - cta_full     (bool)   True for full-width orange CTA matching Law Enforcement / Civil
 * - image_url    (string) Visual illustration URL
 * - image_alt    (string) Alt text
 * - reverse      (bool)   True puts visual on the left on desktop
 * - bg_class     (string) Background utility class
 *
 * @package Tech5
 */

$section_id  = $args['id'] ?? '';
$title       = $args['title'] ?? '';
$subtitle    = $args['subtitle'] ?? '';
$description = $args['description'] ?? '';
$items       = $args['items'] ?? array();
$cta_label   = $args['cta_label'] ?? 'Learn More';
$cta_url     = $args['cta_url'] ?? '#';
$cta_full    = ! empty( $args['cta_full'] );
$image_url   = $args['image_url'] ?? '';
$image_alt   = $args['image_alt'] ?? wp_strip_all_tags( $title );
$reverse     = ! empty( $args['reverse'] );
$bg_class    = $args['bg_class'] ?? 'bg-surface';
?>

<section id="<?php echo esc_attr( $section_id ); ?>" class="<?php echo esc_attr( $bg_class ); ?> py-14 lg:py-24">
	<div class="tech5-container">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
			<!-- Content Column -->
			<div class="lg:col-span-6 space-y-5 <?php echo $reverse ? 'lg:order-2' : 'lg:order-1'; ?>">
				<h2 class="h1 text-primary-dark">
					<?php echo wp_kses( $title, array( 'span' => array( 'class' => array() ), 'br' => array() ) ); ?>
				</h2>

				<?php if ( ! empty( $subtitle ) ) : ?>
					<p class="font-display font-bold text-[18px] leading-[1.4] text-primary-dark">
						<?php echo esc_html( $subtitle ); ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $description ) ) : ?>
					<p class="body-sm text-text-secondary">
						<?php echo esc_html( $description ); ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $items ) ) : ?>
					<ul class="space-y-4 pt-2 list-none m-0 p-0">
						<?php foreach ( $items as $item ) : ?>
							<li class="flex items-center gap-4">
								<span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-md bg-primary text-white shadow-xs">
									<?php echo tech5_icon( $item['icon'], 'w-6 h-6 text-white' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<span class="body-sm text-text-secondary">
									<?php echo esc_html( $item['text'] ); ?>
								</span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<div class="pt-4">
					<a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn-primary <?php echo $cta_full ? 'w-full sm:w-auto sm:min-w-[360px]' : 'min-w-[165px]'; ?>">
						<?php echo esc_html( $cta_label ); ?>
					</a>
				</div>
			</div>

			<!-- Visual Column -->
			<div class="lg:col-span-6 <?php echo $reverse ? 'lg:order-1' : 'lg:order-2'; ?>">
				<?php if ( ! empty( $image_url ) ) : ?>
					<div class="flex items-center justify-center">
						<img
							src="<?php echo esc_url( $image_url ); ?>"
							alt="<?php echo esc_attr( $image_alt ); ?>"
							loading="lazy"
							class="h-auto w-full max-w-[560px] object-contain"
						>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
