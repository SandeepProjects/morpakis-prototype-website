/**
 * MORPHAKIS CYPRIOT FOODS — CLIENT JAVASCRIPT
 * Lightweight, accessible, framework-free
 */

document.addEventListener('DOMContentLoaded', () => {
  initMobileDrawer();
  initProductFilters();
  initFormSubmitGuards();
});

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
 * Mobile Navigation Drawer with focus trap & screen-reader inert management
 */
function initMobileDrawer() {
  const toggleBtn = document.getElementById('mobileNavToggle');
  const closeBtn = document.getElementById('drawerCloseBtn');
  const drawer = document.getElementById('mobileDrawer');
  const backdrop = document.getElementById('drawerBackdrop');

  if (!toggleBtn || !drawer) return;

  const focusableSelector = 'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])';

  function getFocusable() {
    return Array.from(drawer.querySelectorAll(focusableSelector));
  }

  function openDrawer() {
    drawer.classList.add('open');
    if (backdrop) backdrop.classList.add('open');
    toggleBtn.setAttribute('aria-expanded', 'true');
    drawer.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    if (closeBtn) closeBtn.focus();
  }

  function closeDrawer() {
    drawer.classList.remove('open');
    if (backdrop) backdrop.classList.remove('open');
    toggleBtn.setAttribute('aria-expanded', 'false');
    drawer.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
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
 * Client-side Live Product Filter & Search (supports Greek without tonos + pack sizes)
 */
function initProductFilters() {
  const filterBtns = document.querySelectorAll('[data-filter]');
  const searchInput = document.getElementById('productSearchInput');
  const productCards = document.querySelectorAll('.product-card-item');
  const countDisplay = document.getElementById('productCountDisplay');
  const countNoun = document.getElementById('productCountNoun');
  const emptyState = document.getElementById('noProductsFound');
  const resetBtn = document.getElementById('resetFiltersBtn');

  if (!productCards.length) return;

  const activeBtn = document.querySelector('[data-filter].active');
  let activeCategory = activeBtn ? (activeBtn.getAttribute('data-filter') || 'all') : 'all';
  let searchTerm = '';

  function applyFilters() {
    let visibleCount = 0;

    productCards.forEach((card) => {
      const cardCat = card.getAttribute('data-category') || '';
      const searchBlob = normalizeSearchText(card.getAttribute('data-search') || '');

      const matchesCat = activeCategory === 'all' || cardCat === activeCategory;
      const matchesSearch = !searchTerm || searchBlob.includes(searchTerm);

      if (matchesCat && matchesSearch) {
        card.style.display = '';
        visibleCount++;
      } else {
        card.style.display = 'none';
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
      emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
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
      applyFilters();
    });
  });

  if (searchInput) {
    let timeout;
    searchInput.addEventListener('input', (e) => {
      clearTimeout(timeout);
      timeout = setTimeout(() => {
        searchTerm = normalizeSearchText(e.target.value);
        applyFilters();
      }, 150);
    });
  }

  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      const allBtn = document.querySelector('[data-filter="all"]');
      if (searchInput) searchInput.value = '';
      searchTerm = '';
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
 * Prevent accidental double submissions on Contact & Wholesale forms
 */
function initFormSubmitGuards() {
  const forms = document.querySelectorAll('.js-disable-on-submit');
  forms.forEach((form) => {
    form.addEventListener('submit', () => {
      const btn = form.querySelector('button[type="submit"]');
      if (btn && !btn.disabled) {
        btn.disabled = true;
        const label = btn.getAttribute('data-submitting-label');
        if (label) {
          btn.textContent = label;
        }
      }
    });
  });
}
