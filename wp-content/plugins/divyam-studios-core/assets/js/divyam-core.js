(function () {
	'use strict';

	// 1. Portfolio Category Filter
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.ds-filter-btn');
		if (!btn) return;

		var module = btn.closest('.ds-portfolio-module');
		if (!module) return;

		var filter = btn.getAttribute('data-filter');
		module.querySelectorAll('.ds-filter-btn').forEach(function (b) {
			b.classList.remove('is-active');
		});
		btn.classList.add('is-active');

		module.querySelectorAll('.ds-portfolio-card').forEach(function (card) {
			if (filter === 'all') {
				card.classList.remove('is-hidden');
				return;
			}
			var cats = (card.getAttribute('data-categories') || '').split(/\s+/);
			if (cats.indexOf(filter) !== -1) {
				card.classList.remove('is-hidden');
			} else {
				card.classList.add('is-hidden');
			}
		});
	});

	// 2. Video Lightbox Modal
	var modalEl = null;
	function ensureModal() {
		if (modalEl) return modalEl;
		modalEl = document.createElement('div');
		modalEl.className = 'ds-modal';
		modalEl.innerHTML =
			'<div class="ds-modal-dialog">' +
			'<button type="button" class="ds-modal-close" aria-label="Close video">&times; Close</button>' +
			'<iframe allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>' +
			'</div>';
		document.body.appendChild(modalEl);

		modalEl.addEventListener('click', function (ev) {
			if (ev.target === modalEl || ev.target.classList.contains('ds-modal-close')) {
				modalEl.classList.remove('is-open');
				modalEl.querySelector('iframe').src = '';
			}
		});
		return modalEl;
	}

	document.addEventListener('click', function (e) {
		var playBtn = e.target.closest('.ds-play-badge');
		if (!playBtn) return;
		var url = playBtn.getAttribute('data-video');
		if (!url) return;
		var m = ensureModal();
		m.querySelector('iframe').src = url + (url.indexOf('?') === -1 ? '?autoplay=1' : '&autoplay=1');
		m.classList.add('is-open');
	});

	// 3. AJAX Enquiry Form
	var form = document.getElementById('divyam-enquiry-form');
	if (form && typeof divyamCore !== 'undefined') {
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			var feedback = form.querySelector('.ds-form-feedback');
			var submitBtn = form.querySelector('button[type="submit"]');
			feedback.textContent = '';
			feedback.className = 'ds-form-feedback';
			submitBtn.disabled = true;
			submitBtn.textContent = 'Sending...';

			var data = new FormData(form);
			data.append('action', 'divyam_submit_enquiry');
			data.append('nonce', divyamCore.nonce);

			fetch(divyamCore.ajaxUrl, {
				method: 'POST',
				body: data
			})
				.then(function (res) { return res.json(); })
				.then(function (json) {
					if (json.success) {
						feedback.textContent = json.data.message;
						feedback.classList.add('is-success');
						form.reset();
					} else {
						feedback.textContent = (json.data && json.data.message) ? json.data.message : 'Something went wrong.';
						feedback.classList.add('is-error');
					}
				})
				.catch(function () {
					feedback.textContent = 'Network error. Please try again.';
					feedback.classList.add('is-error');
				})
				.finally(function () {
					submitBtn.disabled = false;
					submitBtn.textContent = 'Send Project Enquiry';
				});
		});
	}
	// 4. Homepage Video Slider
	document.querySelectorAll('.ds-video-slider').forEach(function (slider) {
		var slides = slider.querySelectorAll('.ds-video-slide');
		var dots = slider.querySelectorAll('.ds-slider-dot');
		var current = 0;

		function goTo(index) {
			if (!slides.length) return;
			var nextIdx = (index + slides.length) % slides.length;
			if (nextIdx === current) return;

			var oldFrame = slides[current].querySelector('iframe');
			if (oldFrame) oldFrame.src = '';
			slides[current].classList.remove('is-active');
			if (dots[current]) dots[current].classList.remove('is-active');

			current = nextIdx;
			var newFrame = slides[current].querySelector('iframe');
			if (newFrame && newFrame.getAttribute('data-src')) {
				newFrame.src = newFrame.getAttribute('data-src');
			}
			slides[current].classList.add('is-active');
			if (dots[current]) dots[current].classList.add('is-active');
		}

		var prev = slider.querySelector('.ds-slider-prev');
		var next = slider.querySelector('.ds-slider-next');
		if (prev) prev.addEventListener('click', function () { goTo(current - 1); });
		if (next) next.addEventListener('click', function () { goTo(current + 1); });
		dots.forEach(function (dot) {
			dot.addEventListener('click', function () {
				goTo(parseInt(dot.getAttribute('data-index'), 10) || 0);
			});
		});
	});
})();
