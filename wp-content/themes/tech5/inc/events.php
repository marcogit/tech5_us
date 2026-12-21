<?php
/**
 * Events Custom Post Type (`tech5_event`), Meta Box, Shortcode (`[tech5_events]`),
 * and Dynamic Block (`tech5/events-feed`).
 *
 * Matches Figma T5_EVENTS:
 * - Upcoming Events & Past Events sections
 * - Event card layout (738:10764)
 *
 * @package Tech5
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the `tech5_event` Custom Post Type.
 */
function tech5_register_events_cpt() {
	$labels = array(
		'name'               => __( 'Events', 'tech5' ),
		'singular_name'      => __( 'Event', 'tech5' ),
		'menu_name'          => __( 'Events', 'tech5' ),
		'add_new'            => __( 'Add New Event', 'tech5' ),
		'add_new_item'       => __( 'Add New Event', 'tech5' ),
		'edit_item'          => __( 'Edit Event', 'tech5' ),
		'new_item'           => __( 'New Event', 'tech5' ),
		'view_item'          => __( 'View Event', 'tech5' ),
		'search_items'       => __( 'Search Events', 'tech5' ),
		'not_found'          => __( 'No events found', 'tech5' ),
		'not_found_in_trash' => __( 'No events found in Trash', 'tech5' ),
	);

	register_post_type(
		'tech5_event',
		array(
			'labels'       => $labels,
			'public'       => true,
			'has_archive'  => false,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-calendar-alt',
			'menu_position'=> 6,
			'rewrite'      => array( 'slug' => 'event', 'with_front' => false ),
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		)
	);
}
add_action( 'init', 'tech5_register_events_cpt' );

/**
 * Register Event Details metabox (Start Date, End Date, Location, External URL).
 */
function tech5_add_event_metabox() {
	add_meta_box(
		'tech5_event_details',
		__( 'Event Details', 'tech5' ),
		'tech5_render_event_metabox',
		'tech5_event',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'tech5_add_event_metabox' );

/**
 * Render Event Details metabox fields.
 *
 * @param WP_Post $post Current post object.
 */
function tech5_render_event_metabox( $post ) {
	wp_nonce_field( 'tech5_save_event_meta', 'tech5_event_meta_nonce' );

	$start_date   = get_post_meta( $post->ID, '_tech5_event_start_date', true );
	$end_date     = get_post_meta( $post->ID, '_tech5_event_end_date', true );
	$location     = get_post_meta( $post->ID, '_tech5_event_location', true );
	$external_url = get_post_meta( $post->ID, '_tech5_event_external_url', true );
	?>
	<p>
		<label for="tech5_event_start_date"><strong><?php esc_html_e( 'Start Date', 'tech5' ); ?></strong></label><br />
		<input type="date" id="tech5_event_start_date" name="tech5_event_start_date" value="<?php echo esc_attr( $start_date ); ?>" style="width:100%;" />
	</p>
	<p>
		<label for="tech5_event_end_date"><strong><?php esc_html_e( 'End Date (optional)', 'tech5' ); ?></strong></label><br />
		<input type="date" id="tech5_event_end_date" name="tech5_event_end_date" value="<?php echo esc_attr( $end_date ); ?>" style="width:100%;" />
	</p>
	<p>
		<label for="tech5_event_location"><strong><?php esc_html_e( 'Location (optional)', 'tech5' ); ?></strong></label><br />
		<input type="text" id="tech5_event_location" name="tech5_event_location" value="<?php echo esc_attr( $location ); ?>" placeholder="Virginia Beach, VA" style="width:100%;" />
	</p>
	<p>
		<label for="tech5_event_external_url"><strong><?php esc_html_e( 'External URL (optional)', 'tech5' ); ?></strong></label><br />
		<input type="url" id="tech5_event_external_url" name="tech5_event_external_url" value="<?php echo esc_attr( $external_url ); ?>" placeholder="https://..." style="width:100%;" />
		<small style="color:#64748b;display:block;margin-top:4px;">
			<?php esc_html_e( 'Leave empty to link "Learn more" to this event page.', 'tech5' ); ?>
		</small>
	</p>
	<?php
}

/**
 * Save Event Details metabox values.
 *
 * @param int $post_id Post ID.
 */
function tech5_save_event_metabox( $post_id ) {
	if ( ! isset( $_POST['tech5_event_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tech5_event_meta_nonce'] ) ), 'tech5_save_event_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['tech5_event_start_date'] ) ) {
		update_post_meta( $post_id, '_tech5_event_start_date', sanitize_text_field( wp_unslash( $_POST['tech5_event_start_date'] ) ) );
	}
	if ( isset( $_POST['tech5_event_end_date'] ) ) {
		update_post_meta( $post_id, '_tech5_event_end_date', sanitize_text_field( wp_unslash( $_POST['tech5_event_end_date'] ) ) );
	}
	if ( isset( $_POST['tech5_event_location'] ) ) {
		update_post_meta( $post_id, '_tech5_event_location', sanitize_text_field( wp_unslash( $_POST['tech5_event_location'] ) ) );
	}
	if ( isset( $_POST['tech5_event_external_url'] ) ) {
		update_post_meta( $post_id, '_tech5_event_external_url', esc_url_raw( wp_unslash( $_POST['tech5_event_external_url'] ) ) );
	}
}
add_action( 'save_post_tech5_event', 'tech5_save_event_metabox' );

