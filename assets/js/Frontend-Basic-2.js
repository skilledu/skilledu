
    document.addEventListener('DOMContentLoaded', function () {
      var tabs = document.querySelectorAll('#myTab .nav-link');
      var panes = document.querySelectorAll('#myTabContent > .tab-pane');

      tabs.forEach(function (tab) {
        tab.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopPropagation();

          tabs.forEach(function (t) {
            t.classList.remove('active');
            t.setAttribute('aria-selected', 'false');
          });
          panes.forEach(function (p) {
            p.classList.remove('show', 'active');
          });

          tab.classList.add('active');
          tab.setAttribute('aria-selected', 'true');
          var target = document.querySelector(tab.getAttribute('data-bs-target'));
          if (target) {
            target.classList.add('show', 'active');
          }
        });
      });
    });
  