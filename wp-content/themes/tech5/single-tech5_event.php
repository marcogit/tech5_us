<?php
/**
 * Single Event template (`tech5_event`) — Sober, formal, and functional event detail layout.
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
		$events_url = tech5_page_url( 'events', home_url( '/events/' ) );
		$thumb_url  = get_the_post_thumbnail_url( $post_id, 'large' );
		$start_date = get_post_meta( $post_id, '_tech5_event_start_date', true );
		$end_date   = get_post_meta( $post_id, '_tech5_event_end_date', true );
		$location   = get_post_meta( $post_id, '_tech5_event_location', true );
		$date_label = tech5_format_event_date_range( $start_date, $end_date );
		?>
		<article id="event-<?php echo esc_attr( $post_id ); ?>" <?php post_class( 'tech5-single-post tech5-single-event' ); ?>>
			<header class="tech5-single-hero">
				<div class="tech5-container tech5-single-hero__inner">
					<a class="tech5-single-back" href="<?php echo esc_url( $events_url ); ?>">
						<span aria-hidden="true">&larr;</span>
						<?php esc_html_e( 'Back to Events', 'tech5' ); ?>
					</a>

					<h1 class="tech5-single-title"><?php the_title(); ?></h1>

					<?php if ( ! empty( $date_label ) || ! empty( $location ) ) : ?>
						<div class="tech5-single-meta">
							<?php if ( ! empty( $date_label ) ) : ?>
								<span><?php echo esc_html( $date_label ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $date_label ) && ! empty( $location ) ) : ?>
								<span class="tech5-single-meta__sep" aria-hidden="true">&bull;</span>
							<?php endif; ?>
							<?php if ( ! empty( $location ) ) : ?>
								<span><?php echo esc_html( $location ); ?></span>
							<?php endif; ?>
						</div>
					<?php endif; ?>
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
					<div class="tech5-single-footer__cta">
						<a class="tech5-single-back-btn" href="<?php echo esc_url( $events_url ); ?>">
							<?php esc_html_e( 'View All Events', 'tech5' ); ?>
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
