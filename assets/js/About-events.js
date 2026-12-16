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
  });

  document.addEventListener('error', function (event) {
    var el = event.target;
    if (!el || !el.getAttribute) return;
    var id = el.getAttribute('data-sk-h');
    if (!id) return;
    if (id === "1") {
      el.removeAttribute('data-sk-h');
      (function (event) {
        this.onerror=null; this.src='https://placehold.co/600x400/0052FF/ffffff?text=Saturday+Learning';
      }).call(el, event);
    }
    if (id === "2") {
      el.removeAttribute('data-sk-h');
      (function (event) {
        this.onerror=null; this.src='https://placehold.co/600x400/FF6B00/ffffff?text=Sunday+Special';
      }).call(el, event);
    }
  }, true);
})();
