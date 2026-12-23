(function (wp) {
	'use strict';

	if (!wp || !wp.plugins || !wp.editor || !wp.element || !wp.components || !wp.data || !wp.apiFetch) {
		return;
	}

	const { registerPlugin } = wp.plugins;
	const { PluginDocumentSettingPanel } = wp.editor;
	const { createElement: el, useState, useEffect } = wp.element;
	const { TextControl, SelectControl, Button, Spinner } = wp.components;
	const { useSelect } = wp.data;
	const apiFetch = wp.apiFetch;

	const STATUS_LABELS = {
		open: 'Open',
		in_progress: 'In progress',
		closed: 'Closed',
	};

	function PageTasksPanel() {
		const postId = useSelect((select) => select('core/editor').getCurrentPostId(), []);
		const [tasks, setTasks] = useState([]);
		const [loading, setLoading] = useState(true);
		const [title, setTitle] = useState('');
		const [category, setCategory] = useState('editing');
		const [saving, setSaving] = useState(false);

		useEffect(() => {
			if (!postId) return;
			let cancelled = false;
			setLoading(true);
			// Defer slightly so Gutenberg's own initial REST requests complete first.
			const timer = setTimeout(() => {
				apiFetch({ path: `/tech5-hub/v1/tasks?post_id=${postId}` })
					.then((data) => {
						if (!cancelled) setTasks(Array.isArray(data) ? data : []);
					})
					.catch(() => {})
					.finally(() => {
						if (!cancelled) setLoading(false);
					});
			}, 800);
			return () => {
				cancelled = true;
				clearTimeout(timer);
			};
		}, [postId]);

		function handleCreate(e) {
			if (e && e.preventDefault) e.preventDefault();
			const clean = title.trim();
			if (!clean || !postId) return;
			setSaving(true);
			apiFetch({
				path: '/tech5-hub/v1/tasks',
				method: 'POST',
				data: {
					title: clean,
					category,
					post_id: postId,
				},
			})
				.then((created) => {
					setTasks((prev) => [created, ...prev]);
					setTitle('');
				})
				.finally(() => setSaving(false));
		}

		function handleStatusChange(taskId, nextStatus) {
			apiFetch({
				path: `/tech5-hub/v1/tasks/${taskId}`,
				method: 'PATCH',
				data: { status: nextStatus },
			}).then((updated) => {
				setTasks((prev) => prev.map((t) => (t.id === taskId ? updated : t)));
			});
		}

		const hubUrl = (window.tech5HubEditorConfig && window.tech5HubEditorConfig.hubUrl) || '#';

		return el(
			PluginDocumentSettingPanel,
			{
				name: 'tech5-hub-page-tasks',
				title: 'Team Hub: Notes & Tasks',
			},
			el(
				'div',
				{ style: { display: 'flex', flexDirection: 'column', gap: '8px' } },
				el(TextControl, {
					label: 'New note / task',
					value: title,
					onChange: setTitle,
					placeholder: 'e.g. Review hero copy...',
				}),
				el(SelectControl, {
					label: 'Category',
					value: category,
					onChange: setCategory,
					options: [
						{ label: 'Editing', value: 'editing' },
						{ label: 'Development', value: 'development' },
						{ label: 'Admin', value: 'admin' },
					],
				}),
				el(
					Button,
					{
						variant: 'primary',
						isBusy: saving,
						disabled: saving || !title.trim(),
						onClick: handleCreate,
					},
					'Add to Team Hub'
				),
				el('hr', { style: { margin: '6px 0' } }),
				loading
					? el(Spinner)
					: tasks.length === 0
						? el('p', { style: { color: '#757575', fontSize: '12px', margin: 0 } }, 'No tasks on this page yet.')
						: tasks.map((t) =>
								el(
									'div',
									{
										key: t.id,
										style: {
											border: '1px solid #e0e0e0',
											borderRadius: '4px',
											padding: '6px 8px',
											fontSize: '12px',
										},
									},
									el('div', { style: { fontWeight: 600, marginBottom: '4px' } }, `#T-${t.id} ${t.title}`),
									el(SelectControl, {
										value: t.status,
										onChange: (val) => handleStatusChange(t.id, val),
										options: Object.keys(STATUS_LABELS).map((k) => ({
											label: STATUS_LABELS[k],
											value: k,
										})),
									})
								)
						  ),
				el(
					'a',
					{
						href: hubUrl,
						style: { fontSize: '12px', marginTop: '4px', display: 'inline-block' },
					},
					'Open full Team Hub →'
				)
			)
		);
	}

	registerPlugin('tech5-hub-page-tasks', {
		render: PageTasksPanel,
	});
})(window.wp);
