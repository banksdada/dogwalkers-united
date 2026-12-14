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

	// Interactive walking-route map (Leaflet)
	var mapEl = document.getElementById('paw-map');
	if (mapEl && window.L) {
		var tiles = (window.pawstride && window.pawstride.mapTiles)
			? window.pawstride.mapTiles
			: 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';
		var map = L.map('paw-map', { scrollWheelZoom: false }).setView([51.45, 0.05], 13);
		L.tileLayer(tiles, {
			attribution: '&copy; OpenStreetMap contributors',
			maxZoom: 19
		}).addTo(map);
		var routes = [
			[51.448, 0.042, 'Bexleyheath Park Loop', '3.2 km • 38 min • Easy'],
			[51.462, 0.071, 'Danson Woods Trail', '2.1 km • 26 min • Easy'],
			[51.438, 0.028, 'Hall Place Gardens', '1.8 km • 22 min • Easy']
		];
		routes.forEach(function (r) {
			L.marker([r[0], r[1]]).addTo(map).bindPopup('<b>' + r[2] + '</b><br>' + r[3]);
		});
	}
})();
