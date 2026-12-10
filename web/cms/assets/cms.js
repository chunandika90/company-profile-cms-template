// Form isi: kolom yang sedang diedit menyalakan bagiannya di gambar kantor; klik bagian gambar membawa ke kolomnya.
(() => {
  const office = document.querySelector('[data-office]');
  const form = document.querySelector('.content-form');
  if (!office || !form) return;
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const parts = [...office.querySelectorAll('[data-part]')];

  const show = (part) => {
    parts.forEach((p) => p.classList.toggle('is-on', p.dataset.part === part));
  };
  form.addEventListener('focusin', (e) => show(e.target.closest('[data-part]')?.dataset.part));
  form.addEventListener('focusout', (e) => { if (!form.contains(e.relatedTarget)) show(null); });

  office.addEventListener('click', (e) => {
    const link = e.target.closest('a');
    if (!link) return;
    const target = document.getElementById(link.getAttribute('href').split('#')[1]);
    if (!target) return;
    e.preventDefault();
    target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' });
    (target.matches('input, textarea, select') ? target : target.querySelector('input, textarea, select'))?.focus({ preventScroll: true });
  });
})();
