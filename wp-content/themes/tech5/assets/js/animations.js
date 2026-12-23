/**
 * Tech5 US subtle scroll animations:
 * 1. Hero Banner background gentle parallax
 * 2. Media & Text differential image parallax
 * 3. Staggered fade-up reveal (left-to-right, top-to-bottom) via IntersectionObserver
 */
(function () {
  const prefersReduced =
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (prefersReduced) {
    return;
  }

  document.documentElement.classList.add('tech5-anim-ready');

  // 1 & 2. Gentle GPU-composited Parallax (Hero Banner + Standard Page Hero + Media & Text images)
  const heroBg = document.querySelector(
    '.wp-block-cover.is-style-tech5-hero-banner > img.wp-block-cover__image-background, .tech5-page-hero > img.tech5-page-hero__bg'
  );
  const mediaTextBoxes = Array.from(
    document.querySelectorAll('.wp-block-media-text.is-style-tech5-media-text .wp-block-media-text__media')
  );

  let ticking = false;
  const updateParallax = () => {
    ticking = false;
    const vh = window.innerHeight || 800;

    if (heroBg) {
      const heroRect = heroBg.parentElement.getBoundingClientRect();
      if (heroRect.bottom > 0 && heroRect.top < vh) {
        const offset = Math.max(-14, Math.min(18, -heroRect.top * 0.08));
        heroBg.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0) scale(1.025)`;
      }
    }

    if (window.innerWidth >= 768 && mediaTextBoxes.length) {
      mediaTextBoxes.forEach((box) => {
        const rect = box.getBoundingClientRect();
        if (rect.bottom > 0 && rect.top < vh) {
          const centerProgress = (rect.top + rect.height / 2 - vh / 2) / vh;
          const offset = Math.max(-28, Math.min(28, centerProgress * -36));
          box.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0)`;
        }
      });
    } else if (mediaTextBoxes.length) {
      mediaTextBoxes.forEach((box) => {
        box.style.transform = '';
      });
    }
  };

  const onScroll = () => {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(updateParallax);
    }
  };

  if (heroBg || mediaTextBoxes.length) {
    updateParallax();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
  }

  // 3. Staggered Fade-Up Reveal on Scroll
  const revealSelectors = [
    '.tech5-hero-credentials .tech5-credential-card',
    '.entry-content .wp-block-columns > .wp-block-column',
    '.tech5-timeline > .tech5-timeline-item',
    '.tech5-icon-item',
    '.tech5-numbered-item',
    '.tech5-header-box',
    '.tech5-contact-flash',
    '.tech5-quote-box',
    '.tech5-blog-filters',
    '.tech5-blog-card',
    '.tech5-event-card',
    '.tech5-position-card',
    '.wp-block-media-text__content > *',
    '.tech5-cta',
    '.entry-content > .wp-block-group > p.overline',
    '.entry-content > .wp-block-group > .wp-block-heading',
  ];

  const targets = Array.from(document.querySelectorAll(revealSelectors.join(', ')));
  if (!targets.length || !('IntersectionObserver' in window)) {
    return;
  }

  targets.forEach((el) => {
    el.classList.add('tech5-reveal');
  });

  const observer = new IntersectionObserver(
    (entries) => {
      // Sort intersecting entries top-to-bottom, then left-to-right for natural stagger
      const visible = entries
        .filter((e) => e.isIntersecting)
        .sort((a, b) => {
          const dy = a.boundingClientRect.top - b.boundingClientRect.top;
          return Math.abs(dy) > 16 ? dy : a.boundingClientRect.left - b.boundingClientRect.left;
        });

      visible.forEach((entry, idx) => {
        const delay = Math.min(idx * 140, 700);
        entry.target.style.transitionDelay = `${delay}ms`;
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      });
    },
    {
      threshold: 0.15,
      rootMargin: '0px 0px -90px 0px',
    }
  );

  targets.forEach((el) => observer.observe(el));
})();

/* Animated number counters for Special Blocks (0 -> target on scroll) */
(() => {
  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const blocks = Array.from(document.querySelectorAll('.tech5-special-block-01, .tech5-special-block-02'));
  if (!blocks.length || prefersReduced || !('IntersectionObserver' in window)) {
    return;
  }

  function parseCounter(text) {
    const match = String(text).trim().match(/^([^0-9.-]*)(-?\d+(?:\.\d+)?)(.*)$/);
    if (!match) return null;
    const rawNum = match[2];
    const decimals = rawNum.includes('.') ? rawNum.split('.')[1].length : 0;
    return {
      prefix: match[1] || '',
      target: parseFloat(rawNum),
      decimals,
      suffix: match[3] || '',
    };
  }

  function animateValue(el, parsed, delayMs) {
    const duration = 1400;
    const startAfter = performance.now() + delayMs;

    function tick(now) {
      if (now < startAfter) {
        requestAnimationFrame(tick);
        return;
      }
      const elapsed = Math.min((now - startAfter) / duration, 1);
      const eased = 1 - Math.pow(1 - elapsed, 3);
      const current = parsed.target * eased;
      const formatted = parsed.decimals > 0
        ? current.toFixed(parsed.decimals)
        : String(Math.round(current));
      el.textContent = parsed.prefix + formatted + parsed.suffix;

      if (elapsed < 1) {
        requestAnimationFrame(tick);
      } else {
        const finalFormatted = parsed.decimals > 0
          ? parsed.target.toFixed(parsed.decimals)
          : String(parsed.target);
        el.textContent = parsed.prefix + finalFormatted + parsed.suffix;
      }
    }

    requestAnimationFrame(tick);
  }

  blocks.forEach((block) => {
    const valueEls = Array.from(block.querySelectorAll('.tech5-special-stat__value'));
    const items = [];
    valueEls.forEach((el) => {
      const parsed = parseCounter(el.textContent);
      if (parsed) {
        items.push({ el, parsed });
        el.textContent = parsed.prefix + (parsed.decimals > 0 ? (0).toFixed(parsed.decimals) : '0') + parsed.suffix;
      }
    });

    if (!items.length) return;

    const counterObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          items.forEach((item, idx) => {
            animateValue(item.el, item.parsed, idx * 140);
          });
          counterObserver.unobserve(entry.target);
        });
      },
      { threshold: 0.25 }
    );

    counterObserver.observe(block);
  });
})();
