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
		var start = function () { if (slides.length < 2) return; clearInterval(timer); timer = setInterval(function () { show(cur + 1); }, 6000); };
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
		$$('.gl-trust-in > p, .gl-trust-h, .gl-trust-stat, .gl-trust-list, .gl-brand-head > *, .gl-about-style, .gl-about-reviews-grid .gl-review, .gl-about-quote figcaption, .gl-contact-side > *, .gl-contact-formbox, .gl-contact-faq-in > div > *, .gl-about-lead, .gl-about-text, .gl-process-head > *, .gl-step-n, .gl-step h3, .gl-step p, .gl-values-copy > *, .gl-values-list > div, .gl-about-cta-copy > *, .gl-duo-item, .gl-story-copy > *, .gl-look-item, .gl-services-in > div, .gl-drops-in > *, .gl-look-head, .woocommerce ul.products li.product, .gl-contact-card, .gl-promise-in > *, .gl-faq, .gl-row-head .gl-title, .gl-cats .gl-title').forEach(function (el, i) {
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

	/* Cart drawer: opens from the bag icon and after "Add to cart" */
	var cd = $('#gl-cart-drawer'), scrim = $('.gl-cd-scrim');
	var openCart = function () {
		if (!cd) return false;
		cd.classList.add('on'); cd.setAttribute('aria-hidden', 'false'); if (scrim) { scrim.hidden = false; requestAnimationFrame(function () { scrim.classList.add('on'); }); }
		document.documentElement.classList.add('gl-lock');
		var x = $('.gl-cd-x', cd); if (x) x.focus();
		return true;
	};
	var closeCart = function () {
		if (!cd) return;
		cd.classList.remove('on'); cd.setAttribute('aria-hidden', 'true'); if (scrim) { scrim.classList.remove('on'); setTimeout(function () { scrim.hidden = true; }, 350); }
		document.documentElement.classList.remove('gl-lock');
	};
	$$('.gl-bag').forEach(function (b) { b.addEventListener('click', function (e) { if (openCart()) e.preventDefault(); }); });
	document.addEventListener('click', function (e) { if (e.target.closest('[data-gl-cart-close]')) closeCart(); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && cd && cd.classList.contains('on')) closeCart(); });
	if (window.jQuery) {
		window.jQuery(document.body).on('added_to_cart', function () { openCart(); });
	}
	/* Product page: size buttons. Clicking a size always selects it, even if another script or style gets in the way. */
	var pform = $('form.cart');
	var bagIcon = '<svg class="gl-atc-ic" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8h12l-1 12H7L6 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/><path d="M12 12v5M9.5 14.5h5"/></svg>';
	var atc = pform ? $('.single_add_to_cart_button', pform) : null;
	var setAtc = function (ready) {
		if (!atc || !$('.gl-sizes', pform)) return;
		var t = ready ? ((window.GL && GL.add) || 'Add to cart') : ((window.GL && GL.pick) || 'Select a size');
		atc.innerHTML = bagIcon + '<span>' + t + '</span>';
		atc.classList.toggle('is-ready', !!ready);
		atc.classList.toggle('is-pick', !ready);
	};
	setAtc(pform && $('input[name="gl_size"]:checked', pform));
	var pickSize = function (opt) {
		var inp = $('input[name="gl_size"]', opt); if (!inp) return;
		$$('.gl-size-opt', opt.parentNode).forEach(function (o) { o.classList.remove('is-on'); });
		inp.checked = true; opt.classList.add('is-on');
		var fs = opt.closest('.gl-sizes');
		if (fs) { fs.classList.remove('is-err'); var er = $('.gl-size-err', fs); if (er) er.hidden = true; var c = $('.gl-size-chosen', fs); if (c) c.textContent = inp.value; }
		setAtc(true);
	};
	document.addEventListener('click', function (e) {
		var opt = e.target.closest('.gl-size-opt');
		if (opt) pickSize(opt);
	});
	document.addEventListener('keydown', function (e) {
		var opt = e.target.closest && e.target.closest('.gl-size-opt');
		if (opt && (e.key === ' ' || e.key === 'Enter')) { e.preventDefault(); pickSize(opt); }
	});
	/* Before "Add to cart" is sent, make sure a size is chosen. The form then submits normally. */
	if (pform) {
		pform.addEventListener('submit', function (e) {
			var szs = $('.gl-sizes', pform);
			if (szs && !$('input[name="gl_size"]:checked', pform)) {
				e.preventDefault();
				szs.classList.remove('is-err'); void szs.offsetWidth; szs.classList.add('is-err');
				szs.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' });
			}
		});
	}
	/* After a product is added on its own page, open the cart drawer */
	var added = $('.woocommerce-message');
	if (added && cd && pform && $('a[href*="cart"]', added)) { setTimeout(openCart, 300); }

	document.addEventListener('change', function (e) {
		if (e.target.name === 'gl_size') { var fs = e.target.closest('.gl-sizes'); if (fs) { fs.classList.remove('is-err'); var er = $('.gl-size-err', fs); if (er) er.hidden = true; var c = $('.gl-size-chosen', fs); if (c) c.textContent = e.target.value; } }
	});
	/* Count up the numbers in the trust band once they come into view */
	var counts = $$('.gl-count');
	if (counts.length && !reduce && 'IntersectionObserver' in window) {
		var cobs = new IntersectionObserver(function (es) {
			es.forEach(function (en) {
				if (!en.isIntersecting) return;
				cobs.unobserve(en.target);
				var el = en.target, to = parseInt(el.getAttribute('data-to'), 10) || 0, t0 = null;
				var step = function (t) { if (!t0) t0 = t; var p = Math.min((t - t0) / 1400, 1); el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); };
				el.textContent = '0'; requestAnimationFrame(step);
			});
		}, { threshold: .4 });
		counts.forEach(function (c) { cobs.observe(c); });
	}
	/* Review wall speed: about 7 seconds per review so it reads comfortably */
	$$('.gl-rv-wall.is-roll').forEach(function (w) { var n = $$('.gl-review', w).length / 2; w.style.setProperty('--rv-dur', Math.max(30, n * 7) + 's'); });
	/* Product tabs: Description, Returns & Exchange, Care Instructions */
	$$('[data-gl-tabs]').forEach(function (box) {
		var tabs = $$('[role="tab"]', box);
		var show = function (t) {
			tabs.forEach(function (x) { var on = x === t; x.setAttribute('aria-selected', on ? 'true' : 'false'); x.tabIndex = on ? 0 : -1; var p = document.getElementById(x.getAttribute('aria-controls')); if (p) p.hidden = !on; });
		};
		tabs.forEach(function (t, i) {
			t.addEventListener('click', function () { show(t); });
			t.addEventListener('keydown', function (e) {
				var d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
				if (d) { e.preventDefault(); var n = tabs[(i + d + tabs.length) % tabs.length]; show(n); n.focus(); }
			});
		});
		/* "Show more" only when the description is longer than a few lines */
		$$('.gl-clamp', box).forEach(function (c) {
			var body = $('.gl-tabs-body', c), more = $('.gl-more', c);
			if (!body || !more) return;
			if (body.scrollHeight > body.clientHeight + 4) {
				more.hidden = false;
				more.addEventListener('click', function () { var o = c.classList.toggle('is-open'); more.textContent = o ? (more.dataset.less || 'Show less') : (more.dataset.more || 'Show more'); });
			} else { c.classList.add('is-open'); }
		});
	});
	/* Cart drawer: quantity − / + and remove, without leaving the page */
	document.addEventListener('click', function (e) {
		var b = e.target.closest('.gl-cd [data-gl-qty]');
		if (!b || !window.jQuery || !window.GL || !GL.ajax) return;
		e.preventDefault();
		if (b.disabled) return;
		var item = b.closest('.gl-cd-item'); if (!item) return;
		item.classList.add('is-busy');
		window.jQuery.post(GL.ajax, { key: item.getAttribute('data-key'), qty: b.getAttribute('data-gl-qty') }).done(function (r) {
			if (r && r.fragments) {
				window.jQuery.each(r.fragments, function (k, v) { window.jQuery(k).replaceWith(v); });
				window.jQuery(document.body).trigger('wc_fragments_refreshed');
				try { sessionStorage.removeItem && Object.keys(sessionStorage).forEach(function (k) { if (k.indexOf('wc_fragments') === 0 || k.indexOf('wc_cart_hash') === 0) sessionStorage.removeItem(k); }); } catch (x) {}
			} else { window.location.reload(); }
		}).fail(function () { window.location.href = b.getAttribute('href') || window.location.href; });
	});
	/* Size guide */
	document.addEventListener('click', function (e) {
		var o = e.target.closest('[data-gl-open]');
		if (o) { var d = document.getElementById(o.getAttribute('data-gl-open')); if (d && d.showModal) d.showModal(); }
		if (e.target.closest('[data-gl-close]')) { var dl = e.target.closest('dialog'); if (dl) dl.close(); }
		if (e.target.tagName === 'DIALOG') e.target.close();
	});
})();
