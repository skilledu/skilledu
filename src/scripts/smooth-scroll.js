/* ==========================================================================
   Skilled.U Centralized Smooth Scrolling (Lenis)
   - Single global instance shared across all Astro pages via BaseLayout
   - Preserves native mobile touch scrolling (syncTouch: false)
   - Respects prefers-reduced-motion: reduce
   - Compatible with scroll-reveal.js, IntersectionObserver, sticky navbar,
     Bootstrap modals/tabs/accordions, anchors, and browser back/forward
   ========================================================================== */
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';

const REDUCED_MOTION =
  typeof window !== 'undefined' &&
  typeof window.matchMedia === 'function' &&
  window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const PREVENT_SELECTOR = [
  '.modal',
  '.modal-dialog',
  '.modal-body',
  '.offcanvas',
  '.tgmobile__menu',
  '.tgmobile__menu-box',
  '.select2-dropdown',
  '.select2-results__options',
  '[data-lenis-prevent]',
  'textarea',
].join(',');

function getHeaderOffset() {
  const sticky = document.getElementById('sticky-header');
  if (!sticky) return 0;
  const h = sticky.getBoundingClientRect().height;
  return h > 0 ? Math.ceil(h) + 12 : 0;
}

function stopLoop() {
  if (window.__skLenisRafId != null) {
    window.cancelAnimationFrame(window.__skLenisRafId);
    window.__skLenisRafId = null;
  }
}

function destroyLenis() {
  stopLoop();
  if (window.__skLenis) {
    window.__skLenis.destroy();
    window.__skLenis = null;
  }
}

function startLoop(instance) {
  stopLoop();
  function raf(time) {
    if (!window.__skLenis || window.__skLenis !== instance) return;
    instance.raf(time);
    window.__skLenisRafId = window.requestAnimationFrame(raf);
  }
  window.__skLenisRafId = window.requestAnimationFrame(raf);
}

function initLenis() {
  if (REDUCED_MOTION) {
    destroyLenis();
    return null;
  }

  // Reuse existing instance if already active on the same document
  if (window.__skLenis) {
    window.__skLenis.resize();
    return window.__skLenis;
  }

  const lenis = new Lenis({
    duration: 1.05,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    smoothWheel: true,
    syncTouch: false,
    wheelMultiplier: 1,
    touchMultiplier: 1,
    autoRaf: false,
    anchors: false,
    prevent: (node) => {
      if (!node || node.nodeType !== 1) return false;
      return Boolean(node.closest(PREVENT_SELECTOR));
    },
  });

  window.__skLenis = lenis;
  startLoop(lenis);
  return lenis;
}

function bindGlobalListeners() {
  if (window.__skLenisListenersBound) return;
  window.__skLenisListenersBound = true;

  // Smooth internal anchor navigation (preserves URL hash & clears sticky header)
  document.addEventListener(
    'click',
    (event) => {
      const target = event.target;
      if (!(target instanceof Element)) return;

      // Support existing scroll-to-top button
      const scrollTopBtn = target.closest('.scroll-to-target, .scroll__top');
      if (scrollTopBtn && window.__skLenis) {
        const dest = scrollTopBtn.getAttribute('data-target');
        if (!dest || dest === 'html' || dest === 'body') {
          event.preventDefault();
          window.__skLenis.scrollTo(0, { duration: 0.9 });
          return;
        }
        const el = document.querySelector(dest);
        if (el) {
          event.preventDefault();
          window.__skLenis.scrollTo(el, {
            offset: -getHeaderOffset(),
            duration: 0.9,
          });
          return;
        }
      }

      const link = target.closest('a[href]');
      if (!link || !window.__skLenis) return;

      // Skip modified clicks, new tabs, downloads, and Bootstrap toggles
      if (
        event.defaultPrevented ||
        event.button !== 0 ||
        event.metaKey ||
        event.ctrlKey ||
        event.shiftKey ||
        event.altKey ||
        link.hasAttribute('download') ||
        link.getAttribute('target') === '_blank' ||
        link.hasAttribute('data-bs-toggle')
      ) {
        return;
      }

      const rawHref = link.getAttribute('href') || '';
      if (!rawHref.includes('#')) return;

      // Resolve URL against current location to handle both "#section" and "/page.html#section"
      let url;
      try {
        url = new URL(link.href, window.location.href);
      } catch {
        return;
      }

      const samePage =
        url.origin === window.location.origin &&
        url.pathname === window.location.pathname &&
        url.search === window.location.search;
      if (!samePage) return;

      const hash = url.hash;
      if (!hash || hash === '#' || hash === '#0') return;

      const id = decodeURIComponent(hash.slice(1));
      const destEl = document.getElementById(id);
      if (!destEl) return;

      event.preventDefault();
      window.__skLenis.scrollTo(destEl, {
        offset: -getHeaderOffset(),
        duration: 0.9,
      });

      if (window.location.hash !== hash) {
        window.history.pushState(null, '', hash);
      }
    },
    { passive: false }
  );

  // Recalculate scroll limits when dynamic content changes height
  window.addEventListener('load', () => {
    if (window.__skLenis) window.__skLenis.resize();
  });
  document.addEventListener('shown.bs.tab', () => {
    if (window.__skLenis) window.__skLenis.resize();
  });
  document.addEventListener('shown.bs.collapse', () => {
    if (window.__skLenis) window.__skLenis.resize();
  });
  document.addEventListener('hidden.bs.collapse', () => {
    if (window.__skLenis) window.__skLenis.resize();
  });

  // Ensure bfcache back/forward restores scroll cleanly without freezing
  window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
      const lenis = initLenis();
      if (lenis) {
        lenis.resize();
        startLoop(lenis);
      }
    }
  });

  // Pause/cleanup cleanly on page swap (Astro client-side navigation compatibility)
  document.addEventListener('astro:before-swap', destroyLenis);
  document.addEventListener('astro:page-load', () => {
    const lenis = initLenis();
    if (lenis) lenis.resize();
  });
}

bindGlobalListeners();
initLenis();
