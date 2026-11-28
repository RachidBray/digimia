/**
 * Digimia Theme Toggle
 *
 * Switches between light and dark mode. The site opens in light mode, the
 * colors its owner designed and checked; a visitor who picks dark with the
 * toggle keeps it on their next visits (localStorage).
 *
 * @package digimia
 */
(function () {
	'use strict';

	// Not 'digimia-theme': earlier versions saved the device setting there on
	// a first visit, which isn't a choice the visitor made.
	const STORAGE_KEY = 'digimia-mode';
	const DARK = 'dark';
	const LIGHT = 'light';

	/**
	 * The visitor's saved choice, or light.
	 */
	function getPreference() {
		return localStorage.getItem(STORAGE_KEY) === DARK ? DARK : LIGHT;
	}

	/**
	 * Apply the theme to the document.
	 */
	function applyTheme(theme) {
		document.documentElement.setAttribute('data-theme', theme);
		updateToggleState(theme);

		// Dispatch custom event for extensibility
		document.dispatchEvent(new CustomEvent('digimia:themechange', {
			detail: { theme }
		}));
	}

	/**
	 * Toggle between dark and light, and remember the choice.
	 */
	function toggle() {
		const current = document.documentElement.getAttribute('data-theme') || LIGHT;
		const next = current === DARK ? LIGHT : DARK;
		applyTheme(next);
		localStorage.setItem(STORAGE_KEY, next);
	}

	/**
	 * Sync button state for accessibility.
	 */
	function updateToggleState(theme) {
		const buttons = document.querySelectorAll('.digimia-theme-toggle');
		const isDark = theme === DARK;
		buttons.forEach(function (btn) {
			btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
		});
	}

	/**
	 * Initialize toggle buttons.
	 */
	function initToggleButtons() {
		const buttons = document.querySelectorAll('.digimia-theme-toggle');
		buttons.forEach(function (btn) {
			btn.addEventListener('click', function (e) {
				e.preventDefault();
				toggle();
			});
		});

		updateToggleState(document.documentElement.getAttribute('data-theme') || LIGHT);
	}

	// Apply theme immediately (backup for inline script)
	applyTheme(getPreference());

	// Initialize when DOM is ready
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initToggleButtons);
	} else {
		initToggleButtons();
	}
})();
