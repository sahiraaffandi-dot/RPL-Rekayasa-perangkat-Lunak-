document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('[data-menu-toggle]');
  const nav = document.querySelector('[data-main-nav]');
  if (toggle && nav) toggle.addEventListener('click', () => nav.classList.toggle('open'));

  document.querySelectorAll('[data-qty-minus]').forEach(btn => btn.addEventListener('click', () => {
    const input = btn.parentElement.querySelector('input[type="number"]');
    if (input) { input.value = Math.max(1, (parseInt(input.value || '1', 10) - 1)); input.dispatchEvent(new Event('change')); }
  }));
  document.querySelectorAll('[data-qty-plus]').forEach(btn => btn.addEventListener('click', () => {
    const input = btn.parentElement.querySelector('input[type="number"]');
    if (input) { input.value = Math.min(99, (parseInt(input.value || '1', 10) + 1)); input.dispatchEvent(new Event('change')); }
  }));
  document.querySelectorAll('[data-confirm]').forEach(el => el.addEventListener('click', event => {
    if (!window.confirm(el.getAttribute('data-confirm') || 'Lanjutkan aksi ini?')) event.preventDefault();
  }));
});
