/**
 * Professional Mobile Navigation Drawer:
 * - Syncs editable Brand (Logo + Title) & Social Links from Header into the mobile drawer
 * - Provides collapsible accordion dropdowns with crisp chevron arrows
 */
(function () {
	'use strict';

	function enhanceMobileDrawers() {
		const dialogs = document.querySelectorAll('header .wp-block-navigation__responsive-dialog');
		const brandSource = document.querySelector('header .news-masthead-brand');
		const socialSource = document.querySelector('header .news-header-social');

		dialogs.forEach(function (dialog) {
			if (brandSource && !dialog.querySelector('.news-drawer-brand')) {
				const brandWrap = document.createElement('div');
				brandWrap.className = 'news-drawer-brand';
				const clonedBrand = brandSource.cloneNode(true);
				clonedBrand.removeAttribute('id');
				brandWrap.appendChild(clonedBrand);
				dialog.insertBefore(brandWrap, dialog.firstChild);
			}

			const content = dialog.querySelector('.wp-block-navigation__responsive-container-content');
			if (content && socialSource && !content.querySelector('.news-drawer-social')) {
				const socialWrap = document.createElement('div');
				socialWrap.className = 'news-drawer-social';

				const label = document.createElement('p');
				label.className = 'news-drawer-social-label';
				label.textContent = (typeof newsMobileMenu !== 'undefined' && newsMobileMenu.followUs) ? newsMobileMenu.followUs : 'Follow Us';
				socialWrap.appendChild(label);

				const clonedSocial = socialSource.cloneNode(true);
				clonedSocial.classList.remove('news-header-social');
				clonedSocial.classList.add('news-drawer-social-links');
				socialWrap.appendChild(clonedSocial);

				content.appendChild(socialWrap);
			}

			// Ensure every parent item with a submenu has a visible chevron toggle button
			const parentItems = dialog.querySelectorAll('.wp-block-navigation-item.has-child');
			parentItems.forEach(function (item) {
				let btn = item.querySelector(':scope > .wp-block-navigation__submenu-icon');
				if (!btn) {
					btn = document.createElement('button');
					btn.type = 'button';
					btn.className = 'wp-block-navigation__submenu-icon wp-block-navigation-submenu__toggle';
					btn.setAttribute('aria-expanded', 'false');
					btn.setAttribute('aria-label', (typeof newsMobileMenu !== 'undefined' && newsMobileMenu.toggleSubmenu) ? newsMobileMenu.toggleSubmenu : 'Toggle submenu');
					btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M1.5 4.25L6 8.75L10.5 4.25" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>';
					const submenu = item.querySelector(':scope > .wp-block-navigation__submenu-container');
					if (submenu) {
						item.insertBefore(btn, submenu);
					} else {
						item.appendChild(btn);
					}
				} else if (!btn.querySelector('svg')) {
					btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M1.5 4.25L6 8.75L10.5 4.25" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>';
				}
			});
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', enhanceMobileDrawers);
	} else {
		enhanceMobileDrawers();
	}

	document.addEventListener('click', function (e) {
		const drawer = e.target.closest('.wp-block-navigation__responsive-container.is-menu-open');
		if (!drawer) {
			return;
		}

		const toggleBtn = e.target.closest('.wp-block-navigation__submenu-icon');
		const anchor = e.target.closest('.has-child > a.wp-block-navigation-item__content');

		let parentItem = null;
		if (toggleBtn) {
			parentItem = toggleBtn.closest('.wp-block-navigation-item.has-child');
		} else if (anchor && (anchor.getAttribute('href') === '#' || anchor.getAttribute('href') === '')) {
			parentItem = anchor.closest('.wp-block-navigation-item.has-child');
		}

		if (!parentItem) {
			return;
		}

		e.preventDefault();
		e.stopPropagation();

		const isOpen = parentItem.classList.toggle('is-submenu-open');
		const btn = parentItem.querySelector(':scope > .wp-block-navigation__submenu-icon');
		if (btn) {
			btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		}
	});
})();
