# Roteiro até o JED — PescWebForm

Baseado na lista oficial "JED Entries Checklists" (submissão, marca, licença, instalação/funcionalidade).
Legenda: ✅ pronto · 🔧 você faz · 🧪 testar · 📝 depende de decisão.

## Etapa 0 — Já atendido pelo pacote
| Item do JED | Situação |
|---|---|
| Licença GPL v2+ (C1) | ✅ manifesto e `LICENSE` |
| Instala pelo instalador do Joomla, sem hack nem cópia manual (D1) | ✅ |
| Servidor de atualização configurado (D2-6) | ✅ no manifesto (falta hospedar o XML — etapa 2) |
| `defined('_JEXEC') or die;` em todo PHP (D3-3) | ✅ verificado |
| Configuração funciona no menu do administrador (D2-1) | ✅ Opções + permissões |
| Sem criptografia, ofuscação, limite por domínio (C2.1) | ✅ |
| Sem "Joomla" no nome (Marca/B1, A4) | ✅ "PescWebForm" |
| Idiomas pt-BR e en-GB | ✅ |
| Versão final, não de teste (D2-5) | ✅ 1.0.0 |
| Desinstalar sem erros no site e no administrador (D4) | ✅ testado no Joomla 5 e 6; por padrão os dados são mantidos |

## Etapa 1 — Repositório no GitHub 🔧
1. Crie o repositório `pescwebform` (público) e envie esta pasta.
2. Ative *Settings → Security → Private vulnerability reporting* e *Issues*.
3. Faça a primeira release: `git tag v0.1.2 && git push --tags` (a automação roda os testes, gera o zip e o `update.xml` e anexa na release).
4. A URL de download do JED será a do arquivo anexado na release (link completo, sem encurtador).

## Etapa 2 — Servidor de atualização 🔧
1. Pegue `update.xml` da release e hospede em `https://pescweb.com/updates/pescwebform/update.xml` (é a URL que está no manifesto).
2. Teste: em um Joomla com a 0.1.2 instalada, lance uma 0.1.3 de teste e veja se *Sistema → Atualizar → Extensões* a detecta.

## Etapa 3 — Links exigidos no cadastro 🔧
Regras do JED (A2): links completos, sem encurtadores; documentação, suporte e demonstração funcionando.
- **Site principal:** página do projeto em pescweb.com (ou o README do GitHub).
- **Documentação:** `docs/pt-BR/guia.md` e `docs/en/guide.md` (publique também numa página do seu site).
- **Suporte:** GitHub Issues. **Link para o Fórum do Joomla não é aceito.**
- **Demonstração:** um site **de teste** (não produção), por exemplo `demo.pescweb.com`, com 2 ou 3 formulários prontos.
- **Cópia da extensão:** o JED pede o upload do zip no cadastro.

## Etapa 4 — Nome 📝
Confira no JED se "PescWebForm" já existe (nomes não podem conflitar) e leia a regra *Extension Names*. Plugins/módulos futuros: "… for PescWebForm".

## Etapa 5 — Testes finais 🧪
- Instalação **limpa** no Joomla 5.x e 6.x, sem erro de tela (D1).
- **Desinstalar** e conferir que o site e o administrador continuam sem erro (D4).
- Atualizar da 0.1.0/0.1.1 para a atual sem perder formulários e envios.
- PHP 8.1, 8.2, 8.3 e 8.4: a CI do GitHub roda isso a cada commit.
- Fluxo completo: criar formulário, publicar, enviar com anexo, e-mail, CSV, exportar/importar.
- Revisão de segurança: token CSRF ✅, SQL com parâmetros ✅, saída escapada ✅, upload com lista de extensões e nome aleatório ✅,
  download só no administrador ✅, validação no servidor ✅, injeção de fórmulas no CSV ✅. Falta: testar permissões com um usuário
  de menor nível (sem `core.manage`) e revisar logs de erro com `error_reporting` máximo.

## Etapa 6 — Cadastro no JED 🔧
1. Crie conta em extensions.joomla.org e abra *Submit an extension*.
2. Preencha com `jed/listing-en.md` (o JED é em inglês) e envie o zip, os prints e os links.
3. Pontos de atenção que o revisor pode apontar (e como estamos):
   - **Backlink (C2.3-6):** regra: no máximo um backlink, para o site de distribuição do desenvolvedor, removível pelo usuário e sinalizado no anúncio
     ("Contains backlink to the developer"). Na 1.0.0 o crédito do administrador tem **um único link** (pescweb.com) e "Claude IA" aparece como
     texto simples. No site público só existe um link opcional, desligado por padrão. Para voltar a linkar o Claude IA depois da aprovação,
     mude `LINK_CLAUDE` para `true` em `CreditHelper.php` (e avise na ficha do anúncio).
   - **Doação:** o cartão de apoio (Pix, PayPal, Mercado Pago) só aparece no administrador. Confirme na hora do cadastro se há regra específica sobre doações.
   - **Versão Pro futura (C2.3-4):** se um dia existir uma versão paga *não GPL*, o anúncio gratuito **não pode** mencionar os recursos dela. Se a Pro for GPL, liste-a à parte.
4. Aguarde a revisão; corrija o que apontarem e reenvie.

## Etapa 7 — Depois de aprovado
Mantenha o `update.xml` atualizado a cada versão, responda às issues e acompanhe a lista de extensões vulneráveis do JED.
