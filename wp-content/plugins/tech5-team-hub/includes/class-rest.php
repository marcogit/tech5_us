<?php
/**
 * REST API endpoints for Tech5 Team Hub.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Tech5_Hub_REST {

	const NAMESPACE = 'tech5-hub/v1';

	public static function init(): void {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
	}

	public static function permission_check(): bool {
		$cap = apply_filters( 'tech5_hub_capability', 'edit_posts' );
		if ( ! is_user_logged_in() || ! current_user_can( $cap ) ) {
			return false;
		}

		Tech5_Hub_DB::touch_presence( get_current_user_id() );
		return true;
	}

	public static function register_routes(): void {
		register_rest_route(
			self::NAMESPACE,
			'/state',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( __CLASS__, 'get_state' ),
				'permission_callback' => array( __CLASS__, 'permission_check' ),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/messages',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( __CLASS__, 'get_messages' ),
					'permission_callback' => array( __CLASS__, 'permission_check' ),
				),
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( __CLASS__, 'create_message' ),
					'permission_callback' => array( __CLASS__, 'permission_check' ),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/tasks',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( __CLASS__, 'get_tasks' ),
					'permission_callback' => array( __CLASS__, 'permission_check' ),
				),
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( __CLASS__, 'create_task' ),
					'permission_callback' => array( __CLASS__, 'permission_check' ),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/tasks/(?P<id>\d+)',
			array(
				array(
					'methods'             => 'PATCH',
					'callback'            => array( __CLASS__, 'update_task' ),
					'permission_callback' => array( __CLASS__, 'permission_check' ),
				),
				array(
					'methods'             => WP_REST_Server::DELETABLE,
					'callback'            => array( __CLASS__, 'delete_task' ),
					'permission_callback' => array( __CLASS__, 'permission_check' ),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/board',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( __CLASS__, 'get_board' ),
					'permission_callback' => array( __CLASS__, 'permission_check' ),
				),
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( __CLASS__, 'create_board_item' ),
					'permission_callback' => array( __CLASS__, 'permission_check' ),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/board/(?P<id>\d+)',
			array(
				array(
					'methods'             => 'PATCH',
					'callback'            => array( __CLASS__, 'update_board_item' ),
					'permission_callback' => array( __CLASS__, 'permission_check' ),
				),
				array(
					'methods'             => WP_REST_Server::DELETABLE,
					'callback'            => array( __CLASS__, 'delete_board_item' ),
					'permission_callback' => array( __CLASS__, 'permission_check' ),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/pages',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( __CLASS__, 'get_pages' ),
				'permission_callback' => array( __CLASS__, 'permission_check' ),
			)
		);
	}

	public static function get_state( WP_REST_Request $request ): WP_REST_Response {
		$search   = sanitize_text_field( (string) $request->get_param( 'search' ) );
		$after_id = absint( $request->get_param( 'after_id' ) );

		return rest_ensure_response(
			array(
				'current_user_id' => get_current_user_id(),
				'users'           => Tech5_Hub_DB::get_team_users(),
				'messages'        => Tech5_Hub_DB::get_messages( $search, $after_id ),
				'tasks'           => Tech5_Hub_DB::get_tasks(),
				'board'           => Tech5_Hub_DB::get_board_items(),
			)
		);
	}

	public static function get_messages( WP_REST_Request $request ): WP_REST_Response {
		$search   = sanitize_text_field( (string) $request->get_param( 'search' ) );
		$after_id = absint( $request->get_param( 'after_id' ) );

		return rest_ensure_response( Tech5_Hub_DB::get_messages( $search, $after_id ) );
	}

	public static function create_message( WP_REST_Request $request ) {
		$message = trim( sanitize_textarea_field( (string) $request->get_param( 'message' ) ) );
		if ( '' === $message ) {
			return new WP_Error( 'empty_message', __( 'Message cannot be empty.', 'tech5-team-hub' ), array( 'status' => 400 ) );
		}

		$row = Tech5_Hub_DB::insert_message( get_current_user_id(), $message );
		if ( null === $row ) {
			return new WP_Error( 'db_error', __( 'Could not save message.', 'tech5-team-hub' ), array( 'status' => 500 ) );
		}

		return rest_ensure_response( $row );
	}

	public static function get_tasks( WP_REST_Request $request ): WP_REST_Response {
		$status   = sanitize_key( (string) $request->get_param( 'status' ) );
		$category = sanitize_key( (string) $request->get_param( 'category' ) );
		$post_id  = absint( $request->get_param( 'post_id' ) );

		return rest_ensure_response( Tech5_Hub_DB::get_tasks( $status, $category, $post_id ) );
	}

	public static function create_task( WP_REST_Request $request ) {
		global $wpdb;

		$title       = trim( sanitize_text_field( (string) $request->get_param( 'title' ) ) );
		$description = trim( sanitize_textarea_field( (string) $request->get_param( 'description' ) ) );
		$category    = sanitize_key( (string) $request->get_param( 'category' ) );
		$status      = sanitize_key( (string) $request->get_param( 'status' ) );
		$post_id     = absint( $request->get_param( 'post_id' ) );

		if ( '' === $title ) {
			return new WP_Error( 'empty_title', __( 'Task title is required.', 'tech5-team-hub' ), array( 'status' => 400 ) );
		}

		if ( ! in_array( $category, array( 'development', 'admin', 'editing' ), true ) ) {
			$category = 'editing';
		}

		if ( ! in_array( $status, array( 'open', 'in_progress', 'closed' ), true ) ) {
			$status = 'open';
		}

		$now    = current_time( 'mysql' );
		$data   = array(
			'title'       => $title,
			'description' => $description,
			'status'      => $status,
			'category'    => $category,
			'post_id'     => $post_id > 0 ? $post_id : null,
			'created_by'  => get_current_user_id(),
			'created_at'  => $now,
			'updated_at'  => $now,
		);
		$format = array( '%s', '%s', '%s', '%s', $post_id > 0 ? '%d' : null, '%d', '%s', '%s' );

		// Handle null post_id cleanly with $wpdb->insert.
		if ( 0 === $post_id ) {
			unset( $data['post_id'] );
			$format = array( '%s', '%s', '%s', '%s', '%d', '%s', '%s' );
		}

		$inserted = $wpdb->insert( Tech5_Hub_DB::table_tasks(), $data, $format );
		if ( false === $inserted ) {
			return new WP_Error( 'db_error', __( 'Could not create task.', 'tech5-team-hub' ), array( 'status' => 500 ) );
		}

		return rest_ensure_response( Tech5_Hub_DB::get_task( (int) $wpdb->insert_id ) );
	}

	public static function update_task( WP_REST_Request $request ) {
		global $wpdb;

		$id   = absint( $request->get_param( 'id' ) );
		$task = Tech5_Hub_DB::get_task( $id );
		if ( ! $task ) {
			return new WP_Error( 'not_found', __( 'Task not found.', 'tech5-team-hub' ), array( 'status' => 404 ) );
		}

		$data   = array();
		$format = array();

		if ( $request->has_param( 'status' ) ) {
			$status = sanitize_key( (string) $request->get_param( 'status' ) );
			if ( in_array( $status, array( 'open', 'in_progress', 'closed' ), true ) ) {
				$data['status'] = $status;
				$format[]       = '%s';
			}
		}

		if ( $request->has_param( 'category' ) ) {
			$category = sanitize_key( (string) $request->get_param( 'category' ) );
			if ( in_array( $category, array( 'development', 'admin', 'editing' ), true ) ) {
				$data['category'] = $category;
				$format[]         = '%s';
			}
		}

		if ( $request->has_param( 'title' ) ) {
			$title = trim( sanitize_text_field( (string) $request->get_param( 'title' ) ) );
			if ( '' !== $title ) {
				$data['title'] = $title;
				$format[]      = '%s';
			}
		}

		if ( $request->has_param( 'description' ) ) {
			$data['description'] = trim( sanitize_textarea_field( (string) $request->get_param( 'description' ) ) );
			$format[]            = '%s';
		}

		if ( empty( $data ) ) {
			return rest_ensure_response( $task );
		}

		$data['updated_at'] = current_time( 'mysql' );
		$format[]           = '%s';

		$wpdb->update( Tech5_Hub_DB::table_tasks(), $data, array( 'id' => $id ), $format, array( '%d' ) );

		return rest_ensure_response( Tech5_Hub_DB::get_task( $id ) );
	}

	public static function delete_task( WP_REST_Request $request ): WP_REST_Response {
		global $wpdb;
		$id = absint( $request->get_param( 'id' ) );
		$wpdb->delete( Tech5_Hub_DB::table_tasks(), array( 'id' => $id ), array( '%d' ) );
		return rest_ensure_response( array( 'deleted' => true, 'id' => $id ) );
	}

	public static function get_board(): WP_REST_Response {
		return rest_ensure_response( Tech5_Hub_DB::get_board_items() );
	}

	public static function create_board_item( WP_REST_Request $request ) {
		global $wpdb;

		$title       = trim( sanitize_text_field( (string) $request->get_param( 'title' ) ) );
		$url         = esc_url_raw( trim( (string) $request->get_param( 'url' ) ) );
		$notes       = trim( sanitize_textarea_field( (string) $request->get_param( 'notes' ) ) );
		$group_label = sanitize_key( (string) $request->get_param( 'group_label' ) );
		$is_pinned   = rest_sanitize_boolean( $request->get_param( 'is_pinned' ) ) ? 1 : 0;

		if ( '' === $title ) {
			return new WP_Error( 'empty_title', __( 'Title is required.', 'tech5-team-hub' ), array( 'status' => 400 ) );
		}

		if ( ! in_array( $group_label, array( 'repo', 'environments', 'resources', 'general' ), true ) ) {
			$group_label = 'general';
		}

		$now      = current_time( 'mysql' );
		$inserted = $wpdb->insert(
			Tech5_Hub_DB::table_board(),
			array(
				'title'       => $title,
				'url'         => $url,
				'notes'       => $notes,
				'group_label' => $group_label,
				'is_pinned'   => $is_pinned,
				'updated_by'  => get_current_user_id(),
				'created_at'  => $now,
				'updated_at'  => $now,
			),
			array( '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%s' )
		);

		if ( false === $inserted ) {
			return new WP_Error( 'db_error', __( 'Could not save board item.', 'tech5-team-hub' ), array( 'status' => 500 ) );
		}

		return rest_ensure_response( Tech5_Hub_DB::get_board_items() );
	}

	public static function update_board_item( WP_REST_Request $request ): WP_REST_Response {
		global $wpdb;

		$id     = absint( $request->get_param( 'id' ) );
		$data   = array();
		$format = array();

		if ( $request->has_param( 'is_pinned' ) ) {
			$data['is_pinned'] = rest_sanitize_boolean( $request->get_param( 'is_pinned' ) ) ? 1 : 0;
			$format[]          = '%d';
		}
		if ( $request->has_param( 'title' ) ) {
			$title = trim( sanitize_text_field( (string) $request->get_param( 'title' ) ) );
			if ( '' !== $title ) {
				$data['title'] = $title;
				$format[]      = '%s';
			}
		}
		if ( $request->has_param( 'url' ) ) {
			$data['url'] = esc_url_raw( trim( (string) $request->get_param( 'url' ) ) );
			$format[]    = '%s';
		}
		if ( $request->has_param( 'notes' ) ) {
			$data['notes'] = trim( sanitize_textarea_field( (string) $request->get_param( 'notes' ) ) );
			$format[]      = '%s';
		}
		if ( $request->has_param( 'group_label' ) ) {
			$group = sanitize_key( (string) $request->get_param( 'group_label' ) );
			if ( in_array( $group, array( 'repo', 'environments', 'resources', 'general' ), true ) ) {
				$data['group_label'] = $group;
				$format[]            = '%s';
			}
		}

		if ( ! empty( $data ) ) {
			$data['updated_by'] = get_current_user_id();
			$data['updated_at'] = current_time( 'mysql' );
			$format[]           = '%d';
			$format[]           = '%s';
			$wpdb->update( Tech5_Hub_DB::table_board(), $data, array( 'id' => $id ), $format, array( '%d' ) );
		}

		return rest_ensure_response( Tech5_Hub_DB::get_board_items() );
	}

	public static function delete_board_item( WP_REST_Request $request ): WP_REST_Response {
		global $wpdb;
		$id = absint( $request->get_param( 'id' ) );
		$wpdb->delete( Tech5_Hub_DB::table_board(), array( 'id' => $id ), array( '%d' ) );
		return rest_ensure_response( Tech5_Hub_DB::get_board_items() );
	}

	public static function get_pages(): WP_REST_Response {
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
				'posts_per_page' => 100,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);

		$result = array();
		foreach ( $pages as $page ) {
			$result[] = array(
				'id'    => (int) $page->ID,
				'title' => $page->post_title ?: sprintf( '#%d', $page->ID ),
			);
		}

		return rest_ensure_response( $result );
	}
}
