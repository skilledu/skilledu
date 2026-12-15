
      (function () {
        function initCardLazyLoad() {
          const cardGrid = document.querySelector('.blog-area .row.gutter-20');
          if (!cardGrid) return;

          const cards = Array.from(cardGrid.children).filter(function (card) {
            return card.classList.contains('col-xl-3') || card.matches('[class*="col-"]');
          });
          if (!cards.length) return;

          function getCardsPerRow() {
            if (window.matchMedia('(min-width: 1200px)').matches) return 4;
            if (window.matchMedia('(min-width: 992px)').matches) return 3;
            if (window.matchMedia('(min-width: 768px)').matches) return 2;
            return 1;
          }

          let visibleCount = getCardsPerRow();
          let observer = null;
          let currentTrigger = null;
          let hasUserScrolled = window.scrollY > 0;

          function showCard(card) {
            card.hidden = false;
            card.style.display = '';
            const img = card.querySelector('.blog__post-thumb img');
            if (img) img.loading = 'eager';
          }

          function hideCard(card) {
            card.hidden = true;
            card.style.display = 'none';
            const img = card.querySelector('.blog__post-thumb img');
            if (img) img.loading = 'lazy';
          }

          // Initially display only the first row of cards
          cards.forEach(function (card, index) {
            if (index < visibleCount) {
              showCard(card);
            } else {
              hideCard(card);
            }
          });

          function loadNextRow() {
            if (visibleCount >= cards.length) return;
            const perRow = getCardsPerRow();
            const nextTarget = Math.min(cards.length, visibleCount + perRow);
            for (let i = visibleCount; i < nextTarget; i++) {
              showCard(cards[i]);
            }
            visibleCount = nextTarget;

            if (window.AOS && typeof window.AOS.refresh === 'function') {
              window.AOS.refresh();
            }

            updateTrigger();
          }

          function updateTrigger() {
            if (currentTrigger && observer) {
              observer.unobserve(currentTrigger);
              currentTrigger = null;
            }
            if (visibleCount >= cards.length) {
              if (observer) {
                observer.disconnect();
                observer = null;
              }
              window.removeEventListener('scroll', onScroll);
              return;
            }
            currentTrigger = cards[visibleCount - 1];
            if (currentTrigger && observer) {
              observer.observe(currentTrigger);
            }
          }

          function checkAndLoad() {
            if (!hasUserScrolled || visibleCount >= cards.length) return;
            const vh = window.innerHeight || document.documentElement.clientHeight;
            while (visibleCount < cards.length) {
              const lastVisible = cards[visibleCount - 1];
              if (!lastVisible) break;
              const rect = lastVisible.getBoundingClientRect();
              if (rect.top <= vh + 150) {
                loadNextRow();
              } else {
                break;
              }
            }
          }

          if ('IntersectionObserver' in window) {
            observer = new IntersectionObserver(function (entries) {
              for (let i = 0; i < entries.length; i++) {
                if (entries[i].isIntersecting) {
                  checkAndLoad();
                  break;
                }
              }
            }, {
              rootMargin: '0px 0px 150px 0px',
              threshold: 0
            });

            updateTrigger();
          }

          function onScroll() {
            hasUserScrolled = true;
            checkAndLoad();
          }

          window.addEventListener('scroll', onScroll, { passive: true });

          let resizeTimer;
          window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
              const perRow = getCardsPerRow();
              const target = Math.min(cards.length, Math.ceil(visibleCount / perRow) * perRow);
              if (target > visibleCount) {
                for (let i = visibleCount; i < target; i++) {
                  showCard(cards[i]);
                }
                visibleCount = target;
                updateTrigger();
              }
              if (hasUserScrolled) {
                checkAndLoad();
              }
            }, 150);
          });

          // If the page was reloaded when already scrolled down
          if (window.scrollY > 0) {
            hasUserScrolled = true;
            checkAndLoad();
          }
        }

        if (document.readyState === 'loading') {
          document.addEventListener('DOMContentLoaded', initCardLazyLoad);
        } else {
          initCardLazyLoad();
        }
      })();
    