
      /* Scroll reveal: card jitni baar screen mein aayega, utni baar animate hoga */
      (function () {
        var grid = document.querySelector('.blog-area .row.gutter-20');
        if (!grid || !('IntersectionObserver' in window) || !Element.prototype.animate) return;

        var cards = Array.prototype.slice.call(grid.children).filter(function (c) {
          return c.matches('[class*="col-"]');
        });
        var vh = window.innerHeight || document.documentElement.clientHeight;

        /* Enter: card screen mein aaya -> animate */
        var enterIO = new IntersectionObserver(function (entries) {
          var n = 0;
          entries.forEach(function (e) {
            var c = e.target;
            if (!e.isIntersecting || c._shown) return;
            c._shown = true;
            c.animate(
              [
                { opacity: 0, transform: 'translateY(40px)' },
                { opacity: 1, transform: 'none' }
              ],
              { duration: 700, delay: n * 150, easing: 'ease', fill: 'backwards' }
            );
            c.style.opacity = '';
            n++;
          });
        }, { rootMargin: '0px 0px -60px 0px', threshold: 0.05 });

        /* Leave: card poora screen se bahar gaya -> reset, taaki agli baar phir animate ho */
        var leaveIO = new IntersectionObserver(function (entries) {
          entries.forEach(function (e) {
            var c = e.target;
            if (e.isIntersecting || !c._shown) return;
            c._shown = false;
            c.style.opacity = '0';
          });
        }, { threshold: 0 });

        cards.forEach(function (c) {
          var inView = c.offsetParent !== null && c.getBoundingClientRect().top < vh;
          c._shown = inView;
          if (!inView) c.style.opacity = '0';
          enterIO.observe(c);
          leaveIO.observe(c);
        });
      })();
    