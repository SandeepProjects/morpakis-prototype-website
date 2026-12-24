/**
 * MORPHAKIS CYPRIOT FOODS — CLIENT JAVASCRIPT
 * Lightweight, accessible, framework-free, zero inline script dependency
 */

document.addEventListener('DOMContentLoaded', () => {
  document.documentElement.classList.add('has-js');
  initMobileDrawer();
  initHeroShowcase();
  initProductFilters();
  initNavigationFeedback();
  initScrollReveals();
  initFormSubmitGuards();
  initSubmissionConfirmation();
});

/**
 * Interactive Hero Multi-Product Showcase (tablist + prev/next + gentle auto-rotate)
 */
function initHeroShowcase() {
  const showcase = document.getElementById('heroShowcase');
  if (!showcase) return;

  const tabs = Array.from(showcase.querySelectorAll('[role="tab"]'));
  const panels = Array.from(showcase.querySelectorAll('[role="tabpanel"]'));
  const prevBtn = document.getElementById('heroPrevBtn');
  const nextBtn = document.getElementById('heroNextBtn');
  const counterEl = document.getElementById('heroShowcaseCounter');

  if (!tabs.length || tabs.length !== panels.length) return;

  let activeIndex = Math.max(0, tabs.findIndex((tab) => tab.getAttribute('aria-selected') === 'true'));
  let autoTimer = null;
  let userInteracted = false;
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function showSlide(nextIdx, options = {}) {
    const wrapped = ((nextIdx % tabs.length) + tabs.length) % tabs.length;
    if (wrapped === activeIndex) return;

    tabs.forEach((tab, idx) => {
      const selected = idx === wrapped;
      tab.setAttribute('aria-selected', selected ? 'true' : 'false');
      tab.tabIndex = selected ? 0 : -1;
    });

    panels.forEach((panel, idx) => {
      const selected = idx === wrapped;
      panel.hidden = !selected;
      panel.classList.toggle('is-active', selected);
      panel.classList.remove('is-entering');
      if (selected && !reducedMotion) {
        void panel.offsetWidth;
        panel.classList.add('is-entering');
      }
    });

    activeIndex = wrapped;
    if (counterEl) {
      counterEl.textContent = `${wrapped + 1} / ${tabs.length}`;
    }
    if (options.focusTab) {
      tabs[wrapped].focus();
    }
  }

  function stopAutoRotate() {
    if (autoTimer) {
      clearInterval(autoTimer);
      autoTimer = null;
    }
  }

  function startAutoRotate() {
    if (reducedMotion || userInteracted || document.hidden) return;
    stopAutoRotate();
    autoTimer = setInterval(() => {
      showSlide(activeIndex + 1);
    }, 5500);
  }

  tabs.forEach((tab, idx) => {
    tab.addEventListener('click', () => {
      userInteracted = true;
      stopAutoRotate();
      showSlide(idx);
    });

    tab.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight') {
        e.preventDefault();
        userInteracted = true;
        stopAutoRotate();
        showSlide(idx + 1, { focusTab: true });
      } else if (e.key === 'ArrowLeft') {
        e.preventDefault();
        userInteracted = true;
        stopAutoRotate();
        showSlide(idx - 1, { focusTab: true });
      } else if (e.key === 'Home') {
        e.preventDefault();
        userInteracted = true;
        stopAutoRotate();
        showSlide(0, { focusTab: true });
      } else if (e.key === 'End') {
        e.preventDefault();
        userInteracted = true;
        stopAutoRotate();
        showSlide(tabs.length - 1, { focusTab: true });
      }
    });
  });

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      userInteracted = true;
      stopAutoRotate();
      showSlide(activeIndex - 1);
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      userInteracted = true;
      stopAutoRotate();
      showSlide(activeIndex + 1);
    });
  }

  showcase.addEventListener('mouseenter', stopAutoRotate);
  showcase.addEventListener('mouseleave', startAutoRotate);
  showcase.addEventListener('focusin', stopAutoRotate);
  showcase.addEventListener('focusout', () => {
    if (!showcase.contains(document.activeElement)) startAutoRotate();
  });
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) stopAutoRotate();
    else startAutoRotate();
  });

  startAutoRotate();
}

/**
 * Normalize text for case-insensitive and Greek-tonos-insensitive search
 */
