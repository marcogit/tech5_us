<?php
/**
 * Local PHP built-in server router for WordPress pretty permalinks.
 * Usage: php -S 127.0.0.1:8080 docker/local-router.php
 */

$uri  = urldecode( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) );
$path = dirname( __DIR__ ) . $uri;

// Serve existing static files (CSS, JS, SVGs, PNGs, uploads) directly.
if ( '/' !== $uri && is_file( $path ) ) {
	return false;
}

// Route directory/admin index files cleanly.
if ( is_dir( $path ) && is_file( rtrim( $path, '/' ) . '/index.php' ) ) {
	chdir( rtrim( $path, '/' ) );
	require rtrim( $path, '/' ) . '/index.php';
	return true;
}

// Fallback to WordPress front controller.
chdir( dirname( __DIR__ ) );
$_SERVER['SCRIPT_NAME'] = '/index.php';
require dirname( __DIR__ ) . '/index.php';
