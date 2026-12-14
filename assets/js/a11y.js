/**
 * Accessibility behaviour for the header and links.
 *
 * Loaded after custom.js (see inc/scripts.php). Plain ES5 + jQuery, no build step.
 *
 * 1. Mobile menu button: aria-expanded starts "false" (header.php) and stays
 *    in sync with the menu; Esc closes the menu and returns focus to the button.
 *    The closed menu is already visibility:hidden, so it is not read or focusable.
 *    (The header menus have no sub-menus, so there is nothing to disclose there.)
 * 2. Links that open a new tab get "(opens in a new tab)" for screen readers.
 *    Templates add it server-side; this covers editor content and plugins.
 * 3. "Order Online" button (inc/theme.php) shows and hides #order-options.
 */
(function ($) {
	'use strict';

	var NEW_TAB_TEXT = ' (opens in a new tab)';

	function isEsc(e) { return e.key === 'Escape' || e.key === 'Esc' || e.which === 27; }
	function isTab(e) { return e.key === 'Tab' || e.which === 9; }

	/* ------------------------------------------------------------------
	 * 2. New-tab notice
	 * ------------------------------------------------------------------ */
	function markNewTabLinks(root) {
		$(root || document).find('a[target="_blank"]').each(function () {
			var $a = $(this);
			var aria = $a.attr('aria-label');
			var rel = $a.attr('rel') || '';
			if (!/\bnoopener\b/.test(rel)) { $a.attr('rel', $.trim(rel + ' noopener')); }
			if ($a.find('.new-tab-note').length || /new (tab|window)/i.test((aria || '') + ' ' + $a.text())) { return; }
			if (aria) {
				// aria-label overrides the content, so the note has to go in the label.
				$a.attr('aria-label', aria + NEW_TAB_TEXT);
			} else {
				$a.append('<span class="screen-reader-text new-tab-note">' + NEW_TAB_TEXT + '</span>');
			}
		});
	}

	/* ------------------------------------------------------------------
	 * 1. Mobile menu button
	 * navigation.js (vendors.js) toggles .toggled on #site-navigation and
	 * custom.js toggles .open on the button; this keeps aria-expanded right
	 * and adds Esc.
	 * ------------------------------------------------------------------ */
	function initMobileMenu() {
		var $nav = $('#site-navigation');
		var $btn = $('#toggleMenu');
		if (!$nav.length || !$btn.length) { return; }

		function isOpen() { return $nav.hasClass('toggled'); }
		function sync() { $btn.attr('aria-expanded', isOpen() ? 'true' : 'false'); }

		sync();
		$btn.on('click', function () {
			// navigation.js's onclick has already run; this listener is added later.
			sync();
		});

		$nav.on('keydown', function (e) {
			if (isEsc(e) && isOpen() && $btn.is(':visible')) {
				e.preventDefault();
				$btn[0].click(); // native, so navigation.js and custom.js both run once
				$btn.trigger('focus');
			}
		});
	}

	/* ------------------------------------------------------------------
	 * 3. Order Online
	 * The list sits after the Top Menu in the markup, so Tab from the open
	 * button is sent into the list, and Tab from its last control goes on
	 * to the next Top Menu link.
	 * ------------------------------------------------------------------ */
	function initOrderOnline() {
		var $btn = $('#order-online-toggle');
		var $panel = $('#' + $btn.attr('aria-controls'));
		if (!$btn.length || !$panel.length) { return; }
		var $header = $('#masthead');
		var $close = $panel.find('.close-order');
		var headerTimer;

		function isOpen() { return $btn.attr('aria-expanded') === 'true'; }
		function focusables() { return $panel.find('a[href], button').filter(':visible'); }

		function setOpen(open, returnFocus) {
			clearTimeout(headerTimer);
			$btn.attr('aria-expanded', open ? 'true' : 'false');
			$panel.toggleClass('open', open);
			if (open) {
				$header.addClass('order-options-open');
			} else {
				// Keep the header on top until the fade-out (.4s) is done.
				headerTimer = setTimeout(function () { $header.removeClass('order-options-open'); }, 450);
				if (returnFocus) { $btn.trigger('focus'); }
			}
		}

		$btn.on('click', function (e) {
			e.preventDefault();
			setOpen(!isOpen(), false);
		});

		$close.on('click', function (e) {
			e.preventDefault();
			setOpen(false, true);
		});

		$btn.on('keydown', function (e) {
			if (isTab(e) && !e.shiftKey && isOpen()) {
				var first = focusables()[0];
				if (first) { e.preventDefault(); first.focus(); }
			}
		});

		$panel.on('keydown', function (e) {
			if (!isTab(e)) { return; }
			var $f = focusables();
			if (e.shiftKey && e.target === $f[0]) {
				e.preventDefault();
				$btn.trigger('focus');
			} else if (!e.shiftKey && e.target === $f[$f.length - 1]) {
				var next = $btn.closest('li').nextAll('li').find('a[href], button')[0];
				if (next) { e.preventDefault(); next.focus(); }
			}
		});

		$btn.add($panel).on('keydown', function (e) {
			if (isEsc(e) && isOpen()) {
				e.preventDefault();
				setOpen(false, true);
			}
		});

		// Close when keyboard focus moves somewhere other than the button or its list.
		$btn.add($panel).on('focusout', function (e) {
			var next = e.relatedTarget;
			if (isOpen() && next && next !== $btn[0] && !$.contains($panel[0], next)) { setOpen(false, false); }
		});
	}

	/* ------------------------------------------------------------------
	 * Marqii menu embed (Menus page): its section titles are <h3> straight
	 * after the page <h1>. Shift its headings up one level for screen
	 * readers (aria-level only, so nothing changes visually). The embed
	 * renders and re-renders itself, so watch for new headings.
	 * ------------------------------------------------------------------ */
	function fixMarqiiHeadings() {
		if (!window.MutationObserver) { return; }
		function apply() {
			var hs = document.querySelectorAll('.marqii-menus h3:not([aria-level]), .marqii-menus h4:not([aria-level]), .marqii-menus h5:not([aria-level])');
			for (var i = 0; i < hs.length; i++) {
				hs[i].setAttribute('aria-level', String(parseInt(hs[i].tagName.charAt(1), 10) - 1));
			}
		}
		var pending = false;
		var obs = new MutationObserver(function () {
			if (pending) { return; }
			pending = true;
			setTimeout(function () { pending = false; apply(); }, 50);
		});
		obs.observe(document.body, { childList: true, subtree: true });
		apply();
	}

	$(function () {
		fixMarqiiHeadings();
		markNewTabLinks(document);
		initMobileMenu();
		initOrderOnline();
	});

	// For content injected later (e.g. third-party embeds).
	window.bellaworksMarkNewTabLinks = markNewTabLinks;
})(jQuery);
