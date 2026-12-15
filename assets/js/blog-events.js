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
        if(!event.target.closest('a')) window.location.href='blog/why-some-applications-use-java-others-cpp';
      });
    }

    el = document.querySelector('[data-sk-h="2"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='blog/frontend-vs-backend-vs-full-stack';
      });
    }

    el = document.querySelector('[data-sk-h="3"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='blog/how-apis-help-applications-communicate';
      });
    }

    el = document.querySelector('[data-sk-h="4"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='blog/why-javascript-powers-interactive-websites';
      });
    }

    el = document.querySelector('[data-sk-h="5"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='blog/why-some-websites-feel-amazing-others-frustrating';
      });
    }

    el = document.querySelector('[data-sk-h="6"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='blog/can-machines-learn-from-their-mistakes';
      });
    }

    el = document.querySelector('[data-sk-h="7"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='blog/why-developers-use-frameworks';
      });
    }

    el = document.querySelector('[data-sk-h="8"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='blog/how-github-changed-developer-collaboration';
      });
    }

    el = document.querySelector('[data-sk-h="9"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='blog/what-makes-a-website-fast-secure-user-friendly';
      });
    }

    el = document.querySelector('[data-sk-h="10"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='blog/can-ai-think-like-a-human-ai-agents';
      });
    }

    el = document.querySelector('[data-sk-h="11"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='blog/what-does-a-full-stack-developer-do';
      });
    }

    el = document.querySelector('[data-sk-h="12"]');
    if (el) {
      el.addEventListener("click", function (event) {
        if(!event.target.closest('a')) window.location.href='blog/how-ai-helps-developers';
      });
    }
  });
})();
