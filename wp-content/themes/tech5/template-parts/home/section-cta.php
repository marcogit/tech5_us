<?php
/**
 * Reusable Corporate CTA Banner (Figma 765:5483).
 *
 * Accepts optional $args['title'], $args['subtitle'], $args['btn_label'], $args['btn_url'],
 * falling back to SCF fields and then Figma production defaults.
 *
 * @package Tech5
 */

$default_title = is_front_page()
	? tech5_scf( 'home_cta_title', 'Ready to Modernize Your Biometric Workflow?' )
	: tech5_scf( 'page_cta_title', $args['title'] ?? 'Ready to Modernize Your Biometric Workflow?' );

$cta_title     = ! empty( $args['title'] ) && ! is_front_page() ? tech5_scf( 'page_cta_title', $args['title'] ) : $default_title;
$cta_subtitle  = ! is_front_page() ? tech5_scf( 'page_cta_subtitle', $args['subtitle'] ?? '' ) : ( $args['subtitle'] ?? '' );
$cta_btn_label = is_front_page()
	? tech5_scf( 'home_cta_btn_label', 'Contact TECH5' )
	: tech5_scf( 'page_cta_btn_label', $args['btn_label'] ?? 'Contact TECH5' );
$cta_btn_url   = $args['btn_url'] ?? ( is_front_page() ? tech5_scf( 'home_cta_btn_url', tech5_page_url( 'support', '#contact-sales' ) ) : tech5_page_url( 'support', '#contact-sales' ) );
?>

<section id="cta-contact" class="bg-surface py-12 lg:py-16">
	<div class="tech5-container">
		<div class="is-style-tech5-cta-banner rounded-[24px] px-7 py-12 sm:px-12 sm:py-16 lg:px-14 lg:py-20">
			<div class="max-w-[760px] space-y-5">
				<h2 class="h1-extrabold text-white">
					<?php echo esc_html( $cta_title ); ?>
				</h2>
				<?php if ( ! empty( $cta_subtitle ) ) : ?>
					<p class="body text-white/85">
						<?php echo esc_html( $cta_subtitle ); ?>
					</p>
				<?php endif; ?>
				<div class="pt-3">
					<a href="<?php echo esc_url( $cta_btn_url ); ?>" class="btn btn-secondary min-w-[240px]">
						<?php echo esc_html( $cta_btn_label ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
