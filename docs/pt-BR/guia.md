# Guia do usuário — PescWebForm

## 1. Instalar
*Sistema → Instalar → Extensões* → envie `com_pescwebform-X.Y.Z.zip`. O componente aparece em *Componentes → PescWebForm*.

## 2. Configurar o envio de e-mails (uma vez)
O PescWebForm usa o e-mail do Joomla. Em *Sistema → Configuração Global → Servidor* confirme: **Enviar e-mail = Sim**, método
(PHP Mail ou **SMTP**), servidor/porta/segurança/usuário/senha, e **E-mail de** e **Nome de**. Use o botão *Enviar e-mail de teste*.
Em computador local (localhost) o PHP Mail normalmente não envia; use SMTP.

## 3. Criar um formulário
*PescWebForm → Formulários → Novo*.
1. Dê um **título**.
2. Aba **Campos**: clique em um tipo na lista da esquerda para adicioná-lo. Use ✎ para editar (rótulo, obrigatório, dica, ajuda,
   opções) e ↑ ↓ para reordenar.
3. Aba **E-mails**: destinatário(s) (vazio = e-mail do remetente do Joomla), Cc/Cco, assunto, cópia para quem preencheu.
4. Aba **Mensagens e segurança**: texto do botão, agradecimento ou redirecionamento, limite de envios por IP, captcha.
5. Aba **Anexos**: extensões permitidas e tamanho máximo.
6. **Salvar**.

### Tipos de campo
| Tipo | Uso |
|---|---|
| Caixa de texto / Área de texto | respostas curtas e longas |
| Lista suspensa / Grupo de radios | uma opção entre várias |
| Grupo de checkbox | várias opções |
| Calendário (data) / Número | data e valores numéricos |
| Upload de arquivo | anexos |
| E-mail / Telefone-WhatsApp | com validação |
| CPF / CNPJ / CEP | validação brasileira |
| Texto livre | texto explicativo, sem resposta |

## 4. Publicar no site
Na edição ou na lista, clique **Adicionar ao menu** (cria o item de menu já publicado), ou vá em *Menus → Novo item → PescWebForm →
Formulário PescWebForm* e escolha o formulário. Use **Pré-visualizar** para ver como ficará (última versão salva).

## 5. Receber e gerenciar envios
*PescWebForm → Envios recebidos*: busca, filtro por formulário e por lido/não lido, detalhe com botão **WhatsApp** e download dos anexos.
O campo **Status do e-mail** mostra se o aviso foi enviado. **Exportar CSV** exporta os envios do formulário escolhido no filtro.

## 6. Importar e exportar formulários
Na lista de formulários, selecione e clique **Exportar** (arquivo `.json`, sem e-mails de destino). **Importar** cria os formulários
despublicados, para você revisar e publicar.

## 7. Segurança dos anexos
Os arquivos ficam em `media/com_pescwebform_uploads` com nome aleatório e extensão `.dat`, e só o administrador baixa pelo painel.
Em servidores **Nginx** bloqueie a pasta: `location ^~ /media/com_pescwebform_uploads/ { deny all; }`.

## 8. Perguntas frequentes
- **O e-mail não chegou.** Veja o *Status do e-mail* do envio e a seção 2.
- **Posso desinstalar?** Sim. Por padrão os formulários, envios e anexos são **mantidos**, então reinstalar não perde nada. Para apagar tudo ao desinstalar, ligue *Apagar todos os dados ao desinstalar* em *PescWebForm → Opções* e **salve antes** de desinstalar.
- **Como apoiar o projeto?** Pelo cartão de apoio no administrador (Pix, PayPal ou Mercado Pago).
