<?php
/**
 * Standard WordPress Page template — renders the default Figma 724:4066 Page Hero
 * (featured image + gradient + native page title) unless the page starts with a
 * Hero Cover (`core/cover` / Hero + Credentials pattern).
 *
 * @package Tech5
 */

get_header();
?>

<main id="primary" class="site-main bg-surface">
	<?php
	while ( have_posts() ) :
		the_post();

		$raw_content    = get_the_content();
		$parsed_blocks  = parse_blocks( $raw_content );
		$first_block    = '';
		foreach ( $parsed_blocks as $block ) {
			if ( ! empty( $block['blockName'] ) ) {
				$first_block = $block['blockName'];
				break;
			}
		}

		$has_hero_cover = ( 'core/cover' === $first_block );
		$thumb_url      = get_the_post_thumbnail_url( get_the_ID(), 'full' );
		$content_pad    = $has_hero_cover ? 'pb-6 md:pb-10 pt-0' : 'py-6 md:py-10';
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'tech5-page' ); ?>>
			<?php if ( ! $has_hero_cover ) : ?>
				<header class="tech5-page-hero">
					<?php if ( $thumb_url ) : ?>
						<img class="tech5-page-hero__bg" src="<?php echo esc_url( $thumb_url ); ?>" alt="" />
					<?php endif; ?>
					<span class="tech5-page-hero__overlay" aria-hidden="true"></span>
					<div class="tech5-container tech5-page-hero__inner">
						<h1 class="tech5-page-hero__title"><?php the_title(); ?></h1>
					</div>
				</header>
			<?php endif; ?>

			<div class="tech5-container entry-content <?php echo esc_attr( $content_pad ); ?>">
				<?php the_content(); ?>
			</div>
		</article>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