function normalizeSearchText(str) {
  return (str || '')
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/ς/g, 'σ')
    .trim();
}

/**
 * Mobile Navigation Drawer with focus trap, inert containment & reflowed CSS transition
 */
function initMobileDrawer() {
  const toggleBtn = document.getElementById('mobileNavToggle');
  const closeBtn = document.getElementById('drawerCloseBtn');
  const drawer = document.getElementById('mobileDrawer');
  const backdrop = document.getElementById('drawerBackdrop');

  if (!toggleBtn || !drawer) return;

  const focusableSelector = 'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])';
  let closeTimer = null;

  function getFocusable() {
    return Array.from(drawer.querySelectorAll(focusableSelector));
  }

  function openDrawer() {
    if (closeTimer) {
      clearTimeout(closeTimer);
      closeTimer = null;
    }
    drawer.inert = false;
    drawer.hidden = false;
    void drawer.offsetWidth;
    drawer.classList.add('open');
    if (backdrop) backdrop.classList.add('open');
    toggleBtn.setAttribute('aria-expanded', 'true');
    drawer.setAttribute('aria-hidden', 'false');
    document.body.classList.add('drawer-open');
    if (closeBtn) closeBtn.focus();
  }

  function closeDrawer() {
    drawer.classList.remove('open');
    if (backdrop) backdrop.classList.remove('open');
    toggleBtn.setAttribute('aria-expanded', 'false');
    drawer.setAttribute('aria-hidden', 'true');
    drawer.inert = true;
    document.body.classList.remove('drawer-open');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion) {
      drawer.hidden = true;
    } else {
      closeTimer = setTimeout(() => {
        if (!drawer.classList.contains('open')) {
          drawer.hidden = true;
        }
      }, 360);
    }
    toggleBtn.focus();
  }

  toggleBtn.addEventListener('click', openDrawer);
  if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
  if (backdrop) backdrop.addEventListener('click', closeDrawer);

  document.addEventListener('keydown', (e) => {
    if (!drawer.classList.contains('open')) return;

    if (e.key === 'Escape') {
      closeDrawer();
      return;
    }

    if (e.key === 'Tab') {
      const items = getFocusable();
      if (!items.length) return;
      const first = items[0];
      const last = items[items.length - 1];
      if (e.shiftKey && document.activeElement === first) {
        e.preventDefault();
        last.focus();
      } else if (!e.shiftKey && document.activeElement === last) {
        e.preventDefault();
        first.focus();
      }
    }
  });
}

/**
 * Client-side Live Product Filter, Clear Search & URL State Sync
 */