/**
 * Format event start & end dates cleanly (e.g. "August 16 - 20, 2026").
 *
 * @param string $start Start date (Y-m-d).
 * @param string $end   Optional end date (Y-m-d).
 * @return string
 */
function tech5_format_event_date_range( $start, $end = '' ) {
	if ( empty( $start ) ) {
		return '';
	}

	$start_ts = strtotime( $start );
	if ( ! $start_ts ) {
		return $start;
	}

	if ( empty( $end ) || $end === $start ) {
		return wp_date( 'F j, Y', $start_ts );
	}

	$end_ts = strtotime( $end );
	if ( ! $end_ts ) {
		return wp_date( 'F j, Y', $start_ts );
	}

	if ( wp_date( 'Y-m', $start_ts ) === wp_date( 'Y-m', $end_ts ) ) {
		return wp_date( 'F j', $start_ts ) . ' - ' . wp_date( 'j, Y', $end_ts );
	}

	if ( wp_date( 'Y', $start_ts ) === wp_date( 'Y', $end_ts ) ) {
		return wp_date( 'F j', $start_ts ) . ' - ' . wp_date( 'F j, Y', $end_ts );
	}

	return wp_date( 'F j, Y', $start_ts ) . ' - ' . wp_date( 'F j, Y', $end_ts );
}

/**
 * Render a single event card matching Figma 738:10764.
 *
 * @param WP_Post $event_post Event post object.
 * @return string
 */
function tech5_render_event_card( $event_post ) {
	$post_id      = $event_post->ID;
	$start_date   = get_post_meta( $post_id, '_tech5_event_start_date', true );
	$end_date     = get_post_meta( $post_id, '_tech5_event_end_date', true );
	$external_url = get_post_meta( $post_id, '_tech5_event_external_url', true );
	$date_label   = tech5_format_event_date_range( $start_date, $end_date );
	$link_url     = ! empty( $external_url ) ? $external_url : get_permalink( $post_id );
	$is_external  = ! empty( $external_url );
	$thumb_url    = get_the_post_thumbnail_url( $post_id, 'medium_large' );
	$placeholder  = get_template_directory_uri() . '/assets/icons/domain/glass-card-placeholder.svg';

	$raw_excerpt = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : wp_strip_all_tags( $event_post->post_content );
	$excerpt     = wp_trim_words( $raw_excerpt, 20, '...' );

	ob_start();
	?>
	<article id="event-<?php echo esc_attr( $post_id ); ?>" class="tech5-event-card">
		<a
			class="tech5-event-card__media"
			href="<?php echo esc_url( $link_url ); ?>"
			<?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
			tabindex="-1"
			aria-hidden="true"
		>
			<?php if ( $thumb_url ) : ?>
				<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( get_the_title( $post_id ) ); ?>" loading="lazy" />
			<?php else : ?>
				<img class="is-placeholder" src="<?php echo esc_url( $placeholder ); ?>" alt="" loading="lazy" />
			<?php endif; ?>
		</a>
		<div class="tech5-event-card__body">
			<h3 class="tech5-event-card__title">
				<a
					href="<?php echo esc_url( $link_url ); ?>"
					<?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
				>
					<?php echo esc_html( get_the_title( $post_id ) ); ?>
				</a>
			</h3>
			<?php if ( ! empty( $date_label ) ) : ?>
				<p class="tech5-event-card__date"><?php echo esc_html( $date_label ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $excerpt ) ) : ?>
				<p class="tech5-event-card__excerpt"><?php echo esc_html( $excerpt ); ?></p>
			<?php endif; ?>
			<a
				class="tech5-event-card__link"
				href="<?php echo esc_url( $link_url ); ?>"
				<?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
			>
				<?php esc_html_e( 'Learn more', 'tech5' ); ?>
			</a>
		</div>
	</article>
	<?php
	return ob_get_clean();
}

