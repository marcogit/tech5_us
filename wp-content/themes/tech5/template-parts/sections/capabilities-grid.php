<?php
/**
 * Reusable Capabilities Grid section (Icon + Text cards).
 *
 * Expected $args:
 * - id          (string)
 * - overline    (string)
 * - title       (string)
 * - description (string)
 * - items       (array)  Each: array( 'icon' => 'ui/...', 'title' => '...', 'desc' => '...' )
 * - cols        (int)    2 or 3 (default 2)
 * - bg_class    (string)
 *
 * @package Tech5
 */

$section_id  = $args['id'] ?? 'capabilities';
$overline    = $args['overline'] ?? 'KEY CAPABILITIES';
$title       = $args['title'] ?? '';
$description = $args['description'] ?? '';
$items       = $args['items'] ?? array();
$cols        = (int) ( $args['cols'] ?? 2 );
$bg_class    = $args['bg_class'] ?? 'bg-surface';
$grid_class  = 3 === $cols ? 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3' : 'grid-cols-1 md:grid-cols-2';
?>

<section id="<?php echo esc_attr( $section_id ); ?>" class="<?php echo esc_attr( $bg_class ); ?> py-14 lg:py-20">
	<div class="tech5-container space-y-10">
		<div class="max-w-[780px] space-y-3">
			<?php if ( $overline ) : ?>
				<p class="overline text-accent"><?php echo esc_html( $overline ); ?></p>
			<?php endif; ?>
			<?php if ( $title ) : ?>
				<h2 class="h1 text-secondary-dark"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<?php if ( $description ) : ?>
				<p class="body text-text-secondary"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>

		<div class="grid <?php echo esc_attr( $grid_class ); ?> gap-6">
			<?php foreach ( $items as $item ) : ?>
				<div class="flex items-start gap-4 rounded-lg border border-border bg-surface p-6 shadow-xs hover:border-primary transition-colors">
					<span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary">
						<?php echo tech5_icon( $item['icon'], 'w-6 h-6 text-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
					<div class="space-y-1.5">
						<h3 class="h5 text-secondary-dark"><?php echo esc_html( $item['title'] ); ?></h3>
						<p class="body-sm text-text-secondary"><?php echo esc_html( $item['desc'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
