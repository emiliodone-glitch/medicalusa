/* Benecorp Health — interactions (no dependencies). */
(function () {
	'use strict';

	var doc = document.documentElement;
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	doc.classList.add('js');

	/* Sticky header state */
	var header = document.querySelector('[data-header]');
	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 40);
		};
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}

	/* Mobile navigation */
	var toggle = document.querySelector('[data-nav-toggle]');
	var nav = document.querySelector('[data-nav]');
	if (toggle && nav) {
		var setOpen = function (open) {
			document.body.classList.toggle('nav-open', open);
			toggle.setAttribute('aria-expanded', String(open));
		};
		toggle.addEventListener('click', function () {
			setOpen(!document.body.classList.contains('nav-open'));
		});
		nav.addEventListener('click', function (e) {
			if (e.target.closest('a')) setOpen(false);
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') setOpen(false);
		});
		document.addEventListener('click', function (e) {
			if (document.body.classList.contains('nav-open') && !nav.contains(e.target) && !toggle.contains(e.target)) setOpen(false);
		});
	}

	/* Reveal on scroll */
	var reveals = document.querySelectorAll('.reveal');
	if ('IntersectionObserver' in window && !reduceMotion) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					io.unobserve(entry.target);
				}
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
		// Stagger siblings that enter together.
		reveals.forEach(function (el) {
			var parent = el.parentElement;
			var siblings = parent ? Array.prototype.filter.call(parent.children, function (c) { return c.classList.contains('reveal'); }) : [];
			var index = siblings.indexOf(el);
			if (index > 0 && !el.style.transitionDelay) el.style.transitionDelay = Math.min(index, 6) * 70 + 'ms';
			io.observe(el);
		});
	} else {
		reveals.forEach(function (el) { el.classList.add('is-visible'); });
	}

	/* Rotating word in the hero */
	var rotator = document.querySelector('[data-rotator] .rotator__word');
	var words = (window.BC && window.BC.rotating) || [];
	if (rotator && words.length > 1 && !reduceMotion) {
		var i = 0;
		setInterval(function () {
			rotator.classList.remove('is-in');
			rotator.classList.add('is-out');
			setTimeout(function () {
				i = (i + 1) % words.length;
				rotator.textContent = words[i];
				rotator.classList.remove('is-out');
				rotator.classList.add('is-in');
			}, 380);
		}, 2600);
	}

	/* Service filter tabs */
	var filter = document.querySelector('[data-filter]');
	var grid = document.querySelector('[data-filter-grid]');
	if (filter && grid) {
		filter.addEventListener('click', function (e) {
			var btn = e.target.closest('[data-filter-value]');
			if (!btn) return;
			var value = btn.getAttribute('data-filter-value');
			filter.querySelectorAll('[data-filter-value]').forEach(function (b) {
				var active = b === btn;
				b.classList.toggle('is-active', active);
				b.setAttribute('aria-selected', String(active));
			});
			grid.querySelectorAll('[data-cat]').forEach(function (card, n) {
				var show = value === 'all' || card.getAttribute('data-cat') === value;
				card.classList.toggle('is-hidden', !show);
				if (show && !reduceMotion) {
					card.animate(
						[{ opacity: 0, transform: 'translateY(14px)' }, { opacity: 1, transform: 'none' }],
						{ duration: 420, delay: n * 40, easing: 'cubic-bezier(.2,.7,.2,1)', fill: 'backwards' }
					);
				}
			});
		});
	}

	/* Plan finder */
	var finder = document.querySelector('[data-finder]');
	if (finder) {
		var result = finder.querySelector('[data-finder-result]');
		finder.addEventListener('click', function (e) {
			var opt = e.target.closest('.finder__opt');
			if (!opt) return;
			finder.querySelectorAll('.finder__opt').forEach(function (o) {
				o.setAttribute('aria-checked', String(o === opt));
			});
			result.querySelector('[data-finder-name]').textContent = opt.getAttribute('data-name');
			result.querySelector('[data-finder-short]').textContent = opt.getAttribute('data-short');
			result.querySelector('[data-finder-url]').setAttribute('href', opt.getAttribute('data-url'));
			result.hidden = false;
			// Restart the entrance animation.
			result.style.animation = 'none';
			void result.offsetWidth;
			result.style.animation = '';
		});
	}

	/* Keep only one FAQ open per list */
	document.querySelectorAll('.faq').forEach(function (list) {
		list.addEventListener('toggle', function (e) {
			if (!e.target.open) return;
			list.querySelectorAll('details[open]').forEach(function (d) {
				if (d !== e.target) d.open = false;
			});
		}, true);
	});
})();
