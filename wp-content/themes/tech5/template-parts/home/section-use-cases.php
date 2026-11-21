<?php
/**
 * HOME · Section 09: Real-World Applications & Built for Scale (Figma 765:5482).
 *
 * @package Tech5
 */

$theme_uri  = get_template_directory_uri();
$scale_desc = tech5_scf(
	'home_scale_desc',
	'Deploy biometric systems on-premises or in the cloud with scalable architecture designed for large biometric databases and high-throughput environments.'
);
?>

<section id="use-cases" class="bg-surface-tertiary py-14 lg:py-20">
	<div class="tech5-container">
		<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
			<!-- Card 1: Real-World Applications -->
			<div class="flex flex-col items-center justify-between rounded-[24px] bg-surface p-8 lg:p-12 text-center shadow-xs border border-border/60">
				<h2 class="h1 text-primary-dark mb-8">
					<span class="text-primary">Real-World</span><br>Applications
				</h2>
				<div class="w-full max-w-[440px]">
					<img
						src="<?php echo esc_url( $theme_uri . '/assets/images/pages/home/real-world-applications.png' ); ?>"
						alt="Real-World Applications: Criminal Booking, Criminal Identification, Civil Application Enrollment Workflow, Criminal Investigation"
						loading="lazy"
						class="mx-auto h-auto w-full object-contain"
					>
				</div>
			</div>

			<!-- Card 2: Built for Scale -->
			<div class="flex flex-col items-center justify-between rounded-[24px] bg-surface p-8 lg:p-12 text-center shadow-xs border border-border/60">
				<div class="space-y-4">
					<h2 class="h1 text-primary-dark">
						Built for <span class="text-primary">Scale</span>
					</h2>
					<p class="body-sm text-text-secondary max-w-[440px] mx-auto">
						<?php echo esc_html( $scale_desc ); ?>
					</p>
					<div class="pt-2">
						<a href="#cta-contact" class="btn btn-primary min-w-[165px]">Learn More</a>
					</div>
				</div>
				<div class="mt-8 w-full max-w-[460px]">
					<img
						src="<?php echo esc_url( $theme_uri . '/assets/images/pages/home/built-for-scale.png' ); ?>"
						alt="Scalable Biometric Database: On-Premises and Cloud architecture"
						loading="lazy"
						class="mx-auto h-auto w-full object-contain"
					>
				</div>
			</div>
		</div>
	</div>
</section>
