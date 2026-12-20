# PescWebForm

**Construtor de formulários gratuito para Joomla 5 e 6** · *Free form builder for Joomla 5 & 6*

Crie formulários com campos personalizados direto no administrador, receba os envios no painel, com anexos protegidos,
e-mails automáticos (para você e cópia para quem enviou), exportação CSV e importação/exportação de formulários.

Criado por [PescWeb](https://pescweb.com) em tecnologia [Claude IA](https://claude.ai). Licença **GPL v2 ou superior**.

## Recursos
- Vários formulários, cada um com seus campos, e-mails e mensagens
- Construtor com paleta de campos (clique para adicionar), reordenar e editar
- Campos: caixa de texto, área de texto, lista suspensa, grupo de checkbox, grupo de radios, calendário, número, upload,
  texto livre, e-mail, telefone/WhatsApp e, com validação, **CPF, CNPJ e CEP**
- Pré-visualização e botão **Adicionar ao menu**
- Envios no administrador (busca, filtros, detalhe, botão WhatsApp, anexos, status do e-mail) e **exportação CSV**
- **Importar/exportar formulários** em JSON (sem os e-mails de destino)
- Segurança: token CSRF, honeypot, limite por IP, captcha opcional do Joomla, validação no servidor, anexos fora do alcance direto
- Português do Brasil e inglês

## Requisitos
Joomla 5.x ou 6.x · PHP 8.1 ou superior · MySQL/MariaDB

## Instalação
Baixe `com_pescwebform-X.Y.Z.zip` na página de [Releases](../../releases) e instale em *Sistema → Instalar → Extensões*.
Veja o [guia do usuário](docs/pt-BR/guia.md).

## Desenvolvimento
```bash
npm install --no-save jsdom
bash tests/run.sh      # testes
bash build/build.sh    # gera dist/com_pescwebform-X.Y.Z.zip e dist/update.xml
```
Código em `src/`. Veja [CONTRIBUTING.md](CONTRIBUTING.md) e [SECURITY.md](SECURITY.md).

## Suporte
Abra uma [issue](../../issues) neste repositório. Para vulnerabilidades, veja [SECURITY.md](SECURITY.md).

---

## English
PescWebForm is a free GPL form builder for Joomla 5/6: custom fields, submissions in the administrator, protected
attachments, automatic e-mails, CSV export and form import/export. Requires Joomla 5.x/6.x and PHP 8.1+.
Install the ZIP from [Releases](../../releases). See the [user guide](docs/en/guide.md).
