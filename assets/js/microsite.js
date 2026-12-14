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

	// Join form (demo): validate, celebrate, prepare an email with the details.
	var joinForm = document.getElementById('paw-join-form');
	if (joinForm) {
		joinForm.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!joinForm.checkValidity()) { joinForm.reportValidity(); return; }
			var fd = new FormData(joinForm);
			var mailto = document.getElementById('paw-join-mailto');
			if (mailto) {
				var subject = encodeURIComponent('Pawstride walker application - ' + (fd.get('name') || ''));
				var body = encodeURIComponent([
					'Name: ' + (fd.get('name') || ''),
					'Email: ' + (fd.get('email') || ''),
					'Phone: ' + (fd.get('phone') || '-'),
					'Experience: ' + (fd.get('experience') || ''),
					'',
					'Message:',
					(fd.get('message') || '')
				].join('\n'));
				mailto.href = 'mailto:hello@pawstride.example?subject=' + subject + '&body=' + body;
			}
			joinForm.hidden = true;
			var success = document.getElementById('paw-join-success');
			if (success) { success.hidden = false; }
			launchConfetti();
		});
	}
	function launchConfetti() {
		if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
		var canvas = document.createElement('canvas');
		canvas.style.cssText = 'position:fixed;inset:0;pointer-events:none;z-index:9999';
		document.body.appendChild(canvas);
		var ctx = canvas.getContext('2d');
		canvas.width = window.innerWidth; canvas.height = window.innerHeight;
		var colors = ['#b45309', '#f59e0b', '#faf7f2', '#e7e0d4'];
		var pieces = [];
		for (var i = 0; i < 120; i++) {
			pieces.push({
				x: canvas.width / 2, y: canvas.height / 2,
				vx: (Math.random() - 0.5) * 20, vy: (Math.random() - 0.5) * 20 - 10,
				color: colors[Math.floor(Math.random() * colors.length)],
				size: Math.random() * 8 + 4, rot: Math.random() * 360, vrot: (Math.random() - 0.5) * 10
			});
		}
		(function draw() {
			ctx.clearRect(0, 0, canvas.width, canvas.height);
			var alive = false;
			pieces.forEach(function (p) {
				p.x += p.vx; p.y += p.vy; p.vy += 0.5; p.rot += p.vrot;
				if (p.y < canvas.height) { alive = true; }
				ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(p.rot * Math.PI / 180);
				ctx.fillStyle = p.color; ctx.fillRect(-p.size / 2, -p.size / 2, p.size, p.size); ctx.restore();
			});
			if (alive) { requestAnimationFrame(draw); } else { canvas.remove(); }
		})();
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
		var tiles = data.iconUrl ? data.iconUrl.replace('/assets/img/leaflet/marker-icon.png', '/assets/tiles/{z}/{x}/{y}.png') : (config.mapTiles || 'https://tile.openstreetmap.org/{z}/{x}/{y}.png');
		var map = L.map('paw-map', { scrollWheelZoom: false }).setView([51.45, 0.05], 13);
		var tileLayer = L.tileLayer(tiles, {
			attribution: '&copy; OpenStreetMap contributors',
			minZoom: 12,
			maxNativeZoom: 13,
			maxZoom: 19
		}).addTo(map);
		// Fall back through tile sources if a host is blocked. No API key needed for any of them.
		var fallbackStage = 0;
		tileLayer.on('tileerror', function () {
			if (fallbackStage === 0) {
				fallbackStage = 1;
				L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
					attribution: '&copy; OpenStreetMap contributors',
					maxZoom: 19
				}).addTo(map);
			} else if (fallbackStage === 1) {
				fallbackStage = 2;
				L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
					attribution: 'Tiles &copy; Esri &mdash; Source: Esri, Maxar, Earthstar Geographics',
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
