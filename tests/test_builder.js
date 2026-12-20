// Requer: npm i jsdom   |   node tests/test_builder.js
const { JSDOM } = require('jsdom'); const fs = require('fs');
const dom = new JSDOM('<div id=pwf-builder data-input=jform_fields></div><input id=jform_fields value=\'[{"type":"text","label":"Nome Completo","name":"nome_completo","required":true}]\'>', { runScripts: 'outside-only' });
const w = dom.window;
w.Joomla = { getOptions: () => ({
  types: { text: { label: 'Caixa de texto' }, select: { label: 'Lista suspensa', options: true }, content: { label: 'Texto livre', content: true }, cpf: { label: 'CPF' } },
  groups: [{ label: 'Padrão', types: ['text', 'select', 'content'] }, { label: 'Brasil', types: ['cpf'] }],
  i18n: { PALETTE: 'Campos', CLICK_TO_ADD: 'Adicionar', ADD: 'Adicionar', EMPTY: 'Vazio', UP: 'Subir', DOWN: 'Descer', EDIT: 'Editar', CLOSE: 'Fechar', REMOVE: 'Remover', CONFIRM_REMOVE: '?', NEW_LABEL: 'Novo', OPTION_1: 'A', OPTION_2: 'B', LABEL: 'Rótulo', NAME: 'Nome', REQUIRED: 'Obrigatório', PLACEHOLDER: 'Dica', HELP: 'Ajuda', OPTIONS: 'Opções', CONTENT: 'Conteúdo' },
}) };
w.eval(fs.readFileSync(__dirname + '/../src/media/js/builder.js', 'utf8'));
const d = w.document; const ok = (n, c) => console.log((c ? 'PASS' : 'FAIL') + ' ' + n);
ok('paleta com 4 itens e 2 grupos', d.querySelectorAll('.pwf-palette-item').length === 4 && d.querySelectorAll('.pwf-palette-group').length === 2);
ok('itens da paleta têm ícone SVG', [...d.querySelectorAll('.pwf-palette-item')].every((b) => b.querySelector('svg.pwf-icon path, svg.pwf-icon rect, svg.pwf-icon circle')));
ok('campo existente carregado', d.querySelectorAll('.pwf-card').length === 1);
d.querySelector('.pwf-palette-item[data-type=select]').click();
let json = JSON.parse(d.getElementById('jform_fields').value);
ok('clique na paleta adiciona lista com opções A,B', json.length === 2 && json[1].type === 'select' && json[1].options.join() === 'A,B');
ok('nome automático da lista', json[1].name === 'lista_suspensa');
d.querySelector('.pwf-palette-item[data-type=cpf]').click();
json = JSON.parse(d.getElementById('jform_fields').value);
ok('cpf adicionado', json[2].type === 'cpf' && json[2].name === 'cpf');
d.querySelectorAll('.pwf-card')[2].querySelector('.pwf-card-actions button').click();
json = JSON.parse(d.getElementById('jform_fields').value);
ok('mover para cima', json[1].type === 'cpf' && json[2].type === 'select');
ok('JSON sem open/auto', !('open' in json[0]) && !('auto' in json[0]));
