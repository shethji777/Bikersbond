/**
 * BikersBond — Main JavaScript Interactions
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Mobile Navigation Toggle
  const mobileToggle = document.getElementById('mobileMenuToggle');
  const navMenu = document.getElementById('navMenu');

  if (mobileToggle && navMenu) {
    mobileToggle.addEventListener('click', () => {
      navMenu.classList.toggle('open');
      const isOpen = navMenu.classList.contains('open');
      mobileToggle.setAttribute('aria-expanded', isOpen);
    });
  }

  // 2. Auto-dismiss Flash Alerts
  const flashAlerts = document.querySelectorAll('.alert');
  flashAlerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
      alert.style.opacity = '0';
      alert.style.transform = 'translateY(-10px)';
      setTimeout(() => alert.remove(), 500);
    }, 4500);
  });

  // 3. User Dropdown Toggle for Mobile / Touch Devices
  const userBtn = document.querySelector('.user-btn');
  const userMenu = document.querySelector('.user-menu');
  if (userBtn && userMenu) {
    userBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      userMenu.classList.toggle('open');
    });

    document.addEventListener('click', () => {
      userMenu.classList.remove('open');
    });
  }

  // 4. Quantity Adjust Buttons in Cart
  document.querySelectorAll('.qty-control').forEach(control => {
    const input = control.querySelector('input[type="number"]');
    const plusBtn = control.querySelector('.qty-plus');
    const minusBtn = control.querySelector('.qty-minus');

    if (input && plusBtn && minusBtn) {
      plusBtn.addEventListener('click', () => {
        let max = parseInt(input.getAttribute('max') || '10');
        let val = parseInt(input.value || '1');
        if (val < max) {
          input.value = val + 1;
          input.dispatchEvent(new Event('change'));
        }
      });

      minusBtn.addEventListener('click', () => {
        let min = parseInt(input.getAttribute('min') || '1');
        let val = parseInt(input.value || '1');
        if (val > min) {
          input.value = val - 1;
          input.dispatchEvent(new Event('change'));
        }
      });
    }
  });
});
