(function () {
	'use strict';

	const $ = (sel, root = document) => root.querySelector(sel);
	const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

	/* ------------------------------------------------------------------
	 * اعلان کوچک (Toast)
	 * --------------------------------------------------------------- */
	let toastTimer = null;
	function toast(message, type = 'success') {
		let el = $('#bshop-toast');
		if (!el) {
			el = document.createElement('div');
			el.id = 'bshop-toast';
			document.body.appendChild(el);
		}
		el.className = 'bshop-toast is-' + type + ' show';
		el.innerHTML = '<span class="toast-icon">' + (type === 'error' ? '!' : '✓') + '</span><span>' + message + '</span>';
		clearTimeout(toastTimer);
		toastTimer = setTimeout(() => el.classList.remove('show'), 3200);
	}

	function post(action, data) {
		const body = new FormData();
		body.append('action', action);
		body.append('nonce', BSHOP.nonce);
		Object.keys(data || {}).forEach((k) => body.append(k, data[k]));
		return fetch(BSHOP.ajax, { method: 'POST', body, credentials: 'same-origin' }).then((r) => r.json());
	}

	function setCount(n) {
		$$('.cart-count').forEach((el) => {
			el.textContent = n.toLocaleString('fa-IR');
			el.classList.toggle('is-empty', !n);
		});
		$$('[data-cart-count]').forEach((el) => (el.textContent = n.toLocaleString('fa-IR')));
	}

	/* ------------------------------------------------------------------
	 * افزودن به سبد خرید
	 * --------------------------------------------------------------- */
	document.addEventListener('click', function (e) {
		const btn = e.target.closest('.js-add-to-cart');
		if (!btn) return;
		e.preventDefault();
		if (btn.classList.contains('is-loading')) return;

		const id = btn.dataset.id;
		const qtyInput = $('.qty-input', btn.closest('.product-detail, .buy-box') || document);
		const qty = qtyInput ? qtyInput.value : 1;

		btn.classList.add('is-loading');
		post('bshop_add_to_cart', { product_id: id, qty })
			.then((res) => {
				btn.classList.remove('is-loading');
				if (res.success) {
					toast(res.data.message);
					setCount(res.data.count);
					openMiniCart();
				} else {
					toast(res.data.message || BSHOP.i18n.error, 'error');
				}
			})
			.catch(() => {
				btn.classList.remove('is-loading');
				toast(BSHOP.i18n.error, 'error');
			});
	});

	/* ------------------------------------------------------------------
	 * علاقه‌مندی
	 * --------------------------------------------------------------- */
	document.addEventListener('click', function (e) {
		const btn = e.target.closest('.js-wishlist');
		if (!btn) return;
		e.preventDefault();
		post('bshop_toggle_wishlist', { product_id: btn.dataset.id }).then((res) => {
			if (res.success) {
				btn.classList.toggle('is-active', res.data.added);
				toast(res.data.message);
			} else {
				toast(res.data.message, 'error');
				if (res.data.login) {
					setTimeout(() => (window.location.href = res.data.login), 1200);
				}
			}
		});
	});

	/* ------------------------------------------------------------------
	 * مقایسه محصولات
	 * --------------------------------------------------------------- */
	function compareList() {
		try {
			return JSON.parse(localStorage.getItem('bshop-compare') || '[]').map(String);
		} catch (e) {
			return [];
		}
	}

	document.addEventListener('click', function (e) {
		const btn = e.target.closest('.js-compare');
		if (!btn) return;
		e.preventDefault();

		const id = String(btn.dataset.id);
		let list = compareList();

		if (list.includes(id)) {
			list = list.filter((x) => x !== id);
			btn.classList.remove('is-active');
			toast('از لیست مقایسه حذف شد.');
		} else {
			if (list.length >= 4) {
				toast('حداکثر ۴ محصول را می‌توانید مقایسه کنید.', 'error');
				return;
			}
			list.push(id);
			btn.classList.add('is-active');
			toast('به لیست مقایسه اضافه شد.');
		}

		localStorage.setItem('bshop-compare', JSON.stringify(list));

		if (list.length >= 2) {
			const bar = document.getElementById('compare-bar');
			if (bar) {
				bar.classList.add('is-visible');
				bar.querySelector('[data-compare-count]').textContent = list.length.toLocaleString('fa-IR');
				bar.querySelector('a').href = BSHOP.compareUrl + '?ids=' + list.join(',');
			}
		}
	});

	// فعال‌سازی وضعیت دکمه‌ها در بارگذاری
	document.querySelectorAll('.js-compare').forEach(function (btn) {
		if (compareList().includes(String(btn.dataset.id))) btn.classList.add('is-active');
	});

	/* ------------------------------------------------------------------
	 * سبد خرید کوچک (Drawer)
	 * --------------------------------------------------------------- */
	const drawer = $('#mini-cart');
	function openMiniCart() {
		if (drawer) drawer.classList.add('is-open');
		document.body.classList.add('drawer-open');
	}
	function closeMiniCart() {
		if (drawer) drawer.classList.remove('is-open');
		document.body.classList.remove('drawer-open');
	}
	$$('[data-open-cart]').forEach((b) =>
		b.addEventListener('click', function (e) {
			e.preventDefault();
			if (drawer) {
				openMiniCart();
				refreshMiniCart();
			} else {
				window.location.href = BSHOP.cartUrl;
			}
		})
	);
	$$('[data-close-cart], .drawer-backdrop').forEach((b) => b.addEventListener('click', closeMiniCart));
	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape') closeMiniCart();
	});

	function refreshMiniCart() {
		const target = $('#mini-cart-body');
		if (!target) return;
		fetch(BSHOP.cartUrl, { credentials: 'same-origin' })
			.then((r) => r.text())
			.then((html) => {
				const doc = new DOMParser().parseFromString(html, 'text/html');
				const items = doc.querySelector('.cart-items');
				const summary = doc.querySelector('.summary-total');
				if (items) target.innerHTML = items.innerHTML;
				const totalTarget = $('#mini-cart-total');
				if (totalTarget && summary) totalTarget.innerHTML = summary.innerHTML;
			})
			.catch(() => {});
	}

	/* ------------------------------------------------------------------
	 * تعداد محصول در صفحه محصول
	 * --------------------------------------------------------------- */
	$$('.qty').forEach((wrap) => {
		const input = $('.qty-input', wrap);
		if (!input) return;
		$$('.qty-btn', wrap).forEach((btn) => {
			btn.addEventListener('click', function (e) {
				e.preventDefault();
				const step = btn.dataset.step === 'up' ? 1 : -1;
				const max = parseInt(input.getAttribute('max') || '99', 10);
				let val = parseInt(input.value || '1', 10) + step;
				if (val < 1) val = 1;
				if (val > max) val = max;
				input.value = val;
			});
		});
	});

	/* ------------------------------------------------------------------
	 * جستجوی زنده
	 * --------------------------------------------------------------- */
	const searchInput = $('#site-search');
	const searchBox = $('#search-results');
	if (searchInput && searchBox) {
		let timer = null;
		searchInput.addEventListener('input', function () {
			const term = searchInput.value.trim();
			clearTimeout(timer);
			if (term.length < 2) {
				searchBox.classList.remove('is-open');
				return;
			}
			timer = setTimeout(() => {
				post('bshop_search', { term }).then((res) => {
					if (!res.success) return;
					const rows = res.data.results
						.map(
							(p) => `<a class="search-row" href="${p.url}">
								<span class="search-thumb">${p.image ? `<img src="${p.image}" alt="">` : '🛍'}</span>
								<span class="search-title">${p.title}</span>
								<span class="search-price">${p.price}</span>
							</a>`
						)
						.join('');
					searchBox.innerHTML = rows
						? rows + `<a class="search-all" href="${res.data.more}">مشاهده همه نتایج</a>`
						: '<div class="search-empty">نتیجه‌ای پیدا نشد</div>';
					searchBox.classList.add('is-open');
				});
			}, 260);
		});
		document.addEventListener('click', (e) => {
			if (!e.target.closest('.search-wrap')) searchBox.classList.remove('is-open');
		});
	}

	/* ------------------------------------------------------------------
	 * گالری محصول
	 * --------------------------------------------------------------- */
	const gallery = $('.product-gallery');
	if (gallery) {
		$$('.gallery-thumb', gallery).forEach((thumb) => {
			thumb.addEventListener('click', function () {
				$$('.gallery-thumb', gallery).forEach((t) => t.classList.remove('is-active'));
				thumb.classList.add('is-active');
				const main = $('.gallery-main img', gallery);
				if (main) {
					main.src = thumb.dataset.full || thumb.querySelector('img').src;
					main.srcset = '';
				}
			});
		});
	}

	/* ------------------------------------------------------------------
	 * تب‌های محصول
	 * --------------------------------------------------------------- */
	$$('.tabs').forEach((tabs) => {
		$$('.tab-btn', tabs).forEach((btn) => {
			btn.addEventListener('click', function () {
				$$('.tab-btn', tabs).forEach((b) => b.classList.remove('is-active'));
				$$('.tab-panel', tabs).forEach((p) => p.classList.remove('is-active'));
				btn.classList.add('is-active');
				const panel = $('#' + btn.dataset.tab, tabs);
				if (panel) panel.classList.add('is-active');
			});
		});
	});

	/* ------------------------------------------------------------------
	 * خبرنامه
	 * --------------------------------------------------------------- */
	$$('.newsletter-form').forEach((form) => {
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			const email = form.querySelector('input[type="email"]').value;
			post('bshop_newsletter', { email }).then((res) => {
				toast(res.data.message, res.success ? 'success' : 'error');
				if (res.success) form.reset();
			});
		});
	});

	/* ------------------------------------------------------------------
	 * حالت تاریک
	 * --------------------------------------------------------------- */
	const themeBtn = $('#theme-toggle');
	if (themeBtn) {
		themeBtn.addEventListener('click', function () {
			const root = document.documentElement;
			const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
			root.setAttribute('data-theme', next);
			localStorage.setItem('bshop-theme', next);
		});
	}

	/* ------------------------------------------------------------------
	 * هدر چسبان
	 * --------------------------------------------------------------- */
	const header = $('.site-header');
	if (header) {
		const onScroll = () => header.classList.toggle('is-stuck', window.scrollY > 20);
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	/* ------------------------------------------------------------------
	 * اسلایدر صفحه اصلی
	 * --------------------------------------------------------------- */
	const hero = $('.hero-slider');
	if (hero) {
		const slides = $$('.hero-slide', hero);
		const dots = $$('.hero-dot', hero);
		let index = 0;
		let timer = null;

		function go(i) {
			index = (i + slides.length) % slides.length;
			slides.forEach((s, k) => s.classList.toggle('is-active', k === index));
			dots.forEach((d, k) => d.classList.toggle('is-active', k === index));
		}
		function autoplay() {
			clearInterval(timer);
			timer = setInterval(() => go(index + 1), 6000);
		}
		dots.forEach((d, k) =>
			d.addEventListener('click', () => {
				go(k);
				autoplay();
			})
		);
		hero.addEventListener('mouseenter', () => clearInterval(timer));
		hero.addEventListener('mouseleave', autoplay);
		go(0);
		autoplay();
	}

	/* ------------------------------------------------------------------
	 * شمارش معکوس تخفیف
	 * --------------------------------------------------------------- */
	const countdown = $('[data-countdown]');
	if (countdown) {
		const end = new Date(countdown.dataset.countdown.replace(' ', 'T')).getTime();
		const cells = {
			d: countdown.querySelector('[data-d]'),
			h: countdown.querySelector('[data-h]'),
			m: countdown.querySelector('[data-m]'),
			s: countdown.querySelector('[data-s]'),
		};
		const pad = (n) => n.toLocaleString('fa-IR', { minimumIntegerDigits: 2, useGrouping: false });
		function tic() {
			const diff = Math.max(0, end - Date.now());
			const d = Math.floor(diff / 86400000);
			const h = Math.floor((diff % 86400000) / 3600000);
			const m = Math.floor((diff % 3600000) / 60000);
			const s = Math.floor((diff % 60000) / 1000);
			if (cells.d) cells.d.textContent = pad(d);
			if (cells.h) cells.h.textContent = pad(h);
			if (cells.m) cells.m.textContent = pad(m);
			if (cells.s) cells.s.textContent = pad(s);
		}
		tic();
		setInterval(tic, 1000);
	}

	/* ------------------------------------------------------------------
	 * کپی کد تخفیف
	 * --------------------------------------------------------------- */
	$$('[data-copy]').forEach((el) =>
		el.addEventListener('click', function () {
			navigator.clipboard.writeText(el.dataset.copy).then(() => toast(BSHOP.i18n.copied));
		})
	);

	/* ------------------------------------------------------------------
	 * تأیید حذف
	 * --------------------------------------------------------------- */
	$$('.js-confirm').forEach((el) =>
		el.addEventListener('click', function (e) {
			if (!window.confirm(el.dataset.confirm || BSHOP.i18n.confirm)) e.preventDefault();
		})
	);

	/* ------------------------------------------------------------------
	 * مگامنو موبایل
	 * --------------------------------------------------------------- */
	const mobileToggle = $('#mobile-toggle');
	const mobileNav = $('#mobile-nav');
	if (mobileToggle && mobileNav) {
		mobileToggle.addEventListener('click', () => {
			mobileNav.classList.toggle('is-open');
			document.body.classList.toggle('nav-open');
		});
		$$('[data-close-nav]', mobileNav).forEach((b) => b.addEventListener('click', () => mobileNav.classList.remove('is-open')));
	}

	/* اعلان‌های فلش قدیمی */
	const flash = $('.notice');
	if (flash) setTimeout(() => flash.classList.add('is-fading'), 5000);
})();
