import $ from 'jquery';
window.$ = window.jQuery = $;

import { Modal, Toast } from 'bootstrap';

document.addEventListener('DOMContentLoaded', () => {
  const toastEl = document.getElementById('loadToast');
  const loadBtn = document.getElementById('loadBtn');
  if (toastEl && loadBtn) {
    const toast = new Toast(toastEl, { delay: 4000 });
    loadBtn.addEventListener('click', () => toast.show());
  }

  document.querySelectorAll('.needs-validation').forEach(form => {
  form.addEventListener('submit', (e) => {
    if (!form.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
    }
    form.classList.add('was-validated');
  });
  });

  const modalEl = document.getElementById('seasonModal');
  if (!modalEl) return;

  const modal = Modal.getOrCreateInstance(modalEl);
  const content = modalEl.querySelector('.modal-content');
  const links = [...document.querySelectorAll('.js-card')];
  let current = 0;

  const load = async (i) => {
    current = (i + links.length) % links.length;
    const response = await fetch(links[current].href);
    const page = new DOMParser().parseFromString(await response.text(), 'text/html');
    content.innerHTML = page.querySelector('.modal-content').innerHTML;
  };

  content.addEventListener('click', (e) => {
    if (e.target.closest('.btn-close')) {
      e.preventDefault();
      modal.hide();
    }
  });

  content.addEventListener('submit', async (e) => {
    const form = e.target.closest('.js-comment-form');
    if (!form) return;
    e.preventDefault();
    await fetch(form.action, { method: 'POST', body: new FormData(form) });
    await load(current);
  });

  links.forEach((link, i) => {
    link.addEventListener('click', async (e) => {
      e.preventDefault();
      await load(i);
      modal.show();
    });
  });

  document.addEventListener('keydown', (e) => {
    if (!modalEl.classList.contains('show')) return;
    if (e.target.closest('textarea, input')) return;
    if (e.key === 'ArrowRight') load(current + 1);
    if (e.key === 'ArrowLeft') load(current - 1);
  });
});