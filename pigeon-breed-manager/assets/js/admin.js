jQuery(document).ready(function($) {
	// Color Picker initialization
	if ($('.pbm-color-picker-input').length) {
		$('.pbm-color-picker-input').wpColorPicker();
	}

	// Media Uploader helper
	$(document).on('click', '.pbm-upload-image-btn', function(e) {
		e.preventDefault();
		var button = $(this);
		var parent = button.closest('.form-field, .pbm-meta-field, td');
		var input = parent.find('.pbm-image-id');
		var preview = parent.find('.pbm-image-preview');
		var removeBtn = parent.find('.pbm-remove-image-btn, .pbm-remove-image-btn');

		var frame = wp.media({
			title: pbm_admin_vars.media_title || 'انتخاب تصویر',
			button: {
				text: pbm_admin_vars.media_button || 'استفاده از تصویر'
			},
			multiple: false
		});

		frame.on('select', function() {
			var attachment = frame.state().get('selection').first().toJSON();
			input.val(attachment.id);
			if (attachment.url) {
				preview.html('<img src="' + attachment.url + '" style="max-width:150px; height:auto; display:block;" />');
			}
			button.hide();
			removeBtn.show();
		});

		frame.open();
	});

	// Remove Image helper
	$(document).on('click', '.pbm-remove-image-btn', function(e) {
		e.preventDefault();
		var button = $(this);
		var parent = button.closest('.form-field, .pbm-meta-field, td');
		parent.find('.pbm-image-id').val('');
		parent.find('.pbm-image-preview').html('');
		parent.find('.pbm-upload-image-btn').show();
		button.hide();
	});

	// File PDF Uploader helper
	$(document).on('click', '.pbm-upload-file-btn', function(e) {
		e.preventDefault();
		var button = $(this);
		var parent = button.closest('.pbm-meta-field');
		var input = parent.find('.pbm-file-id');
		var preview = parent.find('.pbm-file-preview');
		var removeBtn = parent.find('.pbm-remove-file-btn');

		var frame = wp.media({
			title: 'انتخاب فایل PDF',
			button: {
				text: 'استفاده از فایل'
			},
			multiple: false,
			library: {
				type: 'application/pdf'
			}
		});

		frame.on('select', function() {
			var attachment = frame.state().get('selection').first().toJSON();
			input.val(attachment.id);
			preview.html('<a href="' + attachment.url + '" target="_blank">مشاهده فایل بارگذاری شده</a>');
			button.hide();
			removeBtn.show();
		});

		frame.open();
	});

	// Remove PDF helper
	$(document).on('click', '.pbm-remove-file-btn', function(e) {
		e.preventDefault();
		var button = $(this);
		var parent = button.closest('.pbm-meta-field');
		parent.find('.pbm-file-id').val('');
		parent.find('.pbm-file-preview').html('');
		parent.find('.pbm-upload-file-btn').show();
		button.hide();
	});

	// Multiple Gallery Uploader helper
	$(document).on('click', '.pbm-upload-gallery-btn', function(e) {
		e.preventDefault();
		var button = $(this);
		var parent = button.closest('.pbm-meta-field');
		var input = $('#pbm_gallery_images');
		var preview = parent.find('.pbm-gallery-preview');

		var frame = wp.media({
			title: 'انتخاب تصاویر گالری',
			button: {
				text: 'افزودن به گالری'
			},
			multiple: true
		});

		frame.on('select', function() {
			var selection = frame.state().get('selection');
			var existing_ids = input.val() ? input.val().split(',') : [];

			selection.map(function(attachment) {
				attachment = attachment.toJSON();
				if ($.inArray(attachment.id.toString(), existing_ids) === -1) {
					existing_ids.push(attachment.id);
					preview.append(
						'<div class="g-item" data-id="' + attachment.id + '" style="position:relative; display:inline-block; margin-right:10px;">' +
						'<img src="' + attachment.url + '" style="max-width: 80px; height:auto; border:1px solid #ccc; padding:3px; background:#fff;" />' +
						'<span class="pbm-remove-gallery-item" style="position:absolute; top:-5px; right:-5px; background:red; color:#fff; border-radius:50%; width:15px; height:15px; display:inline-flex; align-items:center; justify-content:center; font-size:10px; cursor:pointer;">&times;</span>' +
						'</div>'
					);
				}
			});

			input.val(existing_ids.join(','));
		});

		frame.open();
	});

	// Remove single gallery image
	$(document).on('click', '.pbm-remove-gallery-item', function(e) {
		e.preventDefault();
		var item = $(this).closest('.g-item');
		var id = item.attr('data-id');
		var input = $('#pbm_gallery_images');
		var ids = input.val().split(',');

		ids = $.grep(ids, function(value) {
			return value != id;
		});

		input.val(ids.join(','));
		item.remove();
	});
});
