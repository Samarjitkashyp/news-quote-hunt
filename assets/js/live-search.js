/**
 * Lightweight AJAX Live Search for News Block Theme using WordPress REST API.
 */
(function () {
	'use strict';

	if (typeof newsLiveSearch === 'undefined' || !newsLiveSearch.restUrl) {
		return;
	}

	const searchForms = document.querySelectorAll('header .wp-block-search');
	if (!searchForms.length) {
		return;
	}

	searchForms.forEach(function (form) {
		const input = form.querySelector('.wp-block-search__input');
		const wrapper = form.querySelector('.wp-block-search__inside-wrapper') || form;
		if (!input || !wrapper) {
			return;
		}

		wrapper.style.position = 'relative';

		const dropdown = document.createElement('div');
		dropdown.className = 'news-live-search-results';
		dropdown.setAttribute('role', 'listbox');
		dropdown.hidden = true;
		wrapper.appendChild(dropdown);

		let timer = null;
		let controller = null;

		function hideDropdown() {
			dropdown.hidden = true;
			dropdown.innerHTML = '';
		}

		function escapeHtml(str) {
			const div = document.createElement('div');
			div.textContent = str;
			return div.innerHTML;
		}

		function renderResults(posts) {
			if (!posts.length) {
				dropdown.innerHTML = '<div class="news-live-search-empty">' + escapeHtml(newsLiveSearch.noResults) + '</div>';
				dropdown.hidden = false;
				return;
			}

			const html = posts.map(function (post) {
				const title = post.title && post.title.rendered ? post.title.rendered : '';
				const link = post.link || '#';
				const date = post.date ? new Date(post.date).toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' }) : '';
				let thumb = '';
				if (post._embedded && post._embedded['wp:featuredmedia'] && post._embedded['wp:featuredmedia'][0]) {
					thumb = post._embedded['wp:featuredmedia'][0].source_url || '';
				}

				return (
					'<a class="news-live-search-item" href="' + escapeHtml(link) + '">' +
						(thumb ? '<img class="news-live-search-thumb" src="' + escapeHtml(thumb) + '" alt="" loading="lazy" />' : '') +
						'<span class="news-live-search-meta">' +
							'<span class="news-live-search-title">' + title + '</span>' +
							(date ? '<span class="news-live-search-date">' + escapeHtml(date) + '</span>' : '') +
						'</span>' +
					'</a>'
				);
			}).join('');

			dropdown.innerHTML = html;
			dropdown.hidden = false;
		}

		input.addEventListener('input', function () {
			const query = input.value.trim();
			clearTimeout(timer);

			if (query.length < 2) {
				if (controller) {
					controller.abort();
				}
				hideDropdown();
				return;
			}

			timer = setTimeout(function () {
				if (controller) {
					controller.abort();
				}
				controller = new AbortController();

				dropdown.innerHTML = '<div class="news-live-search-empty">' + escapeHtml(newsLiveSearch.searching) + '</div>';
				dropdown.hidden = false;

				const url = newsLiveSearch.restUrl + (newsLiveSearch.restUrl.indexOf('?') !== -1 ? '&' : '?') +
					'search=' + encodeURIComponent(query) + '&per_page=5&_embed=1';

				fetch(url, { signal: controller.signal })
					.then(function (res) {
						if (!res.ok) {
							throw new Error('Request failed');
						}
						return res.json();
					})
					.then(renderResults)
					.catch(function (err) {
						if (err.name !== 'AbortError') {
							hideDropdown();
						}
					});
			}, 260);
		});

		input.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') {
				hideDropdown();
			}
		});

		document.addEventListener('click', function (e) {
			if (!form.contains(e.target)) {
				hideDropdown();
			}
		});
	});
})();
