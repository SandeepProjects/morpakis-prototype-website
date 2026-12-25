/**
 * MORPHAKIS CYPRIOT FOODS — CLIENT JAVASCRIPT
 * Lightweight, accessible, framework-free, zero inline script dependency
 */

document.addEventListener('DOMContentLoaded', () => {
  document.documentElement.classList.add('has-js');
  initHeroArcDeck();
  initMobileDrawer();
  initProductFilters();
  initNavigationFeedback();
  initFormSubmitGuards();
  initSubmissionConfirmation();
  initPrintSpecButtons();
});

/**
 * Interactive 3-Card Product Arc Fan (Hero)
 */
function initHeroArcDeck() {
  const deck = document.getElementById('heroArcDeck');
  if (!deck) return;

  const viewport = deck.querySelector('.hero-arc-viewport');
  const cards = Array.from(deck.querySelectorAll('.hero-arc-card'));
  const prevBtn = document.getElementById('heroArcPrev');
  const nextBtn = document.getElementById('heroArcNext');

  const total = cards.length;
  if (!total) return;

  const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
  let activeIndex = Math.max(0, cards.findIndex((c) => c.classList.contains('is-active')));
  let autoTimer = null;
  let isHovered = false;
  let isDragging = false;

  function stopAutoAdvance() {
    if (autoTimer) {
      clearInterval(autoTimer);
      autoTimer = null;
    }
  }

  function startAutoAdvance() {
    stopAutoAdvance();
    if (reducedMotionQuery.matches || document.hidden || isHovered || isDragging) return;
    if (deck.contains(document.activeElement)) return;
    autoTimer = setInterval(() => {
      setActive(activeIndex + 1);
    }, 3800);
  }

  function setActive(nextIdx, resetTimer = false) {
    const wrapped = ((nextIdx % total) + total) % total;
    activeIndex = wrapped;

    cards.forEach((card, idx) => {
      let rel = idx - wrapped;
      if (rel > Math.floor(total / 2)) rel -= total;
      else if (rel < -Math.floor((total - 1) / 2)) rel += total;

      const isActive = rel === 0;
      const isVisible = Math.abs(rel) <= 1;
      card.setAttribute('data-pos', isVisible ? String(rel) : 'back');
      card.classList.toggle('is-active', isActive);
      card.setAttribute('aria-hidden', isVisible ? 'false' : 'true');

      const link = card.querySelector('.hero-arc-card-link');
      if (link) link.tabIndex = isActive ? 0 : -1;
    });

    if (resetTimer) {
      startAutoAdvance();
    }
  }

  cards.forEach((card, idx) => {
    card.addEventListener('click', (e) => {
      if (idx !== activeIndex) {
        e.preventDefault();
        setActive(idx, true);
      }
    });
  });

  if (prevBtn) {
    prevBtn.addEventListener('click', () => setActive(activeIndex - 1, true));
  }
  if (nextBtn) {
    nextBtn.addEventListener('click', () => setActive(activeIndex + 1, true));
  }

  deck.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') {
      e.preventDefault();
      setActive(activeIndex - 1, true);
    } else if (e.key === 'ArrowRight') {
      e.preventDefault();
      setActive(activeIndex + 1, true);
    }
  });

  deck.addEventListener('mouseenter', () => {
    isHovered = true;
    stopAutoAdvance();
  });
  deck.addEventListener('mouseleave', () => {
    isHovered = false;
    startAutoAdvance();
  });
  deck.addEventListener('focusin', stopAutoAdvance);
  deck.addEventListener('focusout', () => {
    setTimeout(() => {
      if (!deck.contains(document.activeElement)) startAutoAdvance();
    }, 0);
  });
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) stopAutoAdvance();
    else startAutoAdvance();
  });
  if (reducedMotionQuery.addEventListener) {
    reducedMotionQuery.addEventListener('change', () => {
      if (reducedMotionQuery.matches) stopAutoAdvance();
      else startAutoAdvance();
    });
  }

  if (viewport) {
    let pointerDown = false;
    let startX = 0;
    let startY = 0;
    let dragX = 0;
    let moved = false;

    viewport.addEventListener('pointerdown', (e) => {
      if (e.button > 0) return;
      pointerDown = true;
      isDragging = true;
      stopAutoAdvance();
      startX = e.clientX;
      startY = e.clientY;
      dragX = 0;
      moved = false;
    });

    window.addEventListener('pointermove', (e) => {
      if (!pointerDown) return;
      const dx = e.clientX - startX;
      const dy = e.clientY - startY;
      if (!moved && Math.abs(dx) > 8 && Math.abs(dx) > Math.abs(dy)) {
        moved = true;
        viewport.classList.add('is-dragging');
      }
      if (moved && !reducedMotionQuery.matches) {
        dragX = Math.max(-130, Math.min(130, dx));
        const activeCard = cards[activeIndex];
        if (activeCard) {
          activeCard.style.setProperty('--arc-drag-x', `${dragX}px`);
          activeCard.style.setProperty('--arc-drag-deg', `${(dragX * 0.06).toFixed(2)}deg`);
        }
      } else if (moved) {
        dragX = dx;
      }
    });

    function finishDrag() {
      if (!pointerDown) return;
      pointerDown = false;
      isDragging = false;
      viewport.classList.remove('is-dragging');
      const activeCard = cards[activeIndex];
      if (activeCard) {
        activeCard.style.removeProperty('--arc-drag-x');
        activeCard.style.removeProperty('--arc-drag-deg');
      }
      if (moved) {
        if (dragX <= -36) setActive(activeIndex + 1, true);
        else if (dragX >= 36) setActive(activeIndex - 1, true);
        else startAutoAdvance();
        const swallowOnce = (ev) => {
          ev.preventDefault();
          ev.stopPropagation();
        };
        viewport.addEventListener('click', swallowOnce, { capture: true, once: true });
        setTimeout(() => viewport.removeEventListener('click', swallowOnce, { capture: true }), 0);
      } else {
        startAutoAdvance();
      }
      dragX = 0;
      moved = false;
    }

    window.addEventListener('pointerup', finishDrag);
    window.addEventListener('pointercancel', finishDrag);
  }

  startAutoAdvance();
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
        copyBtn.textContent = copyBtn.getAttribute('data-copied-label') || 'Copied';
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

/**
 * Trigger browser print dialog on product specification sheets (CSP-safe)
 */
function initPrintSpecButtons() {
  const buttons = document.querySelectorAll('.js-print-spec');
  if (!buttons.length) return;
  buttons.forEach((btn) => {
    btn.addEventListener('click', () => {
      window.print();
    });
  });
}
