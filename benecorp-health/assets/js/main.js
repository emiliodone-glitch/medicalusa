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

/* ==========================================================================
   Interactive features: announcement, open-now status, booking, tools.
   ========================================================================== */
(function () {
	'use strict';

	var BC = window.BC || {};
	var T = BC.i18n || {};
	var cfg = BC.booking || {};
	var lang = BC.lang === 'es' ? 'es-US' : 'en-US';
	var pad = function (n) { return (n < 10 ? '0' : '') + n; };
	var ymd = function (d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); };
	var parseYmd = function (s) { var p = s.split('-'); return new Date(+p[0], +p[1] - 1, +p[2]); };
	var toMin = function (hm) { var p = hm.split(':'); return +p[0] * 60 + +p[1]; };
	var fmtTime = function (hm) {
		var p = hm.split(':'), d = new Date(2000, 0, 1, +p[0], +p[1]);
		return d.toLocaleTimeString(lang, { hour: 'numeric', minute: '2-digit' });
	};
	var cap = function (str) { return str.charAt(0).toUpperCase() + str.slice(1); };
	var fmtDate = function (d, opts) { return cap(d.toLocaleDateString(lang, opts || { weekday: 'long', month: 'long', day: 'numeric' })); };
	// "Now" in the office time zone, as provided by the server at page load.
	var officeNow = function () {
		if (BC.preview) return new Date();
		var base = cfg.now ? new Date(cfg.now.replace('T', ' ').replace(/-/g, '/')) : new Date();
		return new Date(base.getTime() + (Date.now() - loadedAt));
	};
	var loadedAt = Date.now();

	var hoursFor = function (d) {
		var dow = d.getDay() === 0 ? 7 : d.getDay();
		if ((cfg.days || []).indexOf(dow) === -1 || (cfg.blocked || []).indexOf(ymd(d)) !== -1) return null;
		return dow === 6 ? [cfg.satStart, cfg.satEnd] : [cfg.start, cfg.end];
	};

	/* Announcement bar with countdown */
	var bar = document.querySelector('[data-announce]');
	if (bar && sessionStorage.getItem('bc_announce_closed') !== bar.getAttribute('data-end')) {
		var end = parseYmd(bar.getAttribute('data-end'));
		var today = parseYmd(ymd(officeNow()));
		var days = Math.round((end - today) / 86400000);
		if (days >= 0) {
			bar.querySelector('[data-announce-count]').textContent = days === 0 ? T.lastDay : days + ' ' + (days === 1 ? T.dayLeft : T.daysLeft);
			bar.hidden = false;
		}
		bar.querySelector('[data-announce-close]').addEventListener('click', function () {
			bar.hidden = true;
			sessionStorage.setItem('bc_announce_closed', bar.getAttribute('data-end'));
		});
	}

	/* "Open now" indicator from the booking hours */
	var status = document.querySelector('[data-open-status]');
	if (status && cfg.days) {
		var now = officeNow();
		var h = hoursFor(now);
		var mins = now.getHours() * 60 + now.getMinutes();
		var open = h && mins >= toMin(h[0]) && mins < toMin(h[1]);
		status.classList.toggle('is-open', !!open);
		status.textContent = open ? T.openNow : T.closed;
		status.hidden = false;
	}

	/* Home finder: the "book" button books the recommended service */
	var finder = document.querySelector('[data-finder]');
	if (finder) {
		finder.addEventListener('click', function (e) {
			var opt = e.target.closest('.finder__opt');
			var book = finder.querySelector('[data-finder-book]');
			if (opt && book && opt.getAttribute('data-book')) book.setAttribute('href', opt.getAttribute('data-book'));
		});
	}

	/* Contact form in preview mode: show the success message without sending */
	if (BC.preview) {
		document.querySelectorAll('form.form').forEach(function (form) {
			form.addEventListener('submit', function (e) {
				e.preventDefault();
				var n = document.createElement('div');
				n.className = 'notice notice--success';
				n.textContent = T.formOk + ' (' + T.preview + ')';
				form.parentNode.insertBefore(n, form);
				form.reset();
				n.scrollIntoView({ behavior: 'smooth', block: 'center' });
			});
		});
	}

	/* ---------------------------------------------------------------------
	 * Booking wizard
	 * ------------------------------------------------------------------- */
	var form = document.querySelector('[data-booking]');
	if (form) {
		var step = 1;
		var started = Date.now();
		var steps = form.querySelectorAll('.bk-step');
		var btnNext = form.querySelector('[data-bk-next]');
		var btnBack = form.querySelector('[data-bk-back]');
		var btnSubmit = form.querySelector('[data-bk-submit]');
		var errBox = form.querySelector('[data-bk-error]');
		var slotsBox = form.querySelector('[data-slots]');
		var monthLabel = form.querySelector('[data-cal-month]');
		var grid = form.querySelector('[data-cal-grid]');
		var sum = function (key, val) { var el = document.querySelector('[data-sum="' + key + '"]'); if (el) el.textContent = val || '—'; };
		var val = function (name) { var el = form.querySelector('[name="' + name + '"]:checked') || form.querySelector('[name="' + name + '"]'); return el ? el.value : ''; };
		if (BC.preview) cfg.today = ymd(new Date());
		var minDay = parseYmd(cfg.today || ymd(new Date()));
		var maxDay = new Date(minDay.getTime()); maxDay.setDate(maxDay.getDate() + (cfg.ahead || 45));
		var viewMonth = new Date(minDay.getFullYear(), minDay.getMonth(), 1);

		var valid = function (s) {
			if (s === 1) return !!val('service');
			if (s === 2) return !!form.querySelector('[name="mode"]:checked');
			if (s === 3) return !!form.date.value && !!form.time.value;
			if (s === 4) return form.name.value.trim().length > 1 && form.phone.value.replace(/\D/g, '').length >= 7 && form.consent.checked && (!form.email.value || /.+@.+\..+/.test(form.email.value));
			return false;
		};
		var refresh = function () {
			btnNext.disabled = !valid(step);
			btnSubmit.disabled = !valid(4);
		};
		var go = function (s) {
			step = s;
			steps.forEach(function (el) { el.classList.toggle('is-active', +el.getAttribute('data-step') === s); });
			document.querySelectorAll('[data-stepper]').forEach(function (el) {
				var n = +el.getAttribute('data-stepper');
				el.classList.toggle('is-active', n === s);
				el.classList.toggle('is-done', n < s);
			});
			btnBack.hidden = s === 1;
			btnNext.hidden = s === 4;
			btnSubmit.hidden = s !== 4;
			errBox.hidden = true;
			refresh();
			var top = form.getBoundingClientRect().top + window.scrollY - 110;
			if (window.scrollY > top) window.scrollTo({ top: top, behavior: 'smooth' });
		};

		var applyModes = function () {
			var svc = form.querySelector('[name="service"]:checked');
			if (!svc) return;
			sum('service', svc.getAttribute('data-label'));
			var allowed = svc.getAttribute('data-modes').split(',');
			form.querySelectorAll('[data-mode]').forEach(function (lab) {
				var ok = allowed.indexOf(lab.getAttribute('data-mode')) !== -1;
				lab.hidden = !ok;
				var input = lab.querySelector('input');
				if (!ok && input.checked) { input.checked = false; sum('mode', ''); }
			});
			if (allowed.length === 1) {
				var only = form.querySelector('[data-mode="' + allowed[0] + '"] input');
				only.checked = true;
				sum('mode', only.getAttribute('data-label'));
			}
			return allowed.length;
		};

		form.addEventListener('change', function (e) {
			if (e.target.name === 'service') {
				var count = applyModes();
				if (step === 1) setTimeout(function () { go(count === 1 ? 3 : 2); }, 220);
			}
			if (e.target.name === 'mode') {
				sum('mode', e.target.getAttribute('data-label'));
				if (step === 2) setTimeout(function () { go(3); }, 220);
			}
			refresh();
		});
		form.addEventListener('input', refresh);
		btnNext.addEventListener('click', function () { if (valid(step)) go(step + 1); });
		btnBack.addEventListener('click', function () { go(Math.max(1, step - 1)); });

		/* Calendar */
		var drawCalendar = function () {
			monthLabel.textContent = cap(viewMonth.toLocaleDateString(lang, { month: 'long', year: 'numeric' }));
			grid.innerHTML = '';
			var first = new Date(viewMonth.getTime());
			var startDow = (first.getDay() + 6) % 7; // Monday first.
			for (var w = 0; w < 7; w++) {
				var head = document.createElement('span');
				head.className = 'cal__dow';
				head.textContent = new Date(2024, 0, 1 + w).toLocaleDateString(lang, { weekday: 'narrow' });
				grid.appendChild(head);
			}
			for (var i = 0; i < startDow; i++) grid.appendChild(document.createElement('span'));
			var d = new Date(first.getTime());
			while (d.getMonth() === viewMonth.getMonth()) {
				var b = document.createElement('button');
				b.type = 'button';
				b.className = 'cal__day';
				b.textContent = d.getDate();
				var key = ymd(d);
				b.setAttribute('data-date', key);
				b.setAttribute('aria-label', fmtDate(d));
				var openDay = d >= minDay && d <= maxDay && hoursFor(d);
				if (!openDay) b.disabled = true;
				if (key === cfg.today) b.classList.add('is-today');
				if (form.date.value === key) b.classList.add('is-selected');
				grid.appendChild(b);
				d.setDate(d.getDate() + 1);
			}
			form.querySelector('[data-cal-prev]').disabled = viewMonth <= new Date(minDay.getFullYear(), minDay.getMonth(), 1);
			form.querySelector('[data-cal-next]').disabled = new Date(viewMonth.getFullYear(), viewMonth.getMonth() + 1, 1) > maxDay;
		};
		form.querySelector('[data-cal-prev]').addEventListener('click', function () { viewMonth.setMonth(viewMonth.getMonth() - 1); drawCalendar(); });
		form.querySelector('[data-cal-next]').addEventListener('click', function () { viewMonth.setMonth(viewMonth.getMonth() + 1); drawCalendar(); });

		// Slots computed in the browser (used in preview mode or if the API is unreachable).
		var localSlots = function (date) {
			var d = parseYmd(date), h = hoursFor(d), out = [];
			if (!h) return out;
			var earliest = officeNow().getTime() + (cfg.notice || 0) * 3600000;
			for (var m = toMin(h[0]); m + cfg.slot <= toMin(h[1]); m += cfg.slot) {
				var t = pad(Math.floor(m / 60)) + ':' + pad(m % 60);
				var when = new Date(d.getFullYear(), d.getMonth(), d.getDate(), Math.floor(m / 60), m % 60).getTime();
				out.push({ t: t, available: when >= earliest });
			}
			return out;
		};

		var renderSlots = function (date, slots) {
			slotsBox.innerHTML = '';
			var title = document.createElement('p');
			title.className = 'slots__date';
			title.textContent = fmtDate(parseYmd(date));
			slotsBox.appendChild(title);
			var avail = slots.filter(function (s) { return s.available; });
			if (!avail.length) {
				var p = document.createElement('p');
				p.className = 'slots__none';
				p.textContent = T.noSlots;
				slotsBox.appendChild(p);
				return;
			}
			[[T.morning, function (s) { return toMin(s.t) < 720; }], [T.afternoon, function (s) { return toMin(s.t) >= 720; }]].forEach(function (g) {
				var list = slots.filter(g[1]);
				if (!list.length) return;
				var lab = document.createElement('p');
				lab.className = 'slots__group';
				lab.textContent = g[0];
				slotsBox.appendChild(lab);
				var wrap = document.createElement('div');
				wrap.className = 'slots__grid';
				list.forEach(function (s) {
					var b = document.createElement('button');
					b.type = 'button';
					b.className = 'slot' + (form.time.value === s.t && form.date.value === date ? ' is-selected' : '');
					b.textContent = fmtTime(s.t);
					b.disabled = !s.available;
					b.setAttribute('data-time', s.t);
					wrap.appendChild(b);
				});
				slotsBox.appendChild(wrap);
			});
		};

		var loadSlots = function (date) {
			slotsBox.innerHTML = '<p class="slots__loading"><span class="spinner"></span>' + T.loading + '</p>';
			if (BC.preview || !window.fetch) { renderSlots(date, localSlots(date)); return; }
			fetch(BC.api + 'slots?date=' + date, { headers: { Accept: 'application/json' } })
				.then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
				.then(function (data) { renderSlots(date, data.slots || []); })
				.catch(function () { renderSlots(date, localSlots(date)); });
		};

		grid.addEventListener('click', function (e) {
			var b = e.target.closest('.cal__day');
			if (!b || b.disabled) return;
			form.date.value = b.getAttribute('data-date');
			form.time.value = '';
			sum('when', '');
			grid.querySelectorAll('.is-selected').forEach(function (x) { x.classList.remove('is-selected'); });
			b.classList.add('is-selected');
			loadSlots(form.date.value);
			refresh();
		});
		slotsBox.addEventListener('click', function (e) {
			var b = e.target.closest('.slot');
			if (!b || b.disabled) return;
			form.time.value = b.getAttribute('data-time');
			slotsBox.querySelectorAll('.slot.is-selected').forEach(function (x) { x.classList.remove('is-selected'); });
			b.classList.add('is-selected');
			sum('when', fmtDate(parseYmd(form.date.value), { weekday: 'short', month: 'short', day: 'numeric' }) + ' · ' + fmtTime(form.time.value));
			refresh();
		});

		/* Submit */
		var showDone = function (res) {
			var start = res.start, end = res.end;
			var title = 'Benecorp · ' + (form.querySelector('[name="service"]:checked') || {}).getAttribute('data-label');
			var where = (form.querySelector('[name="mode"]:checked') || {}).getAttribute('data-label');
			form.querySelectorAll('.bk-step, [data-bk-nav], .stepper').forEach(function (el) { el.hidden = true; el.classList.remove('is-active'); });
			var done = form.querySelector('[data-bk-done]');
			done.hidden = false;
			done.querySelector('[data-bk-ref]').textContent = res.ref;
			done.querySelector('[data-bk-done-when]').textContent = fmtDate(parseYmd(form.date.value), { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' }) + ' · ' + fmtTime(form.time.value) + ' · ' + where;
			if (res.preview) {
				var pv = done.querySelector('[data-bk-preview]');
				pv.textContent = T.preview;
				pv.hidden = false;
			}
			done.querySelector('[data-bk-gcal]').href = 'https://calendar.google.com/calendar/render?action=TEMPLATE&text=' + encodeURIComponent(title) + '&dates=' + start + '/' + end + '&details=' + encodeURIComponent(where + ' · ' + res.ref);
			var ics = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Benecorp//Booking//EN', 'BEGIN:VEVENT', 'UID:' + res.ref + '@benecorp', 'DTSTAMP:' + start, 'DTSTART:' + start, 'DTEND:' + end, 'SUMMARY:' + title, 'DESCRIPTION:' + where + ' - ' + res.ref, 'END:VEVENT', 'END:VCALENDAR'].join('\r\n');
			done.querySelector('[data-bk-ics]').href = 'data:text/calendar;charset=utf-8,' + encodeURIComponent(ics);
			window.scrollTo({ top: form.getBoundingClientRect().top + window.scrollY - 120, behavior: 'smooth' });
		};
		var utcStamp = function (date, time, addMin) {
			var p = date.split('-'), t = time.split(':');
			var d = new Date(+p[0], +p[1] - 1, +p[2], +t[0], +t[1] + (addMin || 0));
			return d.toISOString().replace(/[-:]/g, '').replace(/\.\d{3}/, '');
		};

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!valid(4)) return;
			btnSubmit.disabled = true;
			btnSubmit.textContent = T.sending;
			var payload = {
				service: val('service'), mode: val('mode'), date: form.date.value, time: form.time.value,
				name: form.name.value, phone: form.phone.value, email: form.email.value, lang: val('lang'),
				notes: form.notes.value, consent: form.consent.checked ? 1 : 0, website: form.website.value, started: started
			};
			if (BC.preview) {
				setTimeout(function () {
					showDone({ ok: true, preview: true, ref: 'DEMO' + Math.floor(Math.random() * 90 + 10), start: utcStamp(payload.date, payload.time), end: utcStamp(payload.date, payload.time, cfg.slot) });
				}, 700);
				return;
			}
			fetch(BC.api + 'appointments', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) })
				.then(function (r) { return r.json().then(function (j) { return { status: r.status, body: j }; }); })
				.then(function (res) {
					if (res.body && res.body.ok) { showDone(res.body); return; }
					throw res;
				})
				.catch(function (res) {
					btnSubmit.disabled = false;
					btnSubmit.textContent = T.confirm;
					errBox.textContent = res && res.status === 409 ? T.errTaken : T.err;
					errBox.hidden = false;
					if (res && res.status === 409) { go(3); loadSlots(form.date.value); }
				});
		});

		drawCalendar();
		var hashSvc = (location.hash.match(/service=([a-z-]+)/) || [])[1];
		if (hashSvc) {
			var pre = form.querySelector('[name="service"][value="' + hashSvc + '"]');
			if (pre) { pre.checked = true; form.setAttribute('data-preselected', '1'); }
		}
		var initial = applyModes();
		if (form.hasAttribute('data-preselected')) go(initial === 1 ? 3 : 2); else go(1);
	}

	/* ---------------------------------------------------------------------
	 * Tool: Marketplace savings estimator
	 * ------------------------------------------------------------------- */
	document.querySelectorAll('[data-tool-subsidy]').forEach(function (tool) {
		var hh = tool.querySelector('[name="household"]');
		var income = tool.querySelector('[name="income"]');
		var range = tool.querySelector('[name="income_range"]');
		var money = function (n) { return Math.round(n).toLocaleString('en-US'); };
		var calc = function () {
			var n = Math.max(1, Math.min(10, parseInt(hh.value, 10) || 1));
			var inc = parseInt(String(income.value).replace(/\D/g, ''), 10) || 0;
			var fpl = 15650 + 5500 * (n - 1); // 2025 HHS guidelines, 48 contiguous states.
			var pct = Math.round((inc / fpl) * 100);
			tool.querySelector('[data-fpl]').textContent = pct + '%';
			tool.querySelector('[data-marker]').style.left = Math.min(100, pct / 5) + '%';
			var band = pct < 100 ? 'gap' : pct <= 150 ? 'csr1' : pct <= 250 ? 'csr2' : pct <= 400 ? 'ptc' : 'high';
			tool.querySelectorAll('[data-band]').forEach(function (b) { b.hidden = b.getAttribute('data-band') !== band; });
		};
		tool.addEventListener('click', function (e) {
			var b = e.target.closest('[data-hh]');
			if (!b) return;
			hh.value = Math.max(1, Math.min(10, (parseInt(hh.value, 10) || 1) + +b.getAttribute('data-hh')));
			calc();
		});
		hh.addEventListener('input', calc);
		income.addEventListener('input', function () {
			var v = parseInt(income.value.replace(/\D/g, ''), 10) || 0;
			income.value = v ? money(v) : '';
			range.value = Math.min(200000, v);
			calc();
		});
		range.addEventListener('input', function () { income.value = money(range.value); calc(); });
		calc();
	});

	/* ---------------------------------------------------------------------
	 * Tool: Medicare Initial Enrollment Period
	 * ------------------------------------------------------------------- */
	document.querySelectorAll('[data-tool-medicare]').forEach(function (tool) {
		var input = tool.querySelector('[name="birth"]');
		var monthsBox = tool.querySelector('[data-months]');
		var calc = function () {
			if (!input.value) return;
			var b = parseYmd(input.value);
			var turn65 = new Date(b.getFullYear() + 65, b.getMonth(), b.getDate());
			// Born on the 1st: Medicare treats you as turning 65 the month before.
			var anchor = new Date(turn65.getFullYear(), turn65.getMonth() - (b.getDate() === 1 ? 1 : 0), 1);
			var start = new Date(anchor.getFullYear(), anchor.getMonth() - 3, 1);
			var end = new Date(anchor.getFullYear(), anchor.getMonth() + 4, 0);
			var long = { month: 'long', day: 'numeric', year: 'numeric' };
			tool.querySelector('[data-m65]').textContent = turn65.toLocaleDateString(lang, long);
			tool.querySelector('[data-miep]').textContent = start.toLocaleDateString(lang, long) + ' – ' + end.toLocaleDateString(lang, long);
			tool.querySelector('[data-mcov]').textContent = anchor.toLocaleDateString(lang, long);
			monthsBox.innerHTML = '';
			for (var i = -3; i <= 3; i++) {
				var m = new Date(anchor.getFullYear(), anchor.getMonth() + i, 1);
				var cell = document.createElement('span');
				cell.className = 'months__cell ' + (i < 0 ? 'is-before' : i === 0 ? 'is-bday' : 'is-after');
				cell.innerHTML = '<b>' + m.toLocaleDateString(lang, { month: 'short' }) + '</b><small>' + m.getFullYear() + '</small>';
				cell.style.animationDelay = (i + 3) * 50 + 'ms';
				monthsBox.appendChild(cell);
			}
			var today = parseYmd(ymd(officeNow()));
			var msg, days;
			if (today < start) {
				days = Math.round((start - today) / 86400000);
				msg = days > 120 ? T.far.replace('%d', Math.round(days / 30.4)) : T.before.replace('%d', days);
			} else if (today <= end) {
				days = Math.round((end - today) / 86400000);
				msg = T.open.replace('%d', days);
			} else {
				msg = T.after;
			}
			var st = tool.querySelector('[data-mstatus]');
			st.textContent = msg;
			st.className = 'tool__status ' + (today >= start && today <= end ? 'is-open' : '');
		};
		input.addEventListener('change', calc);
		input.addEventListener('input', calc);
		calc();
	});
})();

