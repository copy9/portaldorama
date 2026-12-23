<?php
function capa(array $a): string
{
    return $a['imagem'] ? '<img class="cena" src="' . e(url('uploads/' . $a['imagem'])) . '" alt="" loading="lazy">' : cena($a['cena']);
}
function link_artigo(array $a): string { return url('materia/' . $a['slug']); }

function cartao(array $a, string $classe = ''): string
{
    $cat = CATEGORIAS[$a['categoria']][0] ?? '';
    return "<article class='cartao $classe'><a href='" . e(link_artigo($a)) . "'><div class='capa'>" . capa($a) . '</div><p class="meta"><b>' . e($cat) . '</b> ' . data_br($a['data'])
        . '</p><h3>' . e($a['titulo']) . '</h3><p class="linha">' . e($a['resumo']) . '</p></a></article>';
}

function linhas_agenda(array $itens): string
{
    $h = '<ul class="agenda">';
    foreach ($itens as $i) $h .= '<li><time datetime="' . e($i['data']) . '"><b>' . date('d/m', strtotime($i['data'])) . '</b> ' . data_br($i['data'], true) . '</time><div><h3>' . e($i['titulo']) . '</h3><p>' . e($i['detalhe']) . '</p></div><span>' . e($i['onde']) . '</span></li>';
    return $h . '</ul>';
}

function aparelho(): string
{
    $barras = '';
    for ($i = 0; $i < 15; $i++) $barras .= "<rect x='" . (300 + $i * 17) . "' y='86' width='9' height='54' rx='3' style='animation-delay:-" . ($i * 37 % 90) / 100 . "s'/>";
    $furos = '';
    for ($y = 0; $y < 9; $y++) for ($x = 0; $x < 9; $x++) if (hypot($x - 4, $y - 4) < 4.6) $furos .= "<circle cx='" . (105 + $x * 14) . "' cy='" . (124 + $y * 14) . "' r='4'/>";
    return "<div class='aparelho'><svg viewBox='0 0 620 340' aria-hidden='true'><path d='M470 40 566 4' stroke='#f3e4d0' stroke-width='7' stroke-linecap='round'/><circle cx='568' cy='4' r='6' fill='#ffd98a' transform='translate(0 5)'/><ellipse cx='310' cy='326' rx='280' ry='12' fill='#063f3b'/><path d='M150 44q0-30 30-30h180q30 0 30 30' fill='none' stroke='#7a1530' stroke-width='14'/><rect x='24' y='36' width='572' height='284' rx='38' fill='#d42a50'/><path d='M24 230h572v52a38 38 0 0 1-38 38H62a38 38 0 0 1-38-38z' fill='#a81b3d'/><circle cx='161' cy='180' r='94' fill='#ffe9c4'/><g fill='#7a1530'>$furos</g><rect x='280' y='66' width='286' height='94' rx='14' fill='#2a1019'/><g class='ondas' fill='#ffd98a'>$barras</g><rect x='280' y='184' width='286' height='10' rx='5' fill='#7a1530'/><rect x='392' y='174' width='12' height='30' rx='4' fill='#ffe9c4'/><circle cx='316' cy='258' r='30' fill='#ffe9c4'/><path d='M316 258v-22' stroke='#7a1530' stroke-width='7' stroke-linecap='round'/><circle cx='530' cy='258' r='30' fill='#ffe9c4'/><path d='M530 258l16-15' stroke='#7a1530' stroke-width='7' stroke-linecap='round'/></svg><button type='button' class='tocar grande' data-tocar aria-label='Tocar a rádio'></button></div>";
}

function bloco_radio(string $h = 'h2'): string
{
    $op = '';
    foreach (require RAIZ . '/inc/radios.php' as $i => $r) $op .= "<button type='button' data-estacao='$i'>" . e($r['nome']) . '</button>';
    return "<section class='faixa radio' id='radio'><div class='dentro'><div><$h>Rádio Dorama</$h><p>K-pop o dia inteiro, enquanto você lê. A música continua quando você muda de página.</p><div class='estacoes' role='group' aria-label='Estações'>$op</div><p class='agora' data-agora>Aperte o play para começar.</p><p class='credito'>Transmissão de <a href='https://listen.moe' rel='noopener'>LISTEN.moe</a></p></div>" . aparelho() . '</div></section>';
}

