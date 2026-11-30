/**
 * Filament Chrome navigation helpers:
 * - Exclusive accordion inside [data-fi-chrome-nav-accordion]
 * - Top "More" overflow for .fi-chrome-top-nav
 * - Scroll sidebar active item into view on load / Livewire navigate
 * - Sync body[data-fi-chrome-sidebar-offcanvas] from bootstrap / Livewire events
 */
(function () {
  'use strict';

  var ACCORDION_ATTR = 'data-fi-chrome-nav-accordion-armed';
  var ACCORDION_SELECTOR = '[data-fi-chrome-nav-accordion]';
  var ACTIVE_SELECTOR =
    '.fi-chrome-nav-active, .is-active, .shamar-nav-active, .fi-active';
  var SIDEBAR_SCROLLPORT_SELECTOR =
    '.fi-sidebar .fi-sidebar-nav, .fi-sidebar .fi-chrome-sidebar-nav-host';
  var ACTIVE_IN_SIDEBAR_SELECTOR =
    '.fi-chrome-nav-active, .is-active, .shamar-nav-active, .fi-active, [aria-current="page"], [aria-current="true"]';
  var armTimer = 0;
  var layoutingTopMore = false;
  /** Suppress MutationObserver→layout feedback while we portal/rebuild More. */
  var quietMoreDepth = 0;
  var quietMoreTimer = 0;
  var moreMenuSeq = 0;
  /** @type {WeakMap<Element, string>|null} */
  var lastOverflowSig = typeof WeakMap === 'function' ? new WeakMap() : null;
  /** Bumped on boot / Livewire navigate / mobile sidebar open — scroll runs once per token. */
  var scrollActiveToken = 0;
  var lastScrollActiveToken = -1;
  /** User scrolled the sidebar; skip auto-scroll until the next navigation token. */
  var userTouchedSidebarScroll = false;
  var sidebarScrollBound = false;
  /** Extra px below the active item after scrollIntoView (matches ~2.5rem CSS). */
  var ACTIVE_SCROLL_CLEARANCE_PX = 40;

  function accordionRoot(el) {
    return el && el.closest ? el.closest(ACCORDION_SELECTOR) : null;
  }

  function quietMoreActive() {
    // Depth covers sync portal/rebuild work; the timer covers the trailing
    // MutationObserver microtask so portal↔restore cannot re-enter layout.
    return quietMoreDepth > 0 || quietMoreTimer !== 0;
  }

  function beginQuietMoreMutations() {
    quietMoreDepth += 1;
    if (quietMoreTimer) {
      clearTimeout(quietMoreTimer);
      quietMoreTimer = 0;
    }
  }

  function endQuietMoreMutations() {
    quietMoreDepth = Math.max(0, quietMoreDepth - 1);
    if (quietMoreDepth > 0) return;
    if (quietMoreTimer) clearTimeout(quietMoreTimer);
    // Stay quiet through the MutationObserver microtask from our DOM ops.
    quietMoreTimer = setTimeout(function () {
      quietMoreTimer = 0;
    }, 0);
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
        if (d.querySelector(ACTIVE_SELECTOR)) {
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

  function requestScrollActiveIntoView() {
    scrollActiveToken += 1;
    userTouchedSidebarScroll = false;
  }

  function expandAncestorDetails(el) {
    var node = el && el.parentElement;
    while (node && node !== document.documentElement) {
      if (node.tagName === 'DETAILS' && !node.open) {
        node.open = true;
      }
      node = node.parentElement;
    }
  }

  function sidebarAllowsAutoScroll(sidebar) {
    if (!sidebar || !sidebar.isConnected) return false;
    if (sidebar.hasAttribute('inert')) return false;
    var style = window.getComputedStyle ? window.getComputedStyle(sidebar) : null;
    if (style && (style.display === 'none' || style.visibility === 'hidden')) {
      return false;
    }
    // Mobile / offcanvas drawer: only when open.
    if (
      sidebar.classList.contains('fi-sidebar-open') ||
      window.matchMedia('(min-width: 1024px)').matches
    ) {
      return true;
    }
    return false;
  }

  /**
   * Prefer a leaf active item over an ancestor summary that only marks the
   * active branch (isActiveBranch).
   */
  function findActiveSidebarNavItem(scrollport) {
    if (!scrollport || !scrollport.querySelectorAll) return null;
    var nodes = scrollport.querySelectorAll(ACTIVE_IN_SIDEBAR_SELECTOR);
    var best = null;
    Array.prototype.forEach.call(nodes, function (el) {
      if (!el || el.nodeType !== 1) return;
      if (el.closest && el.closest('.fi-topbar, .fi-chrome-top-nav__more-menu')) {
        return;
      }
      // Skip group summaries when a descendant leaf also carries active.
      if (
        el.matches &&
        el.matches('summary') &&
        el.parentElement &&
        el.parentElement.querySelector(
          '.fi-chrome-nav-tree ' + ACTIVE_IN_SIDEBAR_SELECTOR,
        )
      ) {
        return;
      }
      best = el;
    });
    return best;
  }

  function isFullyVisibleInScrollport(el, scrollport) {
    if (!el || !scrollport) return true;
    var er = el.getBoundingClientRect();
    var cr = scrollport.getBoundingClientRect();
    // Include bottom clearance so "flush at bottom" is treated as not settled.
    return (
      er.top >= cr.top - 1 &&
      er.bottom + ACTIVE_SCROLL_CLEARANCE_PX <= cr.bottom + 1
    );
  }

  /**
   * After scrollIntoView, nudge the scrollport so the active item keeps
   * clearance below (CSS scroll-margin-bottom alone is not always enough
   * with Soft Floating overflow / nested accordion open).
   */
  function ensureActiveScrollClearance(el, scrollport) {
    if (!el || !scrollport || typeof scrollport.scrollBy !== 'function') {
      return;
    }
    var er = el.getBoundingClientRect();
    var cr = scrollport.getBoundingClientRect();
    var deficit = er.bottom + ACTIVE_SCROLL_CLEARANCE_PX - cr.bottom;
    if (deficit > 1) {
      scrollport.scrollBy({ top: deficit, left: 0 });
    }
  }

  function scrollItemIntoSidebar(el, scrollport) {
    if (!el || typeof el.scrollIntoView !== 'function') return;
    expandAncestorDetails(el);
    // Let <details> open + accordion normalize settle before measuring.
    requestAnimationFrame(function () {
      requestAnimationFrame(function () {
        if (userTouchedSidebarScroll) return;
        el.scrollIntoView({ block: 'nearest', inline: 'nearest' });
        if (!isFullyVisibleInScrollport(el, scrollport)) {
          el.scrollIntoView({ block: 'center', inline: 'nearest' });
        }
        ensureActiveScrollClearance(el, scrollport);
      });
    });
  }

  /**
   * Once per navigation token: expand ancestors and scroll the active chrome
   * nav item into the sidebar scrollport (SIDE / APP / APP_INVERSE / mobile).
   */
  function scrollActiveNavIntoView() {
    if (userTouchedSidebarScroll) return;
    if (lastScrollActiveToken === scrollActiveToken) return;

    var scrolledAny = false;
    var deferred = false;

    document.querySelectorAll(SIDEBAR_SCROLLPORT_SELECTOR).forEach(function (scrollport) {
      var sidebar = scrollport.closest ? scrollport.closest('.fi-sidebar') : null;
      if (!sidebarAllowsAutoScroll(sidebar)) {
        // Allow a later open (mobile drawer) to retry this token.
        deferred = true;
        return;
      }
      var active = findActiveSidebarNavItem(scrollport);
      if (!active) return;
      scrolledAny = true;
      scrollItemIntoSidebar(active, scrollport);
    });

    // Consume the token when we scrolled, or when nothing is waiting on a
    // closed drawer (desktop with no match / already visible hosts).
    if (scrolledAny || !deferred) {
      lastScrollActiveToken = scrollActiveToken;
    }
  }

  function onSidebarUserScroll(ev) {
    var t = ev && ev.target;
    if (!t || !t.closest) return;
    if (!t.closest(SIDEBAR_SCROLLPORT_SELECTOR)) return;
    userTouchedSidebarScroll = true;
  }

  function bindSidebarScrollGuard() {
    if (sidebarScrollBound) return;
    sidebarScrollBound = true;
    document.addEventListener('wheel', onSidebarUserScroll, { passive: true, capture: true });
    document.addEventListener('touchmove', onSidebarUserScroll, { passive: true, capture: true });
  }

  function watchSidebarOpenForScroll() {
    if (typeof MutationObserver !== 'function') return;
    var obs = new MutationObserver(function (mutations) {
      for (var i = 0; i < mutations.length; i += 1) {
        var m = mutations[i];
        if (m.type !== 'attributes' || m.attributeName !== 'class') continue;
        var el = m.target;
        if (
          el &&
          el.classList &&
          el.classList.contains('fi-sidebar') &&
          el.classList.contains('fi-sidebar-open')
        ) {
          requestScrollActiveIntoView();
          scheduleArm();
          return;
        }
      }
    });
    document.querySelectorAll('.fi-sidebar').forEach(function (sidebar) {
      obs.observe(sidebar, { attributes: true, attributeFilter: ['class'] });
    });
    // Sidebar may morph in later — re-attach via the document observer in boot.
    window.__fiChromeSidebarOpenObs = obs;
  }

  function observeNewSidebars(mutations) {
    var obs = window.__fiChromeSidebarOpenObs;
    if (!obs || !mutations) return;
    for (var i = 0; i < mutations.length; i += 1) {
      var added = mutations[i].addedNodes;
      for (var j = 0; j < added.length; j += 1) {
        var node = added[j];
        if (!node || node.nodeType !== 1) continue;
        if (node.classList && node.classList.contains('fi-sidebar')) {
          obs.observe(node, { attributes: true, attributeFilter: ['class'] });
        }
        if (node.querySelectorAll) {
          node.querySelectorAll('.fi-sidebar').forEach(function (sidebar) {
            obs.observe(sidebar, { attributes: true, attributeFilter: ['class'] });
          });
        }
      }
    }
  }

  function scheduleArm() {
    if (armTimer || layoutingTopMore || quietMoreActive()) return;
    armTimer = setTimeout(function () {
      armTimer = 0;
      if (layoutingTopMore || quietMoreActive()) return;
      armAccordion();
      syncOffcanvasFromBootstrap();
      layoutTopMore();
      scrollActiveNavIntoView();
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

  function ensureNavId(nav) {
    var id = nav.getAttribute('data-fi-chrome-more-owner');
    if (id) return id;
    moreMenuSeq += 1;
    id = 'fi-chrome-more-' + moreMenuSeq;
    nav.setAttribute('data-fi-chrome-more-owner', id);
    return id;
  }

  function getMoreShell(nav) {
    return nav.querySelector(':scope > .fi-chrome-top-nav__more');
  }

  function getMoreTrigger(nav) {
    var more = getMoreShell(nav);
    return more && more.querySelector('[data-fi-chrome-more-trigger]');
  }

  /**
   * Menu may be portaled to <body> to escape Filament `.fi-topbar-ctn`
   * `overflow-x-clip`, which otherwise clips the absolutely positioned panel.
   */
  function getMoreMenu(nav) {
    var more = getMoreShell(nav);
    var local = more && more.querySelector(':scope > .fi-chrome-top-nav__more-menu');
    if (local) return local;
    var owner = nav.getAttribute('data-fi-chrome-more-owner');
    if (!owner) return null;
    return document.querySelector(
      '.fi-chrome-top-nav__more-menu[data-fi-chrome-more-owner="' + owner + '"]',
    );
  }

  function restoreMoreMenu(nav, menu) {
    var more = getMoreShell(nav);
    if (!more || !menu || menu.parentElement === more) return;
    beginQuietMoreMutations();
    try {
      more.appendChild(menu);
      menu.style.position = '';
      menu.style.top = '';
      menu.style.left = '';
      menu.style.right = '';
      menu.style.insetInlineEnd = '';
      menu.style.zIndex = '';
    } finally {
      endQuietMoreMutations();
    }
  }

  function positionMoreMenu(trigger, menu) {
    if (!trigger || !menu || !document.body) return;
    var owner = trigger.closest('.fi-chrome-top-nav');
    var ownerId = owner ? ensureNavId(owner) : null;
    if (ownerId) menu.setAttribute('data-fi-chrome-more-owner', ownerId);

    beginQuietMoreMutations();
    try {
      // Portal out of the clipped topbar stacking/overflow context.
      if (menu.parentElement !== document.body) {
        document.body.appendChild(menu);
      }

      var rect = trigger.getBoundingClientRect();
      menu.style.position = 'fixed';
      menu.style.top = Math.round(rect.bottom + 4) + 'px';
      menu.style.left = 'auto';
      menu.style.right = Math.round(Math.max(8, window.innerWidth - rect.right)) + 'px';
      menu.style.zIndex = '80';
    } finally {
      endQuietMoreMutations();
    }
  }

  function setMoreOpen(nav, open) {
    var trigger = getMoreTrigger(nav);
    var menu = getMoreMenu(nav);
    if (!menu) return;
    if (open) {
      positionMoreMenu(trigger, menu);
      menu.hidden = false;
      if (trigger) trigger.setAttribute('aria-expanded', 'true');
    } else {
      menu.hidden = true;
      if (trigger) trigger.setAttribute('aria-expanded', 'false');
      restoreMoreMenu(nav, menu);
    }
  }

  function closeAllMoreMenus(exceptNav) {
    document.querySelectorAll('.fi-chrome-top-nav').forEach(function (nav) {
      if (exceptNav && nav === exceptNav) return;
      setMoreOpen(nav, false);
    });
  }

  function appendOverflowItem(menu, item) {
    var source = item.querySelector(':scope > template[data-fi-chrome-more-source]');
    if (source && source.content) {
      menu.appendChild(source.content.cloneNode(true));
      return;
    }

    // Fallback for plain anchors without a template.
    var link = item.matches && item.matches('a') ? item : item.querySelector('a');
    if (link) {
      var clone = document.createElement('a');
      clone.className = 'fi-chrome-top-nav__more-item fi-chrome-nav-item';
      clone.href = link.getAttribute('href') || '#';
      clone.textContent = (link.textContent || '').trim();
      if (link.classList.contains('fi-chrome-nav-active') || link.classList.contains('is-active')) {
        clone.classList.add('fi-chrome-nav-active', 'is-active');
      }
      menu.appendChild(clone);
    }
  }

  function itemIsActiveBranch(item) {
    if (!item) return false;
    if (
      item.classList.contains('fi-chrome-nav-active') ||
      item.classList.contains('is-active') ||
      item.classList.contains('shamar-nav-active') ||
      item.classList.contains('fi-active')
    ) {
      return true;
    }
    return !!item.querySelector(ACTIVE_SELECTOR);
  }

  function moreActiveClassList(nav) {
    var trigger = getMoreTrigger(nav);
    var raw =
      (nav && nav.getAttribute('data-fi-chrome-more-active-class')) ||
      (trigger && trigger.getAttribute('data-fi-chrome-more-active-class')) ||
      '';
    return ['fi-chrome-nav-active', 'is-active'].concat(
      raw.split(/\s+/).filter(Boolean),
    );
  }

  /**
   * Paint the More trigger as parent-active when any stashed L1 (or descendant)
   * is the current page — matches Default + Shamar active hooks.
   */
  function syncMoreActive(nav, overflowed) {
    var trigger = getMoreTrigger(nav);
    if (!trigger) return;
    var active = (overflowed || []).some(itemIsActiveBranch);
    moreActiveClassList(nav).forEach(function (cls) {
      trigger.classList.toggle(cls, active);
    });
    trigger.setAttribute('aria-current', active ? 'true' : 'false');
  }

  function overflowSignature(overflowed) {
    return overflowed
      .map(function (item) {
        return (
          item.getAttribute('data-fi-chrome-item-key') ||
          item.textContent.replace(/\s+/g, ' ').trim()
        );
      })
      .join('\u0001');
  }

  /**
   * Measure which trailing L1s overflow. Mutates is-overflow-hidden on items
   * and more.hidden; does not touch menu contents.
   *
   * @returns {Element[]}
   */
  function measureOverflow(track, more, items) {
    items.forEach(function (item) {
      item.classList.remove('is-overflow-hidden');
    });
    more.hidden = true;

    if (track.clientWidth <= 0 || !items.length) {
      return [];
    }

    if (track.scrollWidth <= track.clientWidth + 1) {
      return [];
    }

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

    if (!overflowed.length) {
      more.hidden = true;
    }

    return overflowed;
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
    beginQuietMoreMutations();
    try {
      document.querySelectorAll('.fi-chrome-top-nav').forEach(function (nav) {
        ensureNavId(nav);
        var track = nav.querySelector('.fi-chrome-top-nav__items');
        var more = getMoreShell(nav);
        var menu = getMoreMenu(nav);
        var trigger = getMoreTrigger(nav);
        if (!track || !more || !menu) return;

        var wasOpen = !menu.hidden;
        var items = Array.prototype.slice.call(
          track.querySelectorAll(':scope > .fi-chrome-top-nav__item'),
        );

        var overflowed = measureOverflow(track, more, items);

        if (!overflowed.length) {
          if (menu.childNodes.length) menu.innerHTML = '';
          menu.hidden = true;
          if (trigger) trigger.setAttribute('aria-expanded', 'false');
          restoreMoreMenu(nav, menu);
          syncMoreActive(nav, []);
          if (lastOverflowSig) lastOverflowSig.set(nav, '');
          return;
        }

        var sig = overflowSignature(overflowed);
        var prev = lastOverflowSig ? lastOverflowSig.get(nav) : null;
        var canReuse =
          prev === sig &&
          menu.childNodes.length > 0 &&
          menu.querySelectorAll('a[href]').length > 0;

        if (!canReuse) {
          menu.innerHTML = '';
          overflowed.forEach(function (item) {
            appendOverflowItem(menu, item);
          });
          if (lastOverflowSig) lastOverflowSig.set(nav, sig);
          // Fresh clones need exclusive-accordion listeners (MutationObserver is quieted).
          armAccordion();
        }

        syncMoreActive(nav, overflowed);

        // Preserve open state across re-layouts without detaching in-flight
        // clicks when overflow membership is unchanged.
        if (wasOpen) {
          if (canReuse && menu.parentElement === document.body) {
            positionMoreMenu(trigger, menu);
            menu.hidden = false;
            if (trigger) trigger.setAttribute('aria-expanded', 'true');
          } else {
            setMoreOpen(nav, true);
          }
        } else {
          menu.hidden = true;
          if (trigger) trigger.setAttribute('aria-expanded', 'false');
        }
      });
    } finally {
      layoutingTopMore = false;
      endQuietMoreMutations();
    }
  }

  function mutationIsMoreMenuOnly(mutations) {
    if (!mutations || !mutations.length) return false;
    for (var i = 0; i < mutations.length; i += 1) {
      var m = mutations[i];
      var nodes = [];
      if (m.target && m.target.nodeType === 1) nodes.push(m.target);
      var j;
      for (j = 0; j < m.addedNodes.length; j += 1) nodes.push(m.addedNodes[j]);
      for (j = 0; j < m.removedNodes.length; j += 1) nodes.push(m.removedNodes[j]);
      for (j = 0; j < nodes.length; j += 1) {
        var node = nodes[j];
        if (!node || node.nodeType !== 1) {
          // Text nodes inside the more menu are fine.
          if (node && node.parentElement) {
            var p = node.parentElement;
            if (
              p.classList &&
              (p.classList.contains('fi-chrome-top-nav__more-menu') ||
                p.closest('.fi-chrome-top-nav__more-menu') ||
                p.closest('.fi-chrome-top-nav__more'))
            ) {
              continue;
            }
          }
          continue;
        }
        var el = node;
        var inMore =
          (el.classList && el.classList.contains('fi-chrome-top-nav__more-menu')) ||
          (el.closest && el.closest('.fi-chrome-top-nav__more-menu')) ||
          (el.classList && el.classList.contains('fi-chrome-top-nav__more')) ||
          (el.closest && el.closest('.fi-chrome-top-nav__more'));
        if (!inMore) return false;
      }
    }
    return true;
  }

  function bindMoreTriggers() {
    // Capture phase so Filament/Alpine click-outside handlers cannot dismiss
    // the menu before we toggle it open. stopImmediatePropagation is scoped
    // to the More *trigger* only — never to menu item <a> clicks.
    document.addEventListener(
      'click',
      function (ev) {
        var target = ev.target;
        if (!target || !target.closest) return;

        var trigger = target.closest('[data-fi-chrome-more-trigger]');
        if (trigger) {
          ev.preventDefault();
          ev.stopPropagation();
          if (typeof ev.stopImmediatePropagation === 'function') {
            ev.stopImmediatePropagation();
          }
          var nav = trigger.closest('.fi-chrome-top-nav');
          if (!nav) return;
          var menu = getMoreMenu(nav);
          var open = !(menu && !menu.hidden);
          closeAllMoreMenus(nav);
          setMoreOpen(nav, open);
          return;
        }

        var menuEl = target.closest('.fi-chrome-top-nav__more-menu');
        if (menuEl) {
          // Real overflow links must navigate. Do not preventDefault / stop
          // the event. Close after a link click so SPA navigations tidy up;
          // full-page loads will tear the menu down anyway.
          var link = target.closest('a[href]');
          if (link && menuEl.contains(link)) {
            var href = link.getAttribute('href');
            if (href && href !== '#') {
              var owner = menuEl.getAttribute('data-fi-chrome-more-owner');
              var ownerNav = owner
                ? document.querySelector(
                    '.fi-chrome-top-nav[data-fi-chrome-more-owner="' + owner + '"]',
                  )
                : null;
              // Defer close so we do not detach the <a> before the browser /
              // Livewire handles navigation.
              setTimeout(function () {
                if (ownerNav) setMoreOpen(ownerNav, false);
                else closeAllMoreMenus();
              }, 0);
            }
          }
          return;
        }

        closeAllMoreMenus();
      },
      true,
    );

    window.addEventListener('scroll', function () {
      document.querySelectorAll('.fi-chrome-top-nav').forEach(function (nav) {
        var menu = getMoreMenu(nav);
        if (!menu || menu.hidden) return;
        var trigger = getMoreTrigger(nav);
        positionMoreMenu(trigger, menu);
      });
    }, true);
  }

  function boot() {
    bindSidebarScrollGuard();
    watchSidebarOpenForScroll();
    requestScrollActiveIntoView();
    armAccordion();
    syncOffcanvasFromBootstrap();
    layoutTopMore();
    scrollActiveNavIntoView();
    bindMoreTriggers();
    document.addEventListener('click', onSummaryClick, true);
    document.addEventListener('livewire:navigated', function () {
      requestScrollActiveIntoView();
      scheduleArm();
    });
    window.addEventListener('resize', scheduleArm);
    if (typeof MutationObserver === 'function') {
      var obs = new MutationObserver(function (mutations) {
        observeNewSidebars(mutations);
        if (layoutingTopMore || quietMoreActive()) return;
        if (mutationIsMoreMenuOnly(mutations)) return;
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
    scrollActiveNavIntoView: scrollActiveNavIntoView,
    requestScrollActiveIntoView: requestScrollActiveIntoView,
    setSidebarOffcanvas: function (on) {
      var value = on ? 'true' : 'false';
      document.body && document.body.setAttribute('data-fi-chrome-sidebar-offcanvas', value);
      document.documentElement.setAttribute('data-fi-chrome-sidebar-offcanvas', value);
    },
  };
})();
