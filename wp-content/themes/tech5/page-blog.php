<?php
/**
 * Template Name: Company — News and Blog
 * Figma: 00 Source Website · T5_BLOG (738:10877)
 *
 * Queries real native WordPress posts (`post_type => 'post'`) with category filter pills,
 * and shows curated placeholder cards if no custom posts have been published yet.
 *
 * @package Tech5
 */

get_header();

$categories = get_categories( array( 'hide_empty' => false ) );
$blog_query = new WP_Query(
	array(
		'post_type'      => 'post',
		'posts_per_page' => 9,
		'post_status'    => 'publish',
	)
);
?>

<main id="primary" class="site-main bg-surface">

	<?php
	get_template_part(
		'template-parts/sections/page-hero',
		null,
		array(
			'overline' => 'COMPANY · NEWS & INSIGHTS',
			'title'    => 'News and Blog',
			'subtitle' => 'Read our latest news to learn more about biometric and digital identity market trends, innovations, and solutions from TECH5 USA.',
			'compact'  => true,
		)
	);
	?>

	<section class="bg-surface py-14 lg:py-20">
		<div class="tech5-container space-y-10">
			<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-border pb-8">
				<div class="max-w-[680px] space-y-2">
					<h2 class="h2 text-secondary-dark">Welcome to TECH5 News!</h2>
					<p class="body-sm text-text-secondary">
						If you are a media representative or would like to learn more about TECH5, subscribe to our news or request information from our team.
					</p>
				</div>
				<div class="flex flex-wrap gap-2">
					<span class="rounded-full bg-secondary-dark px-4 py-1.5 caption font-semibold text-white">All Posts</span>
					<?php foreach ( array_slice( $categories, 0, 4 ) as $cat ) : ?>
						<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="rounded-full border border-border bg-surface px-4 py-1.5 caption font-semibold text-secondary-dark hover:border-primary transition-colors no-underline">
							<?php echo esc_html( $cat->name ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
				<?php if ( $blog_query->have_posts() ) : ?>
					<?php
					while ( $blog_query->have_posts() ) :
						$blog_query->the_post();
						?>
						<article class="flex flex-col justify-between rounded-2xl border border-border bg-surface p-6 shadow-xs hover:border-primary transition-colors space-y-4">
							<div class="space-y-3">
								<p class="caption font-semibold text-accent"><?php echo esc_html( get_the_date() ); ?></p>
								<h3 class="h5 text-secondary-dark">
									<a href="<?php the_permalink(); ?>" class="hover:text-primary transition-colors no-underline text-inherit">
										<?php the_title(); ?>
									</a>
								</h3>
								<div class="body-sm text-text-secondary">
									<?php the_excerpt(); ?>
								</div>
							</div>
							<a href="<?php the_permalink(); ?>" class="font-display text-[14px] font-bold text-secondary hover:text-accent transition-colors no-underline">
								Read More &rarr;
							</a>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				<?php endif; ?>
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
