
      (function() {
        function hidePreloader() {
          var p = document.getElementById('preloader');
          if (p) {
            p.style.transition = 'opacity 0.3s ease';
            p.style.opacity = '0';
            setTimeout(function() { p.style.display = 'none'; }, 300);
          }
        }
        if (document.readyState === 'complete') {
          setTimeout(hidePreloader, 100);
        } else {
          window.addEventListener('load', function() { setTimeout(hidePreloader, 100); });
        }
        setTimeout(hidePreloader, 1200); // safety fallback

        document.addEventListener('click', function(e) {
          if (e.target.closest('.mobile-nav-toggler')) {
            document.body.classList.add('mobile-menu-visible');
          }
          if (e.target.closest('.tgmobile__menu-close') || e.target.closest('.tgmobile__menu-backdrop')) {
            document.body.classList.remove('mobile-menu-visible');
          }
          if (e.target.closest('.scroll__top')) {
            window.scrollTo({ top: 0, behavior: 'smooth' });
          }
        });
      })();
    