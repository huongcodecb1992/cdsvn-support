/**
 * CDSVN Support - Admin JavaScript
 */
(function ($) {
	'use strict';

	$(document).ready(function () {

		// Initialize color picker
		$('.cdsvn-color-picker').wpColorPicker();

		// Sortable buttons list
		$('#cdsvn-buttons-list').sortable({
			handle: '.cdsvn-button-item__handle',
			placeholder: 'cdsvn-button-item ui-sortable-placeholder',
			forcePlaceholderSize: true,
			tolerance: 'pointer',
			update: function () {
				reindexButtons();
			}
		});

		// Add new button
		$('#cdsvn-add-button').on('click', function () {
			var index = $('#cdsvn-buttons-list .cdsvn-button-item').length;
			var template = wp.template('cdsvn-button-item');
			var html = template({ index: index });
			$('#cdsvn-buttons-list').append(html);
		});

		// Remove button
		$(document).on('click', '.cdsvn-button-remove', function () {
			if (confirm('Bạn có chắc muốn xóa nút này?')) {
				$(this).closest('.cdsvn-button-item').slideUp(200, function () {
					$(this).remove();
					reindexButtons();
				});
			}
		});

		// Media uploader for icon
		$(document).on('click', '.cdsvn-icon-preview', function (e) {
			e.preventDefault();
			var $upload = $(this).closest('.cdsvn-button-item__icon-upload');
			var $input = $upload.find('.cdsvn-icon-url');
			var $preview = $upload.find('.cdsvn-icon-preview');
			var $remove = $upload.find('.cdsvn-icon-remove');

			var mediaUploader = wp.media({
				title: 'Chọn icon hỗ trợ',
				button: {
					text: 'Chọn icon này'
				},
				multiple: false,
				library: {
					type: ['image', 'image/svg+xml']
				}
			});

			mediaUploader.on('select', function () {
				var attachment = mediaUploader.state().get('selection').first().toJSON();
				$input.val(attachment.url);
				$preview.html('<img src="' + attachment.url + '" alt="Icon">');
				$remove.show();
			});

			mediaUploader.open();
		});

		// Remove icon
		$(document).on('click', '.cdsvn-icon-remove', function (e) {
			e.preventDefault();
			var $upload = $(this).closest('.cdsvn-button-item__icon-upload');
			$upload.find('.cdsvn-icon-url').val('');
			$upload.find('.cdsvn-icon-preview').html('<span class="dashicons dashicons-plus-alt2"></span>');
			$(this).hide();
		});

		/**
		 * Reindex button names after sorting or removal
		 */
		function reindexButtons() {
			$('#cdsvn-buttons-list .cdsvn-button-item').each(function (i) {
				$(this).attr('data-index', i);
				$(this).find('[name]').each(function () {
					var name = $(this).attr('name');
					name = name.replace(/cdsvn_buttons\[\d+\]/, 'cdsvn_buttons[' + i + ']');
					$(this).attr('name', name);
				});
			});
		}

	});
})(jQuery);
