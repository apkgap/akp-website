import { createElement, createRoot, render, useState } from '@wordpress/element';
import { Button, Notice, SelectControl, TextControl, ToggleControl } from '@wordpress/components';
import apiFetch from '@wordpress/api-fetch';

function App() {
	const boot = window.cpsSettingsBoot || {};
	const [settings, setSettings] = useState(boot);
	const [message, setMessage] = useState('');

	const update = (key, value) => {
		setSettings(Object.assign({}, settings, { [key]: value }));
	};

	const save = () => {
		setMessage('');
		apiFetch({
			path: '/wp/v2/settings',
			method: 'POST',
			data: { cps_settings: settings },
		})
			.then(() => setMessage('saved'))
			.catch(() => setMessage('error'));
	};

	return createElement(
		'div',
		null,
		createElement('h1', null, 'Portfolio Settings'),
		message === 'saved' ? createElement(Notice, { status: 'success', isDismissible: false }, 'Saved.') : null,
		message === 'error' ? createElement(Notice, { status: 'error', isDismissible: false }, 'Could not save settings.') : null,
		createElement(SelectControl, {
			label: 'Default grid columns',
			value: String(settings.columns || 3),
			options: [
				{ label: '2', value: '2' },
				{ label: '3', value: '3' },
				{ label: '4', value: '4' },
			],
			onChange: (value) => update('columns', Number(value)),
		}),
		createElement(TextControl, {
			label: 'Items per page',
			type: 'number',
			value: String(settings.per_page || 9),
			onChange: (value) => update('per_page', Number(value)),
		}),
		createElement(TextControl, {
			label: 'Accent color',
			value: settings.accent || '#111111',
			onChange: (value) => update('accent', value),
		}),
		createElement(ToggleControl, {
			label: 'Show category filter',
			checked: !!settings.show_category,
			onChange: (value) => update('show_category', value),
		}),
		createElement(ToggleControl, {
			label: 'Show type filter',
			checked: !!settings.show_type,
			onChange: (value) => update('show_type', value),
		}),
		createElement(Button, { variant: 'primary', onClick: save }, 'Save')
	);
}

const root = document.getElementById('cps-settings');
if (root && createRoot) {
	createRoot(root).render(createElement(App));
} else if (root && render) {
	render(createElement(App), root);
}
