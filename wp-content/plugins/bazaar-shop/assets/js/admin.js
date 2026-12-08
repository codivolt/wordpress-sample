jQuery(function ($) {
	'use strict';

	/* مشخصات فنی: افزودن/حذف ردیف */
	$(document).on('click', '#bshop-add-spec', function () {
		const row =
			'<div class="bshop-spec-row">' +
			'<input type="text" name="bshop_spec_label[]" placeholder="عنوان (مثلاً جنس)">' +
			'<input type="text" name="bshop_spec_value[]" placeholder="مقدار (مثلاً چرم طبیعی)">' +
			'<button type="button" class="button bshop-remove-spec">حذف</button>' +
			'</div>';
		$('#bshop-specs-rows').append(row);
	});

	$(document).on('click', '.bshop-remove-spec', function () {
		if ($('.bshop-spec-row').length > 1) {
			$(this).closest('.bshop-spec-row').remove();
		} else {
			$(this).closest('.bshop-spec-row').find('input').val('');
		}
	});

	/* گالری تصاویر با کتابخانه رسانه وردپرس */
	let frame = null;

	$('#bshop-gallery-add').on('click', function (e) {
		e.preventDefault();

		if (typeof wp === 'undefined' || !wp.media) {
			window.alert('کتابخانه رسانه در دسترس نیست.');
			return;
		}

		if (frame) {
			frame.open();
			return;
		}

		frame = wp.media({
			title: 'انتخاب تصاویر گالری',
			button: { text: 'افزودن به گالری' },
			multiple: 'add',
		});

		frame.on('select', function () {
			const selection = frame.state().get('selection');
			selection.each(function (attachment) {
				const data = attachment.toJSON();
				const url = data.sizes && data.sizes.thumbnail ? data.sizes.thumbnail.url : data.url;
				$('#bshop-gallery-preview').append(
					'<div class="bshop-gallery-item" data-id="' + data.id + '">' +
						'<img src="' + url + '" alt="">' +
						'<button type="button" class="bshop-gallery-remove">×</button>' +
						'</div>'
				);
			});
			bshopSyncGallery();
		});

		frame.open();
	});

	$(document).on('click', '.bshop-gallery-remove', function () {
		$(this).closest('.bshop-gallery-item').remove();
		bshopSyncGallery();
	});

	function bshopSyncGallery() {
		const ids = $('.bshop-gallery-item')
			.map(function () {
				return $(this).data('id');
			})
			.get()
			.join(',');
		$('#bshop_gallery').val(ids);
	}

	/* تأیید رنگ‌بندی وضعیت سفارش‌ها */
	$('.bshop-admin .bshop-status').each(function () {
		this.style.display = 'inline-block';
	});
});
