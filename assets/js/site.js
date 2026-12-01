/* Gulnum Luxe — header, drawer, search, hero photos, reveals, cart count. */
(function () {
	'use strict';
	var root = document.documentElement;
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var $ = function (s, c) { return (c || document).querySelector(s); };
	var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

	/* Page-load sequence for the hero */
	if (!reduce && $('.gl-hero')) {
		root.classList.add('gl-js');
		var go = function () { requestAnimationFrame(function () { root.classList.add('gl-loaded'); }); };
		var first = $('.gl-arch img');
		if (first && !first.complete) { first.addEventListener('load', go, { once: true }); setTimeout(go, 1200); } else { setTimeout(go, 60); }
	}

	/* Sticky header state */
	var header = $('#gl-header');
	var onScroll = function () { if (header) header.classList.toggle('is-stuck', window.scrollY > 8); };
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	/* Drawer */
	var drawer = $('#gl-drawer'), menuBtn = $('.gl-menu-btn');
	function closeDrawer() {
		if (!drawer || drawer.hidden) return;
		drawer.hidden = true; document.body.style.overflow = '';
		if (menuBtn) { menuBtn.setAttribute('aria-expanded', 'false'); menuBtn.focus(); }
	}
	if (drawer && menuBtn) {
		menuBtn.addEventListener('click', function () {
			drawer.hidden = false; document.body.style.overflow = 'hidden';
			menuBtn.setAttribute('aria-expanded', 'true');
			var c = $('.gl-drawer-close', drawer); if (c) c.focus();
		});
		$$('.gl-drawer-close, .gl-drawer-scrim', drawer).forEach(function (b) { b.addEventListener('click', closeDrawer); });
	}

	/* Search panel */
	var sBtn = $('.gl-search-btn'), sBox = $('#gl-search');
	if (sBtn && sBox) {
		sBtn.addEventListener('click', function () {
			var open = sBox.hidden;
			sBox.hidden = !open;
			sBtn.setAttribute('aria-expanded', String(open));
			if (open) { var i = $('input[type="search"]', sBox); if (i) i.focus(); }
		});
	}
	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') return;
		closeDrawer();
		if (sBox && !sBox.hidden) { sBox.hidden = true; if (sBtn) { sBtn.setAttribute('aria-expanded', 'false'); sBtn.focus(); } }
	});

	/* Hero photos: crossfade every 5.5s, dots to choose */
	var arch = $('[data-slides]');
	if (arch) {
		var imgs = $$('img', arch), dots = $$('.gl-hero-dots button'), cur = 0, timer = null;
		var show = function (n) {
			cur = (n + imgs.length) % imgs.length;
			imgs.forEach(function (im, i) { im.classList.toggle('is-on', i === cur); });
			dots.forEach(function (d, i) { d.setAttribute('aria-selected', i === cur ? 'true' : 'false'); });
		};
		var start = function () { if (reduce || imgs.length < 2) return; clearInterval(timer); timer = setInterval(function () { show(cur + 1); }, 5500); };
		dots.forEach(function (d, i) { d.addEventListener('click', function () { show(i); start(); }); });
		document.addEventListener('visibilitychange', function () { if (document.hidden) clearInterval(timer); else start(); });
		start();
	}

	/* Gentle reveal for section content */
	if (!reduce && 'IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
		$$('.gl-head, .gl-story-in > *, .gl-help-in').forEach(function (el) { el.classList.add('gl-reveal'); io.observe(el); });
		$$('.gl-cat-grid, .gl-grid, .gl-review-row').forEach(function (g) {
			$$(':scope > *', g).forEach(function (el, i) { el.classList.add('gl-reveal'); el.style.setProperty('--d', (i % 4) * 0.08 + 's'); io.observe(el); });
		});
		setTimeout(function () { $$('.gl-reveal:not(.in)').forEach(function (el) { if (el.getBoundingClientRect().top < window.innerHeight) el.classList.add('in'); }); }, 2500);
	}

	/* Cart count bump when WooCommerce updates the fragment */
	var bump = function () { var c = $('.gl-cart-count'); if (c) { c.classList.remove('bump'); void c.offsetWidth; c.classList.add('bump'); } };
	if (window.jQuery) { window.jQuery(document.body).on('added_to_cart', bump); }
})();
