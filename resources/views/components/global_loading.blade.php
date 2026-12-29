<script>
(function () {
	var overlay = null;
	var pendingNavigation = false;
	var pendingForm = false;
	var pendingRequests = 0;
	var showTimer = null;
	var delay = 160;

	function isPending() {
		return pendingNavigation || pendingForm || pendingRequests > 0;
	}

	function ensureOverlay() {
		if (overlay || !document.body) return;

		overlay = document.createElement('div');
		overlay.id = 'global-loading-overlay';
		overlay.setAttribute('role', 'status');
		overlay.setAttribute('aria-live', 'polite');
		overlay.setAttribute('aria-hidden', 'true');

		var content = document.createElement('div');
		content.className = 'global-loading-content';
		var logo = document.createElement('span');
		logo.className = 'global-loading-logo';
		var icon = document.createElement('i');
		icon.className = 'fas fa-city';
		icon.setAttribute('aria-hidden', 'true');
		logo.appendChild(icon);
		var label = document.createElement('span');
		label.className = 'global-loading-label';
		label.textContent = 'Memuat...';
		content.appendChild(logo);
		content.appendChild(label);
		overlay.appendChild(content);
		document.body.appendChild(overlay);
		if (isPending()) scheduleShow();
	}

	function show() {
		if (!overlay) ensureOverlay();
		if (!overlay) return;
		overlay.classList.add('is-visible');
		overlay.classList.add('is-visible');
		overlay.setAttribute('aria-hidden', 'false');
	}

	function hideIfIdle() {
		if (isPending()) return;
		if (!overlay) return;
		if (showTimer) {
			window.clearTimeout(showTimer);
			showTimer = null;
		}
		overlay.classList.remove('is-visible');
		overlay.setAttribute('aria-hidden', 'true');
	}

	function scheduleShow() {
		if (showTimer || overlay.classList.contains('is-visible')) return;
		showTimer = window.setTimeout(function () {
			showTimer = null;
			if (isPending()) show();
		}, delay);
	}

	function beginRequest() {
		pendingRequests += 1;
		scheduleShow();
	}

	function endRequest() {
		pendingRequests = Math.max(0, pendingRequests - 1);
		hideIfIdle();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', ensureOverlay, { once: true });
	} else {
		ensureOverlay();
	}

	document.addEventListener('click', function (event) {
		if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
		var target = event.target;
		var link = target && target.closest('a[href]');
		if (!link || link.hasAttribute('download') || link.closest('[data-skip-global-loading]')) return;
		if (link.target && link.target.toLowerCase() !== '_self') return;
		if (link.matches('[data-toggle], [data-dismiss], [data-widget]')) return;

		var href = link.getAttribute('href');
		if (!href || href.charAt(0) === '#' || /^(javascript|mailto|tel):/i.test(href)) return;

		var destination;
		try {
			destination = new URL(href, window.location.href);
		} catch (error) {
			return;
		}

		if (destination.origin !== window.location.origin || destination.href === window.location.href) return;
		if (/\.(pdf|xlsx?|csv|zip|docx?|png|jpe?g)$/i.test(destination.pathname)) return;

		pendingNavigation = true;
		scheduleShow();
	});

	document.addEventListener('submit', function (event) {
		var form = event.target;
		if (!(form instanceof HTMLFormElement) || event.defaultPrevented) return;
		if (form.closest('[data-skip-global-loading]') || form.method.toLowerCase() === 'dialog') return;
		if (form.target && form.target.toLowerCase() !== '_self') return;

		pendingForm = true;
		scheduleShow();
		window.setTimeout(function () {
			if (event.defaultPrevented) {
				pendingForm = false;
				hideIfIdle();
			}
		}, 0);
	});

	window.addEventListener('beforeunload', function () {
		pendingNavigation = true;
		if (showTimer) {
			window.clearTimeout(showTimer);
			showTimer = null;
		}
		show();
	});

	window.addEventListener('pageshow', function () {
		pendingNavigation = false;
		pendingForm = false;
		pendingRequests = 0;
		hideIfIdle();
	});

	if (window.XMLHttpRequest) {
		var originalSend = XMLHttpRequest.prototype.send;
		XMLHttpRequest.prototype.send = function () {
			if (this.globalLoading === false) return originalSend.apply(this, arguments);

			var request = this;
			var ended = false;
			function finishRequest() {
				if (ended) return;
				ended = true;
				request.removeEventListener('loadend', finishRequest);
				endRequest();
			}

			beginRequest();
			request.addEventListener('loadend', finishRequest);
			try {
				return originalSend.apply(this, arguments);
			} catch (error) {
				finishRequest();
				throw error;
			}
		};
	}

	if (window.fetch) {
		var originalFetch = window.fetch;
		window.fetch = function (input, init) {
			if (init && init.globalLoading === false) {
				return originalFetch.apply(this, arguments);
			}

			beginRequest();
			var request;
			try {
				request = originalFetch.apply(this, arguments);
			} catch (error) {
				endRequest();
				throw error;
			}

			return Promise.resolve(request).then(function (response) {
				endRequest();
				return response;
			}, function (error) {
				endRequest();
				throw error;
			});
		};
	}
})();
</script>