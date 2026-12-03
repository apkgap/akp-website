(function ($) {
	'use strict';

	$(function () {
		var frame;
		var $list = $('#cps-gallery');

		$('#cps-gallery-add').on('click', function (event) {
			event.preventDefault();
			if (frame) {
				frame.open();
				return;
			}
			frame = wp.media({
				title: 'Gallery',
				button: { text: 'Use images' },
				multiple: true,
				library: { type: 'image' }
			});
			frame.on('select', function () {
				frame.state().get('selection').each(function (attachment) {
					var data = attachment.toJSON();
					var thumb = data.sizes && data.sizes.thumbnail ? data.sizes.thumbnail.url : data.url;
					var item = $('<li>', { class: 'cps-gallery__item' });
					item.append($('<img>', { src: thumb, alt: '' }));
					item.append($('<input>', { type: 'hidden', name: 'cps_gallery[]', value: String(data.id) }));
					item.append($('<button>', { class: 'button-link cps-gallery__remove', type: 'button', text: 'Remove' }));
					$list.append(item);
				});
			});
			frame.open();
		});

		var logoFrame;
		$('#cps-logo-add').on('click', function (event) {
			event.preventDefault();
			if (logoFrame) {
				logoFrame.open();
				return;
			}
			logoFrame = wp.media({
				title: 'Company logo',
				button: { text: 'Use logo' },
				multiple: false,
				library: { type: 'image' }
			});
			logoFrame.on('select', function () {
				var data = logoFrame.state().get('selection').first().toJSON();
				var thumb = data.sizes && data.sizes.thumbnail ? data.sizes.thumbnail.url : data.url;
				$('#cps-logo-id').val(String(data.id));
				$('#cps-logo-preview').html($('<img>', { src: thumb, alt: '' }));
			});
			logoFrame.open();
		});
		$('#cps-logo-remove').on('click', function (event) {
			event.preventDefault();
			$('#cps-logo-id').val('');
			$('#cps-logo-preview').empty();
		});

		$list.on('click', '.cps-gallery__remove', function (event) {
			event.preventDefault();
			$(this).closest('.cps-gallery__item').remove();
		});
	});
})(jQuery);
