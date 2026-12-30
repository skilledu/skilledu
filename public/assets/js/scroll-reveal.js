/* ==========================================================================
   Skilled.U Centralized Motion Controller
   1. Homepage Hero Domino Word Slide (unchanged, separate system)
   2. Global 3D Scroll-Reveal — Smooth, Zero-Lag, EVERY section & element
      - Animates below-breadcrumb top content on inner pages too
        (All Courses, Contact Us, Events, About Us, Blog, Course pages)
      - Scroll DOWN into viewport  -> play 3D reveal (1000ms, smooth stagger)
      - Scroll UP                  -> NEVER animate; keep visible
      - Exit BELOW viewport (UP)   -> reset silently for next downward replay
      - Ultra-lightweight: zero scroll-time DOM scans, debounced MutationObserver
   ========================================================================== */
(function () {
  'use strict';

  var REDUCED_MOTION =
    typeof window.matchMedia === 'function' &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function afterPreloader(callback) {
    var done = false;
    function run() {
      if (done) return;
      done = true;
      window.requestAnimationFrame(function () {
        window.requestAnimationFrame(callback);
      });
    }

    var preloader = document.getElementById('preloader');
    if (!preloader) {
      setTimeout(run, 60);
      return;
    }

    var ps = window.getComputedStyle(preloader);
    if (ps.display === 'none' || ps.visibility === 'hidden' || parseFloat(ps.opacity) <= 0.1) {
      setTimeout(run, 60);
      return;
    }

    if (document.readyState === 'complete') {
      setTimeout(run, 180);
    } else {
      window.addEventListener('load', function () { setTimeout(run, 180); }, { once: true });
    }
    setTimeout(run, 1000);
  }

  /* ------------------------------------------------------------------
     1. HOMEPAGE HERO — DOMINO WORD SLIDE (unchanged)
     ------------------------------------------------------------------ */
  function initHeroDomino() {
    var hero = document.querySelector('.hero-banner-custom');
    if (!hero) return;

    var hasDomino = hero.querySelector('.domino-word, .domino-sub, .domino-cta');
    if (!hasDomino) return;

    var root = document.documentElement;
    if (REDUCED_MOTION) {
      root.classList.add('hero-domino-ready');
      return;
    }

    root.classList.remove('hero-domino-ready');
    root.classList.add('hero-domino-init');

    afterPreloader(function () {
      root.classList.add('hero-domino-ready');
    });
  }

  /* ------------------------------------------------------------------
     1C. BREADCRUMB HEADING ENTRANCE (48 BREADCRUMB PAGES)
     ------------------------------------------------------------------ */
  function initBreadcrumbTitle() {
    var title = document.querySelector('.breadcrumb__area .breadcrumb__content .title');
    if (!title) return;

    var root = document.documentElement;
    if (REDUCED_MOTION) {
      root.classList.add('bc-title-ready');
      return;
    }

    root.classList.remove('bc-title-ready');
    root.classList.add('bc-title-init');

    afterPreloader(function () {
      root.classList.add('bc-title-ready');
    });
  }

  /* ------------------------------------------------------------------
     2. GLOBAL 3D SCROLL-REVEAL — SMOOTH & COMPLETE
     ------------------------------------------------------------------ */
  var EXCLUDE_SELECTOR = [
    'header',
    '#sticky-header',
    '.tg-header__top',
    '.tgmobile__menu',
    '.tgmobile__menu-backdrop',
    '#preloader',
    '.scroll__top',
    '.scroll-to-target',
    '.breadcrumb__area',
    '.banner-area',
    '.hero-banner-custom',
    '.domino-word',
    '.domino-sub',
    '.domino-cta',
    '.odometer',
    '.modal',
    '.offcanvas',
    '.dropdown-menu',
    '.collapse:not(.show)',
    '.sr-no-reveal',
    'script',
    'style',
    'noscript',
    'svg'
  ].join(',');

  var MARQUEE_SELECTOR = '.marquee-content, .slide-track';

  function isInsideMovingTrack(el) {
    if (el.closest(MARQUEE_SELECTOR)) return true;
    // Allow static CSS-grid course lists (.sk-course-list) even though they reuse .swiper-wrapper markup
    if (el.closest('.sk-course-list')) return false;
    // Allow inner course & testimonial cards inside Swiper slides (never .swiper-slide itself)
    if (el.matches('.courses__item, .testimonial__item')) return false;
    return !!el.closest('.swiper-wrapper, .swiper-slide');
  }

  function isExcluded(el) {
    if (!el || el.nodeType !== 1) return true;
    if (el.closest(EXCLUDE_SELECTOR)) return true;
    if (el.matches(MARQUEE_SELECTOR)) return true;
    if (el.matches('.swiper-wrapper, .swiper-slide') && !el.closest('.sk-course-list')) return true;
    var cs = window.getComputedStyle(el);
    if (cs.display === 'none' || cs.visibility === 'hidden') return true;
    if (cs.position === 'fixed') return true;
    return false;
  }

  function hasAncestorInSet(el, set) {
    var parent = el.parentElement;
    while (parent) {
      if (set.has(parent)) return true;
      parent = parent.parentElement;
    }
    return false;
  }

  var ELEMENT_SELECTORS = [
    // Major visual cards & media wrappers
    '.about__images-four',
    '.about__images',
    '.about-story__image',
    '.mern-img-area',
    '.faq__img',
    '.faq__img-wrap',
    '.cta__img',
    '.video__area',
    '.docker__img',
    '.courses__item-thumb',
    '.courses__item-content',
    '.courses__details-thumb',
    '.blog__post-thumb',
    '.blog__details-thumb',
    '.categories__item',
    '.fact__item',
    '.testimonial__item',
    '.blog__post-item',
    '.blog-card',
    '.features__item',
    '.accordion-item',
    '.program-card',
    '.glass-card',
    '.lead-team-card',
    '.ceremony-card',
    '.ceremony-grid-item',
    '.gallery-item',
    '.skilledu-card',
    '.skilledu-video-card',
    '.testimonial-portrait-card',
    '.review-trust-bar',
    '.course-card',
    '.event-card',
    '.review-card',
    '.masonry-item',
    '.card',
    '.stat-card',
    '.stats-card',
    '.info-card',
    '.metric-card',
    '.curriculum-item',
    '.module-card',
    '.syllabus-card',
    '.benefit-card',
    '.highlight-card',
    '.internship-card',
    '.policy-section',
    '.policy-card',
    '.legal-section',
    '.enq-card',
    '.about-story__milestone',
    '.webinar-card',
    '.choose__item-four',
    '.work__item',
    '.work__list-box',
    '.work_images',
    '.instructor__item',
    '.find-courses__item',
    '.fact__item-two',
    '.QR_parent_my',
    '.feedback-points li',
    // Career page complete card & box components
    '.pillar-card',
    '.stand-out-pill-card',
    '.hiring-partner-card',
    '.opportunity-card',
    '.eligibility-card',
    '.linkedin-job-board-box',
    '.success-story-card',
    '.advantage-box',
    '.faq-category-header',
    '.mv-card',
    '.about-area .main-img',
    '.about__images-two',
    // Navigation tabs, headers inside content sections
    '.courses__nav',
    '.section__title',
    '.section__title-wrap',
    '.sec-title',
    '.section-title',
    '.section-header',
    '.ceremony-section-header',
    '.blog-post-header',
    '.course-section-header',
    '.webinar-header',
    // Lists, CTAs, buttons, forms, maps
    '.about__info-list-item',
    '.contact__info-wrap li',
    '.contact-info-wrap li',
    '.courses__explore-wrap',
    '.hero-cta-wrap',
    '.tg-button-wrap',
    '.webinar-cta',
    '.cta__inner',
    '.cta-banner',
    '.cta-section',
    '.newsletter__wrap',
    '.contact__form-wrap',
    '.contact-form-wrap',
    '.contact-map',
    // Generic element-level catch-all
    'section h1, section h2, section h3, section h4, section h5',
    'section p, section blockquote, section figure, section form, section .table-responsive',
    'section .sub-title, section .badge, section .btn, section button',
    'section img, article h1, article h2, article h3, article h4, article p, article img, article .btn',
    'footer .footer__widget, footer .footer__bottom'
  ].join(',');

  function collectEligibleElements(rootNode) {
    if (!rootNode || !rootNode.querySelectorAll) return [];
    var candidateSet = new Set();

    var raw = rootNode.querySelectorAll(ELEMENT_SELECTORS);
    for (var i = 0; i < raw.length; i++) {
      var el = raw[i];
      if (isExcluded(el)) continue;
      if (isInsideMovingTrack(el)) continue;
      if (el.querySelector && el.querySelector('.odometer') && !el.classList.contains('fact__item') && !el.classList.contains('fact__item-two')) {
        continue;
      }
      var r = el.getBoundingClientRect();
      if (el.tagName === 'IMG') {
        if (el.complete && (r.width === 0 || r.height === 0)) continue;
        if (el.complete && r.width < 36 && r.height < 36) continue;
      } else {
        if (r.width === 0 || r.height === 0) continue;
        if (r.height < 14 || r.width < 28) continue;
      }
      candidateSet.add(el);
    }

    var sections = rootNode.querySelectorAll('section, article, footer');
    for (var s = 0; s < sections.length; s++) {
      var sec = sections[s];
      if (isExcluded(sec)) continue;
      if (candidateSet.has(sec)) continue;

      var covered = hasAncestorInSet(sec, candidateSet);
      if (!covered) {
        candidateSet.forEach(function (c) {
          if (!covered && sec.contains(c)) covered = true;
        });
      }
      if (!covered) {
        var sr = sec.getBoundingClientRect();
        if (sr.height >= 16 && sr.width >= 32) {
          candidateSet.add(sec);
        }
      }
    }

    var targets = [];
    candidateSet.forEach(function (el) {
      if (hasAncestorInSet(el, candidateSet)) return;
      targets.push(el);
    });

    return targets;
  }

  function computeStaggerDelay(el) {
    var parent = el.parentElement;
    if (!parent) return 0;

    if (
      parent.matches('[class*="col-"]') &&
      parent.parentElement &&
      parent.parentElement.classList.contains('row')
    ) {
      var colSiblings = Array.from(parent.parentElement.children)
        .map(function (col) {
          return col.classList.contains('sr-reveal') ? col : col.querySelector('.sr-reveal');
        })
        .filter(Boolean);
      var cIdx = colSiblings.indexOf(el);
      return cIdx > 0 ? (cIdx % 6) * 75 : 0;
    }

    var direct = Array.from(parent.children).filter(function (c) {
      return c.classList.contains('sr-reveal');
    });
    if (direct.length > 1) {
      var dIdx = direct.indexOf(el);
      return dIdx > 0 ? (dIdx % 6) * 75 : 0;
    }
    return 0;
  }

  function resetSilently(el) {
    if (!el.classList.contains('is-visible')) return;
    el.classList.add('sr-no-transition');
    el.style.transitionDelay = '0ms';
    el.classList.remove('is-visible');
    window.requestAnimationFrame(function () {
      window.requestAnimationFrame(function () {
        el.classList.remove('sr-no-transition');
      });
    });
  }

  function showImmediately(el) {
    if (el.classList.contains('is-visible')) return;
    el.classList.add('sr-no-transition');
    el.style.transitionDelay = '0ms';
    el.classList.add('is-visible');
    window.requestAnimationFrame(function () {
      el.classList.remove('sr-no-transition');
    });
  }

  function cleanupPrevious() {
    if (window.__skSrObserver) {
      try { window.__skSrObserver.disconnect(); } catch (e) {}
      window.__skSrObserver = null;
    }
    if (window.__skSrMutationObserver) {
      try { window.__skSrMutationObserver.disconnect(); } catch (e) {}
      window.__skSrMutationObserver = null;
    }
    if (window.__skSrScrollHandler) {
      window.removeEventListener('scroll', window.__skSrScrollHandler);
      window.__skSrScrollHandler = null;
    }
    if (window.__skSrMoTimer) {
      clearTimeout(window.__skSrMoTimer);
      window.__skSrMoTimer = null;
    }
  }

  function initScrollReveal() {
    cleanupPrevious();
    initHeroDomino();
    initBreadcrumbTitle();

    var root = document.documentElement;
    if (REDUCED_MOTION || typeof window.IntersectionObserver !== 'function') {
      root.classList.remove('sr-ready');
      return;
    }

    var lastScrollY = window.scrollY || window.pageYOffset || 0;
    var scrollDir = 'down';

    function updateScrollDir() {
      var y = window.scrollY || window.pageYOffset || 0;
      if (y > lastScrollY + 0.5) {
        scrollDir = 'down';
      } else if (y < lastScrollY - 0.5) {
        scrollDir = 'up';
      }
      lastScrollY = y;
    }

    window.addEventListener('scroll', updateScrollDir, { passive: true });
    window.__skSrScrollHandler = updateScrollDir;

    var tracked = new Set();

    var observer = new IntersectionObserver(
      function (entries) {
        updateScrollDir();
        var winH = window.innerHeight || document.documentElement.clientHeight || 900;

        for (var i = 0; i < entries.length; i++) {
          var entry = entries[i];
          var el = entry.target;
          var r = entry.boundingClientRect;

          if (entry.isIntersecting) {
            if (scrollDir === 'down') {
              if (!el.classList.contains('is-visible')) {
                el.classList.remove('sr-no-transition');
                var delay = computeStaggerDelay(el);
                el.style.transitionDelay = delay + 'ms';
                el.classList.add('is-visible');
              }
            } else {
              // Scrolling UP: NEVER animate; keep visible immediately
              showImmediately(el);
            }
          } else {
            // Reset ONLY when exiting BELOW the viewport while scrolling UP
            if (scrollDir === 'up' && r.top >= winH - 2) {
              resetSilently(el);
            }
          }
        }
      },
      {
        threshold: 0.06,
        rootMargin: '0px 0px -20px 0px'
      }
    );

    function registerElements(list, animateInitialViewport) {
      var vh = window.innerHeight || document.documentElement.clientHeight || 900;
      var aboveFoldQueue = [];
      for (var i = 0; i < list.length; i++) {
        var el = list[i];
        if (tracked.has(el)) continue;
        tracked.add(el);
        el.classList.add('sr-reveal');
        el.style.transitionDelay = '0ms';
        var rect = el.getBoundingClientRect();
        if (rect.bottom <= 0) {
          // Already scrolled past above the viewport
          el.classList.add('is-visible');
        } else if (rect.top < vh * 0.96) {
          if (animateInitialViewport) {
            aboveFoldQueue.push(el);
          } else {
            el.classList.add('is-visible');
          }
        }
        observer.observe(el);
      }
      if (tracked.size > 0) root.classList.add('sr-ready');

      // Smoothly animate initial visible content (e.g. below-breadcrumb top sections
      // on All Courses, Contact Us, Events, About Us, Blog, Course pages!)
      if (aboveFoldQueue.length > 0) {
        afterPreloader(function () {
          for (var j = 0; j < aboveFoldQueue.length; j++) {
            var item = aboveFoldQueue[j];
            item.style.transitionDelay = ((j % 8) * 75) + 'ms';
            item.classList.add('is-visible');
          }
        });
      }
    }

    registerElements(collectEligibleElements(document), true);

    // Debounced MutationObserver (300ms) — never scans during fast scrolling
    if (typeof window.MutationObserver === 'function') {
      var pendingRoots = [];
      var mo = new MutationObserver(function (mutations) {
        for (var i = 0; i < mutations.length; i++) {
          var added = mutations[i].addedNodes;
          for (var j = 0; j < added.length; j++) {
            var node = added[j];
            if (node && node.nodeType === 1 && !node.classList.contains('sr-reveal')) {
              pendingRoots.push(node);
            }
          }
        }
        if (!pendingRoots.length || window.__skSrMoTimer) return;
        window.__skSrMoTimer = setTimeout(function () {
          window.__skSrMoTimer = null;
          var batch = pendingRoots.slice(0, 20);
          pendingRoots = [];
          for (var k = 0; k < batch.length; k++) {
            if (batch[k].isConnected) {
              registerElements(collectEligibleElements(batch[k]), false);
            }
          }
        }, 300);
      });
      if (document.body) {
        mo.observe(document.body, { childList: true, subtree: true });
        window.__skSrMutationObserver = mo;
      }
    }

    window.__skSrObserver = observer;
  }

  window.initSkScrollReveal = initScrollReveal;

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initScrollReveal, { once: true });
  } else {
    initScrollReveal();
  }

  // Support browser back/forward cache (bfcache) without blank or frozen states
  window.addEventListener('pageshow', function (event) {
    if (event.persisted) initScrollReveal();
  });

  // Ensure tab switches (e.g., All Courses category filters) reveal newly visible cards
  document.addEventListener('shown.bs.tab', function () {
    window.requestAnimationFrame(function () {
      initScrollReveal();
    });
  });

  document.addEventListener('astro:page-load', initScrollReveal);
})();
