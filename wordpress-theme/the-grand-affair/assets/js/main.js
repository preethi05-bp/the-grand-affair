(function () {
  'use strict';

  var motionQuery = window.matchMedia
    ? window.matchMedia('(prefers-reduced-motion: reduce)')
    : { matches: false };

  function initHeaderAndDrawer() {
    var header = document.querySelector('[data-tga-header]');
    if (!header) return;

    var isHeroTransparent = header.getAttribute('data-hero-transparent') === '1';
    var toggleBtn = header.querySelector('[data-tga-nav-toggle]');
    var drawer = header.querySelector('[data-tga-drawer]');
    var menuIcon = toggleBtn ? toggleBtn.querySelector('.tga-icon-menu') : null;
    var closeIcon = toggleBtn ? toggleBtn.querySelector('.tga-icon-close') : null;
    var mobileOpen = false;

    function syncHeaderStyle() {
      var scrolled = window.scrollY > 40;
      header.classList.toggle('navbar--scrolled', scrolled);
      if (isHeroTransparent) {
        var transparent = !scrolled && !mobileOpen;
        header.classList.toggle('navbar--transparent', transparent);
        header.classList.toggle('navbar--solid', !transparent);
      }
    }

    function setMobileOpen(open) {
      mobileOpen = Boolean(open);
      if (drawer) {
        drawer.classList.toggle('is-open', mobileOpen);
        drawer.setAttribute('aria-hidden', mobileOpen ? 'false' : 'true');
      }
      if (toggleBtn) {
        toggleBtn.setAttribute('aria-expanded', mobileOpen ? 'true' : 'false');
        toggleBtn.setAttribute(
          'aria-label',
          mobileOpen ? 'Close navigation menu' : 'Open navigation menu'
        );
      }
      if (menuIcon) menuIcon.style.display = mobileOpen ? 'none' : '';
      if (closeIcon) closeIcon.style.display = mobileOpen ? '' : 'none';
      document.body.style.overflow = mobileOpen ? 'hidden' : '';
      syncHeaderStyle();
    }

    syncHeaderStyle();
    window.addEventListener('scroll', syncHeaderStyle, { passive: true });

    if (toggleBtn) {
      toggleBtn.addEventListener('click', function () {
        setMobileOpen(!mobileOpen);
      });
    }

    if (drawer) {
      drawer.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
          setMobileOpen(false);
        });
      });
    }

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && mobileOpen) {
        setMobileOpen(false);
      }
    });
  }

  function initRevealObserver() {
    var nodes = document.querySelectorAll('[data-reveal]');
    if (!nodes.length) return;

    if (motionQuery.matches || typeof IntersectionObserver === 'undefined') {
      nodes.forEach(function (el) {
        el.classList.add('is-visible');
      });
      return;
    }

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -32px 0px' }
    );

    nodes.forEach(function (el) {
      observer.observe(el);
    });
  }

  function initHero() {
    var hero = document.querySelector('[data-tga-hero]');
    if (!hero) return;

    var media = hero.querySelector('[data-tga-hero-media]');
    var video = hero.querySelector('[data-tga-hero-video]');
    var allowParallax = hero.getAttribute('data-parallax') === '1';

    function markReady() {
      if (video) video.classList.add('is-ready');
      if (media) media.classList.add('is-ready');
    }

    if (video) {
      if (video.readyState >= 2) {
        markReady();
      } else {
        video.addEventListener('loadeddata', markReady, { once: true });
        video.addEventListener('canplay', markReady, { once: true });
        video.addEventListener(
          'error',
          function () {
            if (media) media.classList.add('is-ready');
          },
          { once: true }
        );
      }

      if (motionQuery.matches) {
        video.pause();
      } else {
        var playPromise = video.play && video.play();
        if (playPromise && typeof playPromise.catch === 'function') {
          playPromise.catch(function () {});
        }
      }
    } else if (media) {
      media.classList.add('is-ready');
    }

    if (!allowParallax || motionQuery.matches) return;

    var state = {
      targetX: 0,
      targetY: 0,
      currentX: 0,
      currentY: 0,
      scrollProgress: 0,
      rafId: 0,
    };

    function applyStyles() {
      hero.style.setProperty('--hero-parallax-x', (state.currentX * -12).toFixed(2) + 'px');
      hero.style.setProperty('--hero-parallax-y', (state.currentY * -8).toFixed(2) + 'px');
      hero.style.setProperty('--hero-content-x', (state.currentX * 4).toFixed(2) + 'px');
      hero.style.setProperty('--hero-content-y', (state.currentY * 2.5).toFixed(2) + 'px');
      hero.style.setProperty('--hero-scroll', state.scrollProgress.toFixed(4));
    }

    function tick() {
      var ease = 0.08;
      state.currentX += (state.targetX - state.currentX) * ease;
      state.currentY += (state.targetY - state.currentY) * ease;
      applyStyles();

      var settled =
        Math.abs(state.targetX - state.currentX) < 0.0008 &&
        Math.abs(state.targetY - state.currentY) < 0.0008;

      if (!settled) {
        state.rafId = window.requestAnimationFrame(tick);
      } else {
        state.rafId = 0;
      }
    }

    function scheduleTick() {
      if (!state.rafId) {
        state.rafId = window.requestAnimationFrame(tick);
      }
    }

    hero.addEventListener(
      'pointermove',
      function (event) {
        if (event.pointerType === 'touch') return;
        var bounds = hero.getBoundingClientRect();
        if (!bounds.width || !bounds.height) return;
        var nx = (event.clientX - bounds.left) / bounds.width - 0.5;
        var ny = (event.clientY - bounds.top) / bounds.height - 0.5;
        state.targetX = Math.max(-0.5, Math.min(0.5, nx));
        state.targetY = Math.max(-0.5, Math.min(0.5, ny));
        scheduleTick();
      },
      { passive: true }
    );

    hero.addEventListener('pointerleave', function () {
      state.targetX = 0;
      state.targetY = 0;
      scheduleTick();
    });

    function handleScroll() {
      var height = hero.offsetHeight || window.innerHeight || 1;
      var nextProgress = Math.max(0, Math.min(1, window.scrollY / (height * 0.85)));
      if (nextProgress !== state.scrollProgress) {
        state.scrollProgress = nextProgress;
        applyStyles();
      }
    }

    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });
  }

  function initThemeFilters() {
    var buttons = document.querySelectorAll('[data-tga-theme-filter]');
    if (!buttons.length) return;
    var cards = document.querySelectorAll('[data-tga-theme-card]');

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var filter = btn.getAttribute('data-tga-theme-filter');
        buttons.forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
        });
        cards.forEach(function (card) {
          var match = filter === 'all' || card.getAttribute('data-category') === filter;
          card.classList.toggle('is-hidden', !match);
        });
      });
    });
  }

  function initServiceFilters() {
    var buttons = document.querySelectorAll('[data-tga-service-filter]');
    if (!buttons.length) return;
    var cards = document.querySelectorAll('[data-tga-service-card]');

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var filter = btn.getAttribute('data-tga-service-filter');
        buttons.forEach(function (button) {
          button.classList.toggle('is-active', button === btn);
        });
        cards.forEach(function (card) {
          var match = filter === 'all' || card.getAttribute('data-category') === filter;
          card.classList.toggle('is-hidden', !match);
        });
      });
    });
  }

  function initGalleryAndLightbox() {
    var galleryButtons = document.querySelectorAll('[data-tga-gallery-filter]');
    var galleryItems = document.querySelectorAll('[data-tga-gallery-item]');

    galleryButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var filter = btn.getAttribute('data-tga-gallery-filter');
        galleryButtons.forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
        });
        galleryItems.forEach(function (item) {
          var match = filter === 'all' || item.getAttribute('data-category') === filter;
          item.classList.toggle('is-hidden', !match);
        });
      });
    });

    var modal = document.getElementById('tga-lightbox');
    if (!modal) return;
    var mediaBox = modal.querySelector('[data-tga-lightbox-media]');
    var catEl = modal.querySelector('[data-tga-lightbox-cat]');
    var titleEl = modal.querySelector('[data-tga-lightbox-title]');
    var descEl = modal.querySelector('[data-tga-lightbox-desc]');

    function closeModal() {
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      if (mediaBox) mediaBox.innerHTML = '';
      document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-tga-lightbox-open]').forEach(function (trigger) {
      trigger.addEventListener('click', function () {
        var mediaType = trigger.getAttribute('data-media-type');
        var src = trigger.getAttribute('data-src');
        var cat = trigger.getAttribute('data-category') || '';
        var title = trigger.getAttribute('data-title') || '';
        var caption = trigger.getAttribute('data-caption') || '';
        if (!src || !mediaBox) return;

        mediaBox.innerHTML = '';
        if (mediaType === 'video') {
          var video = document.createElement('video');
          video.src = src;
          video.controls = true;
          video.autoplay = true;
          video.playsInline = true;
          mediaBox.appendChild(video);
        } else {
          var img = document.createElement('img');
          img.src = src;
          img.alt = title;
          mediaBox.appendChild(img);
        }

        if (catEl) catEl.textContent = cat;
        if (titleEl) titleEl.textContent = title;
        if (descEl) descEl.textContent = caption;

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
      });
    });

    modal.querySelectorAll('[data-tga-lightbox-close]').forEach(function (el) {
      el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && modal.classList.contains('is-open')) {
        closeModal();
      }
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initHeaderAndDrawer();
    initRevealObserver();
    initHero();
    initThemeFilters();
    initServiceFilters();
    initGalleryAndLightbox();
  });
})();
