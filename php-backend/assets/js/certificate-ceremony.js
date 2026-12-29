(function () {
  function initInfiniteSliderTracks(section) {
    var tracks = section.querySelectorAll('.slider .slide-track');
    tracks.forEach(function (track) {
      if (track.dataset.loopReady === 'true') return;
      var slides = Array.prototype.slice.call(track.children);
      if (!slides.length) return;

      var fragment = document.createDocumentFragment();
      slides.forEach(function (slide) {
        var clone = slide.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        fragment.appendChild(clone);
      });

      track.appendChild(fragment);
      track.dataset.loopReady = 'true';
    });
  }

  function revealCertificateCeremony() {
    var section = document.querySelector('.certificate-ceremony');
    if (!section) return;

    initInfiniteSliderTracks(section);

    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      section.classList.add('certificate-ceremony--visible');
      return;
    }

    section.classList.add('certificate-ceremony--reveal');

    if (!('IntersectionObserver' in window)) {
      section.classList.add('certificate-ceremony--visible');
      return;
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;

        section.classList.add('certificate-ceremony--visible');
        observer.unobserve(section);
      });
    }, {
      rootMargin: '0px 0px -120px 0px',
      threshold: 0
    });

    observer.observe(section);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', revealCertificateCeremony, { once: true });
  } else {
    revealCertificateCeremony();
  }
})();