/* =========================================================================
 * Trust sections, video and quick quote
 * ====================================================================== */
(function () {
	'use strict';
	var BC = window.BC || {};
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* Animated counters ---------------------------------------------------- */
	var counters = document.querySelectorAll('[data-count]');
	var run = function (el) {
		var end = parseInt(el.getAttribute('data-count'), 10) || 0;
		if (reduce || end < 2) { el.textContent = end.toLocaleString('en-US'); return; }
		var t0 = null;
		var step = function (t) {
			if (!t0) t0 = t;
			var p = Math.min(1, (t - t0) / 1400);
			el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))).toLocaleString('en-US');
			if (p < 1) requestAnimationFrame(step);
		};
		requestAnimationFrame(step);
	};
	if (counters.length && 'IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (e.isIntersecting) { run(e.target); io.unobserve(e.target); }
			});
		}, { threshold: 0.6 });
		counters.forEach(function (el) { io.observe(el); });
	}

	/* Reviews carousel ----------------------------------------------------- */
	document.querySelectorAll('[data-reviews]').forEach(function (box) {
		var track = box.querySelector('[data-reviews-track]');
		if (!track) return;
		var by = function (dir) {
			var card = track.querySelector('.review');
			var w = card ? card.getBoundingClientRect().width + 20 : track.clientWidth;
			var max = track.scrollWidth - track.clientWidth - 4;
			if (dir > 0 && track.scrollLeft >= max) track.scrollTo({ left: 0, behavior: 'smooth' });
			else track.scrollBy({ left: dir * w, behavior: 'smooth' });
		};
		box.querySelector('[data-reviews-prev]').addEventListener('click', function () { by(-1); });
		box.querySelector('[data-reviews-next]').addEventListener('click', function () { by(1); });
		if (!reduce) {
			var timer = setInterval(function () { by(1); }, 6000);
			['pointerenter', 'focusin', 'touchstart'].forEach(function (ev) {
				box.addEventListener(ev, function () { clearInterval(timer); }, { passive: true });
			});
		}
	});

	/* Video modal ---------------------------------------------------------- */
	var modal = document.querySelector('[data-video-modal]');
	if (modal) {
		var frame = modal.querySelector('[data-video-frame]');
		var close = function () { modal.hidden = true; frame.innerHTML = ''; document.body.style.overflow = ''; };
		document.addEventListener('click', function (e) {
			var btn = e.target.closest('[data-video]');
			if (btn) {
				var src = btn.getAttribute('data-video');
				frame.innerHTML = '';
				if (src) {
					var f = document.createElement('iframe');
					f.src = src;
					f.allow = 'autoplay; encrypted-media; picture-in-picture';
					f.allowFullscreen = true;
					f.title = btn.textContent.trim();
					frame.appendChild(f);
				} else {
					var p = document.createElement('p');
					p.className = 'video-modal__soon';
					p.textContent = btn.getAttribute('data-video-soon');
					frame.appendChild(p);
				}
				modal.hidden = false;
				document.body.style.overflow = 'hidden';
				modal.querySelector('[data-video-close]').focus();
				return;
			}
			if (e.target === modal || e.target.closest('[data-video-close]')) close();
		});
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) close(); });
	}

	/* Quick quote ---------------------------------------------------------- */
	var form = document.querySelector('[data-quote]');
	if (!form) return;
	var started = Date.now();
	var step = 1;
	var next = form.querySelector('[data-q-next]');
	var back = form.querySelector('[data-q-back]');
	var submit = form.querySelector('[data-q-submit]');
	var errBox = form.querySelector('[data-q-error]');
	var val = function (n) {
		var el = form.querySelector('[name="' + n + '"]:checked') || form.querySelector('[name="' + n + '"]:not([type="radio"])');
		return el ? String(el.value).trim() : '';
	};
	var type = function () { return val('type'); };

	var applyType = function () {
		var t = type();
		form.querySelectorAll('[data-for]').forEach(function (f) {
			f.hidden = f.getAttribute('data-for').split(' ').indexOf(t) === -1;
		});
	};
	var mark = function (name, bad) {
		var el = form.querySelector('[name="' + name + '"]');
		var field = el && el.closest('.field');
		if (field) field.classList.toggle('is-invalid', bad);
		return bad;
	};
	var valid = function (s, show) {
		if (s === 1) return !!type();
		if (s === 2) {
			var bad = !/^\d{5}$/.test(val('zip'));
			if (show) mark('zip', bad);
			return !bad;
		}
		var b1 = !val('name');
		var b2 = val('phone').replace(/\D/g, '').length < 10;
		var em = val('email');
		var b3 = !!em && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(em);
		var b4 = !form.querySelector('[name="consent"]').checked;
		if (show) { mark('name', b1); mark('phone', b2); mark('email', b3); form.querySelector('.checkbox').classList.toggle('is-invalid', b4); }
		return !(b1 || b2 || b3 || b4);
	};
	var go = function (s) {
		step = s;
		form.querySelectorAll('[data-q-step]').forEach(function (f) { f.classList.toggle('is-active', +f.getAttribute('data-q-step') === s); });
		form.querySelectorAll('[data-q-stepper]').forEach(function (li) {
			var n = +li.getAttribute('data-q-stepper');
			li.classList.toggle('is-active', n === s);
			li.classList.toggle('is-done', n < s);
		});
		back.hidden = s === 1;
		next.hidden = s === 3;
		submit.hidden = s !== 3;
		next.disabled = s === 1 && !type();
		errBox.hidden = true;
		if (s === 2) applyType();
		var top = form.getBoundingClientRect().top + window.scrollY - 120;
		if (window.scrollY > top) window.scrollTo({ top: top, behavior: 'smooth' });
	};

	form.addEventListener('change', function (e) {
		if (e.target.name === 'type') {
			next.disabled = false;
			applyType();
			if (step === 1) setTimeout(function () { go(2); }, 220);
		}
	});
	var income = form.querySelector('[name="income"]');
	income.addEventListener('input', function () {
		var v = parseInt(income.value.replace(/\D/g, ''), 10) || 0;
		income.value = v ? v.toLocaleString('en-US') : '';
	});
	form.querySelector('[name="zip"]').addEventListener('input', function (e) { e.target.value = e.target.value.replace(/\D/g, '').slice(0, 5); });

	next.addEventListener('click', function () {
		if (!valid(step, true)) { errBox.textContent = form.getAttribute('data-err'); errBox.hidden = false; return; }
		go(step + 1);
	});
	back.addEventListener('click', function () { go(step - 1); });

	var insight = function () {
		var t = type();
		var key = t;
		if (t === 'individual') {
			var n = Math.max(1, parseInt(val('household'), 10) || 1);
			var inc = parseInt(val('income').replace(/\D/g, ''), 10) || 0;
			if (!inc) key = '';
			else {
				var pct = Math.round((inc / (15650 + 5500 * (n - 1))) * 100); // 2025 HHS guidelines.
				key = 'band-' + (pct < 100 ? 'gap' : pct <= 150 ? 'csr1' : pct <= 250 ? 'csr2' : pct <= 400 ? 'ptc' : 'high');
			}
		} else if (t === 'medicare') {
			var age = parseInt(val('age'), 10) || 0;
			key = age >= 64 && age <= 65 ? 'medicare-65' : 'medicare';
		}
		var box = form.querySelector('[data-q-insight]');
		var any = false;
		box.querySelectorAll('[data-insight]').forEach(function (d) {
			d.hidden = d.getAttribute('data-insight') !== key;
			any = any || !d.hidden;
		});
		box.hidden = !any;
	};

	var done = function (ref, preview) {
		form.querySelectorAll('[data-q-step], .stepper, [data-q-nav], [data-q-error]').forEach(function (el) { el.hidden = true; });
		form.querySelector('[data-q-ref]').textContent = ref;
		form.querySelector('[data-q-preview]').hidden = !preview;
		insight();
		form.querySelector('[data-q-done]').hidden = false;
		form.scrollIntoView({ behavior: 'smooth', block: 'start' });
	};

	form.addEventListener('submit', function (e) {
		e.preventDefault();
		if (!valid(3, true)) { errBox.textContent = form.getAttribute('data-err'); errBox.hidden = false; return; }
		var payload = {
			type: type(), zip: val('zip'), age: val('age'), household: val('household'), income: val('income'),
			employees: val('employees'), amount: val('amount'), current: val('current'), name: val('name'),
			phone: val('phone'), email: val('email'), best_time: val('best_time'), lang: val('lang'),
			consent: 1, website: val('website'), started: started
		};
		if (BC.preview || !window.fetch) {
			done('Q' + Math.random().toString(36).slice(2, 7).toUpperCase(), true);
			return;
		}
		var label = submit.innerHTML;
		submit.disabled = true;
		submit.textContent = form.getAttribute('data-sending');
		fetch(BC.api + 'quotes', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (res && res.ok) { done(res.ref, false); return; }
				throw new Error('fail');
			})
			.catch(function () {
				errBox.textContent = form.getAttribute('data-err-server');
				errBox.hidden = false;
				submit.disabled = false;
				submit.innerHTML = label;
			});
	});

	if (type()) { applyType(); go(2); } else go(1);
})();
