/**
 * Filament Chrome navigation helpers:
 * - Exclusive accordion inside [data-fi-chrome-nav-accordion]
 * - Top "More" overflow for .fi-chrome-top-nav
 * - Sync body[data-fi-chrome-sidebar-offcanvas] from bootstrap / Livewire events
 */
(function () {
  'use strict';

  var ACCORDION_ATTR = 'data-fi-chrome-nav-accordion-armed';
  var ACCORDION_SELECTOR = '[data-fi-chrome-nav-accordion]';
  var armTimer = 0;
  var layoutingTopMore = false;

  function accordionRoot(el) {
    return el && el.closest ? el.closest(ACCORDION_SELECTOR) : null;
  }

  /**
   * Close only sibling <details> under the same parent — nested L2/L3
   * accordions must not collapse their open ancestors.
   */
  function collapseSiblings(openDetails) {
    var root = accordionRoot(openDetails);
    if (!root) return;
    var parent = openDetails.parentElement;
    if (!parent) return;
    Array.prototype.forEach.call(parent.children, function (other) {
      if (
        other !== openDetails &&
        other.matches &&
        other.matches('details.fi-chrome-nav-group-collapsible') &&
        other.open
      ) {
        other.open = false;
      }
    });
  }

  function onToggle(ev) {
    var d = ev.currentTarget || ev.target;
    if (!d || !d.open) return;
    collapseSiblings(d);
  }

  function onSummaryClick(ev) {
    var t = ev.target;
    if (!t || !t.closest) return;
    var summary = t.closest('summary');
    if (!summary) return;
    var details = summary.parentElement;
    if (!details || !details.matches || !details.matches('details.fi-chrome-nav-group-collapsible')) return;
    if (!accordionRoot(details)) return;
    if (details.open) return;
    collapseSiblings(details);
  }

  /**
   * Per sibling group: keep at most one open details, preferring the branch
   * that contains an active leaf.
   */
  function normalizeOpenGroups(root) {
    var parents = new Set();
    root.querySelectorAll('details.fi-chrome-nav-group-collapsible[open]').forEach(function (d) {
      if (d.parentElement) parents.add(d.parentElement);
    });
    parents.forEach(function (parent) {
      var opens = Array.prototype.filter.call(parent.children, function (el) {
        return (
          el.matches &&
          el.matches('details.fi-chrome-nav-group-collapsible[open]')
        );
      });
      if (opens.length <= 1) return;
      var keep = null;
      opens.forEach(function (d) {
        if (d.querySelector('.fi-chrome-nav-active, a.fi-chrome-nav-active, .shamar-nav-active')) {
          keep = d;
        }
      });
      if (!keep) keep = opens[0];
      opens.forEach(function (d) {
        if (d !== keep) d.open = false;
      });
    });
  }

  function armAccordion() {
    document.querySelectorAll(ACCORDION_SELECTOR).forEach(function (root) {
      normalizeOpenGroups(root);
      root.querySelectorAll('details.fi-chrome-nav-group-collapsible').forEach(function (d) {
        if (d.getAttribute(ACCORDION_ATTR) === 'true') return;
        d.setAttribute(ACCORDION_ATTR, 'true');
        d.addEventListener('toggle', onToggle);
      });
    });
  }

  function scheduleArm() {
    if (armTimer || layoutingTopMore) return;
    armTimer = setTimeout(function () {
      armTimer = 0;
      if (layoutingTopMore) return;
      armAccordion();
      syncOffcanvasFromBootstrap();
      layoutTopMore();
    }, 0);
  }

  function syncOffcanvasFromBootstrap() {
    // Prefer the Livewire sidebar marker (updates on navigate) over the
    // BODY_START bootstrap which is only correct on full page loads.
    var el = document.querySelector('.fi-sidebar [data-fi-chrome-bootstrap]')
      || document.querySelector('[data-fi-chrome-bootstrap]');
    if (!el || !document.body) return;
    var value = el.getAttribute('data-fi-chrome-sidebar-offcanvas');
    if (value != null) {
      document.body.setAttribute('data-fi-chrome-sidebar-offcanvas', value);
      document.documentElement.setAttribute('data-fi-chrome-sidebar-offcanvas', value);
    }
  }

  /**
   * Top-nav overflow: show More only when at least one item does not fit.
   * Requires `.fi-chrome-top-nav` to be flex-constrained in the topbar and
   * `.fi-chrome-top-nav__item { flex: 0 0 auto }` so scrollWidth can exceed
   * clientWidth. Packs from the trailing edge (Shamar/Firefly parity) so
   * overflowed L1s are hidden in the track and only appear in More.
   */
  function layoutTopMore() {
    if (layoutingTopMore) return;
    layoutingTopMore = true;
    try {
      document.querySelectorAll('.fi-chrome-top-nav').forEach(function (nav) {
        var track = nav.querySelector('.fi-chrome-top-nav__items');
        var more = nav.querySelector('.fi-chrome-top-nav__more');
        var menu = nav.querySelector('.fi-chrome-top-nav__more-menu');
        if (!track || !more || !menu) return;

        var wasOpen = !menu.hidden;
        var items = Array.prototype.slice.call(
          track.querySelectorAll(':scope > .fi-chrome-top-nav__item'),
        );
        items.forEach(function (item) {
          item.classList.remove('is-overflow-hidden');
        });
        menu.innerHTML = '';
        more.hidden = true;
        menu.hidden = true;

        // Avoid measuring before layout settles.
        if (track.clientWidth <= 0 || !items.length) return;

        // Everything fits in the constrained track — keep More hidden.
        if (track.scrollWidth <= track.clientWidth + 1) return;

        // Confirmed overflow: reveal More, then park trailing items that no longer fit.
        more.hidden = false;
        var overflowed = [];
        var guard = 0;
        while (track.scrollWidth > track.clientWidth + 1 && guard < 40) {
          guard += 1;
          var visible = items.filter(function (item) {
            return !item.classList.contains('is-overflow-hidden');
          });
          if (visible.length <= 1) break;
          var last = visible[visible.length - 1];
          last.classList.add('is-overflow-hidden');
          overflowed.unshift(last);
        }

        // Keep at least one L1 visible; if nothing actually moved, hide More.
        if (!overflowed.length) {
          more.hidden = true;
          return;
        }

        overflowed.forEach(function (item) {
          var clone = item.cloneNode(true);
          clone.classList.remove('is-overflow-hidden', 'fi-chrome-top-nav__item');
          clone.classList.add('fi-chrome-top-nav__more-item');
          menu.appendChild(clone);
        });

        // Preserve open state across re-layouts (MutationObserver / resize).
        menu.hidden = !wasOpen;
      });
    } finally {
      layoutingTopMore = false;
    }
  }

  function bindMoreTriggers() {
    document.addEventListener('click', function (ev) {
      var target = ev.target;
      if (!target || !target.closest) return;

      var trigger = target.closest('[data-fi-chrome-more-trigger]');
      if (trigger) {
        ev.preventDefault();
        ev.stopPropagation();
        var nav = trigger.closest('.fi-chrome-top-nav');
        var menu = nav && nav.querySelector('.fi-chrome-top-nav__more-menu');
        if (menu) menu.hidden = !menu.hidden;
        return;
      }

      // Clicks inside an open More menu should not dismiss it.
      if (target.closest('.fi-chrome-top-nav__more-menu')) return;

      document.querySelectorAll('.fi-chrome-top-nav__more-menu').forEach(function (menu) {
        menu.hidden = true;
      });
    });
  }

  function boot() {
    armAccordion();
    syncOffcanvasFromBootstrap();
    layoutTopMore();
    bindMoreTriggers();
    document.addEventListener('click', onSummaryClick, true);
    document.addEventListener('livewire:navigated', scheduleArm);
    window.addEventListener('resize', scheduleArm);
    if (typeof MutationObserver === 'function') {
      var obs = new MutationObserver(function () {
        if (layoutingTopMore) return;
        scheduleArm();
      });
      obs.observe(document.documentElement, { childList: true, subtree: true });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }

  window.FilamentChromeNav = {
    armAccordion: armAccordion,
    layoutTopMore: layoutTopMore,
    setSidebarOffcanvas: function (on) {
      var value = on ? 'true' : 'false';
      document.body && document.body.setAttribute('data-fi-chrome-sidebar-offcanvas', value);
      document.documentElement.setAttribute('data-fi-chrome-sidebar-offcanvas', value);
    },
  };
})();
