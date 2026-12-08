<?php
/**
 * Private Site Gate & Branded WordPress Login for TECH5 USA.
 *
 * When enabled (default: enabled via `tech5_private_site_enabled` option or `WP_PRIVATE_SITE` env var),
 * unauthenticated visitors are redirected to the branded WordPress login screen and REST API
 * endpoints require authentication.
 *
 * @package Tech5
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Determine whether Private Site Mode is currently active.
 *
 * Precedence:
 * 1. `WP_PRIVATE_SITE` environment variable ('true' / 'false') if explicitly set.
 * 2. WordPress option `tech5_private_site_enabled` (defaults to '1' / enabled).
 *
 * @return bool
 */
function tech5_is_private_site_enabled() {
	$env = getenv( 'WP_PRIVATE_SITE' );
	if ( false !== $env && '' !== $env ) {
		return in_array( strtolower( (string) $env ), array( '1', 'true', 'yes', 'on' ), true );
	}
	return '1' === (string) get_option( 'tech5_private_site_enabled', '1' );
}

/**
 * Redirect unauthenticated frontend visitors to wp-login.php.
 */
function tech5_enforce_private_site_frontend() {
	if ( ! tech5_is_private_site_enabled() || is_user_logged_in() ) {
		return;
	}

	// Allow WP-CLI, cron, admin-ajax, and login endpoints.
	if (
		( defined( 'WP_CLI' ) && WP_CLI )
		|| wp_doing_cron()
		|| wp_doing_ajax()
		|| is_admin()
	) {
		return;
	}

	$pagenow = $GLOBALS['pagenow'] ?? '';
	if ( in_array( $pagenow, array( 'wp-login.php', 'wp-register.php' ), true ) ) {
		return;
	}

	$scheme      = is_ssl() ? 'https://' : 'http://';
	$host        = $_SERVER['HTTP_HOST'] ?? 'localhost';
	$request_uri = $_SERVER['REQUEST_URI'] ?? '/';
	$current_url = $scheme . $host . $request_uri;

	nocache_headers();
	wp_safe_redirect( wp_login_url( $current_url ), 302 );
	exit;
}
add_action( 'template_redirect', 'tech5_enforce_private_site_frontend', 1 );

/**
 * Restrict unauthenticated REST API requests while Private Site Mode is active.
 *
 * @param WP_Error|null|bool $result Current authentication state.
 * @return WP_Error|null|bool
 */
function tech5_enforce_private_site_rest_api( $result ) {
	if ( ! empty( $result ) ) {
		return $result;
	}
	if ( tech5_is_private_site_enabled() && ! is_user_logged_in() ) {
		return new WP_Error(
			'rest_private_site',
			__( 'Private site: authentication is required to access this resource.', 'tech5' ),
			array( 'status' => 401 )
		);
	}
	return $result;
}
add_filter( 'rest_authentication_errors', 'tech5_enforce_private_site_rest_api' );

/**
 * Brand the WordPress login screen with TECH5 USA styling.
 */
function tech5_custom_login_styles() {
	$logo_url = esc_url( get_template_directory_uri() . '/assets/images/brand/logo-tech5-usa-white.png' );
	?>
	<style>
		body.login {
			background: linear-gradient(135deg, #0F172A 0%, #003148 100%);
			font-family: "Montserrat", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
		}
		body.login div#login h1 a {
			background-image: url("<?php echo $logo_url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>");
			background-size: contain;
			background-position: center;
			background-repeat: no-repeat;
			width: 188px;
			height: 53px;
		}
		body.login form {
			border-radius: 16px;
			border: 1px solid #E2E2E2;
			box-shadow: 0 8px 40px rgba(0, 0, 0, 0.25);
		}
		body.login .message,
		body.login .notice {
			border-left: 4px solid #FF6A13;
			border-radius: 8px;
		}
		body.login .wp-core-ui .button-primary {
			background: #FF6A13;
			border-color: #FF6A13;
			border-radius: 8px;
			font-weight: 700;
			padding: 2px 18px;
			text-shadow: none;
		}
		body.login .wp-core-ui .button-primary:hover,
		body.login .wp-core-ui .button-primary:focus {
			background: #F26522;
			border-color: #F26522;
		}
		body.login #nav a,
		body.login #backtoblog a,
		body.login .privacy-policy-page-link a {
			color: rgba(255, 255, 255, 0.85) !important;
		}
		body.login #nav a:hover,
		body.login #backtoblog a:hover {
			color: #FF6A13 !important;
		}
	</style>
	<?php
}
add_action( 'login_enqueue_scripts', 'tech5_custom_login_styles' );

/**
 * Link login logo to site home URL.
 *
 * @return string
 */
function tech5_login_header_url() {
	return home_url( '/' );
}
add_filter( 'login_headerurl', 'tech5_login_header_url' );

/**
 * Display an English notice banner on wp-login.php when Private Site Mode is active.
 *
 * @param string $message Existing login message.
 * @return string
 */
function tech5_private_login_message( $message ) {
	if ( ! tech5_is_private_site_enabled() ) {
		return $message;
	}
	$notice = '<p class="message"><strong>TECH5 USA — Private Preview</strong><br>Please sign in with your authorized username and password to access the website.</p>';
	return $notice . $message;
}
add_filter( 'login_message', 'tech5_private_login_message' );

/**
 * Register a toggle in WP Admin -> Settings -> Reading so administrators can toggle Private Site Mode.
 */
function tech5_register_private_site_setting() {
	register_setting(
		'reading',
		'tech5_private_site_enabled',
		array(
			'type'              => 'string',
			'sanitize_callback' => static function ( $value ) {
				return ! empty( $value ) ? '1' : '0';
			},
			'default'           => '1',
		)
	);

	add_settings_field(
		'tech5_private_site_enabled',
		__( 'Private Site Mode', 'tech5' ),
		static function () {
			$checked = '1' === (string) get_option( 'tech5_private_site_enabled', '1' );
			$env     = getenv( 'WP_PRIVATE_SITE' );
			?>
			<label for="tech5_private_site_enabled">
				<input name="tech5_private_site_enabled" type="checkbox" id="tech5_private_site_enabled" value="1" <?php checked( $checked ); ?> />
				<?php esc_html_e( 'Require WordPress login (username & password) to view the frontend website.', 'tech5' ); ?>
			</label>
			<?php if ( false !== $env && '' !== $env ) : ?>
				<p class="description">
					<?php
					printf(
						/* translators: %s: WP_PRIVATE_SITE env value */
						esc_html__( 'Note: Currently overridden by the WP_PRIVATE_SITE=%s environment variable.', 'tech5' ),
						esc_html( (string) $env )
					);
					?>
				</p>
			<?php endif; ?>
			<?php
		},
		'reading'
	);
}
add_action( 'admin_init', 'tech5_register_private_site_setting' );
