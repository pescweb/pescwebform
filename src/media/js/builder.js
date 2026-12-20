/**
 * @package     PescWebForm
 * @copyright   (C) 2026 PescWeb - https://pescweb.com
 * @license     GNU General Public License version 2 or later
 *
 * Construtor de campos do formulário (JavaScript puro, sem jQuery).
 * Guarda a lista de campos como JSON no input escondido; o servidor refaz a limpeza ao salvar.
 */
(() => {
  'use strict';

  const opts = (window.Joomla && Joomla.getOptions('com_pescwebform.builder')) || {};
  const TYPES = opts.types || {};
  const L = opts.i18n || {};
  const root = document.getElementById('pwf-builder');

  if (!root) {
    return;
  }

  const input = document.getElementById(root.dataset.input);

  if (!input) {
    return;
  }

  const ICONS = {
    text: '<rect x="3" y="8" width="18" height="8" rx="2"/><path d="M7 12h4"/>',
    textarea: '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 9h10M7 13h10M7 17h6"/>',
    select: '<rect x="3" y="7" width="18" height="10" rx="2"/><path d="M14 11l2 2 2-2"/>',
    checkboxes: '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 12l3 3 5-6"/>',
    radio: '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3" fill="currentColor"/>',
    date: '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
    number: '<path d="M5 9h14M5 15h14M10 4L8 20M16 4l-2 16"/>',
    file: '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/>',
    content: '<path d="M5 18l4-12 4 12M6.5 14h5M16 8h4M16 12h4M16 16h4"/>',
    email: '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
    tel: '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
    cpf: '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M14 10h4M14 14h4M6 16c.5-1.5 5.5-1.5 6 0"/>',
    cnpj: '<path d="M4 21V5l8-2v18M12 9h8v12M4 21h16M8 8h1M8 12h1M8 16h1M16 13h1M16 17h1"/>',
    cep: '<path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
  };

  const icon = (type) => {
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');

    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('class', 'pwf-icon');
    svg.setAttribute('aria-hidden', 'true');
    svg.innerHTML = ICONS[type] || ICONS.text; // constante do próprio script, nunca dados do usuário

    return svg;
  };

  const slug = (s) => String(s || '')
    .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
    .toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_+|_+$/g, '').slice(0, 40);

  let fields = [];

  try {
    fields = JSON.parse(input.value || '[]');
  } catch (e) {
    fields = [];
  }

  if (!Array.isArray(fields)) {
    fields = [];
  }

  fields = fields.map((f) => {
    const field = Object.assign({ type: 'text', label: '', name: '', required: false, placeholder: '', help: '', options: [], text: '' }, f);
    field.open = false;
    field.auto = field.name === slug(field.label);

    return field;
  });

  const sync = () => {
    input.value = JSON.stringify(fields.map(({ open, auto, ...f }) => f));
  };

  const h = (tag, attrs, ...kids) => {
    const el = document.createElement(tag);

    Object.entries(attrs || {}).forEach(([k, v]) => {
      if (k === 'class') {
        el.className = v;
      } else if (k.startsWith('on')) {
        el.addEventListener(k.slice(2), v);
      } else if (v === true) {
        el.setAttribute(k, '');
      } else if (v !== false && v !== null && v !== undefined) {
        el.setAttribute(k, v);
      }
    });

    kids.flat(Infinity).forEach((kid) => el.append(kid instanceof Node ? kid : document.createTextNode(kid)));

    return el;
  };

  const uniqueName = (base, except) => {
    let name = base || 'campo';
    let n = 2;

    while (fields.some((f, i) => i !== except && f.name === name)) {
      name = `${base.slice(0, 36)}_${n++}`;
    }

    return name;
  };

  const button = (label, text, onClick, disabled, variant) => h('button', {
    type: 'button',
    class: `btn btn-sm btn-${variant || 'secondary'}`,
    title: label,
    'aria-label': label,
    disabled: !!disabled,
    onclick: onClick,
  }, text);

  const move = (i, dir) => {
    const j = i + dir;

    if (j < 0 || j >= fields.length) {
      return;
    }

    [fields[i], fields[j]] = [fields[j], fields[i]];
    sync();
    render();
  };

  const remove = (i) => {
    if (window.confirm(L.CONFIRM_REMOVE || 'Remove?')) {
      fields.splice(i, 1);
      sync();
      render();
    }
  };

  const row = (label, control, hint) => h('div', { class: 'pwf-row' },
    h('label', {}, label, control),
    hint ? h('small', { class: 'text-muted' }, hint) : '');

  const card = (f, i) => {
    const t = TYPES[f.type] || { label: f.type };
    const title = h('strong', { class: 'pwf-card-title' }, f.label || L.NEW_LABEL);

    const head = h('div', { class: 'pwf-card-head' },
      icon(f.type),
      h('span', { class: 'badge bg-secondary' }, t.label),
      title,
      f.required ? h('span', { class: 'text-danger', title: L.REQUIRED }, '*') : '',
      h('span', { class: 'pwf-card-actions' },
        button(L.UP, '↑', () => move(i, -1), i === 0),
        button(L.DOWN, '↓', () => move(i, 1), i === fields.length - 1),
        button(f.open ? L.CLOSE : L.EDIT, f.open ? '▴' : '✎', () => { f.open = !f.open; render(); }),
        button(L.REMOVE, '✕', () => remove(i), false, 'danger')));

    const el = h('div', { class: `pwf-card${f.open ? ' is-open' : ''}` }, head);

    if (!f.open) {
      return el;
    }

    const body = h('div', { class: 'pwf-card-body' });
    const nameInput = h('input', {
      type: 'text', class: 'form-control', value: f.name,
      oninput: (e) => { f.name = e.target.value; f.auto = false; sync(); },
      onchange: (e) => { f.name = uniqueName(slug(e.target.value) || f.type, i); e.target.value = f.name; sync(); },
    });

    const labelInput = h('input', {
      type: 'text', class: 'form-control', value: f.label, maxlength: 200,
      oninput: (e) => {
        f.label = e.target.value;
        title.textContent = f.label || L.NEW_LABEL;

        if (f.auto) {
          f.name = uniqueName(slug(f.label) || f.type, i);
          nameInput.value = f.name;
        }

        sync();
      },
    });

    if (!t.content) {
      body.append(row(L.LABEL, labelInput));
      body.append(row(L.NAME, nameInput, L.NAME_DESC));

      body.append(h('div', { class: 'form-check pwf-row' },
        h('input', { type: 'checkbox', class: 'form-check-input', id: `pwf-req-${i}`, checked: !!f.required, onchange: (e) => { f.required = e.target.checked; sync(); render(); } }),
        h('label', { class: 'form-check-label', for: `pwf-req-${i}` }, L.REQUIRED)));

      if (!['radio', 'checkboxes', 'file'].includes(f.type)) {
        body.append(row(L.PLACEHOLDER, h('input', { type: 'text', class: 'form-control', value: f.placeholder, maxlength: 200, oninput: (e) => { f.placeholder = e.target.value; sync(); } })));
      }

      body.append(row(L.HELP, h('input', { type: 'text', class: 'form-control', value: f.help, maxlength: 300, oninput: (e) => { f.help = e.target.value; sync(); } })));
    } else {
      body.append(row(L.CONTENT, h('textarea', { class: 'form-control', rows: 5, oninput: (e) => { f.text = e.target.value; sync(); } }, f.text || '')));
    }

    if (t.options) {
      body.append(row(L.OPTIONS, h('textarea', {
        class: 'form-control', rows: 5,
        oninput: (e) => { f.options = e.target.value.split('\n'); sync(); },
      }, (f.options || []).join('\n')), L.OPTIONS_DESC));
    }

    el.append(body);

    return el;
  };

  const list = h('div', { class: 'pwf-list' });

  const addField = (type) => {
    const t = TYPES[type] || { label: type };
    const label = t.content ? '' : t.label;

    fields.push({
      type,
      label,
      name: uniqueName(slug(label) || type, -1),
      required: false,
      placeholder: '',
      help: '',
      options: t.options ? [L.OPTION_1, L.OPTION_2] : [],
      text: '',
      open: true,
      auto: true,
    });

    sync();
    render();

    const last = list.lastElementChild;

    if (last && typeof last.scrollIntoView === 'function') {
      last.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
  };

  const groups = (opts.groups && opts.groups.length) ? opts.groups : [{ label: '', types: Object.keys(TYPES) }];

  const palette = h('nav', { class: 'pwf-palette', 'aria-label': L.PALETTE },
    h('div', { class: 'pwf-palette-title' }, L.PALETTE),
    groups.map((g) => [
      g.label ? h('div', { class: 'pwf-palette-group' }, g.label) : '',
      ...g.types.filter((type) => TYPES[type]).map((type) => h('button', {
        type: 'button',
        class: 'pwf-palette-item',
        title: L.CLICK_TO_ADD,
        'data-type': type,
        onclick: () => addField(type),
      }, icon(type), h('span', { class: 'pwf-palette-label' }, TYPES[type].label), h('span', { class: 'pwf-plus', 'aria-hidden': 'true' }, '+'))),
    ]));

  const render = () => {
    list.replaceChildren(...(fields.length ? fields.map(card) : [h('p', { class: 'text-muted pwf-empty' }, L.EMPTY)]));
  };

  const canvas = h('div', { class: 'pwf-canvas' }, list);

  root.replaceChildren(palette, canvas);
  sync();
  render();
})();
