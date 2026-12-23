

        SVGInject(document.querySelectorAll("img.injectable"));

        (function () {
          function hideContactPreloader() {
            if (window.jQuery) {
              window.jQuery('#preloader').stop(true, true).delay(0).fadeOut();
            } else {
              var p = document.getElementById('preloader');
              if (p) {
                p.style.transition = 'opacity 0.4s ease';
                p.style.opacity = '0';
                setTimeout(function () { p.style.display = 'none'; }, 400);
              }
            }
          }

          if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', hideContactPreloader, { once: true });
          } else {
            hideContactPreloader();
          }
        })();

    