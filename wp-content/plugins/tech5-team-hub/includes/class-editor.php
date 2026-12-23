<?php
/**
 * Block Editor (Gutenberg) sidebar panel for creating page-linked tasks.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Tech5_Hub_Editor {

	public static function init(): void {
		add_action( 'enqueue_block_editor_assets', array( __CLASS__, 'enqueue_assets' ) );
	}

	public static function enqueue_assets(): void {
		$cap = apply_filters( 'tech5_hub_capability', 'edit_posts' );
		if ( ! current_user_can( $cap ) ) {
			return;
		}

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $screen && 'page' !== $screen->post_type ) {
			return;
		}

		wp_enqueue_script(
			'tech5-hub-editor',
			TECH5_HUB_URL . 'assets/editor.js',
			array( 'wp-plugins', 'wp-editor', 'wp-element', 'wp-components', 'wp-data', 'wp-api-fetch' ),
			TECH5_HUB_VERSION,
			true
		);

		wp_localize_script(
			'tech5-hub-editor',
			'tech5HubEditorConfig',
			array(
				'hubUrl' => esc_url_raw( admin_url( 'admin.php?page=' . Tech5_Hub_Admin::MENU_SLUG ) ),
			)
		);
	}
}
