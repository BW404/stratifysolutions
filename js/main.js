/* ============================================
   STRATIFY SOLUTIONS - Main JavaScript
   ============================================ */

(function() {
  'use strict';

  // --- Navbar Scroll ---
  const navbar = document.querySelector('.navbar');
  let lastScroll = 0;

  function handleNavbarScroll() {
    const scrollY = window.scrollY;
    if (scrollY > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
    lastScroll = scrollY;
  }

  if (navbar) {
    window.addEventListener('scroll', handleNavbarScroll, { passive: true });
    handleNavbarScroll();
  }

  // --- Mobile Menu ---
  const menuToggle = document.querySelector('.navbar__toggle');
  const menu = document.querySelector('.navbar__menu');

  if (menuToggle && menu) {
    menuToggle.addEventListener('click', function() {
      menuToggle.classList.toggle('active');
      menu.classList.toggle('active');
      document.body.classList.toggle('no-scroll');
    });

    menu.querySelectorAll('.navbar__link').forEach(function(link) {
      link.addEventListener('click', function() {
        menuToggle.classList.remove('active');
        menu.classList.remove('active');
        document.body.classList.remove('no-scroll');
      });
    });
  }

  // --- Scroll Reveal ---
  function revealOnScroll() {
    var reveals = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale, .stagger-children');
    var windowHeight = window.innerHeight;

    reveals.forEach(function(el) {
      var elementTop = el.getBoundingClientRect().top;
      var revealPoint = 100;

      if (elementTop < windowHeight - revealPoint) {
        el.classList.add('revealed');
      }
    });
  }

  window.addEventListener('scroll', revealOnScroll, { passive: true });
  window.addEventListener('load', revealOnScroll);

  // --- Animated Counters ---
  function animateCounters() {
    var counters = document.querySelectorAll('[data-counter]');
    counters.forEach(function(counter) {
      if (counter.dataset.animated) return;

      var rect = counter.getBoundingClientRect();
      if (rect.top > window.innerHeight) return;

      counter.dataset.animated = 'true';
      var target = parseInt(counter.dataset.counter, 10);
      var duration = 2000;
      var startTime = null;

      function updateCounter(timestamp) {
        if (!startTime) startTime = timestamp;
        var progress = Math.min((timestamp - startTime) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        var current = Math.floor(eased * target);
        counter.textContent = current.toLocaleString();

        if (progress < 1) {
          requestAnimationFrame(updateCounter);
        } else {
          counter.textContent = target.toLocaleString();
        }
      }

      requestAnimationFrame(updateCounter);
    });
  }

  window.addEventListener('scroll', animateCounters, { passive: true });
  window.addEventListener('load', animateCounters);

  // --- Smooth Scroll for Anchor Links ---
  document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
    anchor.addEventListener('click', function(e) {
      var targetId = this.getAttribute('href');
      if (targetId === '#') return;

      var target = document.querySelector(targetId);
      if (target) {
        e.preventDefault();
        var offset = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--navbar-height')) || 80;
        var targetPos = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top: targetPos, behavior: 'smooth' });
      }
    });
  });

  // --- Parallax Effect ---
  function handleParallax() {
    var parallaxElements = document.querySelectorAll('.parallax__layer');
    parallaxElements.forEach(function(el) {
      var speed = parseFloat(el.dataset.speed) || 0.5;
      var rect = el.parentElement.getBoundingClientRect();
      var scrolled = window.scrollY;
      var yPos = (rect.top - scrolled) * speed;
      el.style.transform = 'translateY(' + yPos + 'px)';
    });
  }

  if (document.querySelectorAll('.parallax__layer').length > 0) {
    window.addEventListener('scroll', handleParallax, { passive: true });
  }

  // --- Form Validation ---
  function initFormValidation() {
    var forms = document.querySelectorAll('[data-validate]');
    forms.forEach(function(form) {
      form.addEventListener('submit', function(e) {
        var isValid = true;
        var requiredFields = form.querySelectorAll('[required]');

        requiredFields.forEach(function(field) {
          clearFieldError(field);

          if (!field.value.trim()) {
            showFieldError(field, 'This field is required');
            isValid = false;
          } else if (field.type === 'email' && !isValidEmail(field.value)) {
            showFieldError(field, 'Please enter a valid email address');
            isValid = false;
          }
        });

        if (!isValid) {
          e.preventDefault();
        }
      });

      form.querySelectorAll('[required]').forEach(function(field) {
        field.addEventListener('input', function() {
          clearFieldError(field);
        });
      });
    });
  }

  function showFieldError(field, message) {
    var group = field.closest('.form-group');
    if (!group) return;

    var existing = group.querySelector('.form-error');
    if (existing) existing.remove();

    var error = document.createElement('div');
    error.className = 'form-error';
    error.textContent = message;
    group.appendChild(error);
    field.style.borderColor = '#EF4444';
  }

  function clearFieldError(field) {
    var group = field.closest('.form-group');
    if (!group) return;

    var error = group.querySelector('.form-error');
    if (error) error.remove();
    field.style.borderColor = '';
  }

  function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

  initFormValidation();

  // --- Case Study Filters ---
  function initFilters() {
    var filterBtns = document.querySelectorAll('.case-filter');
    var items = document.querySelectorAll('[data-category]');

    filterBtns.forEach(function(btn) {
      btn.addEventListener('click', function() {
        var filter = this.dataset.filter;

        filterBtns.forEach(function(b) { b.classList.remove('active'); });
        this.classList.add('active');

        items.forEach(function(item) {
          if (filter === 'all' || item.dataset.category === filter) {
            item.style.display = '';
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            setTimeout(function() {
              item.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
              item.style.opacity = '1';
              item.style.transform = 'translateY(0)';
            }, 50);
          } else {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            setTimeout(function() {
              item.style.display = 'none';
            }, 400);
          }
        });
      });
    });
  }

  initFilters();

  // --- Back to Top ---
  var backToTop = document.querySelector('.back-to-top');
  if (backToTop) {
    window.addEventListener('scroll', function() {
      if (window.scrollY > 600) {
        backToTop.classList.add('visible');
      } else {
        backToTop.classList.remove('visible');
      }
    }, { passive: true });

    backToTop.addEventListener('click', function() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // --- Typing Effect ---
  function initTypingEffect() {
    var elements = document.querySelectorAll('[data-typing]');
    elements.forEach(function(el) {
      var text = el.dataset.typing;
      var speed = parseInt(el.dataset.typingSpeed) || 50;
      el.textContent = '';
      var i = 0;

      var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) {
            typeChar();
            observer.unobserve(el);
          }
        });
      }, { threshold: 0.5 });

      observer.observe(el);

      function typeChar() {
        if (i < text.length) {
          el.textContent += text.charAt(i);
          i++;
          setTimeout(typeChar, speed);
        }
      }
    });
  }

  initTypingEffect();

  // --- Testimonial Slider ---
  function initTestimonialSlider() {
    var track = document.querySelector('.testimonials-track');
    if (!track) return;

    var cards = track.querySelectorAll('.testimonial-card');
    if (cards.length === 0) return;

    var currentIndex = 0;
    var cardWidth = cards[0].offsetWidth + 32;
    var autoplayInterval;

    function slideTo(index) {
      if (index < 0) index = cards.length - 1;
      if (index >= cards.length) index = 0;
      currentIndex = index;
      track.style.transform = 'translateX(' + (-currentIndex * cardWidth) + 'px)';
    }

    function startAutoplay() {
      autoplayInterval = setInterval(function() {
        slideTo(currentIndex + 1);
      }, 5000);
    }

    function stopAutoplay() {
      clearInterval(autoplayInterval);
    }

    var prevBtn = document.querySelector('.testimonial-prev');
    var nextBtn = document.querySelector('.testimonial-next');

    if (prevBtn) {
      prevBtn.addEventListener('click', function() {
        stopAutoplay();
        slideTo(currentIndex - 1);
        startAutoplay();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function() {
        stopAutoplay();
        slideTo(currentIndex + 1);
        startAutoplay();
      });
    }

    startAutoplay();
  }

  initTestimonialSlider();

  // --- Active Nav Link ---
  function highlightActiveNav() {
    var currentPage = window.location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.navbar__link').forEach(function(link) {
      var href = link.getAttribute('href');
      if (href === currentPage || (currentPage === '' && href === 'index.php')) {
        link.classList.add('navbar__link--active');
      }
    });
  }

  highlightActiveNav();

  // --- Dropdown toggle for mobile ---
  var dropdowns = document.querySelectorAll('.navbar__dropdown > .navbar__link');
  dropdowns.forEach(function(link) {
    link.addEventListener('click', function(e) {
      if (window.innerWidth <= 1024) {
        e.preventDefault();
        var menu = this.nextElementSibling;
        if (menu) {
          menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        }
      }
    });
  });

})();