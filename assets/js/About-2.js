
      /* Added behavior for editable achievement counters. */
      (function () {
        var counters = document.querySelectorAll('[data-about-counter]');
        function animateCounter(counter) {
          var rawTarget = counter.getAttribute('data-target');
          if (!/^\d+$/.test(rawTarget || '')) return;
          var target = Number(rawTarget);
          if (!Number.isSafeInteger(target) || target < 0 || counter.getAttribute('data-counted') === 'true') return;
          counter.setAttribute('data-counted', 'true');
          var start = performance.now();
          var duration = 1200;
          function tick(now) {
            var progress = Math.min((now - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            counter.textContent = Math.round(target * eased).toLocaleString();
            if (progress < 1) window.requestAnimationFrame(tick);
          }
          window.requestAnimationFrame(tick);
        }
        if ('IntersectionObserver' in window) {
          var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
              if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
              }
            });
          }, { threshold: 0.35 });
          counters.forEach(function (counter) { observer.observe(counter); });
        } else {
          counters.forEach(animateCounter);
        }
      }());
    