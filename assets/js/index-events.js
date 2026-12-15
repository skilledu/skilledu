(function () {
  function onReady(callback) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', callback);
    } else {
      callback();
    }
  }

  onReady(function () {
    var el;

    el = document.querySelector('[data-sk-h="1"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='python-django.html';
      });
    }

    el = document.querySelector('[data-sk-h="2"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='blog/why-some-applications-use-java-others-cpp';
      });
    }

    el = document.querySelector('[data-sk-h="3"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='blog/frontend-vs-backend-vs-full-stack';
      });
    }

    el = document.querySelector('[data-sk-h="4"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='blog/how-apis-help-applications-communicate';
      });
    }

    el = document.querySelector('[data-sk-h="5"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='blog/why-javascript-powers-interactive-websites';
      });
    }
  });

  document.addEventListener('error', function (event) {
    var el = event.target;
    if (!el || !el.getAttribute) return;
    var id = el.getAttribute('data-sk-h');
    if (!id) return;
    if (id === "6") {
      el.removeAttribute('data-sk-h');
      (function (event) {
        this.style.display='none'
      }).call(el, event);
    }
  }, true);
})();
