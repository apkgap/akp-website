(function (element, components, apiFetch) {
	'use strict';

	var el = element.createElement;
	var useState = element.useState;
	var render = element.render || element.createRoot;
	var Button = components.Button;
	var TextControl = components.TextControl;
	var SelectControl = components.SelectControl;
	var ToggleControl = components.ToggleControl;
	var Notice = components.Notice;

	function App() {
		var boot = window.cpsSettingsBoot || {};
		var state = useState(boot);
		var settings = state[0];
		var setSettings = state[1];
		var status = useState('');
		var message = status[0];
		var setMessage = status[1];

		function update(key, value) {
			var next = Object.assign({}, settings);
			next[key] = value;
			setSettings(next);
		}

		function save() {
			setMessage('');
			apiFetch({
				path: '/wp/v2/settings',
				method: 'POST',
				data: { cps_settings: settings }
			}).then(function () {
				setMessage('saved');
			}).catch(function () {
				setMessage('error');
			});
		}

		return el(
			'div',
			null,
			el('h1', null, 'Portfolio Settings'),
			message === 'saved' ? el(Notice, { status: 'success', isDismissible: false }, 'Saved.') : null,
			message === 'error' ? el(Notice, { status: 'error', isDismissible: false }, 'Could not save settings.') : null,
			el(SelectControl, {
				label: 'Default grid columns',
				value: String(settings.columns || 3),
				options: [
					{ label: '2', value: '2' },
					{ label: '3', value: '3' },
					{ label: '4', value: '4' }
				],
				onChange: function (value) { update('columns', Number(value)); }
			}),
			el(TextControl, {
				label: 'Items per page',
				type: 'number',
				value: String(settings.per_page || 9),
				onChange: function (value) { update('per_page', Number(value)); }
			}),
			el(TextControl, {
				label: 'Accent color',
				value: settings.accent || '#111111',
				onChange: function (value) { update('accent', value); }
			}),
			el(ToggleControl, {
				label: 'Show category filter',
				checked: !!settings.show_category,
				onChange: function (value) { update('show_category', value); }
			}),
			el(ToggleControl, {
				label: 'Show type filter',
				checked: !!settings.show_type,
				onChange: function (value) { update('show_type', value); }
			}),
			el(Button, { variant: 'primary', onClick: save }, 'Save')
		);
	}

	var root = document.getElementById('cps-settings');
	if (root && element.createRoot) {
		element.createRoot(root).render(el(App));
	} else if (root && element.render) {
		element.render(el(App), root);
	}
})(window.wp.element, window.wp.components, window.wp.apiFetch);
