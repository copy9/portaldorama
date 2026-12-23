# Portal Dorama

Site de notícias, novidades e resumos de doramas, com rádio K-pop ao vivo. PHP 8.0+ e SQLite, sem dependências para instalar.

## Rodar no computador

```
php ferramentas/criar-senha.php
php -S localhost:8080 ferramentas/servidor.php
```

Site em http://localhost:8080. Para abrir o painel, clique 5 vezes seguidas na logo do rodapé.

## Colocar no ar

1. Envie os arquivos para a pasta do site.
2. Rode `php ferramentas/criar-senha.php` no servidor (SSH) ou envie um `data/config.php` pronto.
3. As pastas `data` e `uploads` precisam de permissão de escrita.

O banco é criado no primeiro acesso, com as matérias de `inc/sementes.php`. Nas próximas atualizações, não apague `data/` nem `uploads/`: é onde ficam as matérias e fotos. Na Hostinger, envie só os arquivos alterados: publicar um pacote inteiro apaga essas duas pastas.

## Endereço do site

Hoje: https://portal.doraimando.com. O endereço oficial fica em `data/config.php`, só no servidor:

```php
<?php return ['senha' => '...', 'site' => 'https://portal.doraimando.com'];
```

Os links, o sitemap e o canonical usam esse endereço, e quem abre por outro é levado (301) para a mesma página nele. Para mudar de domínio, aponte o novo para a mesma pasta, ative o HTTPS e troque `site`: os endereços antigos passam a redirecionar sozinhos. Depois, salve a tela do Hermes. Sem `site`, como no computador, vale o endereço aberto.

### Escondido do Google até o domínio próprio

Desde 23/12/2026 o portal responde com `X-Robots-Tag: noindex` em todas as páginas e línguas, porque `data/config.php` tem `'oculto' => 'portal.doraimando.com'`. O robots.txt continua liberado: sem ler a página, o Google não vê o pedido.

**No dia da mudança**, troque `site` e apague a linha `oculto`. O pedido só vale para o domínio escrito nela, então o novo não o herda. Depois confira com `curl -I https://NOVO-DOMINIO/` que não há `X-Robots-Tag` e só então envie o sitemap ao Google.

## Hermes (postagem automática)

Em **Painel > Hermes**: cole a chave grátis do Gemini, confira as fontes e os horários e clique em *Ligar automático*. O Hermes lê as fontes e buscas, escreve a matéria em português, escolhe categoria e capa e publica com link para a fonte.

Para os horários saírem em ponto, crie um cron a cada 10 minutos no servidor:

```
php /caminho/do/site/ferramentas/hermes.php
```

Sem o cron, a rodada começa na primeira visita depois do horário.

*Receber matérias da Rede Hermes* publica o que você envia pelo painel da rede, conferindo a sua assinatura. Precisa do site no domínio definitivo. Salve a tela do Hermes de novo se o domínio mudar.

Precisa das extensões curl, dom, mbstring, simplexml e sodium do PHP.

### As outras nove línguas

Em cada horário o Hermes escreve primeiro em português e depois nas outras línguas, uma por vez, continuando a cada passada do cron até acabar a fila. O padrão é 2 matérias por dia em português e 1 em cada uma das outras línguas (campo *Por dia em cada outra língua*, de 0 a 3). Ele procura no Bing Notícias do país as palavras mais buscadas de lá e escreve direto na língua, sem traduzir as matérias do Brasil. Texto na língua errada ou com menos de 600 caracteres não é publicado. Quando as cotas grátis das IAs acabam, o resto da fila é cancelado e o próximo horário tenta de novo.

## Línguas

Português na raiz e as outras em `/en`, `/es`, `/vi`, `/id`, `/ms`, `/th`, `/fil`, `/zh` e `/ja`, cada uma com notícias próprias. Em `inc/linguas.php` ficam o país, as palavras mais buscadas e o catálogo da Doraimando de cada língua; em `inc/textos/` os textos da interface; em `inc/noticias/` as três notícias iniciais, que entram no banco uma única vez, sem mexer no que já existe.

## Guias e links para a Doraimando

O portal leva visitantes para a doraimando.com: botão no topo, faixa de séries na página inicial, em cada guia e no fim de toda matéria (inclusive as do Hermes) e links no rodapé.

- Guias (`/guias/...`): `inc/guias.php`. Para criar outro, copie um bloco e troque o endereço, os textos e os `termos`, que ligam as matérias ao guia. A capa sai dos cartazes das duas primeiras séries do guia; para usar uma foto, inclua em `GUIAS_CAPA`, em `inc/guia.php`. Ele entra sozinho no rodapé, na busca e no sitemap.
- Séries das faixas: `inc/doraimando.php`, com o cartaz em `img/series/`.
- Os guias respondem buscas diferentes das páginas `/guias` da Doraimando, para os dois sites não disputarem a mesma posição no Google.

## Onde mexer

- Matérias e agenda: painel
- Teste do Hermes no servidor: `php ferramentas/testar-hermes.php` confere as chaves (sem mostrá-las) e as buscas; com `vi`, `ja` etc. escreve uma matéria na língua. Com `th assunto`, só mostra quais notícias seriam aceitas, sem publicar. Com `fotos`, procura foto livre para as matérias do Hermes que estão sem.
- Hermes: `inc/hermes.php` (motor), `inc/hermes-seo.php` (checagem de SEO), `inc/hermes-linguas.php` (outras línguas) e `inc/painel/hermes.php` (tela)
- Estações da rádio: `inc/radios.php`
- Fotos e créditos das matérias iniciais: `img/fotos/` e `inc/fotos.php`. Sem foto, o site monta uma capa só com a etiqueta da matéria
- Cores e layout do site: `estilo.css`
- Painel: telas em `inc/painel/`, aparência em `painel.css`, janela de login em `entrar.js`

A rádio é transmitida por [LISTEN.moe](https://listen.moe).
