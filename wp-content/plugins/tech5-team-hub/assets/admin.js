(function () {
	'use strict';

	const cfg = window.tech5HubConfig || {};
	const state = {
		currentUserId: Number(cfg.currentUserId || 0),
		users: [],
		messages: [],
		tasks: [],
		board: [],
		pages: [],
		search: '',
		filterStatus: '',
		filterCategory: '',
		filterOrigin: '',
		acMode: null, // 'task' | 'user' | null
		acQuery: '',
		acStart: -1,
		acIndex: 0,
		lastMessageId: 0,
	};

	const CATEGORY_LABELS = {
		development: { label: 'Development', cls: 't5h-badge-dev' },
		admin: { label: 'Admin', cls: 't5h-badge-admin' },
		editing: { label: 'Editing', cls: 't5h-badge-edit' },
	};

	const GROUP_LABELS = {
		repo: 'Repository',
		environments: 'Environments',
		resources: 'Resources',
		general: 'General',
	};

	const el = {
		pinnedBoard: document.getElementById('t5h-pinned-board'),
		usersBar: document.getElementById('t5h-users-bar'),
		messages: document.getElementById('t5h-messages'),
		chatForm: document.getElementById('t5h-chat-form'),
		chatInput: document.getElementById('t5h-chat-input'),
		sendBtn: document.querySelector('.t5h-send-btn'),
		chatSearch: document.getElementById('t5h-chat-search'),
		slashPopover: document.getElementById('t5h-slash-popover'),
		tasksCount: document.getElementById('t5h-tasks-count'),
		boardCount: document.getElementById('t5h-board-count'),
		tasksList: document.getElementById('t5h-tasks-list'),
		boardList: document.getElementById('t5h-board-list'),
		filterStatus: document.getElementById('t5h-filter-status'),
		filterCategory: document.getElementById('t5h-filter-category'),
		filterOrigin: document.getElementById('t5h-filter-origin'),
		toggleNewTask: document.getElementById('t5h-toggle-new-task'),
		cancelNewTask: document.getElementById('t5h-cancel-new-task'),
		newTaskForm: document.getElementById('t5h-new-task-form'),
		taskTitle: document.getElementById('t5h-task-title'),
		taskCategory: document.getElementById('t5h-task-category'),
		taskPage: document.getElementById('t5h-task-page'),
		taskDesc: document.getElementById('t5h-task-desc'),
		toggleNewBoard: document.getElementById('t5h-toggle-new-board'),
		cancelNewBoard: document.getElementById('t5h-cancel-new-board'),
		newBoardForm: document.getElementById('t5h-new-board-form'),
		boardTitle: document.getElementById('t5h-board-title'),
		boardUrl: document.getElementById('t5h-board-url'),
		boardGroup: document.getElementById('t5h-board-group'),
		boardPinned: document.getElementById('t5h-board-pinned'),
		boardNotes: document.getElementById('t5h-board-notes'),
	};

	function esc(str) {
		const div = document.createElement('div');
		div.textContent = str == null ? '' : String(str);
		return div.innerHTML;
	}

	async function api(path, options = {}) {
		const res = await fetch(`${cfg.restUrl}${path}`, {
			method: options.method || 'GET',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': cfg.nonce,
			},
			body: options.body ? JSON.stringify(options.body) : undefined,
		});
		if (!res.ok) {
			throw new Error(`HTTP ${res.status}`);
		}
		return res.json();
	}

	function renderUsers() {
		el.usersBar.innerHTML = state.users
			.map((u) => {
				const statusTitle = u.online ? 'Online' : 'Offline';
				return `
					<span class="t5h-user-pill" title="${esc(u.display_name)} (${statusTitle})">
						<img src="${esc(u.avatar_url)}" alt="" />
						<span class="t5h-dot ${u.online ? 'is-online' : ''}"></span>
						<span>${esc(u.display_name)}</span>
					</span>
				`;
			})
			.join('');
	}

	function renderPinnedBoard() {
		const pinned = state.board.filter((b) => b.is_pinned && b.url);
		el.pinnedBoard.innerHTML = pinned
			.map(
				(b) => `
				<a class="t5h-pin-chip" href="${esc(b.url)}" target="_blank" rel="noopener noreferrer" title="${esc(b.notes || b.title)}">
					<span>📌</span>
					<span>${esc(b.title)}</span>
				</a>
			`
			)
			.join('');
	}

	function formatMessageBody(text) {
		const safe = esc(text);
		return safe
			.replace(/\[#T-(\d+)\]/g, (_, id) => {
				const task = state.tasks.find((t) => Number(t.id) === Number(id));
				const titleAttr = task ? ` title="${esc(task.title)}"` : '';
				return `<button type="button" class="t5h-task-ref" data-task-id="${id}"${titleAttr}>#T-${id}</button>`;
			})
			.replace(/(^|\s)@([a-zA-Z0-9._-]+)/g, (_, prefix, login) => {
				const user = state.users.find(
					(u) => u.user_login && u.user_login.toLowerCase() === login.toLowerCase()
				);
				const label = user ? user.display_name : login;
				return `${prefix}<span class="t5h-user-mention" title="@${esc(login)}">@${esc(label)}</span>`;
			});
	}

	function renderMessages(forceScroll = false) {
		const wasNearBottom =
			el.messages.scrollHeight - el.messages.scrollTop - el.messages.clientHeight < 60;

		if (!state.messages.length) {
			el.messages.innerHTML = `<div class="t5h-empty">${
				state.search ? 'No messages match your search.' : 'No messages yet. Start the conversation!'
			}</div>`;
			return;
		}

		el.messages.innerHTML = state.messages
			.map((m) => {
				const mine = Number(m.user_id) === state.currentUserId;
				const time = m._sending ? 'Sending...' : (m.created_at ? m.created_at.slice(11, 16) : '');
				return `
					<div class="t5h-msg ${mine ? 'is-mine' : ''} ${m._sending ? 'is-sending' : ''}">
						<img class="t5h-msg-avatar" src="${esc(m.avatar_url)}" alt="" />
						<div class="t5h-msg-bubble">
							<div class="t5h-msg-meta">
								<strong>${esc(m.display_name)}</strong>
								<span>${esc(time)}</span>
							</div>
							<div class="t5h-msg-text">${formatMessageBody(m.message)}</div>
						</div>
					</div>
				`;
			})
			.join('');

		if (forceScroll || wasNearBottom) {
			el.messages.scrollTop = el.messages.scrollHeight;
		}
	}

	function renderOriginFilter() {
		const pagesMap = new Map();
		state.tasks.forEach((t) => {
			if (t.post_id && !pagesMap.has(String(t.post_id))) {
				pagesMap.set(String(t.post_id), t.post_title || `#${t.post_id}`);
			}
		});
		const sorted = Array.from(pagesMap.entries()).sort((a, b) => a[1].localeCompare(b[1]));
		el.filterOrigin.innerHTML =
			'<option value="">All sources</option>' +
			'<option value="general">General (No page)</option>' +
			sorted.map(([id, title]) => `<option value="${esc(id)}">${esc(title)}</option>`).join('');
		el.filterOrigin.value = state.filterOrigin;
	}

	function renderTasks() {
		const openCount = state.tasks.filter((t) => t.status !== 'closed').length;
		el.tasksCount.textContent = String(openCount);

		const filtered = state.tasks.filter((t) => {
			if (state.filterStatus && t.status !== state.filterStatus) return false;
			if (state.filterCategory && t.category !== state.filterCategory) return false;
			if (state.filterOrigin === 'general' && t.post_id) return false;
			if (state.filterOrigin && state.filterOrigin !== 'general' && String(t.post_id || '') !== state.filterOrigin) return false;
			return true;
		});

		if (!filtered.length) {
			el.tasksList.innerHTML = '<div class="t5h-empty">No tasks match these filters.</div>';
			return;
		}

		el.tasksList.innerHTML = filtered
			.map((t) => {
				const noteBadge = t.comment_id ? '<span class="t5h-badge" title="Captured from block note">💬 Note</span>' : '';
				const pageBadge = t.post_id
					? `<a class="t5h-badge t5h-badge-page" href="${esc(t.edit_url || '#')}" target="_blank" rel="noopener noreferrer" title="Open page editor">📄 ${esc(t.post_title)}</a>`
					: '<span class="t5h-badge">General</span>';
				const mainText = t.comment_id ? (t.description || t.title) : t.title;
				const showSubDesc = !t.comment_id && t.description;

				return `
					<article class="t5h-card is-status-${esc(t.status)}" data-task-card="${t.id}">
						<div class="t5h-card-top">
							<h3 class="t5h-card-title">
								<button type="button" class="t5h-task-ref" data-insert-task="${t.id}" title="Mention in chat">#T-${t.id}</button>
								${esc(mainText)}
							</h3>
							<button type="button" class="t5h-icon-btn" data-delete-task="${t.id}" title="Delete task">✕</button>
						</div>
						${showSubDesc ? `<p class="t5h-card-desc">${esc(t.description)}</p>` : ''}
						<div class="t5h-card-meta">
							<div class="t5h-badges">
								<select class="t5h-category-select is-${esc(t.category)}" data-task-category="${t.id}" aria-label="Category">
									<option value="editing" ${t.category === 'editing' ? 'selected' : ''}>Editing</option>
									<option value="development" ${t.category === 'development' ? 'selected' : ''}>Development</option>
									<option value="admin" ${t.category === 'admin' ? 'selected' : ''}>Admin</option>
								</select>
								${noteBadge}
								${pageBadge}
							</div>
							<div class="t5h-card-actions">
								<select class="t5h-status-select is-${esc(t.status)}" data-task-status="${t.id}" aria-label="Status">
									<option value="open" ${t.status === 'open' ? 'selected' : ''}>🔴 Open</option>
									<option value="in_progress" ${t.status === 'in_progress' ? 'selected' : ''}>🟡 In progress</option>
									<option value="closed" ${t.status === 'closed' ? 'selected' : ''}>🟢 Closed</option>
								</select>
							</div>
						</div>
					</article>
				`;
			})
			.join('');
	}

	function renderBoard() {
		el.boardCount.textContent = String(state.board.length);

		if (!state.board.length) {
			el.boardList.innerHTML =
				'<div class="t5h-empty">The board is empty. Add your Git repo, Figma, staging URL, or useful notes.</div>';
			return;
		}

		el.boardList.innerHTML = state.board
			.map((b) => {
				const grp = GROUP_LABELS[b.group_label] || b.group_label;
				return `
					<article class="t5h-card">
						<div class="t5h-card-top">
							<h3 class="t5h-card-title">
								${b.is_pinned ? '📌 ' : ''}${esc(b.title)}
							</h3>
							<div class="t5h-card-actions">
								<button type="button" class="t5h-icon-btn" data-toggle-pin="${b.id}" data-pinned="${b.is_pinned ? '1' : '0'}" title="${b.is_pinned ? 'Unpin' : 'Pin to top'}">📌</button>
								<button type="button" class="t5h-icon-btn" data-delete-board="${b.id}" title="Delete">✕</button>
							</div>
						</div>
						${b.notes ? `<p class="t5h-card-desc">${esc(b.notes)}</p>` : ''}
						<div class="t5h-card-meta">
							<div class="t5h-badges">
								<span class="t5h-badge">${esc(grp)}</span>
								${
									b.url
										? `<a class="t5h-badge t5h-badge-page" href="${esc(b.url)}" target="_blank" rel="noopener noreferrer">↗ Open link</a>`
										: ''
								}
							</div>
							<span class="t5h-board-hint">${esc(b.updated_by_name)}</span>
						</div>
					</article>
				`;
			})
			.join('');
	}

	function switchTab(tabName) {
		document.querySelectorAll('.t5h-tab').forEach((btn) => {
			const active = btn.dataset.tab === tabName;
			btn.classList.toggle('is-active', active);
			btn.setAttribute('aria-selected', active ? 'true' : 'false');
		});
		document.getElementById('t5h-tab-tasks').hidden = tabName !== 'tasks';
		document.getElementById('t5h-tab-board').hidden = tabName !== 'board';
	}

	function highlightTask(taskId) {
		switchTab('tasks');
		const card = document.querySelector(`[data-task-card="${taskId}"]`);
		if (!card) return;
		card.scrollIntoView({ behavior: 'smooth', block: 'center' });
		card.classList.add('is-highlighted');
		setTimeout(() => card.classList.remove('is-highlighted'), 1800);
	}

	// Unified autocomplete for referencing tasks (/) and mentioning users (@).
	function getAutocompleteItems() {
		const q = state.acQuery.toLowerCase();
		if (state.acMode === 'task') {
			return state.tasks
				.filter((t) => {
					if (!q) return true;
					return (
						t.title.toLowerCase().includes(q) ||
						String(t.id).includes(q) ||
						(t.post_title && t.post_title.toLowerCase().includes(q))
					);
				})
				.slice(0, 8);
		}
		if (state.acMode === 'user') {
			return state.users
				.filter((u) => {
					if (!q) return true;
					return (
						u.display_name.toLowerCase().includes(q) ||
						(u.user_login && u.user_login.toLowerCase().includes(q))
					);
				})
				.slice(0, 8);
		}
		return [];
	}

	function renderAutocompletePopover() {
		if (!state.acMode) {
			el.slashPopover.hidden = true;
			return;
		}
		const items = getAutocompleteItems();
		if (!items.length) {
			const emptyMsg = state.acMode === 'user' ? 'No matching users' : 'No matching tasks';
			el.slashPopover.innerHTML = `<div class="t5h-slash-item">${emptyMsg}</div>`;
			el.slashPopover.hidden = false;
			return;
		}
		if (state.acIndex >= items.length) state.acIndex = 0;

		if (state.acMode === 'user') {
			el.slashPopover.innerHTML = items
				.map(
					(u, idx) => `
					<div class="t5h-slash-item ${idx === state.acIndex ? 'is-selected' : ''}" data-ac-pick="${esc(u.user_login)}">
						<span class="t5h-slash-user">
							<img src="${esc(u.avatar_url)}" alt="" />
							<span class="t5h-dot ${u.online ? 'is-online' : ''}"></span>
							<strong>${esc(u.display_name)}</strong>
						</span>
						<span class="t5h-badge">@${esc(u.user_login)}</span>
					</div>
				`
				)
				.join('');
		} else {
			el.slashPopover.innerHTML = items
				.map(
					(t, idx) => `
					<div class="t5h-slash-item ${idx === state.acIndex ? 'is-selected' : ''}" data-ac-pick="${t.id}">
						<span><strong>#T-${t.id}</strong> ${esc(t.title)}</span>
						<span class="t5h-badge">${esc(t.post_title || 'General')}</span>
					</div>
				`
				)
				.join('');
		}
		el.slashPopover.hidden = false;
	}

	function insertAutocompleteItem(value) {
		const val = el.chatInput.value;
		const before = val.slice(0, state.acStart);
		const after = val.slice(el.chatInput.selectionStart);
		const token = state.acMode === 'user' ? `@${value} ` : `[#T-${value}] `;
		el.chatInput.value = `${before}${token}${after}`;
		const cursor = before.length + token.length;
		el.chatInput.setSelectionRange(cursor, cursor);
		el.chatInput.focus();
		state.acMode = null;
		renderAutocompletePopover();
	}

	async function loadState(forceScroll = false) {
		const qs = state.search ? `?search=${encodeURIComponent(state.search)}` : '';
		const data = await api(`/state${qs}`);
		state.currentUserId = Number(data.current_user_id || state.currentUserId);
		state.users = data.users || [];
		state.messages = data.messages || [];
		state.tasks = data.tasks || [];
		state.board = data.board || [];
		renderUsers();
		renderPinnedBoard();
		renderMessages(forceScroll);
		renderOriginFilter();
		renderTasks();
		renderBoard();
	}

	async function loadPages() {
		try {
			const pages = await api('/pages');
			state.pages = pages || [];
			el.taskPage.innerHTML =
				'<option value="">No page (General)</option>' +
				state.pages.map((p) => `<option value="${p.id}">${esc(p.title)}</option>`).join('');
		} catch (e) {
			// Non-blocking
		}
	}

	// Event bindings
	document.querySelectorAll('.t5h-tab').forEach((btn) => {
		btn.addEventListener('click', () => switchTab(btn.dataset.tab));
	});

	el.chatInput.addEventListener('input', () => {
		const pos = el.chatInput.selectionStart;
		const textUpToCursor = el.chatInput.value.slice(0, pos);
		const match = textUpToCursor.match(/(?:^|\s)([\/@])([^\s]*)$/);
		if (match) {
			state.acMode = match[1] === '@' ? 'user' : 'task';
			state.acQuery = match[2];
			state.acStart = pos - match[2].length - 1;
			state.acIndex = 0;
			renderAutocompletePopover();
		} else if (state.acMode) {
			state.acMode = null;
			renderAutocompletePopover();
		}
	});

	el.chatInput.addEventListener('keydown', (e) => {
		if (state.acMode) {
			const items = getAutocompleteItems();
			if (e.key === 'ArrowDown' && items.length) {
				e.preventDefault();
				state.acIndex = (state.acIndex + 1) % items.length;
				renderAutocompletePopover();
				return;
			}
			if (e.key === 'ArrowUp' && items.length) {
				e.preventDefault();
				state.acIndex = (state.acIndex - 1 + items.length) % items.length;
				renderAutocompletePopover();
				return;
			}
			if (e.key === 'Enter' && items.length) {
				e.preventDefault();
				const picked = items[state.acIndex];
				insertAutocompleteItem(state.acMode === 'user' ? picked.user_login : picked.id);
				return;
			}
			if (e.key === 'Escape') {
				state.acMode = null;
				renderAutocompletePopover();
				return;
			}
		}

		if (e.key === 'Enter' && !e.shiftKey) {
			e.preventDefault();
			el.chatForm.requestSubmit();
		}
	});

	el.slashPopover.addEventListener('click', (e) => {
		const item = e.target.closest('[data-ac-pick]');
		if (item) {
			insertAutocompleteItem(item.dataset.acPick);
		}
	});

	el.chatForm.addEventListener('submit', async (e) => {
		e.preventDefault();
		const message = el.chatInput.value.trim();
		if (!message) return;

		const me = state.users.find((u) => Number(u.id) === state.currentUserId);
		const tempId = `temp-${Date.now()}`;
		const tempMsg = {
			id: tempId,
			user_id: state.currentUserId,
			display_name: me ? me.display_name : 'You',
			avatar_url: me ? me.avatar_url : '',
			message,
			_sending: true,
		};

		el.chatInput.value = '';
		if (el.sendBtn) {
			el.sendBtn.disabled = true;
			el.sendBtn.textContent = 'Sending...';
		}

		state.messages.push(tempMsg);
		renderMessages(true);

		try {
			const created = await api('/messages', { method: 'POST', body: { message } });
			state.messages = state.messages.map((m) => (m.id === tempId ? created : m));
			renderMessages(true);
		} catch (err) {
			state.messages = state.messages.filter((m) => m.id !== tempId);
			renderMessages(false);
			el.chatInput.value = message;
		} finally {
			if (el.sendBtn) {
				el.sendBtn.disabled = false;
				el.sendBtn.textContent = 'Send';
			}
		}
	});

	let searchTimer = null;
	el.chatSearch.addEventListener('input', () => {
		clearTimeout(searchTimer);
		searchTimer = setTimeout(() => {
			state.search = el.chatSearch.value.trim();
			loadState(true);
		}, 250);
	});

	el.messages.addEventListener('click', (e) => {
		const ref = e.target.closest('[data-task-id]');
		if (ref) {
			highlightTask(ref.dataset.taskId);
		}
	});

	el.filterStatus.addEventListener('change', () => {
		state.filterStatus = el.filterStatus.value;
		renderTasks();
	});

	el.filterCategory.addEventListener('change', () => {
		state.filterCategory = el.filterCategory.value;
		renderTasks();
	});

	el.filterOrigin.addEventListener('change', () => {
		state.filterOrigin = el.filterOrigin.value;
		renderTasks();
	});

	el.toggleNewTask.addEventListener('click', () => {
		el.newTaskForm.hidden = !el.newTaskForm.hidden;
		if (!el.newTaskForm.hidden) el.taskTitle.focus();
	});

	el.cancelNewTask.addEventListener('click', () => {
		el.newTaskForm.hidden = true;
	});

	el.newTaskForm.addEventListener('submit', async (e) => {
		e.preventDefault();
		const title = el.taskTitle.value.trim();
		if (!title) return;
		const created = await api('/tasks', {
			method: 'POST',
			body: {
				title,
				category: el.taskCategory.value,
				post_id: el.taskPage.value ? Number(el.taskPage.value) : 0,
				description: el.taskDesc.value.trim(),
			},
		});
		state.tasks.unshift(created);
		el.newTaskForm.reset();
		el.newTaskForm.hidden = true;
		renderOriginFilter();
		renderTasks();
	});

	el.tasksList.addEventListener('change', async (e) => {
		const statusSelect = e.target.closest('[data-task-status]');
		if (statusSelect) {
			const id = Number(statusSelect.dataset.taskStatus);
			const updated = await api(`/tasks/${id}`, {
				method: 'PATCH',
				body: { status: statusSelect.value },
			});
			state.tasks = state.tasks.map((t) => (Number(t.id) === id ? updated : t));
			renderTasks();
			return;
		}
		const catSelect = e.target.closest('[data-task-category]');
		if (catSelect) {
			const id = Number(catSelect.dataset.taskCategory);
			const updated = await api(`/tasks/${id}`, {
				method: 'PATCH',
				body: { category: catSelect.value },
			});
			state.tasks = state.tasks.map((t) => (Number(t.id) === id ? updated : t));
			renderTasks();
		}
	});

	el.tasksList.addEventListener('click', async (e) => {
		const insertBtn = e.target.closest('[data-insert-task]');
		if (insertBtn) {
			el.chatInput.value += `${el.chatInput.value ? ' ' : ''}[#T-${insertBtn.dataset.insertTask}] `;
			el.chatInput.focus();
			return;
		}
		const delBtn = e.target.closest('[data-delete-task]');
		if (delBtn) {
			const id = Number(delBtn.dataset.deleteTask);
			await api(`/tasks/${id}`, { method: 'DELETE' });
			state.tasks = state.tasks.filter((t) => Number(t.id) !== id);
			renderTasks();
		}
	});

	el.toggleNewBoard.addEventListener('click', () => {
		el.newBoardForm.hidden = !el.newBoardForm.hidden;
		if (!el.newBoardForm.hidden) el.boardTitle.focus();
	});

	el.cancelNewBoard.addEventListener('click', () => {
		el.newBoardForm.hidden = true;
	});

	el.newBoardForm.addEventListener('submit', async (e) => {
		e.preventDefault();
		const title = el.boardTitle.value.trim();
		if (!title) return;
		state.board = await api('/board', {
			method: 'POST',
			body: {
				title,
				url: el.boardUrl.value.trim(),
				group_label: el.boardGroup.value,
				is_pinned: el.boardPinned.checked,
				notes: el.boardNotes.value.trim(),
			},
		});
		el.newBoardForm.reset();
		el.newBoardForm.hidden = true;
		renderPinnedBoard();
		renderBoard();
	});

	el.boardList.addEventListener('click', async (e) => {
		const pinBtn = e.target.closest('[data-toggle-pin]');
		if (pinBtn) {
			const id = Number(pinBtn.dataset.togglePin);
			const nextPinned = pinBtn.dataset.pinned !== '1';
			state.board = await api(`/board/${id}`, {
				method: 'PATCH',
				body: { is_pinned: nextPinned },
			});
			renderPinnedBoard();
			renderBoard();
			return;
		}
		const delBtn = e.target.closest('[data-delete-board]');
		if (delBtn) {
			const id = Number(delBtn.dataset.deleteBoard);
			state.board = await api(`/board/${id}`, { method: 'DELETE' });
			renderPinnedBoard();
			renderBoard();
		}
	});

	let isPolling = false;
	let pollTick = 0;

	async function pollUpdates() {
		if (isPolling || document.visibilityState !== 'visible' || !document.hasFocus()) return;
		isPolling = true;
		pollTick += 1;
		try {
			// Full state refresh every 4th tick (~60s), otherwise lightweight incremental messages.
			if (pollTick % 4 === 0 || state.search) {
				await loadState(false);
			} else {
				const lastId = state.messages.length ? state.messages[state.messages.length - 1].id : 0;
				const newer = await api(`/messages?after_id=${lastId}`);
				if (Array.isArray(newer) && newer.length) {
					state.messages = state.messages.concat(newer);
					renderMessages(false);
				}
			}
		} catch (e) {
			// Ignore transient network errors during background poll.
		} finally {
			isPolling = false;
		}
	}

	window.addEventListener('focus', () => {
		if (!isPolling) {
			loadState(false).catch(() => {});
		}
	});

	// Initial load + lightweight polling every 15s only while window is focused
	loadState(true);
	loadPages();
	setInterval(pollUpdates, 15000);
})();
