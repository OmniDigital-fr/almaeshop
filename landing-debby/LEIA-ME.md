# Landing page das redes sociais: Institut & Académie Debby

Página estática (HTML + CSS + um pouco de JavaScript) e um pequeno script PHP para o formulário.

## Ficheiros

| Ficheiro | Função |
|---|---|
| `index.html` | A landing page completa |
| `contact.php` | Recebe o formulário e envia um e-mail para `sosdebbynails@gmail.com` |
| `images/` | Fotos otimizadas em WebP (cerca de 820 KB no total) e `og-image.jpg` para a pré-visualização dos links |

## Pôr online no seu alojamento

1. Crie o subdomínio no alojamento (ex.: `rdv.institut-debby.com`) e copie esta pasta inteira para a raiz desse subdomínio.
2. No Wix (Domínios → Gerir registos DNS), adicione um registo **A** com o nome do subdomínio a apontar para o IP do alojamento (ou um **CNAME**, se o alojamento indicar).
3. Ative o SSL (Let's Encrypt) no alojamento.
4. Em `contact.php`, mude `EXPEDITEUR` para um endereço do domínio alojado. Sem isso, muitos alojamentos bloqueiam o envio ou mandam-no para o spam. Depois envie uma mensagem de teste.
5. Em `index.html`, troque `images/og-image.jpg` nas tags `og:image` pelo endereço completo (ex.: `https://rdv.institut-debby.com/images/og-image.jpg`): o Facebook e o WhatsApp exigem um URL absoluto.

## Seguir os resultados

- Todos os links para a Planity levam `utm_source`, `utm_medium=social` e `utm_campaign=landing-reseaux`.
- Use um link diferente em cada rede para saber de onde vêm as marcações:
  - Instagram: `https://rdv.institut-debby.com/?utm_source=instagram`
  - Facebook: `https://rdv.institut-debby.com/?utm_source=facebook`
  - TikTok: `https://rdv.institut-debby.com/?utm_source=tiktok`

  O valor de `utm_source` passa para os links da Planity e aparece também no e-mail do formulário (linha "Provenance").
- Para o Meta Pixel ou o Google Analytics, cole o código antes de `</head>` em `index.html`. Pela legislação francesa, é preciso um banner de cookies antes de os ativar.

## A confirmar com o instituto

- Os preços "dès" vêm da página inicial do site. Alguns são diferentes dos da Planity (ex.: manucure simples a 15 € na Planity, "dès 35 €" no site).
- O Instagram e o Facebook pedem login, por isso não foi possível recolher as fotos das publicações. As fotos de trabalhos vêm das fotos que o próprio instituto publicou na Planity. Para usar fotos do Instagram, substitua os ficheiros `images/realisation-01.webp` … `12.webp` (formato 4:5, 560 × 700 px).

## Domínio final: da.institut-debby.com

- No Hostinger, `da.institut-debby.com` está associado como domínio *parked* ao site `starry-plum-panther-03.hostingersite.com`. Os dois endereços mostram a mesma página.
- No Wix (Domínios → institut-debby.com → Gerir registos DNS), crie este registo:
  - Tipo **A**
  - Nome **da**
  - Valor **92.113.24.1** (o IP que está ativo no DNS e serve a página)
- O certificado SSL é emitido automaticamente depois de o DNS propagar.
- `EXPEDITEUR` continua no domínio hostingersite: institut-debby.com não tem registo SPF nem DKIM para o Hostinger, por isso os emails enviados com esse domínio iriam para o spam.

## Línguas (FR / PT)

- O francês está escrito no HTML. O português está na tabela `PT` do script, no fim de `index.html`.
- Ordem de escolha da língua:
  1. `?lang=pt` ou `?lang=fr` no link;
  2. a escolha feita antes pelo visitante (botões FR/PT, guardada no navegador);
  3. a língua do navegador (pt-* → português, fr-* → francês);
  4. por omissão, francês.
- Link da bio só em português: `https://da.institut-debby.com/?lang=pt&utm_source=instagram`
- Os emails do formulário chegam sempre em francês. Os pedidos feitos em português têm `[PT]` no assunto.