function pagina(string $titulo, string $descricao, string $conteudo, array $op = []): void
{
    $cheio = $titulo === 'Portal Dorama' ? 'Portal Dorama: notícias, resumos e rádio K-pop' : "$titulo | Portal Dorama";
    $atual = $op['atual'] ?? '';
    $menu = '';
    foreach (CATEGORIAS as $s => $c) $menu .= '<a href="' . url($s) . '"' . ($atual === $s ? ' aria-current="page"' : '') . '>' . $c[0] . '</a>';
    foreach (['agenda' => 'Agenda', 'radio' => 'Rádio'] as $s => $n) $menu .= '<a href="' . url($s) . '"' . ($atual === $s ? ' aria-current="page"' : '') . ">$n</a>";
    $marca = '<svg viewBox="0 0 48 48" aria-hidden="true"><rect x="3" y="9" width="42" height="32" rx="9" fill="#d42a50"/><path d="M15 9 10 2M33 9l5-7" stroke="#d42a50" stroke-width="4" stroke-linecap="round"/><path d="M29 15a11 11 0 1 0 5 16 13 13 0 0 1-5-16z" fill="#ffd98a"/></svg>';
    $canon = site_url($op['caminho'] ?? '');
    ?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($cheio) ?></title>
<meta name="description" content="<?= e($descricao) ?>">
<link rel="canonical" href="<?= e($canon) ?>">
<meta property="og:site_name" content="Portal Dorama">
<meta property="og:title" content="<?= e($titulo) ?>">
<meta property="og:description" content="<?= e($descricao) ?>">
<meta property="og:type" content="<?= isset($op['artigo']) ? 'article' : 'website' ?>">
<meta property="og:url" content="<?= e($canon) ?>">
<?php if (!empty($op['artigo']['imagem'])): ?><meta property="og:image" content="<?= e(site_url('uploads/' . $op['artigo']['imagem'])) ?>">
<?php endif; if (isset($op['artigo'])): ?><script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'NewsArticle', 'headline' => $titulo, 'description' => $descricao, 'datePublished' => date('c', strtotime($op['artigo']['data'])), 'mainEntityOfPage' => $canon, 'publisher' => ['@type' => 'Organization', 'name' => 'Portal Dorama']], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endif; ?><link rel="icon" href="data:image/svg+xml,<?= rawurlencode(str_replace('<svg ', '<svg xmlns="http://www.w3.org/2000/svg" ', $marca)) ?>">
<link rel="alternate" type="application/rss+xml" title="Portal Dorama" href="<?= url('rss.xml') ?>">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&family=Gabarito:wght@700;800&display=swap">
<link rel="stylesheet" href="<?= ativo('estilo.css') ?>">
</head>
<body>
<a class="pular" href="#conteudo">Ir para o conteúdo</a>
<header class="topo"><div class="dentro">
<a class="marca" href="<?= url() ?>"><?= $marca ?>Portal Dorama</a>
<nav aria-label="Principal"><?= $menu ?></nav>
<form class="busca" action="<?= url('busca') ?>" role="search"><input id="q" type="search" name="q" placeholder="Buscar série ou artista" aria-label="Buscar" value="<?= e($op['q'] ?? '') ?>"><button aria-label="Buscar"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10.5 4a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13zM15.5 15.5 21 21" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg></button></form>
</div></header>
<main id="conteudo" tabindex="-1"><?= $conteudo ?></main>
<footer class="faixa pe"><div class="dentro">
<p class="marca"><?= $marca ?>Portal Dorama</p>
<nav aria-label="Rodapé"><?= $menu ?></nav>
<p>As capas são ilustrações do portal. Cada matéria traz o link da fonte.</p>
</div></footer>
<aside class="player" aria-label="Rádio">
<button type="button" class="tocar" data-tocar aria-label="Tocar a rádio"></button>
<div class="info"><b data-nome>Rádio Dorama</b><span data-agora aria-live="polite">Aperte o play para começar.</span></div>
<label class="volume"><span>Volume</span><input id="volume" type="range" min="0" max="100" value="80"></label>
</aside>
<script>window.RADIOS=<?= json_encode(require RAIZ . '/inc/radios.php', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<script src="<?= ativo('app.js') ?>"></script>
</body>
</html><?php
}
