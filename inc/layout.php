<?php
const ICONES = [
    'inicio' => 'M4 11.5 12 4l8 7.5V19a1.5 1.5 0 0 1-1.5 1.5H15v-5.5H9v5.5H5.500A1.500 1.500 0 0 1 4 19z',
    'noticias' => 'M5 5h11v14H6.500A1.500 1.500 0 0 1 5 17.500zM16 9h3v8.500a1.500 1.500 0 0 1-3 0M8 9h5M8 12.500h5M8 16h3',
    'resumos' => 'M5 6.500A1.500 1.500 0 0 1 6.500 5h11A1.500 1.500 0 0 1 19 6.500v11a1.500 1.500 0 0 1-1.500 1.500h-11A1.500 1.500 0 0 1 5 17.500zM10.500 9.200v5.600l4.500-2.800z',
    'kpop' => 'M12 19.500S4.500 15 4.500 9.700A4 4 0 0 1 12 7.700a4 4 0 0 1 7.500 2c0 5.300-7.500 9.800-7.500 9.800z',
    'radio' => 'M5 14v-2a7 7 0 0 1 14 0v2M5 14.500A1.500 1.500 0 0 1 8 14.500v3a1.500 1.500 0 0 1-3 0zM16 14.500a1.500 1.500 0 0 1 3 0v3a1.500 1.500 0 0 1-3 0z',
    'busca' => 'M10.500 5a5.500 5.500 0 1 0 0 11 5.500 5.500 0 0 0 0-11zM14.800 14.800 19 19',
    'seta' => 'M5 12h14M13 6l6 6-6 6',
];
function icone(string $n): string { return '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="' . ICONES[$n] . '"/></svg>'; }
function link_artigo(array $a): string { return url('materia/' . $a['slug']); }
function cor(array $a): string { return 'c-' . (isset(CENAS[$a['cena']]) ? $a['cena'] : 'palco'); }
function etiqueta(array $a): string { return $a['tag'] !== '' ? $a['tag'] : (CATEGORIAS[$a['categoria']][0] ?? ''); }

/** Foto enviada pelo painel ou objeto em 3D. */
function capa(array $a): string
{
    return $a['imagem']
        ? '<img class="foto" src="' . e(url('uploads/' . $a['imagem'])) . '" alt="" loading="lazy">'
        : '<i class="obj o-' . substr(cor($a), 2) . '"></i>';
}

function cartao(array $a, string $classe = ''): string
{
    return "<article class='cartao $classe " . cor($a) . ($a['imagem'] ? ' comfoto' : '') . "'><a href='" . e(link_artigo($a)) . "'>" . capa($a)
        . "<div class='legenda'><span class='pilula'>" . e(etiqueta($a)) . '</span><h3>' . e($a['titulo']) . "</h3><p>" . e($a['resumo']) . '</p></div></a></article>';
}

function trilho(string $id, string $itens, string $classe = ''): string { return "<div class='trilho $classe' id='$id'>$itens</div>"; }
function setas(string $id): string
{
    return "<div class='setas'><button type='button' data-rola='-1' data-alvo='$id' aria-label='Anterior'>" . icone('seta') . "</button><button type='button' data-rola='1' data-alvo='$id' aria-label='Próximo'>" . icone('seta') . '</button></div>';
}

function ingressos(array $itens): string
{
    $cores = ['rosa', 'limao', 'ceu', 'lilas', 'pessego'];
    $h = '';
    foreach ($itens as $n => $i) {
        $dias = (int)round((strtotime($i['data']) - strtotime(date('Y-m-d'))) / 86400);
        $quando = $dias === 0 ? 'É hoje' : ($dias === 1 ? 'É amanhã' : "Faltam $dias dias");
        $h .= "<li class='ingresso " . $cores[$n % 5] . "'><p class='conta'>$quando</p><time datetime='" . e($i['data']) . "'><b>" . date('d', strtotime($i['data'])) . '</b><span>' . explode(' ', data_br($i['data']))[1] . '<br>' . data_br($i['data'], true) . '</span></time><h3>' . e($i['titulo']) . '</h3><p>' . e($i['detalhe']) . "</p><span class='pilula'>" . e($i['onde']) . '</span></li>';
    }
    return $h;
}

function ondas(int $n = 28): string
{
    $h = '';
    for ($i = 0; $i < $n; $i++) $h .= '<i style="--d:-' . (($i * 37) % 100) / 100 . 's;--h:' . (35 + ($i * 53) % 65) . '%"></i>';
    return "<div class='ondas' aria-hidden='true'>$h</div>";
}

function bloco_radio(string $h = 'h2'): string
{
    $op = '';
    foreach (require RAIZ . '/inc/radios.php' as $i => $r) $op .= "<button type='button' data-estacao='$i'>" . e($r['nome']) . '</button>';
    return "<section class='secao'><div class='estudio'><div class='fala'><p class='aovivo'>Ao vivo, 24 horas</p><$h>Rádio Dorama</$h><p>Dê o play e continue navegando. A música não para quando você muda de página.</p>"
        . "<div class='mesa'><button type='button' class='tocar grande' data-tocar aria-label='Tocar a rádio'></button><div><p class='rotulo'>Tocando agora</p><p class='agora' data-agora>Aperte o play para começar</p></div></div>" . ondas()
        . "<div class='estacoes' role='group' aria-label='Estações'>$op</div><p class='credito'>Transmissão de <a href='https://listen.moe' rel='noopener'>LISTEN.moe</a></p></div><i class='obj o-boombox'></i></div></section>";
}