/**
 * Render the Tech5 Events Feed (`[tech5_events]` & `tech5/events-feed`)
 * split automatically into Upcoming Events and Past Events.
 *
 * @param array $atts Shortcode or block attributes.
 * @return string
 */
function tech5_render_events_feed( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'show_past' => 'true',
		),
		$atts,
		'tech5_events'
	);

	$show_past = filter_var( $atts['show_past'], FILTER_VALIDATE_BOOLEAN );
	$today     = current_time( 'Y-m-d' );

	$all_events = get_posts(
		array(
			'post_type'      => 'tech5_event',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
		)
	);

	$upcoming = array();
	$past     = array();

	foreach ( $all_events as $ev ) {
		$start = get_post_meta( $ev->ID, '_tech5_event_start_date', true );
		$end   = get_post_meta( $ev->ID, '_tech5_event_end_date', true );
		$ref   = ! empty( $end ) ? $end : $start;

		if ( empty( $ref ) || $ref >= $today ) {
			$upcoming[] = $ev;
		} else {
			$past[] = $ev;
		}
	}

	usort(
		$upcoming,
		function ( $a, $b ) {
			$da = get_post_meta( $a->ID, '_tech5_event_start_date', true );
			$db = get_post_meta( $b->ID, '_tech5_event_start_date', true );
			return strcmp( (string) $da, (string) $db );
		}
	);

	usort(
		$past,
		function ( $a, $b ) {
			$da = get_post_meta( $a->ID, '_tech5_event_start_date', true );
			$db = get_post_meta( $b->ID, '_tech5_event_start_date', true );
			return strcmp( (string) $db, (string) $da );
		}
	);

	ob_start();
	?>
	<div class="tech5-events-feed">
		<section class="tech5-events-section">
			<h2 class="tech5-events-section__heading"><?php esc_html_e( 'Upcoming Events', 'tech5' ); ?></h2>
			<?php if ( ! empty( $upcoming ) ) : ?>
				<div class="tech5-events-grid">
					<?php
					foreach ( $upcoming as $ev ) {
						echo tech5_render_event_card( $ev ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			<?php else : ?>
				<p class="tech5-events-empty"><?php esc_html_e( 'No upcoming events scheduled at this time.', 'tech5' ); ?></p>
			<?php endif; ?>
		</section>

		<?php if ( $show_past && ! empty( $past ) ) : ?>
			<section class="tech5-events-section">
				<h2 class="tech5-events-section__heading"><?php esc_html_e( 'Past Events', 'tech5' ); ?></h2>
				<div class="tech5-events-grid">
					<?php
					foreach ( $past as $ev ) {
						echo tech5_render_event_card( $ev ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			</section>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'tech5_events', 'tech5_render_events_feed' );

/**
 * Register the dynamic Gutenberg block `tech5/events-feed`.
 */
function tech5_register_events_feed_block() {
	register_block_type(
		'tech5/events-feed',
		array(
			'api_version'     => 3,
			'editor_script'   => 'tech5-blocks-editor',
			'render_callback' => 'tech5_render_events_feed',
			'attributes'      => array(
				'showPast' => array(
					'type'    => 'boolean',
					'default' => true,
				),
			),
		)
	);
}
add_action( 'init', 'tech5_register_events_feed_block' );
