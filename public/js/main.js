/**
 * MORPHAKIS CYPRIOT FOODS — CLIENT JAVASCRIPT
 * Lightweight, accessible, framework-free
 */

document.addEventListener('DOMContentLoaded', () => {
  initMobileDrawer();
  initProductFilters();
  initLanguageSwitcher();
});

/**
 * Mobile Navigation Drawer with accessible focus management
 */
function initMobileDrawer() {
  const toggleBtn = document.getElementById('mobileNavToggle');
  const closeBtn = document.getElementById('drawerCloseBtn');
  const drawer = document.getElementById('mobileDrawer');
  const backdrop = document.getElementById('drawerBackdrop');

  if (!toggleBtn || !drawer) return;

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
    if (e.key === 'Escape' && drawer.classList.contains('open')) {
      closeDrawer();
    }
  });
}

/**
 * Client-side Live Product Filter & Search
 */
function initProductFilters() {
  const filterBtns = document.querySelectorAll('[data-filter]');
  const searchInput = document.getElementById('productSearchInput');
  const productCards = document.querySelectorAll('.product-card-item');
  const countDisplay = document.getElementById('productCountDisplay');

  if (!productCards.length) return;

  let activeCategory = 'all';
  let searchTerm = '';

  function applyFilters() {
    let visibleCount = 0;

    productCards.forEach((card) => {
      const cardCat = card.getAttribute('data-category');
      const cardTitle = (card.getAttribute('data-title') || '').toLowerCase();
      const cardGreek = (card.getAttribute('data-greek') || '').toLowerCase();
      const cardDesc = (card.getAttribute('data-desc') || '').toLowerCase();

      const matchesCat = activeCategory === 'all' || cardCat === activeCategory;
      const matchesSearch = !searchTerm || 
        cardTitle.includes(searchTerm) || 
        cardGreek.includes(searchTerm) || 
        cardDesc.includes(searchTerm);

      if (matchesCat && matchesSearch) {
        card.style.display = '';
        visibleCount++;
      } else {
        card.style.display = 'none';
      }
    });

    if (countDisplay) {
      countDisplay.textContent = visibleCount;
    }
  }

  filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      filterBtns.forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      activeCategory = btn.getAttribute('data-filter') || 'all';
      applyFilters();
    });
  });

  if (searchInput) {
    let timeout;
    searchInput.addEventListener('input', (e) => {
      clearTimeout(timeout);
      timeout = setTimeout(() => {
        searchTerm = e.target.value.trim().toLowerCase();
        applyFilters();
      }, 150);
    });
  }

  // Check URL query parameters for initial state
  const urlParams = new URLSearchParams(window.location.search);
  const catParam = urlParams.get('category') || urlParams.get('cat');
  if (catParam) {
    const targetBtn = document.querySelector(`[data-filter="${catParam}"]`);
    if (targetBtn) {
      targetBtn.click();
    }
  }
}

/**
 * Language Switcher Handler
 */
function initLanguageSwitcher() {
  const langBtns = document.querySelectorAll('.lang-btn');
  langBtns.forEach((btn) => {
    btn.addEventListener('click', (e) => {
      const selectedLang = btn.getAttribute('data-lang');
      if (!selectedLang) return;
      
      const currentUrl = new URL(window.location.href);
      currentUrl.searchParams.set('lang', selectedLang);
      window.location.href = currentUrl.toString();
    });
  });
}
