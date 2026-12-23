<?php
/**
 * Admin page and asset registration for Tech5 Team Hub.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Tech5_Hub_Admin {

	const MENU_SLUG = 'tech5-team-hub';

	public static function init(): void {
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
	}

	public static function register_menu(): void {
		$cap = apply_filters( 'tech5_hub_capability', 'edit_posts' );
		add_menu_page(
			__( 'Team Hub', 'tech5-team-hub' ),
			__( 'Team Hub', 'tech5-team-hub' ),
			$cap,
			self::MENU_SLUG,
			array( __CLASS__, 'render_page' ),
			'dashicons-format-chat',
			3
		);
	}

	public static function enqueue_assets( string $hook_suffix ): void {
		if ( 'toplevel_page_' . self::MENU_SLUG !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			'tech5-hub-admin',
			TECH5_HUB_URL . 'assets/admin.css',
			array(),
			TECH5_HUB_VERSION
		);

		wp_enqueue_script(
			'tech5-hub-admin',
			TECH5_HUB_URL . 'assets/admin.js',
			array(),
			TECH5_HUB_VERSION,
			true
		);

		wp_localize_script(
			'tech5-hub-admin',
			'tech5HubConfig',
			array(
				'restUrl'       => esc_url_raw( rest_url( Tech5_Hub_REST::NAMESPACE ) ),
				'nonce'         => wp_create_nonce( 'wp_rest' ),
				'currentUserId' => get_current_user_id(),
			)
		);
	}

	public static function render_page(): void {
		?>
		<div class="wrap t5h-wrap">
			<div id="tech5-hub-app" class="t5h-shell">
				<header class="t5h-header">
					<div class="t5h-header-left">
						<h1 class="t5h-title">Team Hub</h1>
						<div id="t5h-pinned-board" class="t5h-pinned-chips" aria-label="<?php esc_attr_e( 'Pinned board links', 'tech5-team-hub' ); ?>"></div>
					</div>
					<div id="t5h-users-bar" class="t5h-users-bar"></div>
				</header>

				<div class="t5h-grid">
					<!-- Left column: Chat -->
					<section class="t5h-panel t5h-chat-panel">
						<div class="t5h-panel-head">
							<span class="t5h-panel-title"><?php esc_html_e( 'Team Chat', 'tech5-team-hub' ); ?></span>
							<div class="t5h-search-box">
								<input type="search" id="t5h-chat-search" placeholder="<?php esc_attr_e( 'Search keyword...', 'tech5-team-hub' ); ?>" />
							</div>
						</div>

						<div id="t5h-messages" class="t5h-messages">
							<div class="t5h-empty"><?php esc_html_e( 'Loading conversation...', 'tech5-team-hub' ); ?></div>
						</div>

						<form id="t5h-chat-form" class="t5h-composer" autocomplete="off">
							<div id="t5h-slash-popover" class="t5h-slash-popover" hidden></div>
							<textarea
								id="t5h-chat-input"
								rows="2"
								placeholder="<?php esc_attr_e( 'Write a message... Use / for tasks and @ for users (Enter to send)', 'tech5-team-hub' ); ?>"
							></textarea>
							<button type="submit" class="button button-primary t5h-send-btn"><?php esc_html_e( 'Send', 'tech5-team-hub' ); ?></button>
						</form>
					</section>

					<!-- Right column: Tasks / Board -->
					<aside class="t5h-panel t5h-side-panel">
						<div class="t5h-tabs" role="tablist">
							<button type="button" class="t5h-tab is-active" data-tab="tasks" role="tab" aria-selected="true">
								<?php esc_html_e( 'Tasks', 'tech5-team-hub' ); ?>
								<span id="t5h-tasks-count" class="t5h-count-badge">0</span>
							</button>
							<button type="button" class="t5h-tab" data-tab="board" role="tab" aria-selected="false">
								<?php esc_html_e( 'Board', 'tech5-team-hub' ); ?>
								<span id="t5h-board-count" class="t5h-count-badge">0</span>
							</button>
						</div>

						<!-- Tasks Tab -->
						<div id="t5h-tab-tasks" class="t5h-tab-content is-active">
							<div class="t5h-toolbar">
								<select id="t5h-filter-status" aria-label="<?php esc_attr_e( 'Filter by status', 'tech5-team-hub' ); ?>">
									<option value=""><?php esc_html_e( 'All statuses', 'tech5-team-hub' ); ?></option>
									<option value="open"><?php esc_html_e( 'Open', 'tech5-team-hub' ); ?></option>
									<option value="in_progress"><?php esc_html_e( 'In progress', 'tech5-team-hub' ); ?></option>
									<option value="closed"><?php esc_html_e( 'Closed', 'tech5-team-hub' ); ?></option>
								</select>
								<select id="t5h-filter-category" aria-label="<?php esc_attr_e( 'Filter by category', 'tech5-team-hub' ); ?>">
									<option value=""><?php esc_html_e( 'All areas', 'tech5-team-hub' ); ?></option>
									<option value="development"><?php esc_html_e( 'Development', 'tech5-team-hub' ); ?></option>
									<option value="admin"><?php esc_html_e( 'Admin', 'tech5-team-hub' ); ?></option>
									<option value="editing"><?php esc_html_e( 'Editing', 'tech5-team-hub' ); ?></option>
								</select>
								<select id="t5h-filter-origin" aria-label="<?php esc_attr_e( 'Filter by source page', 'tech5-team-hub' ); ?>">
									<option value=""><?php esc_html_e( 'All sources', 'tech5-team-hub' ); ?></option>
								</select>
								<button type="button" id="t5h-toggle-new-task" class="button button-secondary">+ <?php esc_html_e( 'New', 'tech5-team-hub' ); ?></button>
							</div>

							<form id="t5h-new-task-form" class="t5h-inline-form" hidden>
								<input type="text" id="t5h-task-title" placeholder="<?php esc_attr_e( 'Task title...', 'tech5-team-hub' ); ?>" required />
								<div class="t5h-form-row">
									<select id="t5h-task-category">
										<option value="development"><?php esc_html_e( 'Development', 'tech5-team-hub' ); ?></option>
										<option value="admin"><?php esc_html_e( 'Admin', 'tech5-team-hub' ); ?></option>
										<option value="editing" selected><?php esc_html_e( 'Editing', 'tech5-team-hub' ); ?></option>
									</select>
									<select id="t5h-task-page">
										<option value=""><?php esc_html_e( 'No page (General)', 'tech5-team-hub' ); ?></option>
									</select>
								</div>
								<textarea id="t5h-task-desc" rows="2" placeholder="<?php esc_attr_e( 'Optional details...', 'tech5-team-hub' ); ?>"></textarea>
								<div class="t5h-form-actions">
									<button type="button" id="t5h-cancel-new-task" class="button"><?php esc_html_e( 'Cancel', 'tech5-team-hub' ); ?></button>
									<button type="submit" class="button button-primary"><?php esc_html_e( 'Create task', 'tech5-team-hub' ); ?></button>
								</div>
							</form>

							<div id="t5h-tasks-list" class="t5h-cards-list"></div>
						</div>

						<!-- Board Tab -->
						<div id="t5h-tab-board" class="t5h-tab-content" hidden>
							<div class="t5h-toolbar">
								<span class="t5h-board-hint"><?php esc_html_e( 'Key links & project info (no passwords)', 'tech5-team-hub' ); ?></span>
								<button type="button" id="t5h-toggle-new-board" class="button button-secondary">+ <?php esc_html_e( 'Add', 'tech5-team-hub' ); ?></button>
							</div>

							<form id="t5h-new-board-form" class="t5h-inline-form" hidden>
								<input type="text" id="t5h-board-title" placeholder="<?php esc_attr_e( 'e.g. Git repo, Figma, Staging...', 'tech5-team-hub' ); ?>" required />
								<input type="url" id="t5h-board-url" placeholder="https://..." />
								<div class="t5h-form-row">
									<select id="t5h-board-group">
										<option value="repo"><?php esc_html_e( 'Repository', 'tech5-team-hub' ); ?></option>
										<option value="environments"><?php esc_html_e( 'Environments', 'tech5-team-hub' ); ?></option>
										<option value="resources"><?php esc_html_e( 'Resources', 'tech5-team-hub' ); ?></option>
										<option value="general" selected><?php esc_html_e( 'General', 'tech5-team-hub' ); ?></option>
									</select>
									<label class="t5h-checkbox">
										<input type="checkbox" id="t5h-board-pinned" />
										<?php esc_html_e( 'Pin to top', 'tech5-team-hub' ); ?>
									</label>
								</div>
								<textarea id="t5h-board-notes" rows="2" placeholder="<?php esc_attr_e( 'Notes or context...', 'tech5-team-hub' ); ?>"></textarea>
								<div class="t5h-form-actions">
									<button type="button" id="t5h-cancel-new-board" class="button"><?php esc_html_e( 'Cancel', 'tech5-team-hub' ); ?></button>
									<button type="submit" class="button button-primary"><?php esc_html_e( 'Save', 'tech5-team-hub' ); ?></button>
								</div>
							</form>

							<div id="t5h-board-list" class="t5h-cards-list"></div>
						</div>
					</aside>
				</div>
			</div>
		</div>
		<?php
	}
}
