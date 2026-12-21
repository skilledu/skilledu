(function ($) {
	"use strict";


/*===========================================
	=            Windows Load          =
=============================================*/
$(window).on('load', function () {
    preloader();
});

aosAnimation();


/*===========================================
	=            Preloader          =
=============================================*/
function preloader() {
	$('#preloader').delay(0).fadeOut();
};

// Fallback: Ensure preloader never blocks the screen longer than 1500ms
setTimeout(function () {
    var p = document.getElementById('preloader');
    if (p && window.getComputedStyle(p).display !== 'none') {
        p.style.transition = 'opacity 0.4s ease';
        p.style.opacity = '0';
        setTimeout(function() { p.style.display = 'none'; }, 400);
    }
}, 1500);



/*===========================================
	=    		Mobile Menu			      =
=============================================*/
//SubMenu Dropdown Toggle
if ($('.tgmenu__wrap li.menu-item-has-children ul').length) {
	$('.tgmenu__wrap .navigation li.menu-item-has-children').append('<div class="dropdown-btn"><span class="plus-line"></span></div>');
}

/*===========================================
	=     Active Page Nav Highlighting        =
=============================================*/
(function () {
	var rawPath = window.location.pathname.split('/').pop() || 'index.html';
	try { rawPath = decodeURIComponent(rawPath); } catch (e) {}
	var currentPath = rawPath.toLowerCase();
	var coursePages = [
		'all-courses.html', 'ai-courses.html', 'backend-courses.html',
		'full-stack-courses.html', 'forntend-courses.html', 'mobile-app-courses.html',
		'advanced-ai-engineering.html', 'advanced ai engineering.html', 'cordova.html',
		'electron.html', 'frontend-advance.html', 'frontend-basic.html',
		'generative-ai-builder.html', 'iot.html', 'java.html',
		'master-python-data-science-ml.html', 'mern-stack-development.html',
		'next-gen-ai.html', 'next-gen ai.html', 'node-js.html',
		'php-with-laravel.html', 'php-without-framework.html', 'programming-with-c++.html',
		'python-django.html', 'python-ml.html', 'react-native-development.html'
	];
	var targetMatch = null;
	if (coursePages.indexOf(currentPath) !== -1 || coursePages.indexOf(currentPath + '.html') !== -1) {
		targetMatch = 'all-courses.html';
	} else if (currentPath === 'contact.html' || currentPath === 'contact') {
		targetMatch = 'contact.html';
	} else if (currentPath === 'ceremony.html' || currentPath === 'ceremony') {
		targetMatch = 'ceremony.html';
	} else if (currentPath === 'about.html' || currentPath === 'about') {
		targetMatch = 'about.html';
	} else if (currentPath === 'sms.html' || currentPath === 'sms') {
		targetMatch = 'sms.html';
	}

	if (targetMatch) {
		$('.tgmenu__main-menu .navigation > li').each(function () {
			var $li = $(this);
			var href = ($li.children('a').attr('href') || '').split('/').pop().split('?')[0].split('#')[0].toLowerCase();
			if (href === targetMatch) {
				$li.addClass('active');
			} else {
				$li.removeClass('active');
			}
		});
	}
})();

//Mobile Nav Hide Show
if ($('.tgmobile__menu').length) {

	var mobileMenuContent = $('.tgmenu__wrap .tgmenu__main-menu').html();
	$('.tgmobile__menu .tgmobile__menu-box .tgmobile__menu-outer').append(mobileMenuContent);

	//Dropdown Button
	$('.tgmobile__menu li.menu-item-has-children .dropdown-btn').on('click', function () {
		$(this).toggleClass('open');
		$(this).prev('ul').slideToggle(300);
	});
	//Menu Toggle Btn
	$('.mobile-nav-toggler').on('click', function () {
		$('body').addClass('mobile-menu-visible');
	});

	//Menu Toggle Btn
	$('.tgmobile__menu-backdrop, .tgmobile__menu .close-btn').on('click', function () {
		$('body').removeClass('mobile-menu-visible');
	});
};


/*===========================================
	=     Menu sticky & Scroll to top      =
=============================================*/
var $stickyHeader = $("#sticky-header");
var $stickyHeaderSpacer = $("#header-fixed-height");
var $scrollTopTarget = $('.scroll-to-target');
var lastStickyState = null;

function isMobileOrTabletViewport() {
	return window.matchMedia ? window.matchMedia('(max-width: 1199.98px)').matches : window.innerWidth <= 1199.98;
}

function updateStickyHeaderState() {
	var scroll = $(window).scrollTop();
	var shouldStick = scroll >= 245;

	$scrollTopTarget.toggleClass('open', shouldStick);

	if (isMobileOrTabletViewport() && document.body.classList.contains('mobile-menu-visible')) {
		return;
	}

	if (lastStickyState !== shouldStick) {
		lastStickyState = shouldStick;
		$stickyHeader.toggleClass("sticky-menu", shouldStick);
		$stickyHeaderSpacer.toggleClass("active-height", shouldStick);
	}
}

$(window).on('scroll', updateStickyHeaderState);

$('.tgmobile__menu-backdrop, .tgmobile__menu .close-btn').on('click', function () {
	updateStickyHeaderState();
});


/*===========================================
	=           Scroll Up  	         =
=============================================*/
if ($('.scroll-to-target').length) {
  $(".scroll-to-target").on('click', function () {
    var target = $(this).attr('data-target');
    // animate
    $('html, body').animate({
      scrollTop: $(target).offset().top
    }, 0);

  });
}


/*===========================================
	=          Data Background    =
=============================================*/
$("[data-background]").each(function () {
	$(this).css("background-image", "url(" + $(this).attr("data-background") + ")")
});

$("[data-bg-color]").each(function () {
	$(this).css("background-color", $(this).attr("data-bg-color"));
});


/*===========================================
	=      Select2 Active      =
=============================================*/
$("#course-cat").select2({
    tags: true,
    theme: "bootstrap",
    minimumResultsForSearch: -1,
    dropdownCssClass: "course-category-dropdown",
});


/*=============================================
	=        Categories Active		      =
=============================================*/
if ($('.categories-active').length) {
    var categoriesSwiper = new Swiper('.categories-active', {
        // Optional parameters
        slidesPerView: 6,
        spaceBetween: 44,
        loop: true,
        breakpoints: {
            '1500': {
                slidesPerView: 6,
            },
            '1200': {
                slidesPerView: 5,
            },
            '992': {
                slidesPerView: 4,
                spaceBetween: 30,
            },
            '768': {
                slidesPerView: 3,
                spaceBetween: 25,
            },
            '576': {
                slidesPerView: 2,
            },
            '400': {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            '0': {
                slidesPerView: 1,
                spaceBetween: 20,
            },
        },
        // Navigation arrows
        navigation: {
            nextEl: ".categories-button-next",
            prevEl: ".categories-button-prev",
        },
    });
}


/*=============================================
	=        Courses Active		      =
=============================================*/
var coursesSwiper = new Swiper('.courses-swiper-active', {
    // Optional parameters
    slidesPerView: 4,
    spaceBetween: 30,
    observer: true,
    observeParents: true,
    loop: true,
    breakpoints: {
        '1500': {
            slidesPerView: 4,
        },
        '1200': {
            slidesPerView: 4,
        },
        '992': {
            slidesPerView: 3,
            spaceBetween: 24,
        },
        '768': {
            slidesPerView: 2,
            spaceBetween: 24,
        },
        '576': {
            slidesPerView: 1,
        },
        '0': {
            slidesPerView: 1,
        },
    },
    // Navigation arrows
    navigation: {
        nextEl: ".courses-button-next",
        prevEl: ".courses-button-prev",
    },
});

/*=============================================
	=        Courses Active		      =
=============================================*/
var coursesSwiperTwo = new Swiper('.courses-swiper-active-two', {
    // Optional parameters
    slidesPerView: 3,
    spaceBetween: 30,
    observer: true,
    observeParents: true,
    loop: true,
    breakpoints: {
        '1500': {
            slidesPerView: 3,
        },
        '1200': {
            slidesPerView: 3,
        },
        '992': {
            slidesPerView: 3,
            spaceBetween: 24,
        },
        '768': {
            slidesPerView: 2,
            spaceBetween: 24,
        },
        '576': {
            slidesPerView: 1,
        },
        '0': {
            slidesPerView: 1,
        },
    },
    // Navigation arrows
    navigation: {
        nextEl: ".courses-button-next",
        prevEl: ".courses-button-prev",
    },
});


/*=============================================
	=        testimonial Active		      =
=============================================*/
var testimonialSwiper = new Swiper('.testimonial-swiper-active', {
    // Optional parameters
    slidesPerView: 3,
    spaceBetween: 30,
    observer: true,
    observeParents: true,
    loop: true,
    breakpoints: {
        '1500': {
            slidesPerView: 3,
        },
        '1200': {
            slidesPerView: 3,
        },
        '992': {
            slidesPerView: 3,
            spaceBetween: 24,
        },
        '768': {
            slidesPerView: 2,
            spaceBetween: 24,
        },
        '576': {
            slidesPerView: 1,
        },
        '0': {
            slidesPerView: 1,
        },
    },
    // Navigation arrows
    navigation: {
        nextEl: ".testimonial-button-next",
        prevEl: ".testimonial-button-prev",
    },
});

/*=============================================
	=          instructor active              =
=============================================*/
var instructor = new Swiper(".instructor-nav", {
    spaceBetween: 0,
    slidesPerView: 6,
        loop: true,
    breakpoints: {
        '1500': {
            slidesPerView: 6,
        },
        '1200': {
            slidesPerView: 5,
        },
        '992': {
            slidesPerView: 4,
            spaceBetween: 30,
        },
        '768': {
            slidesPerView: 3,
            spaceBetween: 25,
        },
        '576': {
            slidesPerView: 2,
        },
        '0': {
            slidesPerView: 2,
            spaceBetween: 20,
        },
    },
    navigation: {
        nextEl: ".instructor-button-next",
        prevEl: ".instructor-button-prev",
    },
});
var instructor2 = new Swiper(".instructor-active", {
    spaceBetween: 0,
    thumbs: {
        swiper: instructor,
    },
});


/*=============================================
	=        testimonial Active		      =
=============================================*/
var shopSwiper = new Swiper('.shop-active', {
    // Optional parameters
    slidesPerView: 4,
    spaceBetween: 30,
    observer: true,
    observeParents: true,
    loop: true,
    breakpoints: {
        '1500': {
            slidesPerView: 4,
        },
        '1200': {
            slidesPerView: 4,
        },
        '992': {
            slidesPerView: 3,
            spaceBetween: 24,
        },
        '768': {
            slidesPerView: 2,
            spaceBetween: 24,
        },
        '576': {
            slidesPerView: 2,
        },
        '0': {
            slidesPerView: 1,
        },
    },
});


/*==================================
        SVG Draw
====================================*/
var $svgIconBox = $('.tg-svg');
$svgIconBox.each(function() {
    var $this = $(this),
        $svgIcon = $this.find('.svg-icon'),
        $id = $svgIcon.attr('id'),
        $icon = $svgIcon.data('svg-icon');

    // ✅ Ignore specific SVG paths jisme error aa raha tha
    var blockedIcons = [
        'assets/img/objects/title_shape.svg',
        'assets/img/others/faq_shape02.svg',
        'assets/img/others/fact_shape02.svg'
    ];

    if ($icon && blockedIcons.indexOf($icon) === -1) {
        var $vivus = new Vivus($id, {
            duration: 80,
            file: $icon,
        });

        $this.on('mouseenter', function () {
            $vivus.reset().play();
        });
    }
});



/*===========================================
	=         Marquee Active         =
=============================================*/
if ($(".marquee_mode").length) {
    $('.marquee_mode').marquee({
        speed: 20,
        gap: 35,
        delayBeforeStart: 0,
        direction: 'left',
        duplicated: true,
        pauseOnHover: true,
        startVisible:true,
    });
}


/*===========================================
	=       TweenMax Active   =
=============================================*/
$(".tg-motion-effects").mousemove(function (e) {
    parallaxIt(e, ".tg-motion-effects1", 20);
    parallaxIt(e, ".tg-motion-effects2", 5);
    parallaxIt(e, ".tg-motion-effects3", -10);
    parallaxIt(e, ".tg-motion-effects4", 30);
    parallaxIt(e, ".tg-motion-effects5", -50);
    parallaxIt(e, ".tg-motion-effects6", -20);
});
function parallaxIt(e, target_class, movement) {
    var $wrap = $(e.target).parents(".tg-motion-effects");
    if (!$wrap.length) return;
    var $target = $wrap.find(target_class);
    var relX = e.pageX - $wrap.offset().left;
    var relY = e.pageY - $wrap.offset().top;

    TweenMax.to($target, 1, {
      x: ((relX - $wrap.width() / 2) / $wrap.width()) * movement,
      y: ((relY - $wrap.height() / 2) / $wrap.height()) * movement,
    });
};



/*===========================================
	=    		 Cart Active  	         =
=============================================*/
$(".cart-plus-minus").append('<div class="dec qtybutton">-</div><div class="inc qtybutton">+</div>');
$(".qtybutton").on("click", function () {
	var $button = $(this);
	var oldValue = $button.parent().find("input").val();
	if ($button.text() == "+") {
		var newVal = parseFloat(oldValue) + 1;
	} else {
		// Don't allow decrementing below zero
		if (oldValue > 0) {
			var newVal = parseFloat(oldValue) - 1;
		} else {
			newVal = 0;
		}
	}
	$button.parent().find("input").val(newVal);
});



/*===========================================
      =       Odometer Active    =
=============================================*/
$('.odometer').appear(function (e) {
	var odo = $(".odometer");
	odo.each(function () {
		var countNumber = $(this).attr("data-count");
		$(this).html(countNumber);
	});
});


/*===========================================
	=        Magnific Popup    =
=============================================*/
$('.popup-image').magnificPopup({
	type: 'image',
	gallery: {
		enabled: true
	}
});

/* magnificPopup video view */
$('.popup-video').magnificPopup({
	type: 'iframe'
});


/*===========================================
	=           Aos Active       =
=============================================*/
function aosAnimation() {
	if (typeof AOS !== 'undefined') {
		AOS.init({
			duration: 1000,
			mirror: true,
			once: false,
		});
	}
}

/*===========================================
	=    		 Cart Active  	         =
=============================================*/
$(window).on("load", function () {
    var $curvedCircle = $(".curved-circle");
    if ($curvedCircle.length) {
        var originalText = $curvedCircle.text();
        var resizeTimer;
        var applyCircleType = function () {
            $curvedCircle.text(originalText);
            $curvedCircle.circleType({
                position: "absolute",
                dir: 1,
                radius: window.matchMedia("(max-width: 1399.98px)").matches ? 220 : 280,
                forceHeight: true,
                forceWidth: true,
            });
        };

        applyCircleType();
        $(window).on("resize", function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(applyCircleType, 150);
        });
    }
});

})(jQuery);

