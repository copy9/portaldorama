# Portal Dorama

Site de notícias, novidades e resumos de doramas, com rádio K-pop ao vivo. PHP 8.0+ e SQLite, sem dependências para instalar.

## Rodar no computador

```
php ferramentas/criar-senha.php
php -S localhost:8080 ferramentas/servidor.php
```

Site em http://localhost:8080. Para abrir o painel, clique 5 vezes seguidas na logo do rodapé.

## Colocar no ar

1. Envie os arquivos para `public_html`.
2. Rode `php ferramentas/criar-senha.php` no servidor (SSH).
3. As pastas `data` e `uploads` precisam de permissão de escrita.

O banco é criado no primeiro acesso, com as matérias de `inc/sementes.php`. Nas próximas atualizações, não apague `data/` nem `uploads/`: é onde ficam as matérias e fotos.

## Hermes (postagem automática)

Em **Painel > Hermes**: cole a chave grátis do Gemini, confira as fontes e os horários e clique em *Ligar automático*. O Hermes lê as fontes e buscas, escreve a matéria em português, escolhe categoria e capa e publica com link para a fonte.

Para os horários saírem em ponto, crie um cron a cada 10 minutos no servidor:

```
php /caminho/do/site/ferramentas/hermes.php
```

Sem o cron, a rodada começa na primeira visita depois do horário.

*Receber matérias da Rede Hermes* publica o que você envia pelo painel da rede, conferindo a sua assinatura. Precisa do site no domínio definitivo. Salve a tela do Hermes de novo se o domínio mudar.

Precisa das extensões curl, dom, mbstring, simplexml e sodium do PHP.

## Onde mexer

- Matérias e agenda: painel
- Hermes: `inc/hermes.php` (motor), `inc/hermes-seo.php` (checagem de SEO) e `inc/painel/hermes.php` (tela)
- Estações da rádio: `inc/radios.php`
- Capas em 3D: imagens em `img/`, lista em `inc/cenas.php` e cores de fundo em `estilo.css` (`.c-nome`)
- Modelos 3D das capas: `ferramentas/capas/gerar.py` (Blender, opcional)
- Cores e layout do site: `estilo.css`
- Painel: telas em `inc/painel/`, aparência em `painel.css`, janela de login em `entrar.js`

A rádio é transmitida por [LISTEN.moe](https://listen.moe).
