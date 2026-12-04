/* Фирменная админка WCS: разделы, несохранённые изменения, уведомление, мастер. Образец — WCS Speed 0.11.0.
   Данные страницы: window.wcsuiData = { start: "overview" }. */
(function () {
	'use strict';
	var root = document.querySelector('.wcsui');
	if (!root) return;
	var data = window.wcsuiData || {};

	/* ---- Разделы ---- */
	var panels = root.querySelectorAll('[data-wcsui-panel]');
	var links = root.querySelectorAll('[data-wcsui-tab]');
	function show(tab) {
		var found = false;
		panels.forEach(function (p) {
			var on = p.getAttribute('data-wcsui-panel') === tab;
			p.classList.toggle('is-active', on);
			if (on) found = true;
		});
		if (!found) return show('overview');
		links.forEach(function (a) {
			a.classList.toggle('is-active', a.getAttribute('data-wcsui-tab') === tab);
		});
	}
	function fromHash() {
		var h = (location.hash || '').replace('#', '');
		show(h || data.start || 'overview');
	}
	window.addEventListener('hashchange', fromHash);
	root.addEventListener('click', function (e) {
		var go = e.target.closest('[data-wcsui-go]');
		if (go) {
			e.preventDefault();
			location.hash = go.getAttribute('data-wcsui-go');
		}
	});
	fromHash();

	/* ---- Несохранённые изменения ---- */
	var dirty = 0;
	root.querySelectorAll('[data-wcsui-form]').forEach(function (form) {
		form.addEventListener('input', function () {
			if (!form.classList.contains('is-dirty')) {
				form.classList.add('is-dirty');
				dirty++;
			}
		});
		form.addEventListener('submit', function () {
			dirty = 0;
		});
	});
	window.addEventListener('beforeunload', function (e) {
		if (dirty) {
			e.preventDefault();
			e.returnValue = '';
		}
	});

	/* ---- Уведомление ---- */
	var toast = root.querySelector('[data-wcsui-toast]');
	if (toast) {
		toast.querySelector('button').addEventListener('click', function () {
			toast.remove();
		});
	}

	/* ---- Мастер ---- */
	var wiz = root.querySelector('[data-wcsui-wizard]');
	if (wiz) {
		var steps = wiz.querySelectorAll('[data-wcsui-step]');
		var navs = wiz.querySelectorAll('[data-wcsui-stepnav]');
		var prev = wiz.querySelector('[data-wcsui-prev]');
		var next = wiz.querySelector('[data-wcsui-next]');
		var apply = wiz.querySelector('[data-wcsui-apply]');
		var cur = 0;
		var labels = {
			cache: 'Кеш страниц', force: 'Заменить чужой drop-in', mobile: 'Копия для телефонов', preload: 'Прогрев',
			optimize: 'Оптимизация загрузки', bloat_emoji: 'Убрать эмодзи', bloat_oembed: 'Убрать oEmbed', bloat_xmlrpc: 'Выключить XML-RPC',
			bloat_heartbeat: 'Убрать heartbeat у гостей', bloat_feeds: 'Выключить RSS', object_cache: 'Кеш объектов на Redis'
		};
		function summary() {
			var ul = wiz.querySelector('[data-wcsui-summary]');
			if (!ul) return;
			var items = [];
			Object.keys(labels).forEach(function (k) {
				var el = wiz.querySelector('input[type="checkbox"][name="wiz[' + k + ']"]');
				if (el) items.push([labels[k], el.checked]);
			});
			var ttl = wiz.querySelector('[name="wiz[ttl_hours]"]');
			var prof = wiz.querySelector('[name="wiz[profile]"]:checked');
			ul.innerHTML = '';
			items.forEach(function (it) {
				var li = document.createElement('li');
				li.className = it[1] ? 'is-on' : 'is-off';
				li.textContent = it[1] ? it[0] : it[0] + ' — нет';
				ul.appendChild(li);
			});
			if (ttl) { var a = document.createElement('li'); a.className = 'is-on'; a.textContent = 'Срок жизни копии: ' + ttl.value + ' ч'; ul.appendChild(a); }
			if (prof) { var b = document.createElement('li'); b.className = 'is-on'; b.textContent = 'Набор оптимизации: ' + (prof.value === 'careful' ? 'осторожный' : 'рекомендуемый'); ul.appendChild(b); }
		}
		function go(i) {
			cur = Math.max(0, Math.min(steps.length - 1, i));
			steps.forEach(function (s, n) { s.classList.toggle('is-active', n === cur); });
			navs.forEach(function (s, n) {
				s.classList.toggle('is-active', n === cur);
				s.classList.toggle('is-done', n < cur);
			});
			prev.style.visibility = cur === 0 ? 'hidden' : 'visible';
			next.hidden = cur === steps.length - 1;
			apply.hidden = cur !== steps.length - 1;
			if (cur === steps.length - 1) summary();
		}
		prev.addEventListener('click', function () { go(cur - 1); });
		next.addEventListener('click', function () { go(cur + 1); });
		navs.forEach(function (s, n) { s.addEventListener('click', function () { go(n); }); });
		wiz.addEventListener('keydown', function (e) {
			if (e.key === 'Enter' && e.target.tagName === 'INPUT' && cur !== steps.length - 1) { e.preventDefault(); go(cur + 1); }
		});
		go(0);
	}
})();
