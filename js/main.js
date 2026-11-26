/**
 * Grownesse Design Agency Theme - Main Interactive Controller
 * Handles Mega Menu, Navigation Dropdowns, Accordions,
 * Dual-layered Button Hover animations, and Responsive Interactions.
 */

(function () {
  'use strict';

  function removeBadges() {
    document.querySelectorAll('.w-webflow-badge').forEach(function (el) {
      el.remove();
    });
  }

  removeBadges();

  document.addEventListener('DOMContentLoaded', function () {
    removeBadges();
    setTimeout(removeBadges, 300);
    setTimeout(removeBadges, 1000);
    initMegaMenu();
    initDropdowns();
    initServiceHovers();
    initFAQAccordions();
    initSmoothScroll();
    initButtonEffects();
  });

  /**
   * 1. Fullscreen Slide-Down Mega Menu & Mobile Navigation
   */
  function initMegaMenu() {
    const menuButtons = document.querySelectorAll('.menu-button-main, .w-nav-button');
    const megaMenu = document.querySelector('.megamenu');
    const closeButtons = document.querySelectorAll('.rt-cross, .megamenu-close');

    if (!megaMenu) return;

    // Toggle menu
    menuButtons.forEach(btn => {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        const isOpen = megaMenu.classList.contains('is-open') || megaMenu.style.display === 'block';
        if (isOpen) {
          closeMegaMenu();
        } else {
          openMegaMenu();
        }
      });
    });

    closeButtons.forEach(btn => {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        closeMegaMenu();
      });
    });

    function openMegaMenu() {
      megaMenu.style.display = 'block';
      setTimeout(() => {
        megaMenu.classList.add('is-open');
        megaMenu.style.opacity = '1';
        megaMenu.style.transform = 'translateY(0)';
      }, 10);
      document.body.style.overflow = 'hidden';
    }

    function closeMegaMenu() {
      megaMenu.style.opacity = '0';
      megaMenu.style.transform = 'translateY(-20px)';
      megaMenu.classList.remove('is-open');
      setTimeout(() => {
        megaMenu.style.display = 'none';
        document.body.style.overflow = '';
      }, 350);
    }

    // Mega menu internal accordion dropdowns
    const dropdownToggles = megaMenu.querySelectorAll('.dropdown-toggle-three');
    dropdownToggles.forEach(toggle => {
      toggle.addEventListener('click', function (e) {
        e.preventDefault();
        const parent = this.closest('.dropdown-three');
        const list = parent ? parent.querySelector('.dropdown-list-three') : null;
        const plusIcon = this.querySelector('.plus');

        if (list) {
          const isOpen = list.classList.contains('w--open') || list.style.display === 'block';
          if (isOpen) {
            list.classList.remove('w--open');
            list.style.display = 'none';
            if (plusIcon) plusIcon.style.transform = 'rotate(0deg)';
          } else {
            list.classList.add('w--open');
            list.style.display = 'block';
            if (plusIcon) plusIcon.style.transform = 'rotate(45deg)';
          }
        }
      });
    });
  }

  /**
   * 2. Header Dropdowns for desktop and tablet
   */
  function initDropdowns() {
    const dropdowns = document.querySelectorAll('.rt-nav-bar-v3 .w-dropdown');
    dropdowns.forEach(dropdown => {
      const toggle = dropdown.querySelector('.w-dropdown-toggle');
      const list = dropdown.querySelector('.w-dropdown-list');

      if (!toggle || !list) return;

      // Desktop hover
      dropdown.addEventListener('mouseenter', function () {
        if (window.innerWidth > 991) {
          list.classList.add('w--open');
          list.style.display = 'block';
          list.style.opacity = '1';
        }
      });

      dropdown.addEventListener('mouseleave', function () {
        if (window.innerWidth > 991) {
          list.classList.remove('w--open');
          list.style.display = 'none';
          list.style.opacity = '0';
        }
      });

      // Click for mobile / touch
      toggle.addEventListener('click', function (e) {
        if (window.innerWidth <= 991) {
          e.preventDefault();
          const isOpen = list.classList.contains('w--open') || list.style.display === 'block';
          list.style.display = isOpen ? 'none' : 'block';
          list.classList.toggle('w--open', !isOpen);
        }
      });
    });

    // Mobile nav toggle
    const navBarToggle = document.querySelector('.rt-nav-bar-v3 .w-nav-button');
    const navMenu = document.querySelector('.rt-nav-bar-v3 .w-nav-menu');
    if (navBarToggle && navMenu) {
      navBarToggle.addEventListener('click', function () {
        const isOpen = navMenu.classList.contains('w--nav-menu-open') || navMenu.style.display === 'block';
        navMenu.style.display = isOpen ? 'none' : 'block';
        navMenu.classList.toggle('w--nav-menu-open', !isOpen);
      });
    }
  }

  /**
   * 3. Interactive Services Hover / Project Showcase
   */
  function initServiceHovers() {
    const serviceItems = document.querySelectorAll('.rt-service-v3 .rt-service-item, .rt-service-list-item');
    serviceItems.forEach(item => {
      item.addEventListener('mouseenter', function () {
        serviceItems.forEach(sib => sib.classList.remove('is-active'));
        this.classList.add('is-active');
      });
    });
  }

  /**
   * 5. FAQ and Accordion Panels
   */
  function initFAQAccordions() {
    const faqToggles = document.querySelectorAll('.rt-faq-toggle, .accordion-header');
    faqToggles.forEach(toggle => {
      toggle.addEventListener('click', function () {
        const body = this.nextElementSibling;
        const icon = this.querySelector('.rt-faq-icon, .accordion-icon');
        if (body) {
          const isExpanded = body.style.display === 'block';
          body.style.display = isExpanded ? 'none' : 'block';
          if (icon) {
            icon.style.transform = isExpanded ? 'rotate(0deg)' : 'rotate(180deg)';
          }
        }
      });
    });
  }

  /**
   * 6. Smooth Scrolling for In-Page Anchor Links
   */
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href === '#' || href.length < 2) return;
        const target = document.querySelector(href);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
  }

  /**
   * 7. Dual-Layer Sliding Button Hover Effects
   */
  function initButtonEffects() {
    const buttons = document.querySelectorAll('.rt-button-main');
    buttons.forEach(btn => {
      btn.addEventListener('mouseenter', function () {
        const t1 = this.querySelector('.rt-1');
        const t2 = this.querySelector('.rt-2');
        const a1 = this.querySelector('.rt-first');
        const a2 = this.querySelector('.rt-second');

        if (t1 && t2) {
          t1.style.transform = 'translateY(-100%)';
          t2.style.transform = 'translateY(0%)';
        }
        if (a1 && a2) {
          a1.style.transform = 'translate(100%, -100%)';
          a2.style.transform = 'translate(0%, 0%)';
        }
      });

      btn.addEventListener('mouseleave', function () {
        const t1 = this.querySelector('.rt-1');
        const t2 = this.querySelector('.rt-2');
        const a1 = this.querySelector('.rt-first');
        const a2 = this.querySelector('.rt-second');

        if (t1 && t2) {
          t1.style.transform = 'translateY(0%)';
          t2.style.transform = 'translateY(100%)';
        }
        if (a1 && a2) {
          a1.style.transform = 'translate(0%, 0%)';
          a2.style.transform = 'translate(-100%, 100%)';
        }
      });
    });
  }

})();
