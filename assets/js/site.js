/* Gulnum — promo strip, header, drawer, search, banner, product rails, reveals, bag count. */
(function () {
	'use strict';
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var $ = function (s, c) { return (c || document).querySelector(s); };
	var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

	/* Promo strip: one message at a time */
	var promo = $$('.gl-promo-track p');
	if (promo.length > 1 && !reduce) {
		document.documentElement.classList.add('gl-promo-js');
		var pi = 0;
		promo[0].classList.add('is-on');
		setInterval(function () {
			var prev = promo[pi];
			pi = (pi + 1) % promo.length;
			prev.classList.remove('is-on'); prev.classList.add('is-off');
			promo[pi].classList.remove('is-off'); promo[pi].classList.add('is-on');
			setTimeout(function () { prev.classList.remove('is-off'); }, 600);
		}, 4000);
	}

	/* Sticky header shadow */
	var header = $('#gl-header');
	var onScroll = function () { if (header) header.classList.toggle('is-stuck', window.scrollY > 60); };
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	/* Drawer + accordions */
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
		$$('.gl-acc', drawer).forEach(function (b) {
			b.addEventListener('click', function () {
				var sub = document.getElementById(b.getAttribute('aria-controls'));
				var open = b.getAttribute('aria-expanded') === 'true';
				b.setAttribute('aria-expanded', String(!open));
				if (sub) sub.hidden = open;
			});
		});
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

	/* Banner slider */
	var banner = $('[data-slides]');
	if (banner) {
		var slides = $$('.gl-banner-slide', banner), dots = $$('.gl-banner-dots button', banner), cur = 0, timer = null;
		var show = function (n) {
			cur = (n + slides.length) % slides.length;
			slides.forEach(function (s, i) {
				var on = i === cur;
				s.classList.toggle('is-on', on);
				if (on) { s.removeAttribute('aria-hidden'); s.removeAttribute('tabindex'); } else { s.setAttribute('aria-hidden', 'true'); s.setAttribute('tabindex', '-1'); }
			});
			dots.forEach(function (d, i) { d.setAttribute('aria-pressed', i === cur ? 'true' : 'false'); });
		};
		var start = function () { if (reduce || slides.length < 2) return; clearInterval(timer); timer = setInterval(function () { show(cur + 1); }, 6000); };
		dots.forEach(function (d, i) { d.addEventListener('click', function () { show(i); start(); }); });
		document.addEventListener('visibilitychange', function () { if (document.hidden) clearInterval(timer); else start(); });
		start();
	}

	/* Product rails: arrows */
	$$('.gl-row').forEach(function (row) {
		var rail = $('.gl-rail', row), btns = $$('.gl-arrow', row);
		if (!rail || !btns.length) return;
		var update = function () {
			var max = rail.scrollWidth - rail.clientWidth - 2;
			btns.forEach(function (b) { b.disabled = +b.dataset.dir < 0 ? rail.scrollLeft <= 2 : rail.scrollLeft >= max; });
		};
		btns.forEach(function (b) {
			b.addEventListener('click', function () { rail.scrollBy({ left: +b.dataset.dir * rail.clientWidth * 0.9, behavior: reduce ? 'auto' : 'smooth' }); });
		});
		rail.addEventListener('scroll', update, { passive: true });
		window.addEventListener('resize', update);
		update();
	});

	/* Reveal on scroll */
	if (!reduce && 'IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
		}, { rootMargin: '0px 0px -6% 0px', threshold: 0.05 });
		$$('.gl-cats .gl-title, .gl-row-head, .gl-visit-in > *, .gl-reviews .gl-title').forEach(function (el) { el.classList.add('gl-reveal'); io.observe(el); });
		$$('.gl-tiles > *, .gl-rail > *').forEach(function (el, i) { el.classList.add('gl-reveal'); el.style.setProperty('--d', (i % 4) * 0.07 + 's'); io.observe(el); });
		setTimeout(function () { $$('.gl-reveal:not(.in)').forEach(function (el) { el.classList.add('in'); }); }, 3500);
	}

	/* Bag count bump after "Add to bag" */
	if (window.jQuery) {
		window.jQuery(document.body).on('added_to_cart', function (e, frags, hash, btn) {
			var c = $('.gl-cart-count'); if (c) { c.classList.remove('bump'); void c.offsetWidth; c.classList.add('bump'); }
			if (btn && btn[0]) { btn[0].textContent = btn[0].textContent.replace(/.*/, (window.GL && GL.added) || 'Added'); }
		});
	}

	/* Page entrance: hero copy rises in once fonts/images are ready */
	var root = document.documentElement;
	root.classList.add('gl-js');
	requestAnimationFrame(function () { setTimeout(function () { root.classList.add('gl-loaded'); }, 80); });

	/* Banner progress: restart the active dot's fill on each slide */
	if (banner) {
		var bar = function () { $$('.gl-banner-dots button', banner).forEach(function (d) { d.classList.remove('run'); if (d.getAttribute('aria-pressed') === 'true' && !reduce) { void d.offsetWidth; d.classList.add('run'); } }); };
		new MutationObserver(bar).observe(banner, { subtree: true, attributes: true, attributeFilter: ['aria-pressed'] });
		bar();
	}

	if (!reduce && 'IntersectionObserver' in window) {
		/* Image curtain reveal */
		var cio = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); cio.unobserve(en.target); } });
		}, { threshold: 0.12 });
		$$('.gl-tile-img, .gl-feature-in, .gl-story-media, .gl-contact-photo, .gl-step-img, .gl-values-media, .gl-about-mosaic, .gl-about-cta-band, .gl-about-hero, .gl-page-hero').forEach(function (el, i) { el.classList.add('gl-curtain'); el.style.setProperty('--cd', (i % 4) * 0.1 + 's'); cio.observe(el); });
		/* Shop grid, contact cards, policy blocks */
		$$('.gl-brand-head > *, .gl-about-style, .gl-about-reviews-grid .gl-review, .gl-about-quote figcaption, .gl-contact-side > *, .gl-contact-formbox, .gl-contact-faq-in > div > *, .gl-about-lead, .gl-about-text, .gl-process-head > *, .gl-step-n, .gl-step h3, .gl-step p, .gl-values-copy > *, .gl-values-list > div, .gl-about-cta-copy > *, .gl-duo-item, .gl-story-copy > *, .gl-look-item, .gl-services-in > div, .gl-drops-in > *, .gl-look-head, .woocommerce ul.products li.product, .gl-contact-card, .gl-promise-in > *, .gl-faq, .gl-row-head .gl-title, .gl-cats .gl-title').forEach(function (el, i) {
			if (el.classList.contains('gl-reveal')) return;
			el.classList.add('gl-reveal'); el.style.setProperty('--d', (i % 4) * 0.08 + 's'); io.observe(el);
		});
		setTimeout(function () { $$('.gl-curtain:not(.in)').forEach(function (el) { el.classList.add('in'); }); }, 4000);

		/* Gentle parallax on the feature banner */
		var feat = $('.gl-feature-in img');
		if (feat && window.matchMedia('(min-width: 760px)').matches) {
			var ticking = false;
			var par = function () {
				var r = feat.parentNode.getBoundingClientRect(), vh = window.innerHeight;
				if (r.bottom > 0 && r.top < vh) { var p = (r.top + r.height / 2 - vh / 2) / vh; feat.style.setProperty('--py', (p * -60).toFixed(1) + 'px'); }
				ticking = false;
			};
			window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(par); } }, { passive: true });
			par();
		}
	}

	/* Back to top with scroll progress ring */
	var tb = document.createElement('button');
	tb.type = 'button'; tb.className = 'gl-top'; tb.setAttribute('aria-label', (window.GL && GL.top) || 'Back to top');
	tb.innerHTML = '<svg viewBox="0 0 44 44" aria-hidden="true"><circle cx="22" cy="22" r="20" class="gl-top-track"/><circle cx="22" cy="22" r="20" class="gl-top-ring"/><path d="M16 25l6-6 6 6"/></svg>';
	document.body.appendChild(tb);
	var ring = $('.gl-top-ring', tb), C = 2 * Math.PI * 20;
	ring.style.strokeDasharray = C;
	var prog = function () {
		var h = document.documentElement.scrollHeight - window.innerHeight, p = h > 0 ? window.scrollY / h : 0;
		ring.style.strokeDashoffset = C * (1 - p);
		tb.classList.toggle('on', window.scrollY > 600);
	};
	window.addEventListener('scroll', prog, { passive: true }); prog();
	tb.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); });

	/* Added-to-bag toast */
	var toast = null, tt = null;
	var showToast = function (name) {
		if (!toast) {
			toast = document.createElement('div'); toast.className = 'gl-toast'; toast.setAttribute('role', 'status'); toast.setAttribute('aria-live', 'polite');
			document.body.appendChild(toast);
		}
		toast.innerHTML = '<span class="gl-toast-tick" aria-hidden="true"></span><span class="gl-toast-txt"></span><a class="gl-toast-link"></a>';
		$('.gl-toast-txt', toast).textContent = ((window.GL && GL.added) || 'Added to bag') + (name ? ': ' + name : '');
		var a = $('.gl-toast-link', toast); a.href = (window.GL && GL.cart) || '/cart/'; a.textContent = (window.GL && GL.view) || 'View bag';
		toast.classList.remove('on'); void toast.offsetWidth; toast.classList.add('on');
		clearTimeout(tt); tt = setTimeout(function () { toast.classList.remove('on'); }, 4200);
	};
	if (window.jQuery) {
		window.jQuery(document.body).on('added_to_cart', function (e, frags, hash, btn) {
			var card = btn && btn[0] && btn[0].closest('.gl-card, li.product');
			var t = card && card.querySelector('.gl-card-title, .woocommerce-loop-product__title');
			showToast(t ? t.textContent.trim() : '');
		});
	}
})();
