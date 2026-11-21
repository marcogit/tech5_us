<?php
/**
 * Reusable Numbered Workflow Steps section (KEY STEPS / A Simple Capture Workflow).
 *
 * Expected $args:
 * - id          (string)
 * - overline    (string)
 * - title       (string)
 * - description (string)
 * - steps       (array)  Each: array( 'step' => '01', 'icon' => 'ui/...', 'title' => '...', 'desc' => '...' )
 * - bg_class    (string)
 *
 * @package Tech5
 */

$section_id  = $args['id'] ?? 'workflow-steps';
$overline    = $args['overline'] ?? 'KEY STEPS';
$title       = $args['title'] ?? '';
$description = $args['description'] ?? '';
$steps       = $args['steps'] ?? array();
$bg_class    = $args['bg_class'] ?? 'bg-surface-tertiary';
?>

<section id="<?php echo esc_attr( $section_id ); ?>" class="<?php echo esc_attr( $bg_class ); ?> py-14 lg:py-20">
	<div class="tech5-container space-y-10">
		<div class="max-w-[780px] space-y-3">
			<?php if ( $overline ) : ?>
				<p class="overline text-secondary"><?php echo esc_html( $overline ); ?></p>
			<?php endif; ?>
			<?php if ( $title ) : ?>
				<h2 class="h1 text-secondary-dark"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<?php if ( $description ) : ?>
				<p class="body text-text-secondary"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
			<?php foreach ( $steps as $index => $step ) : ?>
				<div class="flex flex-col justify-between rounded-xl border border-border bg-surface p-6 shadow-xs space-y-4">
					<div class="flex items-center justify-between">
						<span class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-secondary-dark text-white">
							<?php echo tech5_icon( $step['icon'], 'w-5 h-5 text-white' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<span class="font-display font-extrabold text-[28px] leading-none text-primary-50">
							<?php echo esc_html( $step['step'] ?? sprintf( '%02d', $index + 1 ) ); ?>
						</span>
					</div>
					<div class="space-y-2">
						<h3 class="h5 text-secondary-dark"><?php echo esc_html( $step['title'] ); ?></h3>
						<p class="body-sm text-text-secondary"><?php echo esc_html( $step['desc'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
