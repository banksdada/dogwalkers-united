/* ── Pawstride microsite JS ── */
(function(){
	'use strict';

	// Number tickers (stats dashboard)
	const tickers = document.querySelectorAll('.paw-stat__number[data-target]');
	tickers.forEach(function(el){
		var target = +el.getAttribute('data-target');
		var current = 0;
		var duration = 1400;
		var start = performance.now();
		function tick(now){
			var elapsed = now - start;
			var p = Math.min(elapsed / duration, 1);
			// ease out quad
			var ease = 1 - (1 - p) * (1 - p);
			el.textContent = Math.round(ease * target);
			if (p < 1) requestAnimationFrame(tick);
		}
		requestAnimationFrame(tick);
	});

	// Card spotlight follows mouse (magicui magic-card)
	document.querySelectorAll('.paw-card').forEach(function(card){
		card.addEventListener('mousemove', function(e){
			var rect = card.getBoundingClientRect();
			card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
			card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
		});
	});

	// Navbar mobile toggle
	var toggle = document.querySelector('.paw-navbar__toggle');
	var menu = document.querySelector('.paw-navbar__menu');
	if (toggle && menu){
		toggle.addEventListener('click', function(){
			var open = menu.classList.toggle('paw-hidden');
			toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
			menu.style.display = open ? 'none' : 'flex';
		});
	}

	// Interactive walking-route map (Leaflet, self-hosted; markers from Walking Routes posts)
	var mapEl = document.getElementById('paw-map');
	if (mapEl && window.L) {
		var config = window.pawstride || {};
		var data = config.mapData || {};
		if (data.iconUrl) {
			L.Icon.Default.prototype.options.iconUrl = data.iconUrl;
			L.Icon.Default.prototype.options.iconRetinaUrl = data.icon2xUrl;
			L.Icon.Default.prototype.options.shadowUrl = data.shadowUrl;
		}
		var tiles = config.mapTiles || 'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png';
		var map = L.map('paw-map', { scrollWheelZoom: false }).setView([51.45, 0.05], 13);
		var tileLayer = L.tileLayer(tiles, {
			attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
			subdomains: 'abcd',
			maxZoom: 19
		}).addTo(map);
		// Fall back to OpenStreetMap tiles if the primary tile host is blocked. No API key needed for either source.
		var fallbackUsed = false;
		tileLayer.on('tileerror', function () {
			if (!fallbackUsed) {
				fallbackUsed = true;
				L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
					attribution: '&copy; OpenStreetMap contributors',
					maxZoom: 19
				}).addTo(map);
			}
		});
		setTimeout(function () { map.invalidateSize(); }, 500);
		var escapeHtml = function (value) {
			return String(value || '').replace(/[&<>"']/g, function (c) {
				return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
			});
		};
		var items = (data.routes && data.routes.length)
			? data.routes.map(function (r) { return [r.lat, r.lng, r.name, r.meta]; })
			: [
				[51.448, 0.042, 'Bexleyheath Park Loop', '3.2 km • 38 min • Easy'],
				[51.462, 0.071, 'Danson Woods Trail', '2.1 km • 26 min • Easy'],
				[51.438, 0.028, 'Hall Place Gardens', '1.8 km • 22 min • Easy']
			];
		var bounds = [];
		var markerIcon = L.divIcon({
			className: '',
			html: '<div class="paw-map-pin"><svg width="16" height="16" viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><ellipse cx="12" cy="16.5" rx="5" ry="4"/><circle cx="5" cy="10.5" r="2"/><circle cx="9" cy="6.5" r="2.2"/><circle cx="15" cy="6.5" r="2.2"/><circle cx="19" cy="10.5" r="2"/></svg></div>',
			iconSize: [32, 32],
			iconAnchor: [16, 30],
			popupAnchor: [0, -28]
		});
		items.forEach(function (r) {
			if (!r[0] || !r[1]) { return; }
			L.marker([r[0], r[1]], { icon: markerIcon, title: r[2], keyboard: true }).addTo(map)
				.bindPopup('<b>' + escapeHtml(r[2]) + '</b><br>' + escapeHtml(r[3]));
			bounds.push([r[0], r[1]]);
		});
		if (bounds.length > 1) {
			map.fitBounds(bounds, { padding: [40, 40], maxZoom: 13 });
		}
	}
})();
