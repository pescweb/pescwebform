/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 *
 * Cartão de apoio ao projeto: abrir o Pix, copiar chaves e dispensar por 30 dias.
 */
(() => {
  'use strict';

  const KEY = 'pwfDonateHidden';
  const DAYS = 30;
  const card = document.querySelector('[data-pwf-donate]');

  if (card) {
    try {
      const t = Number(window.localStorage.getItem(KEY));

      if (t && Date.now() - t < DAYS * 864e5) {
        card.hidden = true;
      }
    } catch (e) {
      // sem localStorage: o cartão simplesmente continua visível
    }
  }

  document.addEventListener('click', (e) => {
    const close = e.target.closest('[data-pwf-donate-close]');

    if (close) {
      const c = close.closest('[data-pwf-donate]');

      if (c) {
        c.hidden = true;
      }

      try {
        window.localStorage.setItem(KEY, String(Date.now()));
      } catch (err) {
        // ignora
      }

      return;
    }

    const toggle = e.target.closest('[data-pwf-toggle]');

    if (toggle) {
      const target = document.getElementById(toggle.dataset.pwfToggle);

      if (target) {
        target.hidden = !target.hidden;
      }

      return;
    }

    const copy = e.target.closest('[data-pwf-copy]');

    if (copy) {
      const text = copy.dataset.pwfCopy;
      const done = () => {
        const old = copy.textContent;

        copy.textContent = copy.dataset.copied || 'OK';
        window.setTimeout(() => { copy.textContent = old; }, 2000);
      };
      const fallback = () => {
        const ta = document.createElement('textarea');

        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.append(ta);
        ta.select();

        try {
          document.execCommand('copy');
          done();
        } catch (err) {
          // ignora
        }

        ta.remove();
      };

      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(done, fallback);
      } else {
        fallback();
      }
    }
  });
})();
