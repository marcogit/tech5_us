<?php
/**
 * Careers BambooHR Auto-Sync (`[tech5_positions]` & `tech5/positions-feed`)
 * with a dedicated "Careers" settings page in WordPress Admin.
 *
 * Matches Figma T5_CAREERS (738:10373).
 *
 * @package Tech5
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TECH5_CAREERS_DEFAULT_URL', 'https://tech5usa.bamboohr.com/careers' );
define( 'TECH5_CAREERS_TRANSIENT', 'tech5_bamboohr_positions_cache' );

/**
 * Get the configured BambooHR Careers base URL (without trailing slash).
 *
 * @return string
 */
function tech5_get_bamboohr_careers_url() {
	$url = get_option( 'tech5_bamboohr_careers_url', TECH5_CAREERS_DEFAULT_URL );
	$url = trim( (string) $url );
	if ( '' === $url ) {
		$url = TECH5_CAREERS_DEFAULT_URL;
	}
	return untrailingslashit( $url );
}

/**
 * Fetch open positions from BambooHR public JSON feed with 1-hour transient cache.
 *
 * @param bool $force_refresh Whether to bypass cache.
 * @return array[] List of normalized positions.
 */
function tech5_fetch_bamboohr_positions( $force_refresh = false ) {
	if ( ! $force_refresh ) {
		$cached = get_transient( TECH5_CAREERS_TRANSIENT );
		if ( is_array( $cached ) ) {
			return $cached;
		}
	}

	$base_url = tech5_get_bamboohr_careers_url();
	$feed_url = $base_url . '/list';

	$response = wp_remote_get(
		$feed_url,
		array(
			'timeout' => 10,
			'headers' => array(
				'Accept' => 'application/json',
			),
		)
	);

	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return array();
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $body ) || empty( $body['result'] ) || ! is_array( $body['result'] ) ) {
		set_transient( TECH5_CAREERS_TRANSIENT, array(), 15 * MINUTE_IN_SECONDS );
		return array();
	}

	$positions = array();
	foreach ( $body['result'] as $row ) {
		if ( empty( $row['id'] ) || empty( $row['jobOpeningName'] ) ) {
			continue;
		}

		$mode = '';
		if ( ! empty( $row['isRemote'] ) ) {
			$mode = __( 'Remote', 'tech5' );
		} elseif ( isset( $row['locationType'] ) && '2' === (string) $row['locationType'] ) {
			$mode = __( 'Hybrid', 'tech5' );
		} elseif ( ! empty( $row['atsLocation']['city'] ) || ! empty( $row['atsLocation']['state'] ) ) {
			$parts = array_filter(
				array(
					$row['atsLocation']['city'] ?? '',
					$row['atsLocation']['state'] ?? '',
				)
			);
			$mode = implode( ', ', $parts );
		} elseif ( ! empty( $row['location']['city'] ) || ! empty( $row['location']['state'] ) ) {
			$parts = array_filter(
				array(
					$row['location']['city'] ?? '',
					$row['location']['state'] ?? '',
				)
			);
			$mode = implode( ', ', $parts );
		} elseif ( isset( $row['locationType'] ) && '1' === (string) $row['locationType'] ) {
			$mode = __( 'Remote', 'tech5' );
		} else {
			$mode = __( 'On-site', 'tech5' );
		}

		$positions[] = array(
			'id'    => sanitize_text_field( (string) $row['id'] ),
			'title' => sanitize_text_field( (string) $row['jobOpeningName'] ),
			'mode'  => sanitize_text_field( $mode ),
			'url'   => esc_url_raw( $base_url . '/' . rawurlencode( (string) $row['id'] ) ),
		);
	}

	set_transient( TECH5_CAREERS_TRANSIENT, $positions, HOUR_IN_SECONDS );
	return $positions;
}

/**
 * Render the Open Positions 4-column grid (`[tech5_positions]` & `tech5/positions-feed`).
 *
 * @return string
 */
