/**
 * AuraGlass Cyprus / JP Consulting Co — Interactive Client Controller
 * Welcoming White, Gold & Mediterranean Sea Edition with Subtle Micro-Animations
 */

document.addEventListener('DOMContentLoaded', () => {
  // --- DOM Elements ---
  const searchForm = document.getElementById('searchForm');
  const intentBuyBtn = document.getElementById('intentBuyBtn');
  const intentRentBtn = document.getElementById('intentRentBtn');
  const intentInput = document.getElementById('intentInput');
  const typeSelect = document.getElementById('typeSelect');
  const districtSelect = document.getElementById('districtSelect');
  const priceRange = document.getElementById('priceRange');
  const priceDisplay = document.getElementById('priceDisplay');
  const bedsContainer = document.getElementById('bedsContainer');
  const bedsInput = document.getElementById('bedsInput');
  const propertyGrid = document.getElementById('propertyGrid');
  const resultsCounter = document.getElementById('resultsCounter');
  const noResultsState = document.getElementById('noResultsState');
  const activeFiltersContainer = document.getElementById('activeFiltersContainer');
  const mobileMenuBtn = document.getElementById('mobileMenuBtn');
  const mobileMenu = document.getElementById('mobileMenu');
  const propertyModal = document.getElementById('propertyModal');
  const listModal = document.getElementById('listModal');

  // --- Price Range Configurations ---
  const priceConfigs = {
    buy: {
      min: 500000,
      max: 10000000,
      step: 250000,
      default: 6000000,
      format: (val) => {
        if (val >= 10000000) return '€10M+ (Any Budget)';
        return '€' + (val / 1000000).toFixed(2).replace(/\.?0+$/, '') + 'M';
      }
    },
    rent: {
      min: 1000,
      max: 15000,
      step: 500,
      default: 10000,
      format: (val) => {
        if (val >= 15000) return '€15,000+/mo (Any Rent)';
        return '€' + Number(val).toLocaleString() + ' / month';
      }
    }
  };

  // --- Initialize Intent Toggles with Micro-Transitions ---
  function setIntent(intent, updateSlider = true) {
    if (!intentInput) return;
    intentInput.value = intent;
    const config = priceConfigs[intent] || priceConfigs.buy;

    if (intent === 'buy') {
      intentBuyBtn?.classList.add('bg-amber-500', 'text-white', 'shadow-[0_2px_12px_rgba(212,175,55,0.4)]');
      intentBuyBtn?.classList.remove('text-slate-600');
      intentBuyBtn?.querySelector('span')?.classList.remove('bg-slate-400');
      intentBuyBtn?.querySelector('span')?.classList.add('bg-white', 'animate-pulse');

      intentRentBtn?.classList.remove('bg-sky-600', 'text-white', 'shadow-[0_2px_12px_rgba(2,132,199,0.4)]');
      intentRentBtn?.classList.add('text-slate-600');
      intentRentBtn?.querySelector('span')?.classList.add('bg-slate-400');
      intentRentBtn?.querySelector('span')?.classList.remove('bg-white', 'animate-pulse');
    } else {
      intentRentBtn?.classList.add('bg-sky-600', 'text-white', 'shadow-[0_2px_12px_rgba(2,132,199,0.4)]');
      intentRentBtn?.classList.remove('text-slate-600');
      intentRentBtn?.querySelector('span')?.classList.remove('bg-slate-400');
      intentRentBtn?.querySelector('span')?.classList.add('bg-white', 'animate-pulse');

      intentBuyBtn?.classList.remove('bg-amber-500', 'text-white', 'shadow-[0_2px_12px_rgba(212,175,55,0.4)]');
      intentBuyBtn?.classList.add('text-slate-600');
      intentBuyBtn?.querySelector('span')?.classList.add('bg-slate-400');
      intentBuyBtn?.querySelector('span')?.classList.remove('bg-white', 'animate-pulse');
    }

    if (priceRange && updateSlider) {
      priceRange.min = config.min;
      priceRange.max = config.max;
      priceRange.step = config.step;
      priceRange.value = config.default;
      updatePriceDisplay();
    }

    runFilter();
  }

  function updatePriceDisplay() {
    if (!priceRange || !priceDisplay) return;
    const intent = intentInput?.value || 'buy';
    const config = priceConfigs[intent] || priceConfigs.buy;
    const val = Number(priceRange.value);
    priceDisplay.textContent = config.format(val);
  }

  intentBuyBtn?.addEventListener('click', (e) => {
    e.preventDefault();
    setIntent('buy');
  });

  intentRentBtn?.addEventListener('click', (e) => {
    e.preventDefault();
    setIntent('rent');
  });

  priceRange?.addEventListener('input', () => {
    updatePriceDisplay();
    runFilter();
  });

  // --- Bedroom Selector Buttons ---
  const bedBtns = bedsContainer?.querySelectorAll('button[data-beds]');
  bedBtns?.forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const val = btn.dataset.beds;
      if (bedsInput) bedsInput.value = val;

      bedBtns.forEach((b) => {
        b.classList.remove('bg-amber-500', 'border-amber-500', 'text-white', 'shadow-[0_2px_8px_rgba(212,175,55,0.4)]');
        b.classList.add('bg-slate-100', 'border-slate-200', 'text-slate-600');
      });

      btn.classList.remove('bg-slate-100', 'border-slate-200', 'text-slate-600');
      btn.classList.add('bg-amber-500', 'border-amber-500', 'text-white', 'shadow-[0_2px_8px_rgba(212,175,55,0.4)]');

      runFilter();
    });
  });

  typeSelect?.addEventListener('change', runFilter);
  districtSelect?.addEventListener('change', runFilter);

  // --- Live Client-Side Filtering with Smooth Stagger Transitions ---
  function runFilter() {
    if (!propertyGrid) return;

    const intent = intentInput?.value || 'all';
    const type = typeSelect?.value || 'all';
    const district = districtSelect?.value || 'all';
    const maxPrice = Number(priceRange?.value || 99999999);
    const minBeds = bedsInput?.value || 'any';

    const cards = propertyGrid.querySelectorAll('.property-card-item');
    let visibleCount = 0;

    cards.forEach((card) => {
      const cardIntent = card.dataset.intent;
      const cardType = card.dataset.type;
      const cardDistrict = card.dataset.district;
      const cardPrice = Number(card.dataset.price);
      const cardBeds = Number(card.dataset.beds);

      let match = true;

      if (intent !== 'all' && cardIntent !== intent) match = false;
      if (type !== 'all' && cardType !== type) match = false;
      if (district !== 'all' && cardDistrict !== district) match = false;
      if (cardPrice > maxPrice) match = false;
      if (minBeds !== 'any' && cardBeds < Number(minBeds)) match = false;

      if (match) {
        card.style.display = '';
        requestAnimationFrame(() => {
          card.classList.remove('opacity-0', 'scale-95', 'translate-y-4');
          card.classList.add('opacity-100', 'scale-100', 'translate-y-0');
        });
        visibleCount++;
      } else {
        card.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
        card.classList.add('opacity-0', 'scale-95', 'translate-y-4');
        setTimeout(() => {
          if (card.classList.contains('opacity-0')) {
            card.style.display = 'none';
          }
        }, 250);
      }
    });

    // Update Counter with subtle pulse
    if (resultsCounter) {
      resultsCounter.textContent = `${visibleCount} Propert${visibleCount === 1 ? 'y' : 'ies'} Found`;
      resultsCounter.classList.add('scale-105');
      setTimeout(() => resultsCounter.classList.remove('scale-105'), 200);
    }

    // Toggle Empty State
    if (noResultsState) {
      if (visibleCount === 0) {
        noResultsState.classList.remove('hidden');
      } else {
        noResultsState.classList.add('hidden');
      }
    }

    renderActiveFilterChips(intent, type, district, minBeds);
  }

  // --- Render Active Filter Chips ---
  function renderActiveFilterChips(intent, type, district, beds) {
    if (!activeFiltersContainer) return;
    activeFiltersContainer.innerHTML = '';

    const chips = [];
    if (intent !== 'all') chips.push({ label: intent === 'buy' ? 'For Sale' : 'For Rent', key: 'intent' });
    if (type !== 'all') chips.push({ label: type === 'apartment' ? 'Apartment' : 'House / Villa', key: 'type' });
    if (district !== 'all') {
      const distName = districtSelect?.options[districtSelect.selectedIndex]?.text.split('(')[0].trim() || district;
      chips.push({ label: distName, key: 'district' });
    }
    if (beds !== 'any') chips.push({ label: `${beds}+ Beds`, key: 'beds' });

    chips.forEach(chip => {
      const span = document.createElement('span');
      span.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-900 border border-amber-300 shadow-sm backdrop-blur-md transition-transform hover:scale-105';
      span.innerHTML = `${chip.label} <button type="button" class="hover:text-amber-600 transition-colors ml-0.5 text-amber-700" data-remove="${chip.key}">&times;</button>`;
      span.querySelector('button')?.addEventListener('click', () => {
        resetSingleFilter(chip.key);
      });
      activeFiltersContainer.appendChild(span);
    });

    if (chips.length > 0) {
      const clearBtn = document.createElement('button');
      clearBtn.type = 'button';
      clearBtn.className = 'text-xs text-slate-500 hover:text-amber-700 font-semibold underline ml-2 transition-colors';
      clearBtn.textContent = 'Reset all';
      clearBtn.addEventListener('click', resetAllFilters);
      activeFiltersContainer.appendChild(clearBtn);
    }
  }

  function resetSingleFilter(key) {
    if (key === 'intent') setIntent('buy');
    if (key === 'type' && typeSelect) typeSelect.value = 'all';
    if (key === 'district' && districtSelect) districtSelect.value = 'all';
    if (key === 'beds') {
      const anyBedBtn = bedsContainer?.querySelector('button[data-beds="any"]');
      anyBedBtn?.click();
    }
    runFilter();
  }

  function resetAllFilters() {
    if (typeSelect) typeSelect.value = 'all';
    if (districtSelect) districtSelect.value = 'all';
    const anyBedBtn = bedsContainer?.querySelector('button[data-beds="any"]');
    anyBedBtn?.click();
    setIntent('buy');
    runFilter();
  }

  // --- District Spotlight Quick Links ---
  window.filterByDistrict = function(districtSlug) {
    if (districtSelect) {
      districtSelect.value = districtSlug;
      const propertiesSection = document.getElementById('properties');
      propertiesSection?.scrollIntoView({ behavior: 'smooth' });
      runFilter();
    }
  };

  // --- Favorites Bookmark Toggle with Micro-Bounce Animation ---
  document.addEventListener('click', (e) => {
    const favBtn = e.target.closest('.fav-btn');
    if (favBtn) {
      e.preventDefault();
      e.stopPropagation();
      const icon = favBtn.querySelector('svg');
      const isFav = favBtn.dataset.favorite === 'true';

      favBtn.classList.remove('heart-pop-anim');
      void favBtn.offsetWidth; // trigger reflow
      favBtn.classList.add('heart-pop-anim');

      if (isFav) {
        favBtn.dataset.favorite = 'false';
        icon?.classList.remove('fill-rose-500', 'text-rose-500');
        icon?.classList.add('text-slate-700');
      } else {
        favBtn.dataset.favorite = 'true';
        icon?.classList.add('fill-rose-500', 'text-rose-500');
        icon?.classList.remove('text-slate-700');
      }
    }
  });

  // --- Quick Preview Modal ---
  document.addEventListener('click', (e) => {
    const previewBtn = e.target.closest('[data-action="preview"]');
    if (previewBtn && propertyModal) {
      e.preventDefault();
      const card = previewBtn.closest('.property-card-item');
      if (!card) return;

      const title = card.querySelector('.property-title')?.textContent || '';
      const location = card.querySelector('.property-location')?.textContent || '';
      const price = card.querySelector('.property-price')?.textContent || '';
      const image = card.querySelector('img')?.src || '';
      const beds = card.dataset.beds;
      const baths = card.dataset.baths;
      const area = card.dataset.area;
      const desc = card.dataset.description || '';
      const yieldRate = card.dataset.yield || '';

      document.getElementById('modalTitle').textContent = title;
      document.getElementById('modalLocation').textContent = location;
      document.getElementById('modalPrice').textContent = price;
      document.getElementById('modalImage').src = image;
      document.getElementById('modalBeds').textContent = `${beds} Bedrooms`;
      document.getElementById('modalBaths').textContent = `${baths} Bathrooms`;
      document.getElementById('modalArea').textContent = `${area} m² Covered`;
      document.getElementById('modalDesc').textContent = desc;

      const yieldEl = document.getElementById('modalYield');
      if (yieldEl) {
        if (yieldRate) {
          yieldEl.textContent = `Est. Yield: ${yieldRate}`;
          yieldEl.classList.remove('hidden');
        } else {
          yieldEl.classList.add('hidden');
        }
      }

      propertyModal.showModal();
    }
  });

  // --- Modal Close Triggers ---
  document.querySelectorAll('[data-close-modal]').forEach(btn => {
    btn.addEventListener('click', () => {
      propertyModal?.close();
      listModal?.close();
    });
  });

  // Light dismiss on backdrop click for native dialog
  [propertyModal, listModal].forEach(dialog => {
    dialog?.addEventListener('click', (e) => {
      const rect = dialog.getBoundingClientRect();
      const inDialog = (
        rect.top <= e.clientY &&
        e.clientY <= rect.top + rect.height &&
        rect.left <= e.clientX &&
        e.clientX <= rect.left + rect.width
      );
      if (!inDialog) {
        dialog.close();
      }
    });
  });

  // --- "List Property" Modal Triggers ---
  document.querySelectorAll('[data-action="list-property"]').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      listModal?.showModal();
    });
  });

  // --- Mobile Drawer Toggle ---
  mobileMenuBtn?.addEventListener('click', () => {
    const isExpanded = mobileMenuBtn.getAttribute('aria-expanded') === 'true';
    mobileMenuBtn.setAttribute('aria-expanded', String(!isExpanded));
    mobileMenu?.classList.toggle('hidden');
  });

  mobileMenu?.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      mobileMenu.classList.add('hidden');
      mobileMenuBtn?.setAttribute('aria-expanded', 'false');
    });
  });

  // --- Interactive Glass Spotlight on Mouse Move ---
  const glassCards = document.querySelectorAll('.glass-card');
  glassCards.forEach(card => {
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      card.style.setProperty('--mouse-x', `${x}px`);
      card.style.setProperty('--mouse-y', `${y}px`);
    });
  });

  // --- Scroll Reveal with IntersectionObserver ---
  const revealElements = document.querySelectorAll('.reveal-on-scroll');
  if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-revealed');
          observer.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.12,
      rootMargin: '0px 0px -40px 0px'
    });

    revealElements.forEach(el => revealObserver.observe(el));
  } else {
    revealElements.forEach(el => el.classList.add('is-revealed'));
  }

  // --- Navbar Subtle Elevation on Scroll ---
  const headerNav = document.querySelector('nav.glass-nav');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 40) {
      headerNav?.classList.add('shadow-2xl', 'border-white');
    } else {
      headerNav?.classList.remove('shadow-2xl');
    }
  }, { passive: true });

  // Initialize display
  updatePriceDisplay();
  runFilter();
});
