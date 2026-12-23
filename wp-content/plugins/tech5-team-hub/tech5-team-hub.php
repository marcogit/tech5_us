<?php
/**
 * Plugin Name: Tech5 Team Hub
 * Description: Minimal internal team chat for registered users, task management (including Gutenberg page block notes), and a project resource board.
 * Version: 0.1.0
 * Requires at least: 6.5
 * Requires PHP: 8.0
 * Author: Tech5
 * Text Domain: tech5-team-hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TECH5_HUB_VERSION', '0.1.1' );
define( 'TECH5_HUB_DB_VERSION', '1.1.0' );
define( 'TECH5_HUB_PATH', plugin_dir_path( __FILE__ ) );
define( 'TECH5_HUB_URL', plugin_dir_url( __FILE__ ) );

require_once TECH5_HUB_PATH . 'includes/class-db.php';
require_once TECH5_HUB_PATH . 'includes/class-rest.php';

register_activation_hook( __FILE__, array( 'Tech5_Hub_DB', 'install' ) );

add_action(
	'plugins_loaded',
	static function () {
		Tech5_Hub_REST::init();

		if ( is_admin() ) {
			require_once TECH5_HUB_PATH . 'includes/class-admin.php';
			require_once TECH5_HUB_PATH . 'includes/class-editor.php';
			add_action( 'admin_init', array( 'Tech5_Hub_DB', 'maybe_install' ) );
			Tech5_Hub_Admin::init();
			Tech5_Hub_Editor::init();
		}
	}
);

// Sync newly created Gutenberg block notes immediately.
add_action(
	'wp_insert_comment',
	static function ( $id, $comment ) {
		if ( $comment instanceof WP_Comment && 'note' === $comment->comment_type && 0 === (int) $comment->comment_parent ) {
			delete_transient( 'tech5_hub_notes_synced' );
		}
	},
	10,
	2
);
