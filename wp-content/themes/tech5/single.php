<?php
/**
 * Single Post template — Sober, formal, and readable article layout for TECH5 US.
 *
 * @package Tech5
 */

get_header();
?>

<main id="primary" class="site-main bg-surface">
	<?php
	while ( have_posts() ) :
		the_post();
		$post_id    = get_the_ID();
		$categories = get_the_category( $post_id );
		$blog_url   = tech5_page_url( 'blog', home_url( '/blog/' ) );
		$thumb_url  = get_the_post_thumbnail_url( $post_id, 'large' );
		?>
		<article id="post-<?php echo esc_attr( $post_id ); ?>" <?php post_class( 'tech5-single-post' ); ?>>
			<header class="tech5-single-hero">
				<div class="tech5-container tech5-single-hero__inner">
					<a class="tech5-single-back" href="<?php echo esc_url( $blog_url ); ?>">
						<span aria-hidden="true">&larr;</span>
						<?php esc_html_e( 'Back to Blog', 'tech5' ); ?>
					</a>

					<?php if ( ! empty( $categories ) ) : ?>
						<div class="tech5-single-cats">
							<?php foreach ( $categories as $cat ) : ?>
								<?php if ( 'uncategorized' !== $cat->slug ) : ?>
									<a class="tech5-single-cat" href="<?php echo esc_url( add_query_arg( 'category', $cat->slug, $blog_url ) ); ?>">
										<?php echo esc_html( $cat->name ); ?>
									</a>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<h1 class="tech5-single-title"><?php the_title(); ?></h1>

					<div class="tech5-single-meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
							<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
						</time>
						<span class="tech5-single-meta__sep" aria-hidden="true">&bull;</span>
						<span class="tech5-single-author">
							<?php
							printf(
								/* translators: %s: author display name */
								esc_html__( 'By %s', 'tech5' ),
								esc_html( get_the_author() )
							);
							?>
						</span>
					</div>
				</div>
			</header>

			<div class="tech5-container tech5-single-body-wrap">
				<?php if ( $thumb_url ) : ?>
					<figure class="tech5-single-featured">
						<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
					</figure>
				<?php endif; ?>

				<div class="tech5-single-content entry-content">
					<?php the_content(); ?>
				</div>

				<footer class="tech5-single-footer">
					<nav class="tech5-single-nav" aria-label="<?php esc_attr_e( 'Article navigation', 'tech5' ); ?>">
						<div class="tech5-single-nav__prev">
							<?php previous_post_link( '<span class="tech5-single-nav__label">' . esc_html__( 'Previous Article', 'tech5' ) . '</span>%link' ); ?>
						</div>
						<div class="tech5-single-nav__next">
							<?php next_post_link( '<span class="tech5-single-nav__label">' . esc_html__( 'Next Article', 'tech5' ) . '</span>%link' ); ?>
						</div>
					</nav>

					<div class="tech5-single-footer__cta">
						<a class="tech5-single-back-btn" href="<?php echo esc_url( $blog_url ); ?>">
							<?php esc_html_e( 'View All Articles', 'tech5' ); ?>
						</a>
					</div>
				</footer>
			</div>
		</article>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
