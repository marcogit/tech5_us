<?php
/**
 * Reusable Interior Page Hero (Full & Compact variants) + optional 4-item Highlights Bar.
 *
 * Expected $args:
 * - overline   (string)
 * - title      (string)
 * - subtitle   (string)
 * - cta1_label (string)
 * - cta1_url   (string)
 * - cta2_label (string)
 * - cta2_url   (string)
 * - compact    (bool)   True for Support / Careers / Certifications / Events / Blog
 * - graphic    (string) Optional Phase B graphic slug (e.g. 'hero/biometric-ecosystem')
 * - highlights (array)  Optional 4-item floating bar
 *
 * @package Tech5
 */

$overline   = tech5_scf( 'page_hero_overline', $args['overline'] ?? '' );
$title      = tech5_scf( 'page_hero_title', $args['title'] ?? get_the_title() );
$subtitle   = tech5_scf( 'page_hero_subtitle', $args['subtitle'] ?? '' );
$cta1_label = tech5_scf( 'page_hero_cta_label', $args['cta1_label'] ?? '' );
$cta1_url   = tech5_scf( 'page_hero_cta_url', $args['cta1_url'] ?? '#cta-contact' );
$cta2_label = $args['cta2_label'] ?? '';
$cta2_url   = $args['cta2_url'] ?? '#capabilities';
$compact    = ! empty( $args['compact'] );
$graphic    = $args['graphic'] ?? '';
$highlights = $args['highlights'] ?? array();
$bg_pattern = tech5_graphic_url( 'backgrounds/dot-grid' );
$graphic_url = $graphic ? tech5_graphic_url( $graphic ) : '';
?>

<section class="relative bg-primary-dark text-white">
	<div class="relative overflow-hidden <?php echo $compact ? 'py-16 lg:py-24' : 'py-20 lg:py-28'; ?>">
		<?php if ( $bg_pattern ) : ?>
			<img
				src="<?php echo esc_url( $bg_pattern ); ?>"
				alt=""
				aria-hidden="true"
				class="absolute inset-0 h-full w-full object-cover opacity-20 pointer-events-none select-none"
			>
		<?php endif; ?>
		<div class="absolute inset-0 bg-gradient-to-br from-[#0F172A]/95 via-[#003148]/85 to-[#006767]/40"></div>

		<div class="tech5-container relative z-10">
			<div class="grid grid-cols-1 <?php echo $graphic_url ? 'lg:grid-cols-12 gap-10 items-center' : ''; ?>">
				<div class="<?php echo $graphic_url ? 'lg:col-span-7' : 'max-w-[780px]'; ?> space-y-5">
					<?php if ( $overline ) : ?>
						<p class="overline text-accent"><?php echo esc_html( $overline ); ?></p>
					<?php endif; ?>

					<h1 class="font-display font-bold text-[34px] sm:text-[40px] lg:text-[44px] leading-[1.2] text-white">
						<?php echo esc_html( $title ); ?>
					</h1>

					<?php if ( $subtitle ) : ?>
						<p class="font-display font-normal text-[17px] sm:text-[20px] leading-[1.5] text-white/85 max-w-[660px]">
							<?php echo esc_html( $subtitle ); ?>
						</p>
					<?php endif; ?>

					<?php if ( $cta1_label || $cta2_label ) : ?>
						<div class="flex flex-wrap items-center gap-4 pt-3">
							<?php if ( $cta1_label ) : ?>
								<a href="<?php echo esc_url( $cta1_url ); ?>" class="btn btn-primary min-w-[165px]">
									<?php echo esc_html( $cta1_label ); ?>
								</a>
							<?php endif; ?>
							<?php if ( $cta2_label ) : ?>
								<a href="<?php echo esc_url( $cta2_url ); ?>" class="btn btn-header-outline min-w-[165px]">
									<?php echo esc_html( $cta2_label ); ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>

				<?php if ( $graphic_url ) : ?>
					<div class="lg:col-span-5 flex items-center justify-center">
						<img
							src="<?php echo esc_url( $graphic_url ); ?>"
							alt=""
							aria-hidden="true"
							class="h-auto w-full max-w-[440px] object-contain"
						>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<?php if ( ! empty( $highlights ) ) : ?>
		<div class="relative z-20 -mt-10 lg:-mt-14 pb-8 bg-gradient-to-b from-transparent from-50% to-surface to-50%">
			<div class="tech5-container">
				<div class="rounded-[24px] bg-surface shadow-lg px-6 py-7 lg:px-8 lg:py-8">
					<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-0 lg:divide-x lg:divide-divider">
						<?php foreach ( $highlights as $item ) : ?>
							<div class="flex items-start gap-3.5 lg:px-5 first:lg:pl-1 last:lg:pr-1">
								<div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-primary-50/70 text-primary">
									<?php echo tech5_icon( $item['icon'], 'w-6 h-6 text-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
								<div class="min-w-0">
									<p class="overline text-primary"><?php echo esc_html( $item['title'] ); ?></p>
									<p class="font-display text-[12px] font-normal leading-[1.4] text-text-tertiary mt-1">
										<?php echo esc_html( $item['desc'] ); ?>
									</p>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	<?php endif; ?>
</section>