// Ceremony page behavior
(() => {
      'use strict';
      if (!document.documentElement.classList.contains('ceremony-page')) return;

      // 1. Lightbox integration on static ceremony showcase galleries
      function initGalleryLightbox() {
        if (window.jQuery && typeof window.jQuery.fn.magnificPopup === 'function') {
          // Detach global un-scoped click handler from main.js so each ceremony maintains independent gallery navigation
          window.jQuery('.popup-image').off('click.magnificPopup click');

          ['gallery-c1', 'gallery-c2', 'gallery-c3'].forEach((galleryId) => {
            const $gal = window.jQuery('#' + galleryId);
            if ($gal.length) {
              $gal.magnificPopup({
                delegate: '.popup-image',
                type: 'image',
                gallery: {
                  enabled: true,
                  navigateByImgClick: true,
                  preload: [1, 2]
                },
                image: {
                  tError: '<a href="%url%">The photo</a> could not be loaded.',
                  titleSrc: function (item) {
                    return item.el.attr('title') || 'Certificate Ceremony Photo';
                  }
                },
                zoom: {
                  enabled: true,
                  duration: 250,
                  easing: 'ease-in-out'
                }
              });
            }
          });
        }
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGalleryLightbox);
      } else {
        initGalleryLightbox();
      }

      // 2. Progressive image loading and GPU-accelerated reveal
      function revealCeremonyImage(img) {
        if (!img) return;
        const src = img.getAttribute('data-src');
        const srcset = img.getAttribute('data-srcset');
        if (src) {
          img.src = src;
          img.removeAttribute('data-src');
        }
        if (srcset) {
          img.srcset = srcset;
          img.removeAttribute('data-srcset');
        }
        img.addEventListener('load', function () {
          img.classList.add('is-loaded');
        }, { once: true });
        if (img.complete && img.naturalWidth > 0) {
          img.classList.add('is-loaded');
        }
      }
      window.revealCeremonyImage = revealCeremonyImage;

      let ceremonyImgObserver = null;
      function initCeremonyLazyLoading() {
        const lazyImgs = document.querySelectorAll('.ceremony-card__img[data-src]');
        if ('IntersectionObserver' in window && lazyImgs.length > 0) {
          ceremonyImgObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
              if (entry.isIntersecting) {
                revealCeremonyImage(entry.target);
                observer.unobserve(entry.target);
              }
            });
          }, {
            rootMargin: '350px 0px 350px 0px',
            threshold: 0.01
          });

          lazyImgs.forEach((img) => ceremonyImgObserver.observe(img));
        } else {
          lazyImgs.forEach(revealCeremonyImage);
        }

        // Handle images that already have src
        document.querySelectorAll('.ceremony-card__img:not([data-src])').forEach((img) => {
          if (img.complete && img.naturalWidth > 0) {
            img.classList.add('is-loaded');
          } else {
            img.addEventListener('load', () => img.classList.add('is-loaded'), { once: true });
          }
        });
      }
      window.initCeremonyLazyLoading = initCeremonyLazyLoading;

      // Pre-load ceremony section images when a quick-jump button is clicked
      window.loadCeremonySectionImages = function (sectionSelector) {
        const section = document.querySelector(sectionSelector);
        if (section) {
          const sectionImgs = section.querySelectorAll('.ceremony-card__img');
          sectionImgs.forEach((img) => {
            if (img.loading === 'lazy') {
              img.loading = 'eager';
            }
          });
        }
      };

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCeremonyLazyLoading);
      } else {
        initCeremonyLazyLoading();
      }

      // 3. Ceremony Navigation Buttons (Left-Sided) with Smooth Scroll & Header Offset
      const ceremonyNavBtns = document.querySelectorAll('.ceremony-nav-btn[href^="#"]');
      const ceremonyBlocks = document.querySelectorAll('.ceremony-showcase-block');

      function setActiveNavBtn(targetId) {
        ceremonyNavBtns.forEach((btn) => {
          const isActive = btn.getAttribute('href') === targetId;
          if (isActive) {
            btn.classList.add('active');
            btn.setAttribute('aria-selected', 'true');
            btn.setAttribute('tabindex', '0');
          } else {
            btn.classList.remove('active');
            btn.setAttribute('aria-selected', 'false');
            btn.setAttribute('tabindex', '-1');
          }
        });
      }

      function getHeaderOffset() {
        const isCompact = window.innerWidth < 992;
        const stickyHeader = document.querySelector('#sticky-header') || document.querySelector('.tg-header__area');
        const headerH = stickyHeader && stickyHeader.classList.contains('sticky-menu')
          ? stickyHeader.offsetHeight
          : (isCompact ? 70 : 80);

        return headerH + 20;
      }

      ceremonyNavBtns.forEach((link) => {
        link.addEventListener('click', function (e) {
          const targetId = this.getAttribute('href');
          if (typeof window.loadCeremonySectionImages === 'function') {
            window.loadCeremonySectionImages(targetId);
          }
          const targetEl = document.querySelector(targetId);
          if (targetEl) {
            e.preventDefault();
            const elementPosition = targetEl.getBoundingClientRect().top + window.pageYOffset;
            const offsetPosition = elementPosition - getHeaderOffset();
            window.scrollTo({
              top: offsetPosition,
              behavior: 'smooth'
            });
            setActiveNavBtn(targetId);
            if (window.history && window.history.pushState) {
              window.history.pushState(null, null, targetId);
            }
          }
        });
      });

      // Handle direct hash navigation on page load
      if (window.location.hash && window.location.hash.startsWith('#ceremony-')) {
        const initialHash = window.location.hash;
        if (typeof window.loadCeremonySectionImages === 'function') {
          window.loadCeremonySectionImages(initialHash);
        }
        setActiveNavBtn(initialHash);
        setTimeout(function () {
          const targetEl = document.querySelector(initialHash);
          if (targetEl) {
            const elementPosition = targetEl.getBoundingClientRect().top + window.pageYOffset;
            const offsetPosition = elementPosition - getHeaderOffset();
            window.scrollTo({
              top: offsetPosition,
              behavior: 'smooth'
            });
          }
        }, 150);
      }

      // Update active navigation button on scroll (Throttled with requestAnimationFrame)
      let isTicking = false;
      function updateActiveNavOnScroll() {
        if (!ceremonyBlocks.length || !ceremonyNavBtns.length) return;
        const scrollPosition = window.pageYOffset + getHeaderOffset() + 30;
        let activeSectionId = null;

        ceremonyBlocks.forEach((block) => {
          const top = block.offsetTop;
          const height = block.offsetHeight;
          if (scrollPosition >= top && scrollPosition < top + height) {
            activeSectionId = '#' + block.id;
          }
        });

        if (!activeSectionId && ceremonyBlocks.length > 0) {
          if (scrollPosition < ceremonyBlocks[0].offsetTop) {
            activeSectionId = '#' + ceremonyBlocks[0].id;
          } else if (scrollPosition >= ceremonyBlocks[ceremonyBlocks.length - 1].offsetTop) {
            activeSectionId = '#' + ceremonyBlocks[ceremonyBlocks.length - 1].id;
          }
        }

        if (activeSectionId) {
          setActiveNavBtn(activeSectionId);
        }
      }

      window.addEventListener('scroll', () => {
        if (!isTicking) {
          window.requestAnimationFrame(() => {
            updateActiveNavOnScroll();
            isTicking = false;
          });
          isTicking = true;
        }
      }, { passive: true });

      // 4. Smooth Back to Top
      const scrollTopBtn = document.querySelector('.scroll-to-target');
      if (scrollTopBtn) {
        window.addEventListener('scroll', () => {
          if (window.scrollY > 250) {
            scrollTopBtn.classList.add('open');
          } else {
            scrollTopBtn.classList.remove('open');
          }
        }, { passive: true });

        scrollTopBtn.addEventListener('click', (e) => {
          e.preventDefault();
          window.scrollTo({
            top: 0,
            behavior: 'smooth'
          });
        });
      }

      // 5. Arrow key navigation for Ceremony tablist (WAI-ARIA Tabs Pattern)
      const ceremonyNavList = document.querySelector('.ceremony-nav-list[role="tablist"]');
      if (ceremonyNavList) {
        ceremonyNavList.addEventListener('keydown', (e) => {
          const tabs = Array.from(ceremonyNavBtns);
          const currentIdx = tabs.indexOf(document.activeElement);
          if (currentIdx === -1) return;

          let targetIdx = null;
          if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
            e.preventDefault();
            targetIdx = (currentIdx + 1) % tabs.length;
          } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
            e.preventDefault();
            targetIdx = (currentIdx - 1 + tabs.length) % tabs.length;
          } else if (e.key === 'Home') {
            e.preventDefault();
            targetIdx = 0;
          } else if (e.key === 'End') {
            e.preventDefault();
            targetIdx = tabs.length - 1;
          }

          if (targetIdx !== null) {
            tabs[targetIdx].focus();
            tabs[targetIdx].click();
          }
        });
      }

      // 6. Mobile menu accessibility and Escape key support
      const menuToggler = document.querySelector('.mobile-nav-toggler');
      const menuCloseButton = document.querySelector('.tgmobile__menu .close-btn');
      const menuBackdrop = document.querySelector('.tgmobile__menu-backdrop');

      function activateButtonOnKeydown(event) {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          event.currentTarget.click();
        }
      }

      if (menuToggler) {
        menuToggler.addEventListener('keydown', activateButtonOnKeydown);
        menuToggler.addEventListener('click', () => {
          window.requestAnimationFrame(() => {
            menuToggler.setAttribute(
              'aria-expanded',
              String(document.body.classList.contains('mobile-menu-visible'))
            );
          });
        });
      }
      if (menuCloseButton) {
        menuCloseButton.addEventListener('keydown', activateButtonOnKeydown);
      }
      [menuCloseButton, menuBackdrop].forEach((element) => {
        if (element) {
          element.addEventListener('click', () => {
            if (menuToggler) menuToggler.setAttribute('aria-expanded', 'false');
          });
        }
      });

      // Escape key handler to close mobile menu
      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && document.body.classList.contains('mobile-menu-visible')) {
          if (menuCloseButton) {
            menuCloseButton.click();
          } else {
            document.body.classList.remove('mobile-menu-visible');
          }
          if (menuToggler) {
            menuToggler.setAttribute('aria-expanded', 'false');
            menuToggler.focus();
          }
        }
      });
    })();
