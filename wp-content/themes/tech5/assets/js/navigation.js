/**
 * Minimal accessible navigation interactions for Tech5 US header:
 * - Mobile drawer toggle
 * - Dropdown menus (click & Escape key)
 */
(function () {
  const menuToggle = document.querySelector('[data-tech5-menu-toggle]');
  const mobileMenu = document.querySelector('[data-tech5-mobile-menu]');

  if (menuToggle && mobileMenu) {
    const iconOpen = menuToggle.querySelector('[data-icon-open]');
    const iconClose = menuToggle.querySelector('[data-icon-close]');

    const setMenuOpen = (isOpen) => {
      menuToggle.setAttribute('aria-expanded', String(isOpen));
      mobileMenu.classList.toggle('hidden', !isOpen);
      if (iconOpen) iconOpen.classList.toggle('hidden', isOpen);
      if (iconClose) iconClose.classList.toggle('hidden', !isOpen);
    };

    menuToggle.addEventListener('click', () => {
      const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
      setMenuOpen(!isExpanded);
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
        setMenuOpen(false);
        menuToggle.focus();
      }
    });
  }

  // Dropdown toggles (desktop & mobile)
  const dropdownTriggers = document.querySelectorAll('[data-tech5-dropdown-trigger]');
  dropdownTriggers.forEach((trigger) => {
    const panelId = trigger.getAttribute('aria-controls');
    const panel = panelId ? document.getElementById(panelId) : null;
    if (!panel) return;

    trigger.addEventListener('click', (event) => {
      event.preventDefault();
      const isOpen = trigger.getAttribute('aria-expanded') === 'true';

      // Close sibling dropdowns
      dropdownTriggers.forEach((other) => {
        if (other !== trigger) {
          other.setAttribute('aria-expanded', 'false');
          const otherPanel = document.getElementById(other.getAttribute('aria-controls'));
          if (otherPanel) otherPanel.classList.add('hidden');
        }
      });

      trigger.setAttribute('aria-expanded', String(!isOpen));
      panel.classList.toggle('hidden', isOpen);
    });
  });

  // Close open dropdowns on outside click or Escape
  document.addEventListener('click', (event) => {
    if (!event.target.closest('[data-tech5-dropdown]')) {
      dropdownTriggers.forEach((trigger) => {
        trigger.setAttribute('aria-expanded', 'false');
        const panel = document.getElementById(trigger.getAttribute('aria-controls'));
        if (panel) panel.classList.add('hidden');
      });
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      dropdownTriggers.forEach((trigger) => {
        trigger.setAttribute('aria-expanded', 'false');
        const panel = document.getElementById(trigger.getAttribute('aria-controls'));
        if (panel) panel.classList.add('hidden');
      });
    }
  });

  // Add subtle dark backdrop to fixed header when scrolling past top
  const siteHeader = document.getElementById('masthead');
  if (siteHeader) {
    const syncHeaderScroll = () => {
      siteHeader.classList.toggle('is-scrolled', window.scrollY > 24);
    };
    syncHeaderScroll();
    window.addEventListener('scroll', syncHeaderScroll, { passive: true });
  }
})();
