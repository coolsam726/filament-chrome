@php
    /** @var \Coolsam\FilamentChrome\FilamentChromePlugin $plugin */
    /** @var \Coolsam\FilamentChrome\Menu\MenuLayout|null $layout */

    $nav = $plugin->getNavigationType()->value;
    $themeId = $plugin->getTheme()->id();
    $themeBase = $plugin->getTheme()->base();
    $sideNavMode = $plugin->getSideNavMode()->value;
    $treeline = $plugin->hasTreeline() ? 'true' : 'false';
    $offcanvas = ($offcanvas ?? $layout?->sidebarOffcanvas ?? $plugin->shouldSidebarOffcanvas()) ? 'true' : 'false';
    $sidebarClasses = $plugin->getTheme()->sidebar();
    $topbarClasses = $plugin->getTheme()->topbar();
    $brandClasses = $plugin->getTheme()->brand();
    $contentClasses = $plugin->getTheme()->content();
@endphp

{{--
  Body attributes for chrome layout. APP_INVERSE offcanvas flips when MenuLayout
  reports empty secondary (sidebar Livewire re-renders bootstrap marker).
  data-fi-chrome-theme-base mirrors ChromeTheme::base() (JSON "base" authoring hint).
  data-fi-chrome-treeline gates nested-nav rail/tick CSS (plugin → theme → SideNavMode).
--}}
<div
    hidden
    data-fi-chrome-bootstrap
    data-fi-chrome-nav="{{ $nav }}"
    data-fi-chrome-theme="{{ $themeId }}"
    data-fi-chrome-theme-base="{{ $themeBase }}"
    data-fi-chrome-sidebar-offcanvas="{{ $offcanvas }}"
    data-fi-chrome-side-nav-mode="{{ $sideNavMode }}"
    data-fi-chrome-treeline="{{ $treeline }}"
></div>
<script>
    (function () {
        var el = document.querySelector('[data-fi-chrome-bootstrap]');
        if (!el || !document.body) return;
        ['data-fi-chrome-nav', 'data-fi-chrome-theme', 'data-fi-chrome-theme-base', 'data-fi-chrome-sidebar-offcanvas', 'data-fi-chrome-side-nav-mode', 'data-fi-chrome-treeline']
            .forEach(function (attr) {
                var value = el.getAttribute(attr);
                if (value != null) {
                    document.body.setAttribute(attr, value);
                    document.documentElement.setAttribute(attr, value);
                }
            });
        document.body.classList.add('fi-chrome', 'fi-chrome-theme-{{ $themeId }}');
        if (el.getAttribute('data-fi-chrome-treeline') === 'true') {
            document.body.classList.add('fi-chrome-nav--treeline');
            document.documentElement.classList.add('fi-chrome-nav--treeline');
        } else {
            document.body.classList.remove('fi-chrome-nav--treeline');
            document.documentElement.classList.remove('fi-chrome-nav--treeline');
        }
        function addClasses(nodes, classes) {
            var list = (classes || '').split(/\s+/).filter(Boolean);
            if (!list.length) return;
            nodes.forEach(function (node) {
                list.forEach(function (cls) { node.classList.add(cls); });
            });
        }
        addClasses([document.body], @js($contentClasses));
        addClasses(document.querySelectorAll('.fi-sidebar'), @js($sidebarClasses));
        addClasses(document.querySelectorAll('.fi-logo, .fi-sidebar-header-logo-ctn'), @js($brandClasses));
        addClasses(document.querySelectorAll('.fi-topbar'), @js($topbarClasses));
    })();
</script>
