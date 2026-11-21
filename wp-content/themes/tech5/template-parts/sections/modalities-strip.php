<?php
/**
 * Reusable Biometric Modalities strip using Phase B local SVGs (assets/graphics/biometrics/).
 *
 * @package Tech5
 */

$title = $args['title'] ?? 'Every Modality. One Platform.';
$desc  = $args['description'] ?? 'Multimodal biometric support across fingerprint, palm, face, iris, and document capture — engineered to NIST and FBI standards.';

$modalities = array(
	array( 'slug' => 'biometrics/fingerprint', 'label' => 'Fingerprint' ),
	array( 'slug' => 'biometrics/palm', 'label' => 'Palm Print' ),
	array( 'slug' => 'biometrics/face-mesh', 'label' => 'Facial Recognition' ),
	array( 'slug' => 'biometrics/iris', 'label' => 'Iris' ),
	array( 'slug' => 'biometrics/identity-card', 'label' => 'Biographic & ID' ),
	array( 'slug' => 'biometrics/document-scan', 'label' => 'Document Scan' ),
);
?>

<section class="bg-primary-dark text-white py-14 lg:py-20">
	<div class="tech5-container space-y-10">
		<div class="max-w-[760px] space-y-3">
			<p class="overline text-accent">MULTIMODAL BIOMETRICS</p>
			<h2 class="h1 text-white"><?php echo esc_html( $title ); ?></h2>
			<p class="body text-white/80"><?php echo esc_html( $desc ); ?></p>
		</div>

		<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
			<?php foreach ( $modalities as $mod ) : ?>
				<?php $url = tech5_graphic_url( $mod['slug'] ); ?>
				<div class="flex flex-col items-center justify-between gap-4 rounded-xl border border-white/10 bg-white/5 p-5 text-center">
					<div class="flex h-24 w-full items-center justify-center">
						<?php if ( $url ) : ?>
							<img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $mod['label'] ); ?>" loading="lazy" class="max-h-full max-w-full object-contain">
						<?php endif; ?>
					</div>
					<p class="h6 text-white"><?php echo esc_html( $mod['label'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
