<?php
/**
 * Multi-environment WordPress configuration for Tech5 US.
 *
 * - 100% environment-variable driven (safe to commit in Git, zero hardcoded secrets).
 * - Compatible with Railway MySQL (MYSQLHOST/PORT/DATABASE/USER/PASSWORD) and Docker (WORDPRESS_DB_*).
 * - Dynamic WP_HOME / WP_SITEURL so local and remote environments can share the exact same remote DB.
 * - Enforces DISALLOW_FILE_MODS / DISALLOW_FILE_EDIT outside local so plugins are managed strictly via Git.
 *
 * @package Tech5
 */

/**
 * Load local .env file when present (local development only; .env is excluded from Git & Docker builds).
 */
if ( is_readable( __DIR__ . '/.env' ) ) {
	$env_lines = file( __DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES );
	if ( is_array( $env_lines ) ) {
		foreach ( $env_lines as $line ) {
			$line = trim( $line );
			if ( '' === $line || '#' === $line[0] || false === strpos( $line, '=' ) ) {
				continue;
			}
			list( $k, $v ) = explode( '=', $line, 2 );
			$k = trim( $k );
			$v = trim( trim( $v ), "\"'" );
			if ( '' !== $k && false === getenv( $k ) ) {
				putenv( "$k=$v" );
				$_ENV[ $k ] = $v;
			}
		}
	}
}

/**
 * Helper to read environment variables from getenv() or $_ENV / $_SERVER.
 *
 * @param string $key     Env var name.
 * @param string $default Default fallback.
 * @return string
 */
function tech5_env( $key, $default = '' ) {
	$val = getenv( $key );
	if ( false !== $val && '' !== $val ) {
		return (string) $val;
	}
	if ( isset( $_ENV[ $key ] ) && '' !== $_ENV[ $key ] ) {
		return (string) $_ENV[ $key ];
	}
	return $default;
}

// Environment: 'local' | 'staging' | 'production'.
$wp_env = tech5_env( 'WP_ENV', 'staging' );
define( 'WP_ENVIRONMENT_TYPE', $wp_env );

// Reverse-proxy HTTPS handling (Railway / Cloudflare / load balancers).
if (
	( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && strpos( $_SERVER['HTTP_X_FORWARDED_PROTO'], 'https' ) !== false )
	|| ( isset( $_SERVER['HTTP_X_FORWARDED_SSL'] ) && 'on' === $_SERVER['HTTP_X_FORWARDED_SSL'] )
) {
	$_SERVER['HTTPS'] = 'on';
}

// Dynamic WP_HOME & WP_SITEURL so the same remote DB works on Railway AND localhost simultaneously.
$scheme = ( ! empty( $_SERVER['HTTPS'] ) && 'off' !== $_SERVER['HTTPS'] ) ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';
$origin = $scheme . '://' . $host;

define( 'WP_HOME', rtrim( tech5_env( 'WP_HOME', $origin ), '/' ) );
define( 'WP_SITEURL', rtrim( tech5_env( 'WP_SITEURL', WP_HOME ), '/' ) );

// Database credentials (supports both WORDPRESS_DB_* and Railway MYSQL* variables).
$mysql_host = tech5_env( 'MYSQLHOST', '' );
$mysql_port = tech5_env( 'MYSQLPORT', '3306' );
$default_db_host = $mysql_host ? ( $mysql_host . ':' . $mysql_port ) : 'db:3306';

define( 'DB_NAME', tech5_env( 'WORDPRESS_DB_NAME', tech5_env( 'MYSQLDATABASE', 'railway' ) ) );
define( 'DB_USER', tech5_env( 'WORDPRESS_DB_USER', tech5_env( 'MYSQLUSER', 'root' ) ) );
define( 'DB_PASSWORD', tech5_env( 'WORDPRESS_DB_PASSWORD', tech5_env( 'MYSQLPASSWORD', '' ) ) );
define( 'DB_HOST', tech5_env( 'WORDPRESS_DB_HOST', $default_db_host ) );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// SSL for remote MySQL 8 (caching_sha2_password over public TCP proxies like *.rlwy.net requires TLS).
$db_ssl_env = strtolower( tech5_env( 'WORDPRESS_DB_SSL', 'auto' ) );
$is_rlwy_public = strpos( DB_HOST, '.proxy.rlwy.net' ) !== false;
if ( 'true' === $db_ssl_env || ( $is_rlwy_public && 'off' !== $db_ssl_env ) ) {
	$ssl_flags = MYSQLI_CLIENT_SSL;
	if ( defined( 'MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT' ) ) {
		$ssl_flags |= MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT;
	}
	define( 'MYSQL_CLIENT_FLAGS', $ssl_flags );
}

// Table prefix.
$table_prefix = tech5_env( 'WORDPRESS_TABLE_PREFIX', 'wp_' );

// Authentication Unique Keys and Salts (set via Railway/Docker env vars in production).
define( 'AUTH_KEY',         tech5_env( 'WP_AUTH_KEY',         'tech5-default-auth-key-change-in-env' ) );
define( 'SECURE_AUTH_KEY',  tech5_env( 'WP_SECURE_AUTH_KEY',  'tech5-default-secure-auth-key-change-in-env' ) );
define( 'LOGGED_IN_KEY',    tech5_env( 'WP_LOGGED_IN_KEY',    'tech5-default-logged-in-key-change-in-env' ) );
define( 'NONCE_KEY',        tech5_env( 'WP_NONCE_KEY',        'tech5-default-nonce-key-change-in-env' ) );
define( 'AUTH_SALT',        tech5_env( 'WP_AUTH_SALT',        'tech5-default-auth-salt-change-in-env' ) );
define( 'SECURE_AUTH_SALT', tech5_env( 'WP_SECURE_AUTH_SALT', 'tech5-default-secure-auth-salt-change-in-env' ) );
define( 'LOGGED_IN_SALT',   tech5_env( 'WP_LOGGED_IN_SALT',   'tech5-default-logged-in-salt-change-in-env' ) );
define( 'NONCE_SALT',       tech5_env( 'WP_NONCE_SALT',       'tech5-default-nonce-salt-change-in-env' ) );

// Immutable code policy in remote environments (SEO & editors configure plugins & content; code deploys via Git).
if ( 'local' !== $wp_env ) {
	define( 'DISALLOW_FILE_MODS', true );
	define( 'DISALLOW_FILE_EDIT', true );
}

// Prevent search engines from indexing staging unless explicitly enabled.
if ( 'staging' === $wp_env && 'true' !== strtolower( tech5_env( 'WP_ALLOW_INDEXING', 'false' ) ) && ! headers_sent() ) {
	header( 'X-Robots-Tag: noindex, nofollow', true );
}

// Debugging.
$wp_debug = 'true' === strtolower( tech5_env( 'WORDPRESS_DEBUG', 'local' === $wp_env ? 'true' : 'false' ) );
define( 'WP_DEBUG', $wp_debug );
define( 'WP_DEBUG_LOG', $wp_debug );
define( 'WP_DEBUG_DISPLAY', false );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
