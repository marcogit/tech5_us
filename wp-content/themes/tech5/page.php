<?php
/**
 * Standard WordPress Page template — renders native Gutenberg blocks cleanly
 * inside the audited Tech5 container (max-width 1280px, 1184px content width).
 *
 * @package Tech5
 */

get_header();
?>

<main id="primary" class="site-main bg-surface">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'tech5-page' ); ?>>
			<div class="tech5-container entry-content py-6 md:py-10">
				<?php the_content(); ?>
			</div>
		</article>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
