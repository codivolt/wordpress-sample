(function () {
	'use strict';

	/* پنل دسته‌بندی‌ها */
	const catsToggle = document.getElementById('cats-toggle');
	const catsPanel = document.getElementById('cats-panel');

	if (catsToggle && catsPanel) {
		catsToggle.addEventListener('click', function (e) {
			e.stopPropagation();
			catsPanel.classList.toggle('is-open');
		});
		document.addEventListener('click', function (e) {
			if (!e.target.closest('.nav-cats')) catsPanel.classList.remove('is-open');
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') catsPanel.classList.remove('is-open');
		});
	}

	/* آیکن حالت تاریک */
	const themeBtn = document.getElementById('theme-toggle');
	function syncThemeIcon() {
		if (!themeBtn) return;
		const dark = document.documentElement.getAttribute('data-theme') === 'dark';
		themeBtn.textContent = dark ? '☀️' : '🌙';
	}
	if (themeBtn) {
		syncThemeIcon();
		themeBtn.addEventListener('click', function () {
			setTimeout(syncThemeIcon, 10);
		});
	}

	/* بستن منوی موبایل با کلیک بیرون */
	const mobileNav = document.getElementById('mobile-nav');
	const mobileToggle = document.getElementById('mobile-toggle');
	if (mobileNav && mobileToggle) {
		document.addEventListener('click', function (e) {
			if (
				mobileNav.classList.contains('is-open') &&
				!e.target.closest('#mobile-nav') &&
				!e.target.closest('#mobile-toggle')
			) {
				mobileNav.classList.remove('is-open');
				document.body.classList.remove('nav-open');
			}
		});
	}

	/* اسکرول نرم برای لنگرها */
	document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach(function (link) {
		link.addEventListener('click', function (e) {
			const target = document.querySelector(link.getAttribute('href'));
			if (target) {
				e.preventDefault();
				target.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		});
	});
})();
