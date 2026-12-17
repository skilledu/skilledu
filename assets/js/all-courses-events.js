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
        if(!event.target.closest('a')) window.location.href='python-django.html';
      });
    }
  });
})();
