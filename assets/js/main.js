/**
 * Fresh Consultant — main.js
 * Vanilla JS, no dependencies.
 */
(function () {
	'use strict';

	var $ = function (selector, context) {
		return (context || document).querySelector(selector);
	};
	var $$ = function (selector, context) {
		return Array.prototype.slice.call((context || document).querySelectorAll(selector));
	};

	/* ---------- Header: scrolled state (transparent hero header) ---------- */
	var header = $('.fc-header');
	function onScroll() {
		if (!header) return;
		header.classList.toggle('scrolled', window.scrollY > 40);
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	/* ---------- Navbar: deteksi menu aktif dari URL (semua menu, bukan hanya Beranda) ----------
	   Alasan: menu fallback (dan menu WP yang halamannya belum dibuat, mis.
	   Tentang Kami / Artikel / Aktivitas / Kontak) tidak mendapat class
	   .current-menu-item dari WordPress — hanya Beranda yang ditandai. Jadi
	   active state ditentukan di sini dari pathname, dan class .is-active
	   menjadi satu-satunya sumber kebenaran (class aktif bawaan WP dihapus
	   dulu supaya tidak ada dua menu yang terlihat aktif sekaligus).
	   Normalisasi: trailing slash dihapus ("/pelatihan/" == "/pelatihan"),
	   "/" atau "" = Beranda; sub-halaman ("/pelatihan/...") tetap menandai
	   induknya (cocok bila path diawali link + "/"); bila beberapa link
	   cocok, yang path-nya terpanjang yang menang. */
	function normalisePath(path) {
		if (!path) return '/';
		path = path.toLowerCase();
		if (path.length > 1) path = path.replace(/\/+$/, '');
		return path || '/';
	}
	function markActiveNav() {
		var items = $$('.fc-nav__list li');
		if (!items.length) return;
		items.forEach(function (li) {
			li.classList.remove('is-active', 'current-menu-item', 'current_page_item', 'current-menu-parent', 'current-menu-ancestor');
		});
		var current = normalisePath(window.location.pathname);
		var best = null;
		var bestLen = -1;
		items.forEach(function (li) {
			var link = li.querySelector(':scope > a');
			if (!link) return;
			var href = link.getAttribute('href');
			if (!href || href.charAt(0) === '#') return;
			var linkPath;
			try {
				linkPath = normalisePath(new URL(href, window.location.href).pathname);
			} catch (e) {
				return;
			}
			var match = false;
			if (linkPath === '/') {
				match = (current === '/');
			} else if (current === linkPath || current.indexOf(linkPath + '/') === 0) {
				match = true;
			}
			if (match && linkPath.length > bestLen) {
				best = li;
				bestLen = linkPath.length;
			}
		});
		if (best) {
			best.classList.add('is-active');
			/* Bila yang cocok adalah sub-menu, tandai juga induk dropdown-nya. */
			var parent = best.parentElement;
			while (parent && parent !== document) {
				if (parent.classList && parent.classList.contains('menu-item-has-children')) {
					parent.classList.add('is-active');
					break;
				}
				parent = parent.parentElement;
			}
		}
	}
	markActiveNav();

	/* ---------- Mobile menu ---------- */
	var menuToggle = $('#menu-toggle');
	var nav = $('#primary-menu');
	if (menuToggle && nav) {
		menuToggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		// Tutup menu saat link diklik.
		$$('a', nav).forEach(function (link) {
			link.addEventListener('click', function () {
				nav.classList.remove('is-open');
				menuToggle.setAttribute('aria-expanded', 'false');
			});
		});
	}

	/* ---------- Dropdown "Pelatihan" di mobile: tap untuk buka ---------- */
	$$('.menu-item-has-children > a').forEach(function (link) {
		link.addEventListener('click', function (e) {
			if (window.innerWidth <= 900) {
				e.preventDefault();
				link.parentElement.classList.toggle('is-open');
			}
		});
	});

	/* ---------- Search bar toggle ---------- */
	var searchToggle = $('#search-toggle');
	var searchbar = $('#site-searchbar');
	if (searchToggle && searchbar) {
		searchToggle.addEventListener('click', function () {
			var hidden = searchbar.hasAttribute('hidden');
			if (hidden) {
				searchbar.removeAttribute('hidden');
				searchToggle.setAttribute('aria-expanded', 'true');
				var input = $('#site-search-input');
				if (input) input.focus();
			} else {
				searchbar.setAttribute('hidden', '');
				searchToggle.setAttribute('aria-expanded', 'false');
			}
		});
	}

	/* ---------- Tabs (halaman detail) ---------- */
	$$('.fc-tabs__btn').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var tabId = btn.getAttribute('data-tab');
			$$('.fc-tabs__btn').forEach(function (b) {
				b.classList.remove('is-active');
				b.setAttribute('aria-selected', 'false');
			});
			$$('.fc-tab-panel').forEach(function (panel) {
				panel.classList.remove('is-active');
				panel.setAttribute('hidden', '');
			});
			btn.classList.add('is-active');
			btn.setAttribute('aria-selected', 'true');
			var panel = $('#panel-' + tabId);
			if (panel) {
				panel.classList.add('is-active');
				panel.removeAttribute('hidden');
			}
		});
	});

	/* ---------- Accordion (modul) ---------- */
	$$('.fc-accordion__header').forEach(function (headerBtn) {
		headerBtn.addEventListener('click', function () {
			var body = document.getElementById(headerBtn.getAttribute('aria-controls'));
			var expanded = headerBtn.getAttribute('aria-expanded') === 'true';
			headerBtn.setAttribute('aria-expanded', String(!expanded));
			if (body) {
				if (expanded) {
					body.setAttribute('hidden', '');
				} else {
					body.removeAttribute('hidden');
				}
			}
		});
	});

	/* ---------- Reveal on scroll ---------- */
	if ('IntersectionObserver' in window) {
		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					observer.unobserve(entry.target);
				}
			});
		}, { threshold: 0.1 });
		$$('.reveal').forEach(function (el) { observer.observe(el); });
	} else {
		$$('.reveal').forEach(function (el) { el.classList.add('is-visible'); });
	}

	/* ---------- Reveal safety net: halaman tidak boleh tampil kosong ----------
	   Bila IntersectionObserver tidak sempat jalan (mis. elemen sudah di
	   viewport saat load, atau observer gagal), konten bisa terjebak di
	   opacity 0. Jaring pengaman: (1) ungkap langsung elemen .reveal yang
	   sudah terlihat di viewport saat load; (2) fallback timeout singkat
	   yang mengungkap semua .reveal yang tersisa, supaya navigasi tidak
	   pernah mendarat di tampilan kosong. Kompromi yang disadari: animasi
	   reveal normal untuk konten di bawah fold hanya bertahan bila user
	   scroll sebelum timeout 1500ms habis — setelah itu semuanya terlihat
	   sebagai jaring pengaman, dan tidak ada lagi tampilan blank. */
	$$('.reveal').forEach(function (el) {
		var rect = el.getBoundingClientRect();
		if (rect.top < window.innerHeight && rect.bottom > 0) {
			el.classList.add('is-visible');
		}
	});
	window.setTimeout(function () {
		$$('.reveal:not(.is-visible)').forEach(function (el) { el.classList.add('is-visible'); });
	}, 1500);

	/* ---------- Smooth scroll untuk anchor (mis. tombol "Daftar") ---------- */
	$$('a[href^="#"]').forEach(function (link) {
		link.addEventListener('click', function (e) {
			var target = document.querySelector(link.getAttribute('href'));
			if (target) {
				e.preventDefault();
				target.scrollIntoView({ behavior: 'smooth', block: 'start' });
				if (target.tagName === 'FORM') {
					var first = target.querySelector('input, textarea, select');
					if (first) first.focus({ preventScroll: true });
				}
			}
		});
	});

	/* ---------- Pagination AJAX: ganti halaman tanpa reload & tanpa lompat scroll ----------
	   Klik tombol pagination (‹ › / nomor) di section Sertifikasi & Non
	   Sertifikasi TIDAK lagi me-reload halaman — reload + anchor #... adalah
	   penyebab layar sempat meloncat ke atas lalu ke bawah. Sebagai gantinya:
	   fetch URL link, lalu tukar isi grid (.fc-grid) dan blok pagination
	   (.fc-pagination) section itu saja. Judul section, section lain, dan
	   seluruh sisa halaman tidak disentuh, dan scroll tidak pernah diubah.
	   Efek redup v1.1.7 dipertahankan: class .is-switching pada grid
	   (opacity 0.35 + grayscale 0.7, ~200ms), lalu dilepas setelah konten
	   baru terpasang. Address bar diperbarui via history.replaceState ke URL
	   baru TANPA fragment (#...) — replaceState tidak memicu scroll.
	   Fragment tetap ada di href server (fallback tanpa JS & bila fetch
	   gagal: navigasi biasa ke href asli, mendarat di section seperti v1.1.6). */
	(function () {
		var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var FADE_MS = 200; // Sama dengan durasi transisi .fc-grid di CSS (200ms).
		var FETCH_TIMEOUT_MS = 8000;

		function delay(ms) {
			return new Promise(function (resolve) { window.setTimeout(resolve, ms); });
		}

		['sertifikasi', 'non-sertifikasi'].forEach(function (slug) {
			var section = document.getElementById(slug);
			if (!section) return;
			var nav = section.querySelector('.fc-pagination');
			var grid = section.querySelector('.fc-grid');
			if (!nav || !grid) return;
			var loading = false; // Penjaga per section: satu fetch dalam satu waktu.

			function fallback(link) {
				// Jaring pengaman bila fetch gagal/timeout atau HTML hasil
				// fetch tidak berisi section ini: navigasi biasa ke href
				// ASLI (termasuk fragment #...) — perilaku v1.1.6, supaya
				// tanpa JS pun pagination tetap mendarat di section yang sama.
				window.location.href = link.href;
			}

			function swapPage(link) {
				var fetchPromise = fetch(link.href, { credentials: 'same-origin' })
					.then(function (res) {
						if (!res.ok) throw new Error('HTTP ' + res.status);
						return res.text();
					})
					.then(function (html) {
						var doc = new DOMParser().parseFromString(html, 'text/html');
						var newSection = doc.getElementById(slug);
						if (!newSection) throw new Error('Section tidak ditemukan');
						var newGrid = newSection.querySelector('.fc-grid');
						var newNav = newSection.querySelector('.fc-pagination');
						if (!newGrid || !newNav) throw new Error('Grid/pagination tidak ditemukan');
						return { gridHtml: newGrid.innerHTML, navHtml: newNav.innerHTML };
					});

				// Reduced motion: tanpa efek redup & tanpa delay — tukar
				// begitu fetch selesai. Normal: tunggu minimal FADE_MS agar
				// efek redup sempat terlihat sebelum konten ditukar.
				var wait = reducedMotion ? Promise.resolve() : delay(FADE_MS);
				var timeout = new Promise(function (resolve, reject) {
					window.setTimeout(function () { reject(new Error('Fetch timeout')); }, FETCH_TIMEOUT_MS);
				});

				Promise.race([Promise.all([fetchPromise, wait]), timeout])
					.then(function (results) {
						var parts = results[0];
						grid.innerHTML = parts.gridHtml;
						nav.innerHTML = parts.navHtml;
						// Kartu baru membawa class .reveal (opacity 0 +
						// translateY 18px). Tambahkan .is-visible SECARA
						// SINKRON di task yang sama, sebelum paint
						// berikutnya — kartu langsung tampil utuh tanpa
						// animasi reveal dan tanpa geser vertikal.
						// (Listener klik tetap hidup: yang diganti hanya
						// innerHTML nav, bukan elemen nav-nya — delegasi
						// event tetap jalan untuk link-link baru.)
						$$('.reveal', grid).forEach(function (el) { el.classList.add('is-visible'); });
						// Perbarui address bar tanpa fragment: replaceState
						// tidak memicu scroll apa pun. Param halaman section
						// lain tetap ada karena URL hasil fetch sudah
						// mempertahankannya (dibangun server dari request URI).
						var url = new URL(link.href, window.location.href);
						url.hash = '';
						window.history.replaceState(null, '', url.pathname + url.search);
						grid.classList.remove('is-switching');
						loading = false;
					})
					.catch(function () {
						grid.classList.remove('is-switching');
						loading = false;
						fallback(link);
					});
			}

			// Delegasi di elemen nav (bukan di tiap link) supaya link-link
			// baru hasil swap AJAX otomatis ikut tertangani.
			nav.addEventListener('click', function (e) {
				var link = e.target.closest ? e.target.closest('a') : null;
				if (!link || !link.href) return;
				// Hanya klik kiri biasa: Ctrl/Cmd/Shift/klik-tengah (buka tab
				// baru) dibiarkan berjalan normal tanpa efek & tanpa AJAX.
				// Klik keyboard (Enter) memicu event click dengan button 0
				// tanpa modifier, jadi ikut jalur yang sama seperti klik mouse.
				if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
				if (loading) {
					e.preventDefault();
					return;
				}
				e.preventDefault();
				loading = true;
				if (!reducedMotion) grid.classList.add('is-switching');
				swapPage(link);
			});
		});
	})();

	/* ---------- Form helpers ---------- */
	function showNotice(form, type, message) {
		var notice = $('.fc-form__notice', form);
		if (!notice) return;
		notice.hidden = false;
		notice.textContent = message;
		notice.classList.remove('fc-form__notice--success', 'fc-form__notice--error');
		notice.classList.add('fc-form__notice--' + type);
		notice.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
	}

	function setFieldError(input, message) {
		var field = input.closest('.fc-field');
		var error = field ? $('.fc-field__error', field) : null;
		if (!field || !error) return;
		if (message) {
			field.classList.add('fc-field--invalid');
			error.textContent = message;
			error.hidden = false;
		} else {
			field.classList.remove('fc-field--invalid');
			error.textContent = '';
			error.hidden = true;
		}
	}

	function validateField(input) {
		var value = input.value.trim();
		if (input.hasAttribute('required') && !value) {
			setFieldError(input, 'Field ini wajib diisi.');
			return false;
		}
		if (input.type === 'email' && value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
			setFieldError(input, 'Format email tidak valid.');
			return false;
		}
		if (input.name === 'no_hp' && value && !/^[0-9+\-\s()]{8,20}$/.test(value)) {
			setFieldError(input, 'Nomor HP tidak valid (8-20 digit).');
			return false;
		}
		setFieldError(input, '');
		return true;
	}

	// Validasi live saat field diubah.
	$$('.fc-form input, .fc-form textarea').forEach(function (input) {
		input.addEventListener('blur', function () { validateField(input); });
		input.addEventListener('input', function () {
			if (input.closest('.fc-field--invalid')) validateField(input);
		});
	});

	function submitFormAjax(form, onSuccess) {
		var submitBtn = $('.fc-form__submit', form);
		var label = submitBtn ? $('.fc-form__submit-label', submitBtn) : null;
		var originalLabel = label ? label.textContent : '';

		var formData = new FormData(form);
		formData.append('action', 'fc_register');
		formData.append('nonce', (window.fcAjax && window.fcAjax.nonce) || '');

		if (submitBtn) submitBtn.disabled = true;
		if (label) label.textContent = 'Mengirim...';

		fetch((window.fcAjax && window.fcAjax.ajaxUrl) || form.action, {
			method: 'POST',
			body: formData,
			credentials: 'same-origin'
		})
			.then(function (res) { return res.json(); })
			.then(function (json) {
				if (json && json.success) {
					showNotice(form, 'success', json.data.message || 'Pendaftaran berhasil dikirim.');
					form.reset();
					if (typeof onSuccess === 'function') onSuccess();
				} else {
					var message = (json && json.data && json.data.message) || 'Gagal mengirim. Silakan coba lagi.';
					showNotice(form, 'error', message);
					if (json && json.data && json.data.errors) {
						Object.keys(json.data.errors).forEach(function (key) {
							var input = form.querySelector('[name="' + key + '"]');
							if (input) setFieldError(input, json.data.errors[key]);
						});
					}
				}
			})
			.catch(function () {
				showNotice(form, 'error', 'Terjadi kesalahan jaringan. Silakan coba lagi.');
			})
			.finally(function () {
				if (submitBtn) submitBtn.disabled = false;
				if (label) label.textContent = originalLabel;
			});
	}

	/* ---------- Form sidebar (single pelatihan) ---------- */
	var sidebarForm = $('#fc-register');
	if (sidebarForm) {
		sidebarForm.addEventListener('submit', function (e) {
			e.preventDefault();
			var valid = true;
			$$('input, textarea', sidebarForm).forEach(function (input) {
				if (!validateField(input)) valid = false;
			});
			if (!valid) {
				showNotice(sidebarForm, 'error', 'Mohon periksa kembali isian Anda.');
				return;
			}
			submitFormAjax(sidebarForm);
		});
	}

	/* ---------- Form 3 langkah (halaman pendaftaran) ---------- */
	var stepsForm = $('#fc-register-steps');
	if (stepsForm) {
		var currentStep = 1;
		var totalSteps = 3;
		var progress = $('.fc-steps-progress', stepsForm);
		var metaCurrent = $('.fc-steps-meta__current', stepsForm);
		var metaLabel = $('.fc-steps-meta__label', stepsForm);
		var stepLabels = { 1: 'Kebutuhan Pelatihan', 2: 'Data Diri', 3: 'Konfirmasi' };

		function goToStep(step) {
			currentStep = step;
			$$('.fc-step', stepsForm).forEach(function (fieldset) {
				var n = parseInt(fieldset.getAttribute('data-step'), 10);
				if (n === step) {
					fieldset.classList.add('is-active');
					fieldset.removeAttribute('hidden');
				} else {
					fieldset.classList.remove('is-active');
					fieldset.setAttribute('hidden', '');
				}
			});
			$$('.fc-steps-progress__bar', stepsForm).forEach(function (bar) {
				var n = parseInt(bar.getAttribute('data-step-bar'), 10);
				bar.classList.toggle('is-active', n === step);
				bar.classList.toggle('is-done', n < step);
			});
			if (progress) progress.setAttribute('aria-valuenow', String(step));
			if (metaCurrent) metaCurrent.textContent = 'Langkah ' + step + ' dari ' + totalSteps;
			if (metaLabel) metaLabel.textContent = stepLabels[step] || '';
			if (step === 3) buildReview();
			stepsForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
		}

		function validateStep(step) {
			var valid = true;
			var fieldset = $('.fc-step[data-step="' + step + '"]', stepsForm);
			if (!fieldset) return true;
			$$('input, textarea', fieldset).forEach(function (input) {
				if (!validateField(input)) valid = false;
			});
			return valid;
		}

		function fieldLabel(name) {
			var map = {
				judul: 'Judul Pelatihan',
				jumlah: 'Jumlah Peserta',
				perusahaan: 'Nama Perusahaan',
				nama: 'Nama Lengkap',
				email: 'Email',
				no_hp: 'No HP',
				pesan: 'Pesan'
			};
			return map[name] || name;
		}

		function buildReview() {
			var review = $('#fc-review');
			if (!review) return;
			var order = ['judul', 'jumlah', 'perusahaan', 'nama', 'email', 'no_hp'];
			var html = '';
			order.forEach(function (name) {
				var input = stepsForm.querySelector('[name="' + name + '"]');
				if (!input) return;
				var value = input.value.trim() || '-';
				html += '<div><dt>' + fieldLabel(name) + '</dt><dd></dd></div>';
				// Isi teks secara aman (hindari HTML injection dari input user).
				var temp = document.createElement('div');
				temp.textContent = value;
				html = html.replace('<dd></dd>', '<dd>' + temp.innerHTML + '</dd>');
			});
			review.innerHTML = html;
		}

		$$('.fc-step__next', stepsForm).forEach(function (btn) {
			btn.addEventListener('click', function () {
				if (!validateStep(currentStep)) {
					showNotice(stepsForm, 'error', 'Mohon lengkapi field yang wajib diisi sebelum lanjut.');
					return;
				}
				var next = parseInt(btn.getAttribute('data-next'), 10);
				if (next >= 1 && next <= totalSteps) goToStep(next);
			});
		});

		$$('.fc-step__back', stepsForm).forEach(function (btn) {
			btn.addEventListener('click', function () {
				var back = parseInt(btn.getAttribute('data-back'), 10);
				if (back >= 1 && back <= totalSteps) goToStep(back);
			});
		});

		stepsForm.addEventListener('submit', function (e) {
			e.preventDefault();
			var valid = true;
			[1, 2].forEach(function (step) {
				if (!validateStep(step)) valid = false;
			});
			if (!valid) {
				showNotice(stepsForm, 'error', 'Mohon periksa kembali isian Anda.');
				goToStep(1);
				return;
			}
			submitFormAjax(stepsForm, function () {
				goToStep(1);
			});
		});
	}
})();
