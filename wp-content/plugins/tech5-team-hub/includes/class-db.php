<?php
/**
 * Database schema and data-access helpers for Tech5 Team Hub.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Tech5_Hub_DB {

	const ONLINE_WINDOW_SECONDS = 90;

	public static function table_messages(): string {
		global $wpdb;
		return $wpdb->prefix . 'tech5_hub_messages';
	}

	public static function table_tasks(): string {
		global $wpdb;
		return $wpdb->prefix . 'tech5_hub_tasks';
	}

	public static function table_board(): string {
		global $wpdb;
		return $wpdb->prefix . 'tech5_hub_board';
	}

	public static function maybe_install(): void {
		if ( get_option( 'tech5_hub_db_version' ) !== TECH5_HUB_DB_VERSION ) {
			self::install();
		}
	}

	public static function install(): void {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset_collate = $wpdb->get_charset_collate();
		$t_messages      = self::table_messages();
		$t_tasks         = self::table_tasks();
		$t_board         = self::table_board();

		$sql_messages = "CREATE TABLE {$t_messages} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			user_id bigint(20) unsigned NOT NULL,
			message text NOT NULL,
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY user_id (user_id),
			KEY created_at (created_at)
		) {$charset_collate};";

		$sql_tasks = "CREATE TABLE {$t_tasks} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			title varchar(255) NOT NULL,
			description text NULL,
			status varchar(20) NOT NULL DEFAULT 'open',
			category varchar(30) NOT NULL DEFAULT 'editing',
			post_id bigint(20) unsigned NULL DEFAULT NULL,
			comment_id bigint(20) unsigned NULL DEFAULT NULL,
			created_by bigint(20) unsigned NOT NULL,
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			UNIQUE KEY comment_id (comment_id),
			KEY status (status),
			KEY category (category),
			KEY post_id (post_id)
		) {$charset_collate};";

		$sql_board = "CREATE TABLE {$t_board} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			title varchar(190) NOT NULL,
			url varchar(500) NULL DEFAULT '',
			notes text NULL,
			group_label varchar(40) NOT NULL DEFAULT 'general',
			is_pinned tinyint(1) NOT NULL DEFAULT 0,
			updated_by bigint(20) unsigned NOT NULL,
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY is_pinned (is_pinned),
			KEY group_label (group_label)
		) {$charset_collate};";

		dbDelta( $sql_messages );
		dbDelta( $sql_tasks );
		dbDelta( $sql_board );

		update_option( 'tech5_hub_db_version', TECH5_HUB_DB_VERSION );
	}

	/**
	 * Records current timestamp for user online presence (throttled to every 30s).
	 */
	public static function touch_presence( int $user_id ): void {
		if ( $user_id <= 0 ) {
			return;
		}
		$now       = time();
		$last_seen = (int) get_user_meta( $user_id, '_tech5_hub_last_seen', true );
		if ( ( $now - $last_seen ) >= 30 ) {
			update_user_meta( $user_id, '_tech5_hub_last_seen', $now );
		}
	}

	/**
	 * Returns registered users who can access Team Hub along with online status.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function get_team_users(): array {
		$cap   = apply_filters( 'tech5_hub_capability', 'edit_posts' );
		$users = get_users(
			array(
				'capability' => $cap,
				'orderby'    => 'display_name',
				'order'      => 'ASC',
			)
		);

		if ( ! empty( $users ) ) {
			update_meta_cache( 'user', wp_list_pluck( $users, 'ID' ) );
		}

		$now  = time();
		$list = array();

		foreach ( $users as $user ) {

			$last_seen = (int) get_user_meta( $user->ID, '_tech5_hub_last_seen', true );
			$online    = $last_seen > 0 && ( $now - $last_seen ) <= self::ONLINE_WINDOW_SECONDS;

			$list[] = array(
				'id'           => (int) $user->ID,
				'display_name' => $user->display_name,
				'user_login'   => $user->user_login,
				'avatar_url'   => get_avatar_url( $user->ID, array( 'size' => 48 ) ),
				'online'       => $online,
				'last_seen'    => $last_seen,
			);
		}

		// Sort online users first, then alphabetically.
		usort(
			$list,
			static function ( array $a, array $b ): int {
				if ( $a['online'] !== $b['online'] ) {
					return $a['online'] ? -1 : 1;
				}
				return strcasecmp( $a['display_name'], $b['display_name'] );
			}
		);

		return $list;
	}

	/**
	 * Fetches chat messages with optional keyword search or incremental after_id.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function get_messages( string $search = '', int $after_id = 0, int $limit = 100 ): array {
		global $wpdb;

		$t_messages = self::table_messages();
		$t_users    = $wpdb->users;
		$limit      = max( 1, min( 200, $limit ) );

		$where  = array( '1=1' );
		$params = array();

		if ( $after_id > 0 ) {
			$where[]  = 'm.id > %d';
			$params[] = $after_id;
		}

		if ( '' !== $search ) {
			$where[]  = 'm.message LIKE %s';
			$params[] = '%' . $wpdb->esc_like( $search ) . '%';
		}

		$where_sql = implode( ' AND ', $where );
		$params[]  = $limit;

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$sql = $wpdb->prepare(
			"SELECT m.id, m.user_id, m.message, m.created_at, u.display_name
			 FROM {$t_messages} m
			 LEFT JOIN {$t_users} u ON u.ID = m.user_id
			 WHERE {$where_sql}
			 ORDER BY m.id DESC
			 LIMIT %d",
			$params
		);

		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		$rows = $wpdb->get_results( $sql, ARRAY_A );
		if ( ! is_array( $rows ) ) {
			return array();
		}

		$rows = array_reverse( $rows );
		foreach ( $rows as &$row ) {
			$row['id']         = (int) $row['id'];
			$row['user_id']    = (int) $row['user_id'];
			$row['avatar_url'] = get_avatar_url( $row['user_id'], array( 'size' => 40 ) );
			if ( empty( $row['display_name'] ) ) {
				$row['display_name'] = __( 'Deleted user', 'tech5-team-hub' );
			}
		}

		return $rows;
	}

	/**
	 * Inserts a chat message and returns the hydrated row.
	 *
	 * @return array<string, mixed>|null
	 */
	public static function insert_message( int $user_id, string $message ): ?array {
		global $wpdb;

		$inserted = $wpdb->insert(
			self::table_messages(),
			array(
				'user_id'    => $user_id,
				'message'    => $message,
				'created_at' => current_time( 'mysql' ),
			),
			array( '%d', '%s', '%s' )
		);

		if ( false === $inserted ) {
			return null;
		}

		$id   = (int) $wpdb->insert_id;
		$user = get_userdata( $user_id );

		return array(
			'id'           => $id,
			'user_id'      => $user_id,
			'message'      => $message,
			'created_at'   => current_time( 'mysql' ),
			'display_name' => $user ? $user->display_name : __( 'User', 'tech5-team-hub' ),
			'avatar_url'   => get_avatar_url( $user_id, array( 'size' => 40 ) ),
		);
	}

	/**
	 * Imports native WordPress block notes (comment_type = 'note') into Team Hub tasks.
	 */
	public static function sync_block_notes(): void {
		if ( get_transient( 'tech5_hub_notes_synced' ) ) {
			return;
		}
		set_transient( 'tech5_hub_notes_synced', 1, 60 );

		global $wpdb;

		$t_tasks    = self::table_tasks();
		$t_comments = $wpdb->comments;

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$notes = $wpdb->get_results(
			"SELECT c.comment_ID, c.comment_post_ID, c.comment_content, c.comment_date, c.user_id
			 FROM {$t_comments} c
			 LEFT JOIN {$t_tasks} t ON t.comment_id = c.comment_ID
			 WHERE c.comment_type = 'note'
			   AND c.comment_parent = 0
			   AND c.comment_approved IN ('1', '0', 'hold')
			   AND t.id IS NULL
			 ORDER BY c.comment_ID ASC
			 LIMIT 50",
			ARRAY_A
		);

		if ( empty( $notes ) || ! is_array( $notes ) ) {
			return;
		}

		foreach ( $notes as $note ) {
			$full_text = trim( wp_strip_all_tags( (string) $note['comment_content'] ) );
			if ( '' === $full_text ) {
				continue;
			}

			$short_title = function_exists( 'mb_substr' ) ? mb_substr( $full_text, 0, 240 ) : substr( $full_text, 0, 240 );
			$is_long     = ( function_exists( 'mb_strlen' ) ? mb_strlen( $full_text ) : strlen( $full_text ) ) > 240;
			$title       = $is_long ? rtrim( $short_title ) . '…' : $full_text;
			$description = $is_long ? $full_text : '';

			$wpdb->insert(
				$t_tasks,
				array(
					'title'       => $title,
					'description' => $description,
					'status'      => 'open',
					'category'    => 'editing',
					'post_id'     => (int) $note['comment_post_ID'] ?: null,
					'comment_id'  => (int) $note['comment_ID'],
					'created_by'  => (int) $note['user_id'] ?: 1,
					'created_at'  => (string) $note['comment_date'],
					'updated_at'  => (string) $note['comment_date'],
				),
				array( '%s', '%s', '%s', '%s', '%d', '%d', '%d', '%s', '%s' )
			);
		}
	}

	/**
	 * Fetches tasks with optional filters.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function get_tasks( string $status = '', string $category = '', int $post_id = 0 ): array {
		global $wpdb;

		self::sync_block_notes();

		$t_tasks = self::table_tasks();
		$t_users = $wpdb->users;
		$t_posts = $wpdb->posts;

		$where  = array( '1=1' );
		$params = array();

		if ( '' !== $status && in_array( $status, array( 'open', 'in_progress', 'closed' ), true ) ) {
			$where[]  = 't.status = %s';
			$params[] = $status;
		}

		if ( '' !== $category && in_array( $category, array( 'development', 'admin', 'editing' ), true ) ) {
			$where[]  = 't.category = %s';
			$params[] = $category;
		}

		if ( $post_id > 0 ) {
			$where[]  = 't.post_id = %d';
			$params[] = $post_id;
		}

		$where_sql = implode( ' AND ', $where );
		$query     = "SELECT t.*, u.display_name AS author_name, p.post_title
			 FROM {$t_tasks} t
			 LEFT JOIN {$t_users} u ON u.ID = t.created_by
			 LEFT JOIN {$t_posts} p ON p.ID = t.post_id
			 WHERE {$where_sql}
			 ORDER BY FIELD(t.status, 'in_progress', 'open', 'closed'), t.id DESC";

		if ( ! empty( $params ) ) {
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			$query = $wpdb->prepare( $query, $params );
		}

		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		$rows = $wpdb->get_results( $query, ARRAY_A );
		if ( ! is_array( $rows ) ) {
			return array();
		}

		foreach ( $rows as &$row ) {
			$row = self::hydrate_task( $row );
		}

		return $rows;
	}

	/**
	 * Fetches a single task by ID.
	 *
	 * @return array<string, mixed>|null
	 */
	public static function get_task( int $id ): ?array {
		global $wpdb;

		$t_tasks = self::table_tasks();
		$t_users = $wpdb->users;
		$t_posts = $wpdb->posts;

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$row = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT t.*, u.display_name AS author_name, p.post_title
				 FROM {$t_tasks} t
				 LEFT JOIN {$t_users} u ON u.ID = t.created_by
				 LEFT JOIN {$t_posts} p ON p.ID = t.post_id
				 WHERE t.id = %d",
				$id
			),
			ARRAY_A
		);

		return is_array( $row ) ? self::hydrate_task( $row ) : null;
	}

	private static function hydrate_task( array $row ): array {
		$pid = ! empty( $row['post_id'] ) ? (int) $row['post_id'] : null;

		return array(
			'id'          => (int) $row['id'],
			'title'       => (string) $row['title'],
			'description' => (string) ( $row['description'] ?? '' ),
			'status'      => (string) $row['status'],
			'category'    => (string) $row['category'],
			'post_id'     => $pid,
			'comment_id'  => ! empty( $row['comment_id'] ) ? (int) $row['comment_id'] : null,
			'post_title'  => $pid ? (string) ( $row['post_title'] ?: sprintf( '#%d', $pid ) ) : null,
			'edit_url'    => $pid ? get_edit_post_link( $pid, 'raw' ) : null,
			'created_by'  => (int) $row['created_by'],
			'author_name' => (string) ( $row['author_name'] ?: __( 'User', 'tech5-team-hub' ) ),
			'created_at'  => (string) $row['created_at'],
			'updated_at'  => (string) $row['updated_at'],
		);
	}

	/**
	 * Fetches all Tablón items (pinned first).
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function get_board_items(): array {
		global $wpdb;

		$t_board = self::table_board();
		$t_users = $wpdb->users;

		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$rows = $wpdb->get_results(
			"SELECT b.*, u.display_name AS updated_by_name
			 FROM {$t_board} b
			 LEFT JOIN {$t_users} u ON u.ID = b.updated_by
			 ORDER BY b.is_pinned DESC, b.id DESC",
			ARRAY_A
		);

		if ( ! is_array( $rows ) ) {
			return array();
		}

		foreach ( $rows as &$row ) {
			$row['id']              = (int) $row['id'];
			$row['is_pinned']       = (bool) $row['is_pinned'];
			$row['updated_by']      = (int) $row['updated_by'];
			$row['updated_by_name'] = (string) ( $row['updated_by_name'] ?: __( 'User', 'tech5-team-hub' ) );
		}

		return $rows;
	}
}
