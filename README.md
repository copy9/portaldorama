# Portal Dorama

Site de notícias, novidades e resumos de doramas, com rádio K-pop ao vivo. PHP 8.1+ e SQLite, sem dependências para instalar.

## Rodar no computador

```
php ferramentas/criar-senha.php
php -S localhost:8080 ferramentas/servidor.php
```

Site em http://localhost:8080 e painel em http://localhost:8080/admin.php.

## Colocar no ar

1. Envie os arquivos para `public_html`.
2. Rode `php ferramentas/criar-senha.php` no servidor (SSH).
3. As pastas `data` e `uploads` precisam de permissão de escrita.

O banco é criado no primeiro acesso, com as matérias de `inc/sementes.php`. Nas próximas atualizações, não apague `data/` nem `uploads/`: é onde ficam as matérias e fotos.

## Onde mexer

- Matérias e agenda: painel
- Estações da rádio: `inc/radios.php`
- Capas em 3D: imagens em `img/`, lista em `inc/cenas.php` e cores de fundo em `estilo.css` (`.c-nome`)
- Modelos 3D das capas: `ferramentas/capas/gerar.py` (Blender, opcional)
- Cores e layout: `estilo.css`

A rádio é transmitida por [LISTEN.moe](https://listen.moe).
