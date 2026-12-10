/**
 * BikersBond — Catalog Filtering & Search Interactions
 */

document.addEventListener('DOMContentLoaded', () => {
  const priceSlider = document.getElementById('priceRangeSlider');
  const priceDisplay = document.getElementById('priceDisplay');
  const searchInput = document.getElementById('catalogSearch');
  const filterForm = document.getElementById('catalogFilterForm');

  // Dynamic Price Slider Readout
  if (priceSlider && priceDisplay) {
    const updatePriceDisplay = () => {
      const val = parseInt(priceSlider.value);
      priceDisplay.textContent = '₹ ' + val.toLocaleString('en-IN');
    };

    priceSlider.addEventListener('input', updatePriceDisplay);
    priceSlider.addEventListener('change', () => {
      if (filterForm) filterForm.submit();
    });
  }

  // Instant Search with debounce
  if (searchInput && filterForm) {
    let debounceTimer;
    searchInput.addEventListener('input', () => {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(() => {
        filterForm.submit();
      }, 600);
    });
  }

  // Auto-submit filter on checkbox or sort change
  const autoSubmitInputs = document.querySelectorAll('.auto-submit');
  autoSubmitInputs.forEach(input => {
    input.addEventListener('change', () => {
      if (filterForm) filterForm.submit();
    });
  });
});
