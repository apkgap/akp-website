(function ($) {
	'use strict';

	$(function () {
		// 1. Select2 initialization with thumbnail icon rendering on Portfolio Edit Screen
		var $select = $('#cps-portfolio-tech-stacks-select');
		if ($select.length && $.fn.select2) {
			function formatStackOption(state) {
				if (!state.id) {
					return state.text;
				}
				var $el = $(state.element);
				var iconUrl = $el.attr('data-icon-url') || '';
				var iconClass = $el.attr('data-icon-class') || '';
				var $wrap = $('<span>', {
					style: 'display:inline-flex;align-items:center;gap:8px;'
				});

				if (iconUrl) {
					$wrap.append($('<img>', {
						src: iconUrl,
						alt: '',
						style: 'width:18px;height:18px;object-fit:contain;border-radius:4px;background:#f8fafc;padding:2px;flex-shrink:0;'
					}));
				} else if (iconClass) {
					$wrap.append($('<i>', {
						class: iconClass,
						style: 'font-size:16px;line-height:1;flex-shrink:0;'
					}));
				} else {
					var abbr = String(state.text || 'DEV').replace(/[^a-zA-Z0-9]/g, '').substring(0, 2).toUpperCase() || 'TS';
					$wrap.append($('<span>', {
						text: abbr,
						style: 'display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;border-radius:4px;background:#e2e8f0;color:#334155;font-size:9px;font-weight:700;flex-shrink:0;'
					}));
				}

				$wrap.append($('<span>', { text: state.text }));
				return $wrap;
			}

			$select.select2({
				width: '100%',
				placeholder: $select.attr('data-placeholder') || 'ค้นหาและเลือก Tech Stack...',
				allowClear: true,
				tags: true,
				templateResult: formatStackOption,
				templateSelection: formatStackOption
			});
		}

		// 2. WP Media Uploader & Live Preview on tech_stack Taxonomy Add/Edit Screens
		var mediaFrame;
		var $iconInput = $('#cps-stack-icon');
		var $iconIdInput = $('#cps-stack-icon-id');
		var $preview = $('#cps-stack-icon-preview');
		var $removeBtn = $('#cps-stack-icon-remove');

		function renderPreview(val) {
			if (!$preview.length) {
				return;
			}
			$preview.empty();
			var trimmed = $.trim(val || '');
			if (!trimmed) {
				$removeBtn.hide();
				return;
			}
			$removeBtn.show();

			if (/^(https?:\/\/|\/|data:image\/)/i.test(trimmed)) {
				$preview.append($('<img>', {
					src: trimmed,
					alt: '',
					style: 'width:36px;height:36px;object-fit:contain;border:1px solid #ddd;border-radius:6px;padding:4px;background:#fff;'
				}));
			} else {
				$preview.append($('<i>', {
					class: trimmed,
					style: 'font-size:24px;'
				}));
			}
		}

		$('#cps-stack-icon-upload').on('click', function (event) {
			event.preventDefault();
			if (typeof wp === 'undefined' || !wp.media) {
				return;
			}
			if (mediaFrame) {
				mediaFrame.open();
				return;
			}
			mediaFrame = wp.media({
				title: 'เลือกไอคอน Tech Stack',
				button: { text: 'ใช้ไอคอนนี้' },
				multiple: false,
				library: { type: 'image' }
			});
			mediaFrame.on('select', function () {
				var attachment = mediaFrame.state().get('selection').first().toJSON();
				var url = (attachment.sizes && attachment.sizes.thumbnail) ? attachment.sizes.thumbnail.url : attachment.url;
				$iconIdInput.val(String(attachment.id || 0));
				$iconInput.val(url);
				renderPreview(url);
			});
			mediaFrame.open();
		});

		$removeBtn.on('click', function (event) {
			event.preventDefault();
			$iconIdInput.val('0');
			$iconInput.val('');
			renderPreview('');
		});

		$iconInput.on('input change', function () {
			$iconIdInput.val('0');
			renderPreview($(this).val());
		});

		// Reset preview after AJAX add-tag submission on edit-tags.php
		$(document).ajaxComplete(function (event, xhr, settings) {
			if (settings && typeof settings.data === 'string' && settings.data.indexOf('action=add-tag') !== -1) {
				$iconIdInput.val('0');
				$iconInput.val('');
				renderPreview('');
			}
		});
	});
})(jQuery);