function pagina(string $titulo, string $descricao, string $conteudo, array $op = []): void
{
    $cheio = $titulo === 'Portal Dorama' ? 'Portal Dorama: notícias, resumos e rádio K-pop' : "$titulo | Portal Dorama";
    $atual = $op['atual'] ?? '';
    $item = fn(string $s, string $n, string $ic = '') => '<a href="' . url($s === 'inicio' ? '' : $s) . '"' . ($atual === $s ? ' aria-current="page"' : '') . '>' . ($ic ? icone($ic) : '') . $n . '</a>';
    $menu = '';
    foreach (CATEGORIAS as $s => $c) $menu .= $item($s, $c[0]);
    $menu .= $item('agenda', 'Agenda') . $item('radio', 'Rádio');
    $simbolo = '<svg viewBox="0 0 48 48" aria-hidden="true"><path d="M24 44C9 34 3 26 3 16.500A11.500 11.500 0 0 1 24 10a11.500 11.500 0 0 1 21 6.500C45 26 39 34 24 44z" fill="#ff4f93"/><path d="M19.500 16.200v13.600a1.600 1.600 0 0 0 2.400 1.400l11.200-6.800a1.600 1.600 0 0 0 0-2.800l-11.200-6.800a1.600 1.600 0 0 0-2.400 1.400z" fill="#fff"/></svg>';
    $marca = '<a class="marca" href="' . url() . '" aria-label="Portal Dorama, início">' . $simbolo . '<span>portal<br>dorama</span></a>';
    $canon = site_url($op['caminho'] ?? '');
    ?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($cheio) ?></title>
<meta name="description" content="<?= e($descricao) ?>">
<meta name="theme-color" content="#150a1f">
<link rel="canonical" href="<?= e($canon) ?>">
<meta property="og:site_name" content="Portal Dorama">
<meta property="og:title" content="<?= e($titulo) ?>">
<meta property="og:description" content="<?= e($descricao) ?>">
<meta property="og:type" content="<?= isset($op['artigo']) ? 'article' : 'website' ?>">
<meta property="og:url" content="<?= e($canon) ?>">
<?php if (!empty($op['artigo']['imagem'])): ?><meta property="og:image" content="<?= e(site_url('uploads/' . $op['artigo']['imagem'])) ?>">
<?php endif; if (isset($op['artigo'])): ?><script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'NewsArticle', 'headline' => $titulo, 'description' => $descricao, 'datePublished' => date('c', strtotime($op['artigo']['data'])), 'mainEntityOfPage' => $canon, 'publisher' => ['@type' => 'Organization', 'name' => 'Portal Dorama']], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endif; ?><link rel="icon" href="data:image/svg+xml,<?= rawurlencode(str_replace('<svg ', '<svg xmlns="http://www.w3.org/2000/svg" ', $simbolo)) ?>">
<link rel="alternate" type="application/rss+xml" title="Portal Dorama" href="<?= url('rss.xml') ?>">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Onest:wght@400;600;800&family=Unbounded:wght@600;800&display=swap">
<link rel="stylesheet" href="<?= ativo('estilo.css') ?>">
</head>
<body>
<a class="pular" href="#conteudo">Ir para o conteúdo</a>
<header class="topo">
<?= $marca ?>
<nav class="menu" aria-label="Principal"><?= $menu ?></nav>
<form class="busca" action="<?= url('busca') ?>" role="search"><?= icone('busca') ?><input id="q" type="search" name="q" placeholder="Buscar" aria-label="Buscar série ou artista" value="<?= e($op['q'] ?? '') ?>"></form>
</header>
<main id="conteudo" tabindex="-1"><?= $conteudo ?></main>
<footer class="pe">
<span data-admin-logo style="width:30px;opacity:.6"><?= $simbolo ?></span>
<nav aria-label="Rodapé"><?= $menu ?></nav>
<p>Cada matéria traz o link da fonte. As capas em 3D são do portal.</p>
</footer>
<aside class="player" aria-label="Rádio">
<i class="disco"></i>
<div class="info"><b data-nome>Rádio Dorama</b><span data-agora aria-live="polite">Aperte o play para começar</span></div>
<label class="volume" title="Volume"><span class="so">Volume</span><input id="volume" type="range" min="0" max="100" value="80"></label>
<button type="button" class="tocar" data-tocar aria-label="Tocar a rádio"></button>
</aside>
<nav class="abas" aria-label="Atalhos"><?= $item('inicio', 'Início', 'inicio') . $item('noticias', 'Notícias', 'noticias') . $item('resumos', 'Resumos', 'resumos') . $item('kpop', 'K-pop', 'kpop') . $item('radio', 'Rádio', 'radio') ?></nav>
<script>window.RADIOS=<?= json_encode(require RAIZ . '/inc/radios.php', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<script src="<?= ativo('app.js') ?>"></script>
<script src="<?= ativo('entrar.js') ?>" defer></script>
</body>
</html><?php
}