function tech5_render_positions_feed() {
	$positions = tech5_fetch_bamboohr_positions();

	ob_start();
	?>
	<div class="tech5-positions-feed">
		<?php if ( ! empty( $positions ) ) : ?>
			<div class="tech5-positions-grid">
				<?php foreach ( $positions as $pos ) : ?>
					<article id="position-<?php echo esc_attr( $pos['id'] ); ?>" class="tech5-position-card">
						<h3 class="tech5-position-card__title">
							<a href="<?php echo esc_url( $pos['url'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo esc_html( $pos['title'] ); ?>
							</a>
						</h3>
						<p class="tech5-position-card__mode"><?php echo esc_html( $pos['mode'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="tech5-positions-empty"><?php esc_html_e( 'There are currently no open positions.', 'tech5' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'tech5_positions', 'tech5_render_positions_feed' );

/**
 * Register the dynamic Gutenberg block `tech5/positions-feed`.
 */
function tech5_register_positions_feed_block() {
	register_block_type(
		'tech5/positions-feed',
		array(
			'api_version'     => 3,
			'editor_script'   => 'tech5-blocks-editor',
			'render_callback' => 'tech5_render_positions_feed',
		)
	);
}
add_action( 'init', 'tech5_register_positions_feed_block' );

/**
 * Register dedicated "Careers" admin menu page for BambooHR sync settings.
 */
function tech5_register_careers_admin_page() {
	add_menu_page(
		__( 'Careers Sync', 'tech5' ),
		__( 'Careers', 'tech5' ),
		'manage_options',
		'tech5-careers-settings',
		'tech5_render_careers_admin_page',
		'dashicons-businessman',
		7
	);
}
add_action( 'admin_menu', 'tech5_register_careers_admin_page' );

/**
 * Handle saving BambooHR URL and manual cache refresh in the Careers admin page.
 */
function tech5_render_careers_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice        = '';
	$force_refresh = false;

	if ( isset( $_POST['tech5_careers_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tech5_careers_nonce'] ) ), 'tech5_careers_save' ) ) {
		if ( isset( $_POST['tech5_bamboohr_careers_url'] ) ) {
			$new_url = esc_url_raw( trim( wp_unslash( $_POST['tech5_bamboohr_careers_url'] ) ) );
			if ( empty( $new_url ) ) {
				$new_url = TECH5_CAREERS_DEFAULT_URL;
			}
			update_option( 'tech5_bamboohr_careers_url', untrailingslashit( $new_url ) );
		}

		delete_transient( TECH5_CAREERS_TRANSIENT );
		$force_refresh = true;
		$notice        = __( 'Careers synchronization settings saved and cache refreshed.', 'tech5' );
	}

	$current_url = tech5_get_bamboohr_careers_url();
	$positions   = tech5_fetch_bamboohr_positions( $force_refresh );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Careers — BambooHR Synchronization', 'tech5' ); ?></h1>

		<?php if ( ! empty( $notice ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>

		<form method="post" action="">
			<?php wp_nonce_field( 'tech5_careers_save', 'tech5_careers_nonce' ); ?>
			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row">
							<label for="tech5_bamboohr_careers_url"><?php esc_html_e( 'BambooHR Careers URL', 'tech5' ); ?></label>
						</th>
						<td>
							<input
								type="url"
								id="tech5_bamboohr_careers_url"
								name="tech5_bamboohr_careers_url"
								value="<?php echo esc_attr( $current_url ); ?>"
								class="regular-text code"
								placeholder="https://tech5usa.bamboohr.com/careers"
							/>
							<p class="description">
								<?php esc_html_e( 'Base BambooHR Careers URL. Open positions are fetched automatically from /list (cached for 1 hour) and linked directly to BambooHR.', 'tech5' ); ?>
							</p>
						</td>
					</tr>
				</tbody>
			</table>
			<p class="submit">
				<button type="submit" class="button button-primary">
					<?php esc_html_e( 'Save & Sync Now', 'tech5' ); ?>
				</button>
			</p>
		</form>

		<hr />
		<h2><?php esc_html_e( 'Live Feed Preview', 'tech5' ); ?> (<?php echo esc_html( count( $positions ) ); ?>)</h2>
		<?php if ( ! empty( $positions ) ) : ?>
			<table class="widefat striped" style="max-width:820px;">
				<thead>
					<tr>
						<th><?php esc_html_e( 'ID', 'tech5' ); ?></th>
						<th><?php esc_html_e( 'Position Title', 'tech5' ); ?></th>
						<th><?php esc_html_e( 'Mode / Location', 'tech5' ); ?></th>
						<th><?php esc_html_e( 'BambooHR Link', 'tech5' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $positions as $pos ) : ?>
						<tr>
							<td><?php echo esc_html( $pos['id'] ); ?></td>
							<td><strong><?php echo esc_html( $pos['title'] ); ?></strong></td>
							<td><?php echo esc_html( $pos['mode'] ); ?></td>
							<td><a href="<?php echo esc_url( $pos['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $pos['url'] ); ?></a></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php else : ?>
			<p><?php esc_html_e( 'No active open positions returned by BambooHR right now.', 'tech5' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}
