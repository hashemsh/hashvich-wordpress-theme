/**
 * جاوااسکریپت اختصاصی پنل مدیریت تنظیمات قالب هاشویچ
 *
 * @package Hashvich
 */

document.addEventListener('DOMContentLoaded', function () {
	// ۱. مدیریت زبانه‌ها (Tabs) با حفظ زبانه فعال در URL Hash و LocalStorage
	const tabLinks = document.querySelectorAll('.hv-tab-link');
	const tabPanes = document.querySelectorAll('.hv-tab-pane');

	function activateTab(tabId) {
		if (!tabId) return;

		tabLinks.forEach(function (link) {
			const target = link.getAttribute('data-tab');
			if (target === tabId) {
				link.classList.add('active');
			} else {
				link.classList.remove('active');
			}
		});

		tabPanes.forEach(function (pane) {
			if (pane.id === 'tab-' + tabId) {
				pane.classList.add('active');
			} else {
				pane.classList.remove('active');
			}
		});

		try {
			localStorage.setItem('hv_active_admin_tab', tabId);
			if (history.replaceState) {
				history.replaceState(null, null, '#' + tabId);
			}
		} catch (e) {}
	}

	tabLinks.forEach(function (link) {
		link.addEventListener('click', function (e) {
			e.preventDefault();
			const targetTab = this.getAttribute('data-tab');
			activateTab(targetTab);
		});
	});

	// بازگردانی زبانه فعال از هش آدرس یا کش مرورگر
	let initialTab = window.location.hash.replace('#', '');
	if (!initialTab || !document.getElementById('tab-' + initialTab)) {
		try {
			initialTab = localStorage.getItem('hv_active_admin_tab');
		} catch (e) {}
	}
	if (!initialTab || !document.getElementById('tab-' + initialTab)) {
		initialTab = 'general';
	}
	activateTab(initialTab);

	// ۲. جابجایی ترتیب بخش‌های صفحه اصلی (Re-ordering Up / Down)
	const orderList = document.getElementById('hv-sections-order-list');
	if (orderList) {
		function updateOrderIndexes() {
			const items = orderList.querySelectorAll('.hv-order-item');
			items.forEach(function (item, index) {
				const idxBadge = item.querySelector('.hv-order-index');
				if (idxBadge) {
					idxBadge.textContent = (index + 1);
				}
			});
		}

		orderList.addEventListener('click', function (e) {
			const btnUp = e.target.closest('.hv-btn-up');
			const btnDown = e.target.closest('.hv-btn-down');

			if (btnUp) {
				const item = btnUp.closest('.hv-order-item');
				const prev = item.previousElementSibling;
				if (prev && prev.classList.contains('hv-order-item')) {
					orderList.insertBefore(item, prev);
					updateOrderIndexes();
				}
			} else if (btnDown) {
				const item = btnDown.closest('.hv-order-item');
				const next = item.nextElementSibling;
				if (next && next.classList.contains('hv-order-item')) {
					orderList.insertBefore(next, item);
					updateOrderIndexes();
				}
			}
		});
	}

	// ۳. انتخاب تصویر با مدیا فریم وردپرس (WordPress Media Library)
	document.querySelectorAll('.hv-media-upload-btn').forEach(function (btn) {
		btn.addEventListener('click', function (e) {
			e.preventDefault();
			const targetInputId = this.getAttribute('data-target');
			const targetInput = document.getElementById(targetInputId);
			const previewWrap = document.getElementById(targetInputId + '_preview');

			const frame = wp.media({
				title: 'انتخاب تصویر',
				button: { text: 'استفاده از این تصویر' },
				multiple: false
			});

			frame.on('select', function () {
				const attachment = frame.state().get('selection').first().toJSON();
				if (targetInput) {
					targetInput.value = attachment.url;
				}
				if (previewWrap) {
					previewWrap.src = attachment.url;
					previewWrap.style.display = 'block';
				}
			});

			frame.open();
		});
	});

	// ۴. حذف تصویر
	document.querySelectorAll('.hv-media-remove-btn').forEach(function (btn) {
		btn.addEventListener('click', function (e) {
			e.preventDefault();
			const targetInputId = this.getAttribute('data-target');
			const targetInput = document.getElementById(targetInputId);
			const previewWrap = document.getElementById(targetInputId + '_preview');

			if (targetInput) {
				targetInput.value = '';
			}
			if (previewWrap) {
				previewWrap.src = '';
				previewWrap.style.display = 'none';
			}
		});
	});
});
