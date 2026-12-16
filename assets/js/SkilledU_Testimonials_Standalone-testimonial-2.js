
    (function () {
      let masterCardElements = null;

      function getColumnsCount() {
        const w = window.innerWidth;
        if (w >= 992) return 4;
        if (w >= 768) return 2;
        return 1;
      }

      function rebalanceMasonry() {
        const grid = document.getElementById('testimonialsWallGrid');
        if (!grid) return;

        // Prevent rebalancing while any video is in fullscreen or expanded zoom mode
        if (document.fullscreenElement || document.webkitFullscreenElement || document.querySelector('.video-card-stage.is-stage-fullscreen')) {
          return;
        }

        // Initialize master card elements once
        if (!masterCardElements) {
          masterCardElements = Array.from(grid.querySelectorAll('.skilledu-card'));
        }
        if (masterCardElements.length === 0) return;

        const numCols = getColumnsCount();

        // Check if layout needs restructuring
        let colDivs = Array.from(grid.querySelectorAll('.testimonial-masonry-col'));
        if (colDivs.length !== numCols) {
          grid.innerHTML = '';
          colDivs = [];
          for (let c = 0; c < numCols; c++) {
            const col = document.createElement('div');
            if (numCols === 4) {
              col.className = 'col-xl-3 col-lg-3 col-md-6 col-12 testimonial-masonry-col';
            } else if (numCols === 2) {
              col.className = 'col-md-6 col-12 testimonial-masonry-col';
            } else {
              col.className = 'col-12 testimonial-masonry-col';
            }
            col.setAttribute('data-col-index', c);
            grid.appendChild(col);
            colDivs.push(col);
          }
        }

        // If single column on mobile, append in natural master sequence
        if (numCols === 1) {
          masterCardElements.forEach(function (card) {
            if (card.parentElement !== colDivs[0]) {
              colDivs[0].appendChild(card);
            }
          });
          return;
        }

        // Shortest-Column Dynamic Algorithm for 2 or 4 columns
        const colHeights = new Array(numCols).fill(0);
        const colVideos = new Array(numCols).fill(0);
        const GAP = 20;

        masterCardElements.forEach(function (card) {
          const isVideo = card.classList.contains('skilledu-video-card');
          let targetCol = 0;
          let minH = Infinity;

          for (let c = 0; c < numCols; c++) {
            if (isVideo) {
              // Avoid stacking video directly after another video in same column
              const lastEl = colDivs[c].lastElementChild;
              if (lastEl && lastEl.classList.contains('skilledu-video-card')) {
                continue;
              }
              // Limit videos per column on 4 cols (2 videos per col)
              if (numCols === 4 && colVideos[c] >= 2) {
                continue;
              }
              // Limit videos per column on 2 cols (4 videos per col)
              if (numCols === 2 && colVideos[c] >= 4) {
                continue;
              }
            }
            if (colHeights[c] < minH) {
              minH = colHeights[c];
              targetCol = c;
            }
          }

          if (minH === Infinity) {
            targetCol = colHeights.indexOf(Math.min(...colHeights));
          }

          if (card.parentElement !== colDivs[targetCol]) {
            colDivs[targetCol].appendChild(card);
          }

          // Measure actual rendered height
          const h = card.offsetHeight || card.getBoundingClientRect().height || 300;
          colHeights[targetCol] += h + GAP;
          if (isVideo) {
            colVideos[targetCol]++;
          }
        });
      }

      let resizeTimer = null;
      function onWindowResize() {
        if (document.fullscreenElement || document.webkitFullscreenElement || document.querySelector('.video-card-stage.is-stage-fullscreen')) {
          return;
        }
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(rebalanceMasonry, 120);
      }

      window.rebalanceMasonry = rebalanceMasonry;

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', rebalanceMasonry);
      } else {
        rebalanceMasonry();
      }

      window.addEventListener('load', rebalanceMasonry);
      window.addEventListener('resize', onWindowResize);
      if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(rebalanceMasonry);
      }
    })();
  