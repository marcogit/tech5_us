<?php
/**
 * HOME · Section 02: Complete Biometric Workflow (Figma 765:5475).
 *
 * @package Tech5
 */

$theme_uri = get_template_directory_uri();
$image_url = tech5_scf( 'home_workflow_image', $theme_uri . '/assets/images/pages/home/workflow-orbit.png' );
$title     = tech5_scf( 'home_workflow_title', 'A Complete Biometric Workflow' );

// Highlight the word "Biometric" in primary blue (#1B3A6A) matching Figma 765:5475.
$formatted_title = preg_replace(
	'/\b(Biometric)\b/',
	'<span class="text-primary">$1</span>',
	esc_html( $title )
);
?>

<section id="workflow" class="bg-surface py-14 lg:py-20">
	<div class="tech5-container text-center">
		<h2 class="h1 text-primary-dark mb-10 lg:mb-12">
			<?php echo wp_kses( $formatted_title, array( 'span' => array( 'class' => array() ) ) ); ?>
		</h2>

		<div class="mx-auto max-w-[960px]">
			<img
				src="<?php echo esc_url( $image_url ); ?>"
				alt="<?php echo esc_attr( $title ); ?>"
				loading="lazy"
				class="mx-auto h-auto w-full object-contain"
			>
		</div>
	</div>
</section>