function initProductFilters() {
  const filterBtns = document.querySelectorAll('[data-filter]');
  const searchInput = document.getElementById('productSearchInput');
  const clearBtn = document.getElementById('clearSearchBtn');
  const productCards = document.querySelectorAll('.product-card-item');
  const countDisplay = document.getElementById('productCountDisplay');
  const countNoun = document.getElementById('productCountNoun');
  const emptyState = document.getElementById('noProductsFound');
  const resetBtn = document.getElementById('resetFiltersBtn');

  if (!productCards.length) return;

  const activeBtn = document.querySelector('[data-filter].active');
  let activeCategory = activeBtn ? (activeBtn.getAttribute('data-filter') || 'all') : 'all';
  let searchTerm = searchInput ? normalizeSearchText(searchInput.value) : '';

  function syncClearButton() {
    if (!clearBtn || !searchInput) return;
    if (searchInput.value.trim().length > 0) {
      clearBtn.classList.remove('is-hidden');
    } else {
      clearBtn.classList.add('is-hidden');
    }
  }

  function applyFilters() {
    let visibleCount = 0;

    productCards.forEach((card) => {
      const cardCat = card.getAttribute('data-category') || '';
      const searchBlob = normalizeSearchText(card.getAttribute('data-search') || '');

      const matchesCat = activeCategory === 'all' || cardCat === activeCategory;
      const matchesSearch = !searchTerm || searchBlob.includes(searchTerm);

      if (matchesCat && matchesSearch) {
        card.classList.remove('is-hidden');
        card.classList.add('is-revealed');
        visibleCount++;
      } else {
        card.classList.add('is-hidden');
      }
    });

    if (countDisplay) {
      countDisplay.textContent = String(visibleCount);
    }

    if (countNoun) {
      const singular = countNoun.getAttribute('data-singular') || 'product';
      const plural = countNoun.getAttribute('data-plural') || 'products';
      countNoun.textContent = visibleCount === 1 ? singular : plural;
    }

    if (emptyState) {
      if (visibleCount === 0) {
        emptyState.classList.remove('is-hidden');
      } else {
        emptyState.classList.add('is-hidden');
      }
    }
  }

  filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      filterBtns.forEach((b) => {
        b.classList.remove('active');
        b.setAttribute('aria-pressed', 'false');
      });
      btn.classList.add('active');
      btn.setAttribute('aria-pressed', 'true');
      activeCategory = btn.getAttribute('data-filter') || 'all';

      if (window.history && window.history.replaceState) {
        const nextUrl = new URL(window.location.href);
        nextUrl.searchParams.delete('cat');
        if (activeCategory === 'all') {
          nextUrl.searchParams.delete('category');
        } else {
          nextUrl.searchParams.set('category', activeCategory);
        }
        window.history.replaceState(null, '', nextUrl.toString());
      }

      applyFilters();
    });
  });

  if (searchInput) {
    let timeout;
    syncClearButton();
    searchInput.addEventListener('input', (e) => {
      syncClearButton();
      clearTimeout(timeout);
      timeout = setTimeout(() => {
        searchTerm = normalizeSearchText(e.target.value);
        applyFilters();
      }, 120);
    });
  }

  if (clearBtn && searchInput) {
    clearBtn.addEventListener('click', () => {
      searchInput.value = '';
      searchTerm = '';
      syncClearButton();
      applyFilters();
      searchInput.focus();
    });
  }

  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      const allBtn = document.querySelector('[data-filter="all"]');
      if (searchInput) searchInput.value = '';
      searchTerm = '';
      syncClearButton();
      if (allBtn) {
        allBtn.click();
      } else {
        activeCategory = 'all';
        applyFilters();
      }
    });
  }
}

/**
 * Navigation progress indicator on same-origin link clicks
 */
function initNavigationFeedback() {
  const bar = document.getElementById('navProgressBar');
  if (!bar) return;

  document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');
    if (!link) return;
    if (link.hasAttribute('download') || link.target === '_blank' || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
      return;
    }

    let targetUrl;
    try {
      targetUrl = new URL(link.href, window.location.origin);
    } catch {
      return;
    }
    if (targetUrl.origin !== window.location.origin) return;
    if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search && targetUrl.hash) {
      return;
    }

    bar.classList.add('is-loading');
  });

  window.addEventListener('pageshow', () => {
    bar.classList.remove('is-loading');
  });
}

/**
 * Smooth Scroll Reveals strictly for elements already BELOW the initial fold
 * Above-the-fold content and hero elements remain 100% visible immediately on load.
 */
function initScrollReveals() {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (!('IntersectionObserver' in window)) return;

  const targets = document.querySelectorAll(
    '.category-card, .product-grid-featured .product-card, .feature-card, .milestone-card, .catalogue-pdf-card, .pairing-grid, .faq-item, .dark-callout, .history-panel'
  );
  if (!targets.length) return;

  const viewportCutoff = window.innerHeight * 0.94;
  const pending = [];
  const delayClasses = ['', 'reveal-d2', 'reveal-d3', 'reveal-d4'];

  targets.forEach((el, idx) => {
    const rect = el.getBoundingClientRect();
    if (rect.top > viewportCutoff) {
      el.classList.add('reveal-pending');
      const dc = delayClasses[idx % 4];
      if (dc) el.classList.add(dc);
      pending.push(el);
    }
  });

  if (!pending.length) return;

  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-revealed');
        obs.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.08,
    rootMargin: '0px 0px -24px 0px',
  });

  pending.forEach((el) => observer.observe(el));
}

/**
 * Client-side Friendly Validation + Animated Submitting Spinner Guard
 */
