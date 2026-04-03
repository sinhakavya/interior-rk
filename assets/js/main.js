/* =============================================
   RK Interiors — main.js (FIXED MOBILE MENU)
   ============================================= */

(function() {

  // ========== MOBILE MENU - FIXED ==========
  function initMobileMenu() {
    var burger = document.getElementById('burger');
    var mobileNav = document.getElementById('mobileNav');
    var header = document.getElementById('hdr');
    
    if (!burger || !mobileNav) {
      console.log('Mobile menu elements not found');
      return;
    }
    
    console.log('Mobile menu initialized');
    
    function getHeaderHeight() {
      if (header) {
        return header.offsetHeight;
      }
      return 60;
    }
    
    function openMenu() {
      burger.classList.add('active');
      burger.setAttribute('aria-expanded', 'true');
      var headerHeight = getHeaderHeight();
      mobileNav.style.top = headerHeight + 'px';
      mobileNav.classList.add('active');
      document.body.style.overflow = 'hidden';
      console.log('Menu opened, top position:', headerHeight);
    }
    
    function closeMenu() {
      burger.classList.remove('active');
      burger.setAttribute('aria-expanded', 'false');
      mobileNav.classList.remove('active');
      document.body.style.overflow = '';
      console.log('Menu closed');
    }
    
    burger.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      if (mobileNav.classList.contains('active')) {
        closeMenu();
      } else {
        openMenu();
      }
    });
    
    var mobileLinks = mobileNav.querySelectorAll('a');
    mobileLinks.forEach(function(link) {
      link.addEventListener('click', function() {
        closeMenu();
      });
    });
    
    document.addEventListener('click', function(e) {
      if (mobileNav.classList.contains('active') && 
          !mobileNav.contains(e.target) && 
          !burger.contains(e.target)) {
        closeMenu();
      }
    });
    
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && mobileNav.classList.contains('active')) {
        closeMenu();
      }
    });
    
    window.addEventListener('resize', function() {
      if (mobileNav.classList.contains('active')) {
        mobileNav.style.top = getHeaderHeight() + 'px';
      }
    });
  }
  
  // ========== FAQ ACCORDION ==========
  function initFAQ() {
    var faqItems = document.querySelectorAll('.faq-item');
    if (!faqItems.length) return;
    
    faqItems.forEach(function(item) {
      var question = item.querySelector('.faq-question');
      if (!question) return;
      
      question.addEventListener('click', function(e) {
        if (e.target.closest('.faq-toggle')) return;
        
        item.classList.toggle('active');
        var icon = item.querySelector('.faq-toggle i');
        if (icon) {
          if (item.classList.contains('active')) {
            icon.classList.remove('fa-plus');
            icon.classList.add('fa-times');
          } else {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-plus');
          }
        }
      });
      
      var toggle = item.querySelector('.faq-toggle');
      if (toggle) {
        toggle.addEventListener('click', function(e) {
          e.stopPropagation();
          item.classList.toggle('active');
          var icon = item.querySelector('.faq-toggle i');
          if (icon) {
            if (item.classList.contains('active')) {
              icon.classList.remove('fa-plus');
              icon.classList.add('fa-times');
            } else {
              icon.classList.remove('fa-times');
              icon.classList.add('fa-plus');
            }
          }
        });
      }
    });
  }
  
  // ========== SCROLL REVEAL ==========
  function initReveal() {
    var els = document.querySelectorAll('.reveal');
    if (!els.length) return;
    
    if ('IntersectionObserver' in window) {
      var obs = new IntersectionObserver(function(entries) {
        entries.forEach(function(e) {
          if (e.isIntersecting) {
            e.target.classList.add('vis');
            obs.unobserve(e.target);
          }
        });
      }, { threshold: 0.1 });
      
      els.forEach(function(el) {
        obs.observe(el);
      });
    } else {
      els.forEach(function(el) {
        el.classList.add('vis');
      });
    }
  }
  
  // ========== STICKY HEADER ==========
  function initHeader() {
    var hdr = document.getElementById('hdr');
    if (!hdr) return;
    
    window.addEventListener('scroll', function() {
      if (window.scrollY > 50) {
        hdr.classList.add('up');
      } else {
        hdr.classList.remove('up');
      }
    });
  }
  
  // ========== SMOOTH SCROLL ==========
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(function(link) {
      var href = link.getAttribute('href');
      if (href === '#' || href === '#0') return;
      
      var targetId = href.substring(1);
      var target = document.getElementById(targetId);
      if (!target) return;
      
      link.addEventListener('click', function(e) {
        e.preventDefault();
        
        var mobileNav = document.getElementById('mobileNav');
        if (mobileNav && mobileNav.classList.contains('active')) {
          mobileNav.classList.remove('active');
          document.body.style.overflow = '';
          var burger = document.getElementById('burger');
          if (burger) burger.classList.remove('active');
        }
        
        var header = document.getElementById('hdr');
        var headerHeight = header ? header.offsetHeight : 60;
        var targetPosition = target.getBoundingClientRect().top + window.scrollY - headerHeight - 10;
        
        window.scrollTo({
          top: targetPosition,
          behavior: 'smooth'
        });
      });
    });
  }
  
  // ========== SWIPER SLIDER ==========
  function initSwiper() {
    if (typeof Swiper !== 'undefined' && document.getElementById('projSlider')) {
      var projSlider = new Swiper('#projSlider', {
        slidesPerView: 1,
        spaceBetween: 0,
        loop: true,
        speed: 900,
        grabCursor: true,
        autoplay: { delay: 4500, disableOnInteraction: false, pauseOnMouseEnter: true },
        navigation: { nextEl: '#projNext', prevEl: '#projPrev' },
        on: {
          slideChange: function() {
            var currentEl = document.getElementById('projCurrent');
            if (currentEl) {
              currentEl.textContent = String(this.realIndex + 1).padStart(2, '0');
            }
          }
        }
      });
      
      var totalEl = document.getElementById('projTotal');
      if (totalEl) {
        totalEl.textContent = String(document.querySelectorAll('#projSlider .swiper-slide').length).padStart(2, '0');
      }
    }
  }
  
  // ========== FOOTER YEAR ==========
  function setYear() {
    var yearEl = document.getElementById('year');
    if (yearEl) {
      yearEl.textContent = new Date().getFullYear();
    }
  }
  
  // ========== INITIALIZE EVERYTHING ==========
  document.addEventListener('DOMContentLoaded', function() {
    initMobileMenu();
    initFAQ();
    initReveal();
    initHeader();
    initSmoothScroll();
    initSwiper();
    setYear();
  });
  
})();