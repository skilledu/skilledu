
    (() => {
      const dialog = document.getElementById('internshipDetailsModal');
      const dialogTitle = document.getElementById('internshipDetailsTitle');
      const dialogDuration = document.getElementById('internshipDetailsDuration');
      const dialogList = document.getElementById('internshipDetailsList');
      const closeButton = dialog.querySelector('.internship-details-close');

      document.querySelectorAll('.opportunity-card .view-details-btn').forEach((button) => {
        button.addEventListener('click', () => {
          const card = button.closest('.opportunity-card');
          dialogTitle.textContent = card.querySelector('.opportunity-title').textContent.trim();
          dialogDuration.textContent = `Internship Duration: ${card.querySelector('.duration-pill').textContent.replace(/\s+/g, ' ').trim()}`;
          dialogList.replaceChildren();

          card.querySelectorAll('.opp-detail-group').forEach((group) => {
            const label = group.querySelector('.opp-detail-label').textContent.trim().replace(/:\s*$/, '');
            const fullDetail = group.querySelector('template.opp-full-detail');
            const existingDetail = group.querySelector('.opp-qualifying-badge, .opp-detail-val');
            const value = fullDetail
              ? fullDetail.content.textContent.trim()
              : existingDetail.textContent.trim();
            const item = document.createElement('div');
            const term = document.createElement('dt');
            const description = document.createElement('dd');

            item.className = 'internship-details-item';
            term.className = 'opp-detail-label';
            description.className = 'opp-detail-val';
            term.textContent = label;
            description.textContent = value;
            item.append(term, description);
            dialogList.append(item);
          });

          dialog.showModal();
        });
      });

      closeButton.addEventListener('click', () => dialog.close());
      dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
      });

      // =========================================================
      // INTERNSHIP EMAIL CLIPBOARD COPY WITH FEEDBACK
      // =========================================================
      function fallbackCopyText(text, callback) {
        const textArea = document.createElement('textarea');
        textArea.value = text;
        textArea.style.position = 'fixed';
        textArea.style.top = '0';
        textArea.style.left = '0';
        textArea.style.width = '2em';
        textArea.style.height = '2em';
        textArea.style.padding = '0';
        textArea.style.border = 'none';
        textArea.style.outline = 'none';
        textArea.style.boxShadow = 'none';
        textArea.style.background = 'transparent';
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        try {
          const successful = document.execCommand('copy');
          if (successful && callback) callback();
        } catch (err) {
          console.error('Fallback copy error:', err);
        }
        document.body.removeChild(textArea);
      }

      function copyEmailToClipboard(email, button) {
        function showFeedback() {
          if (!button) return;
          button.classList.add('copied');
          const icon = button.querySelector('i');
          if (icon) {
            icon.className = 'fas fa-check';
          }
          setTimeout(() => {
            button.classList.remove('copied');
            if (icon) {
              icon.className = 'far fa-copy';
            }
          }, 1500);
        }

        if (navigator.clipboard && window.isSecureContext) {
          navigator.clipboard.writeText(email).then(() => {
            showFeedback();
          }).catch(() => {
            fallbackCopyText(email, showFeedback);
          });
        } else {
          fallbackCopyText(email, showFeedback);
        }
      }

      document.querySelectorAll('.btn-copy-email-box').forEach((btn) => {
        btn.addEventListener('click', (e) => {
          e.preventDefault();
          e.stopPropagation();
          const email = btn.getAttribute('data-email');
          if (email) {
            copyEmailToClipboard(email, btn);
          }
        });
      });

      document.querySelectorAll('.card-email-instruction').forEach((box) => {
        box.addEventListener('click', (e) => {
          if (e.target.closest('.btn-copy-email-box')) return;
          const btn = box.querySelector('.btn-copy-email-box');
          const email = box.getAttribute('data-email') || (btn && btn.getAttribute('data-email'));
          if (email && btn) {
            copyEmailToClipboard(email, btn);
          }
        });
      });

      // Sync / prefill footer email mailto link & tooltip from card email box & title
      document.querySelectorAll('.opportunity-card').forEach((card) => {
        const emailBox = card.querySelector('.card-email-instruction');
        const emailLink = card.querySelector('.btn-email-icon');
        const titleEl = card.querySelector('.opportunity-title');
        if (emailBox && emailLink) {
          const email = emailBox.getAttribute('data-email') || 
                        (emailBox.querySelector('.instruction-email-text') && emailBox.querySelector('.instruction-email-text').textContent.trim());
          const title = titleEl ? titleEl.textContent.trim() : 'Internship';
          if (email) {
            const subject = encodeURIComponent(`Internship Enquiry - ${title}`);
            emailLink.setAttribute('href', `mailto:${email}?subject=${subject}`);
            emailLink.setAttribute('aria-label', `Send email to ${email}`);
            emailLink.removeAttribute('title'); // Prevent browser default white tooltip
            const tooltip = emailLink.querySelector('.email-tooltip');
            if (tooltip) {
              tooltip.textContent = email;
            }
          }
        }
      });

      // =========================================================
      // REVIEWS / TESTIMONIALS SWIPER INIT (if not already active)
      // =========================================================
      if (typeof Swiper !== 'undefined') {
        const swiperEl = document.querySelector('.testimonial-swiper-active');
        if (swiperEl && !swiperEl.swiper) {
          new Swiper('.testimonial-swiper-active', {
            slidesPerView: 3,
            spaceBetween: 30,
            observer: true,
            observeParents: true,
            loop: true,
            breakpoints: {
              '1200': { slidesPerView: 3, spaceBetween: 30 },
              '992': { slidesPerView: 3, spaceBetween: 24 },
              '768': { slidesPerView: 2, spaceBetween: 24 },
              '0': { slidesPerView: 1, spaceBetween: 20 },
            },
            navigation: {
              nextEl: ".testimonial-button-next",
              prevEl: ".testimonial-button-prev",
            },
          });
        }
      }

      // Preloader 3s fallback safety: Ensure preloader never blocks the screen
      setTimeout(() => {
        const p = document.getElementById('preloader');
        if (p && window.getComputedStyle(p).display !== 'none') {
          p.style.transition = 'opacity 0.4s ease';
          p.style.opacity = '0';
          setTimeout(() => { p.style.display = 'none'; }, 400);
        }
      }, 3000);

      // Ensure animations re-trigger reliably on page load, reload, and browser back/forward (bfcache)
      window.addEventListener('pageshow', function () {
        if (typeof AOS !== 'undefined') {
          AOS.refreshHard();
        }
      });
    })();
  