function initFormSubmitGuards() {
  const forms = document.querySelectorAll('.js-disable-on-submit');

  function clearFieldError(input) {
    input.removeAttribute('aria-invalid');
    const existing = input.parentElement?.querySelector('.js-client-error');
    if (existing) existing.remove();
  }

  function showFieldError(input, msg) {
    clearFieldError(input);
    input.setAttribute('aria-invalid', 'true');
    const err = document.createElement('div');
    err.className = 'field-error js-client-error';
    err.textContent = msg;
    input.parentElement?.appendChild(err);
  }

  forms.forEach((form) => {
    const btn = form.querySelector('button[type="submit"]');
    const labelEl = btn ? (btn.querySelector('.btn-label') || btn) : null;
    if (btn && labelEl && !btn.dataset.originalLabel) {
      btn.dataset.originalLabel = labelEl.textContent || '';
    }

    form.querySelectorAll('input, textarea, select').forEach((field) => {
      field.addEventListener('input', () => clearFieldError(field));
      field.addEventListener('change', () => clearFieldError(field));
    });

    form.addEventListener('submit', (e) => {
      const reqMsg = form.getAttribute('data-err-required') || 'Please complete this field.';
      const emailMsg = form.getAttribute('data-err-email') || 'Please enter a valid email address.';
      let firstInvalid = null;

      form.querySelectorAll('[required]').forEach((field) => {
        const val = (field.value || '').trim();
        if (!val) {
          showFieldError(field, reqMsg);
          if (!firstInvalid) firstInvalid = field;
        } else if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
          showFieldError(field, emailMsg);
          if (!firstInvalid) firstInvalid = field;
        } else {
          clearFieldError(field);
        }
      });

      if (firstInvalid) {
        e.preventDefault();
        firstInvalid.focus();
        return;
      }

      if (btn && !btn.disabled) {
        btn.disabled = true;
        btn.setAttribute('aria-busy', 'true');
        btn.classList.add('is-submitting');
        const label = btn.getAttribute('data-submitting-label');
        if (label && labelEl) {
          labelEl.textContent = label;
        }
      }
    });
  });

  window.addEventListener('pageshow', (event) => {
    if (!event.persisted) return;
    forms.forEach((form) => {
      const btn = form.querySelector('button[type="submit"]');
      const labelEl = btn ? (btn.querySelector('.btn-label') || btn) : null;
      if (btn) {
        btn.disabled = false;
        btn.removeAttribute('aria-busy');
        btn.classList.remove('is-submitting');
        if (labelEl && btn.dataset.originalLabel) {
          labelEl.textContent = btn.dataset.originalLabel;
        }
      }
    });
  });
}

/**
 * Post-Submission Confirmation Card Interactions (Copy Reference + New Enquiry Toggle)
 */
function initSubmissionConfirmation() {
  const card = document.getElementById('submissionConfirmation');
  if (!card) return;

  const scrollBehavior = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
  card.scrollIntoView({ behavior: scrollBehavior, block: 'center' });
  card.focus({ preventScroll: true });

  const copyBtn = card.querySelector('.confirmation-copy-btn');
  if (copyBtn) {
    const originalText = copyBtn.textContent || '';
    copyBtn.addEventListener('click', async () => {
      const targetId = copyBtn.getAttribute('data-copy-target');
      const targetEl = targetId ? document.getElementById(targetId) : null;
      const code = targetEl ? (targetEl.textContent || '').trim() : '';
      if (!code) return;

      try {
        await navigator.clipboard.writeText(code);
        copyBtn.textContent = copyBtn.getAttribute('data-copied-label') || 'Copied ✓';
        copyBtn.classList.add('is-copied');
        setTimeout(() => {
          copyBtn.textContent = originalText;
          copyBtn.classList.remove('is-copied');
        }, 2200);
      } catch {
        // Fallback selection if clipboard permission is blocked
        if (window.getSelection && document.createRange) {
          const range = document.createRange();
          range.selectNodeContents(targetEl);
          const sel = window.getSelection();
          sel?.removeAllRanges();
          sel?.addRange(range);
        }
      }
    });
  }

  const anotherBtn = card.querySelector('.js-focus-form');
  if (anotherBtn) {
    anotherBtn.addEventListener('click', (e) => {
      const href = anotherBtn.getAttribute('href') || '';
      const targetForm = href.startsWith('#') ? document.querySelector(href) : null;
      if (targetForm) {
        e.preventDefault();
        targetForm.classList.add('is-expanded');
        targetForm.scrollIntoView({ behavior: scrollBehavior, block: 'start' });
        const firstField = targetForm.querySelector('input:not([type="hidden"]), textarea');
        if (firstField) firstField.focus({ preventScroll: true });
      }
    });
  }
}
