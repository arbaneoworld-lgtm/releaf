/*
 * Re-Leaf AP landing — progressive enhancement. The page is fully readable
 * without JS; the form needs JS to submit (token + async POST).
 * No personal data is ever sent to analytics.
 */
(function () {
	'use strict';

	var root = document.getElementById('releaf-ap');
	if (!root) return;
	root.classList.add('rl-js');

	var CFG = window.RELEAF_AP || { mode: 'preview' };
	var ATTR_KEY = 'releaf_ap_attr';

	/* ---------- Analytics (GA4 via existing gtag / GTM only) ---------- */
	function track(name, params) {
		params = params || {};
		params.target_state = 'Andhra Pradesh';
		params.product_interest = 'Bioseptic Tank';
		if (typeof window.gtag === 'function') {
			window.gtag('event', name, params);
		} else if (Array.isArray(window.dataLayer)) {
			var o = { event: name };
			for (var k in params) o[k] = params[k];
			window.dataLayer.push(o);
		}
	}

	root.addEventListener('click', function (e) {
		var a = e.target.closest('[data-rl-event]');
		if (a) track(a.getAttribute('data-rl-event'), { link_location: a.closest('.rl-sticky') ? 'sticky_bar' : 'page' });
	});

	/* ---------- Anchor CTAs: smooth scroll + focus the form ---------- */
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	root.addEventListener('click', function (e) {
		var a = e.target.closest('[data-rl-anchor]');
		if (!a) return;
		var target = document.getElementById('quote');
		if (!target) return;
		e.preventDefault();
		target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
		var first = target.querySelector('input:not([type=hidden]):not([tabindex="-1"])');
		window.setTimeout(function () { (first || target).focus({ preventScroll: true }); }, reduce ? 0 : 450);
		if (history.replaceState) history.replaceState(null, '', '#quote');
	});

	/* ---------- Attribution: first-touch per browser session ---------- */
	function readAttr() {
		var stored = {};
		try { stored = JSON.parse(sessionStorage.getItem(ATTR_KEY) || '{}') || {}; } catch (err) { stored = {}; }
		var q = new URLSearchParams(window.location.search);
		var keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'fbclid'];
		var fromUrl = keys.some(function (k) { return q.get(k); });
		if (fromUrl || !stored.landing_url) {
			keys.forEach(function (k) { if (q.get(k)) stored[k] = q.get(k).slice(0, 300); });
			stored.landing_url = stored.landing_url || (location.origin + location.pathname + location.search).slice(0, 500);
			stored.referrer = stored.referrer || (document.referrer || '').slice(0, 500);
			try { sessionStorage.setItem(ATTR_KEY, JSON.stringify(stored)); } catch (err) { /* storage blocked */ }
		}
		return stored;
	}

	var form = root.querySelector('[data-rl-form]');
	if (!form) return;
	var attr = readAttr();
	form.querySelectorAll('[data-rl-attr]').forEach(function (el) {
		if (attr[el.name]) el.value = attr[el.name];
	});

	/* ---------- Validation (mirrors server rules) ---------- */
	function normPhone(raw) {
		var s = String(raw || '').replace(/[\s\-().]/g, '');
		if (!/^\+?[0-9]+$/.test(s)) return false;
		var plus = s.charAt(0) === '+';
		var d = s.replace(/^\+/, '');
		var m;
		if (!plus) {
			if ((m = d.match(/^0?([6-9][0-9]{9})$/))) return '+91' + m[1];
			if ((m = d.match(/^91([6-9][0-9]{9})$/))) return '+91' + m[1];
			if (d.indexOf('00') === 0) { d = d.slice(2); } else { return false; }
		}
		if (d.indexOf('91') === 0) return /^91[6-9][0-9]{9}$/.test(d) ? '+' + d : false;
		return /^[1-9][0-9]{7,14}$/.test(d) ? '+' + d : false;
	}

	var rules = {
		name: function (v) { return v.trim().length >= 2 ? '' : 'Please enter your name.'; },
		mobile: function (v) { return normPhone(v) ? '' : 'Please enter a valid mobile number, e.g. 98765 43210 or +91 98765 43210.'; },
		location: function (v) { return v.trim().length >= 3 ? '' : 'Please enter the project city or pin code.'; },
		project_type: function (v) { return v ? '' : 'Please choose a project type.'; },
		capacity: function (v) { return v ? '' : 'Please choose the required capacity (or “Not sure yet”).'; },
		consent: function (v, el) { return el.checked ? '' : 'Please agree to be contacted so we can respond to your enquiry.'; }
	};

	function setError(name, msg) {
		var el = form.elements[name];
		var out = form.querySelector('[data-err-for="' + name + '"]');
		if (out) out.textContent = msg || '';
		if (el) {
			if (msg) el.setAttribute('aria-invalid', 'true');
			else el.removeAttribute('aria-invalid');
		}
	}

	function validateField(name) {
		var el = form.elements[name];
		if (!el || !rules[name]) return '';
		var msg = rules[name](el.value, el);
		setError(name, msg);
		return msg;
	}

	Object.keys(rules).forEach(function (name) {
		var el = form.elements[name];
		if (!el) return;
		el.addEventListener('blur', function () { if (el.value || el.type === 'checkbox') validateField(name); });
		el.addEventListener('change', function () { if (el.getAttribute('aria-invalid')) validateField(name); });
		el.addEventListener('input', function () { if (el.getAttribute('aria-invalid')) validateField(name); });
	});

	var status = form.querySelector('[data-rl-status]');
	var btn = form.querySelector('[data-rl-submit]');
	var label = btn.querySelector('.rl-btn__label');
	var originalLabel = label.textContent;

	function showStatus(kind, msg) {
		status.hidden = false;
		status.className = 'rl-status is-' + kind;
		status.textContent = msg;
		status.focus();
	}
	function setLoading(on) {
		btn.disabled = on;
		btn.classList.toggle('is-loading', on);
		btn.setAttribute('aria-busy', on ? 'true' : 'false');
		label.textContent = on ? 'Sending…' : originalLabel;
	}

	/* ---------- Token: fetched on first interaction (cache-safe) ---------- */
	var token = null;
	var tokenPromise = null;
	function getToken(force) {
		if (CFG.mode !== 'live') return Promise.resolve(null);
		if (token && !force) return Promise.resolve(token);
		if (tokenPromise && !force) return tokenPromise;
		tokenPromise = fetch(CFG.tokenUrl, { credentials: 'same-origin', cache: 'no-store' })
			.then(function (r) { if (!r.ok) throw new Error('token'); return r.json(); })
			.then(function (t) { token = t; return t; })
			.catch(function () { tokenPromise = null; return null; });
		return tokenPromise;
	}
	form.addEventListener('focusin', function () { getToken(false); }, { once: true });

	var submitted = false;

	form.addEventListener('submit', function (e) {
		e.preventDefault();
		if (btn.disabled || submitted) return;

		var firstBad = null;
		Object.keys(rules).forEach(function (name) {
			if (validateField(name) && !firstBad) firstBad = form.elements[name];
		});
		if (firstBad) {
			showStatus('error', 'Please correct the highlighted fields.');
			firstBad.focus();
			return;
		}

		if (form.getAttribute('data-mode') !== 'live' || CFG.mode !== 'live') {
			showStatus('error', 'Preview only: this form is not connected, so nothing was sent. Your details were not stored.');
			return;
		}

		setLoading(true);
		send(false, false);
	});

	function send(isRetry, freshToken) {
		getToken(freshToken).then(function (t) {
			if (!t) throw { message: 'We could not reach the server. Please check your connection and try again, or call or WhatsApp us.' };
			var fd = new FormData(form);
			fd.set('mobile', normPhone(fd.get('mobile')) || fd.get('mobile'));
			fd.set('_rl_nonce', t.nonce);
			fd.set('_rl_ts', t.ts);
			return fetch(CFG.submitUrl, { method: 'POST', body: fd, credentials: 'same-origin', cache: 'no-store' })
				.then(function (r) {
					return r.json().catch(function () { return {}; }).then(function (body) { return { status: r.status, body: body }; });
				});
		}).then(function (res) {
			var b = res.body || {};
			if (res.status === 201 && b.code === 'ok') {
				submitted = true;
				track('generate_lead', { form_id: 'releaf_ap_quote' });
				form.querySelectorAll('input:not([type=hidden]), select, textarea, button').forEach(function (el) { el.disabled = true; });
				showStatus('success', b.message);
				setLoading(false);
				btn.disabled = true;
				label.textContent = 'Enquiry sent';
				return;
			}
			if (res.status === 403 && b.code === 'expired' && !isRetry) { send(true, true); return; }
			if (res.status === 400 && b.code === 'too_fast' && !isRetry) {
				window.setTimeout(function () { send(true, false); }, 3200);
				return;
			}
			if (b.errors) Object.keys(b.errors).forEach(function (k) { setError(k, b.errors[k]); });
			setLoading(false);
			showStatus('error', b.message || 'Something went wrong. Please try again, or call or WhatsApp us.');
		}).catch(function (err) {
			setLoading(false);
			showStatus('error', (err && err.message) || 'Network error. Please try again, or call or WhatsApp us.');
		});
	}

	/* ---------- Sticky bar never covers the form or keyboard focus ---------- */
	var sticky = root.querySelector('[data-rl-sticky]');
	var quote = document.getElementById('quote');
	if (sticky && quote) {
		var formVisible = false, fieldFocused = false;
		var update = function () { sticky.classList.toggle('is-hidden', formVisible || fieldFocused); };
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				formVisible = entries[0].isIntersecting; update();
			}, { threshold: 0.05 }).observe(quote);
		}
		root.addEventListener('focusin', function (e) { fieldFocused = /^(INPUT|SELECT|TEXTAREA)$/.test(e.target.tagName); update(); });
		root.addEventListener('focusout', function () { fieldFocused = false; update(); });
	}

	/* ---------- Subtle reveal (skipped for reduced motion) ---------- */
	if (!reduce && 'IntersectionObserver' in window) {
		var els = root.querySelectorAll('.rl-app, .rl-steps li, .rl-tech__side, .rl-final__panel');
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
		}, { rootMargin: '0px 0px -40px 0px' });
		els.forEach(function (el) { el.classList.add('rl-reveal'); io.observe(el); });
	}
})();
