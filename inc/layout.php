<?php
const LUPA = '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6"/><path d="m15.200 15.200 5 5"/></svg>';
function link_artigo(array $a): string { return url('materia/' . $a['slug']); }
function etiqueta(array $a): string { return $a['tag'] !== '' ? $a['tag'] : (CATEGORIAS[$a['categoria']][0] ?? ''); }

/** Foto da matéria: a enviada pelo painel ou, nas matérias iniciais, a de inc/fotos.php. */
function foto(array $a): ?array
{
    static $fixas;
    $fixas ??= require RAIZ . '/inc/fotos.php';
    if ($a['imagem']) return ['src' => 'uploads/' . $a['imagem'], 'menor' => '', 'pos' => '50% 22%', 'legenda' => '', 'credito' => $a['credito'] ?? ''];
    if (!$f = $fixas[$a['slug']] ?? null) return null;
    return ['src' => "img/fotos/$f[0].jpg", 'menor' => "img/fotos/$f[0]-p.jpg", 'pos' => $f[1], 'legenda' => $f[2], 'credito' => $f[3]];
}

/** Capa do cartão. Sem foto, vira uma capa tipográfica com a etiqueta. */
function capa(array $a, string $tamanho = '(max-width:760px) 40vw, 300px', bool $ja = false): string
{
    if (!$f = foto($a)) return "<div class='f tipo t" . crc32($a['slug']) % 3 . "' aria-hidden='true'><span>" . e(etiqueta($a)) . '</span></div>';
    $set = $f['menor'] ? " srcset='" . e(url($f['menor'])) . ' 640w, ' . e(url($f['src'])) . " 1280w' sizes='" . e($tamanho) . "'" : '';
    return "<div class='f'><img src='" . e(url($f['src'])) . "'$set alt='' style='object-position:$f[pos]'" . ($ja ? " fetchpriority='high'" : " loading='lazy'") . '></div>';
}

function cartao(array $a, string $classe = '', string $tamanho = '(max-width:760px) 40vw, 300px'): string
{
    return "<article class='cartao $classe'><a href='" . e(link_artigo($a)) . "'>" . capa($a, $tamanho)
        . "<div><p class='k'>" . e(etiqueta($a)) . '</p><h3>' . e($a['titulo']) . '</h3><p class="res">' . e($a['resumo']) . '</p></div></a></article>';
}

/** Grade que se ajusta à quantidade, para não sobrar buraco. */
function grade(array $l, int $max = 4, string $classe = ''): string
{
    $n = max(1, min($max, count($l)));
    $tam = $n > 2 ? '(max-width:760px) 80vw, 400px' : '(max-width:760px) 90vw, 700px';
    return "<div class='grade n$n $classe'>" . implode('', array_map(fn($a) => cartao($a, '', $tam), $l)) . '</div>';
}

/** Lista de guias em cartões de texto. */
function lista_guias(array $slugs, string $h = 'h3'): string
{
    $r = '';
    foreach ($slugs as $s) if ($g = guias()[$s] ?? null) $r .= "<li><a href='" . url("guias/$s") . "'><$h>" . e($g['titulo']) . "</$h><p>" . e($g['desc']) . '</p></a></li>';
    return "<ul class='guias'>$r</ul>";
}

function secao(string $titulo, string $conteudo, string $link = '', string $rotulo = 'Ver tudo'): string
{
    return "<section class='secao'><div class='cab'><h2>$titulo</h2>" . ($link ? "<a href='" . url($link) . "'>$rotulo</a>" : '') . "</div>$conteudo</section>";
}

function lista_agenda(array $itens, bool $conta = false): string
{
    $h = '';
    foreach ($itens as $i) {
        $dias = (int)round((strtotime($i['data']) - strtotime(date('Y-m-d'))) / 86400);
        $quando = $dias === 0 ? 'É hoje' : ($dias === 1 ? 'É amanhã' : "Faltam $dias dias");
        $h .= "<li><time datetime='" . e($i['data']) . "'>" . implode(' ', array_slice(explode(' ', data_br($i['data'])), 0, 2)) . '<small>' . data_br($i['data'], true) . '</small></time><div><h3>' . e($i['titulo']) . '</h3><p>' . e($i['detalhe'])
            . '</p></div><span>' . e($i['onde']) . ($conta ? "<small>$quando</small>" : '') . '</span></li>';
    }
    return "<ul class='agenda'>$h</ul>";
}

function bloco_radio(string $h = 'h2'): string
{
    $op = '';
    foreach (require RAIZ . '/inc/radios.php' as $i => $r) $op .= "<button type='button' data-estacao='$i'>" . e($r['nome']) . '</button>';
    return "<section class='estudio'><div><$h>Rádio Dorama</$h><p>K-pop ao vivo, 24 horas. A música continua enquanto você lê as matérias.</p><div class='estacoes' role='group' aria-label='Estações'>$op</div></div>"
        . "<div class='mesa'><button type='button' class='tocar' data-tocar aria-label='Tocar a rádio'></button><div><p>Tocando agora</p><b data-agora>Aperte o play para começar</b></div></div>"
        . "<p class='credito'>Transmissão de <a href='https://listen.moe' rel='noopener'>LISTEN.moe</a></p></section>";
}

function form_busca(string $q = '', string $id = 'q'): string
{
    return '<form class="busca" action="' . url('busca') . '" role="search"><input id="' . $id . '" type="search" name="q" placeholder="Série, ator ou grupo" aria-label="Buscar série, ator ou grupo" value="' . e($q) . '"><button>Buscar</button></form>';
}

function pagina(string $titulo, string $descricao, string $conteudo, array $op = []): void
{
    $cheio = $titulo === 'Portal Dorama' ? 'Portal Dorama: notícias, resumos e rádio K-pop' : $op['busca'] ?? "$titulo | Portal Dorama";
    $atual = $op['atual'] ?? '';
    $item = fn(string $s, string $n) => '<a href="' . url($s) . '"' . ($atual === $s ? ' aria-current="page"' : '') . '>' . $n . '</a>';
    $menu = '';
    foreach (CATEGORIAS as $s => $c) $menu .= $item($s, $c[0]);
    $menu .= $item('guias', 'Guias') . $item('agenda', 'Agenda');
    $simbolo = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"><rect width="48" height="48" rx="9" fill="#d3122f"/><path fill="#fff" fill-rule="evenodd" d="M13 10h10.500C32 10 37 15.500 37 24s-5 14-13.500 14H13zm7 6.200v15.600h3c4.500 0 6.800-2.700 6.800-7.800s-2.300-7.800-6.800-7.800z"/></svg>';
    $canon = site_url($op['caminho'] ?? '');
    $foto = isset($op['artigo']) ? foto($op['artigo']) : null;
    $ld = isset($op['artigo']) ? ['@context' => 'https://schema.org', '@type' => 'NewsArticle', 'headline' => $titulo, 'description' => $descricao, 'datePublished' => date('c', strtotime($op['artigo']['data'])), 'mainEntityOfPage' => $canon, 'publisher' => ['@type' => 'Organization', 'name' => 'Portal Dorama']] + ($foto ? ['image' => site_url($foto['src'])] : []) : ($op['ld'] ?? null);
    ?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($cheio) ?></title>
<meta name="description" content="<?= e($descricao) ?>">
<meta name="theme-color" content="#ffffff">
<link rel="canonical" href="<?= e($canon) ?>">
<meta property="og:site_name" content="Portal Dorama">
<meta property="og:title" content="<?= e($titulo) ?>">
<meta property="og:description" content="<?= e($descricao) ?>">
<meta property="og:type" content="<?= $ld ? 'article' : 'website' ?>">
<meta property="og:url" content="<?= e($canon) ?>">
<?php if ($foto): ?><meta property="og:image" content="<?= e(site_url($foto['src'])) ?>">
<?php endif; if ($ld): ?><script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endif; ?><link rel="icon" href="data:image/svg+xml,<?= rawurlencode($simbolo) ?>">
<link rel="alternate" type="application/rss+xml" title="Portal Dorama" href="<?= url('rss.xml') ?>">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@75..100,400..900&display=swap">
<link rel="stylesheet" href="<?= ativo('estilo.css') ?>">
</head>
<body>
<a class="pular" href="#conteudo">Ir para o conteúdo</a>
<header class="topo">
<div class="d">
<a class="marca" href="<?= url() ?>" aria-label="Portal Dorama, início">Portal <b>Dorama</b></a>
<nav class="menu" aria-label="Principal"><?= $menu . $item('radio', 'Rádio') ?></nav>
<a class="assistir" href="<?= e(dora_url()) ?>" target="_blank" rel="noopener">Assistir<span> novelinhas</span></a>
<a class="lupa" href="<?= url('busca') ?>" data-busca aria-label="Buscar"><?= LUPA ?></a>
</div>
<div class="faixa" id="faixa-busca" hidden><?= form_busca() ?></div>
</header>
<main id="conteudo" class="d" tabindex="-1"><?= $conteudo ?></main>
<footer class="pe"><div class="d">
<div class="pe-guias"><?php foreach (GRUPOS_GUIAS as $k => $n): ?><section><h2><?= $n ?></h2><ul><?php foreach (guias() as $s => $g) if ($g['grupo'] === $k) { ?><li><a href="<?= url("guias/$s") ?>"><?= e($g['menu']) ?></a></li><?php } ?></ul></section><?php endforeach ?>
<section><h2>Doraimando</h2><ul><?php foreach (['catalogo' => 'Catálogo de séries', 'genero/dublado' => 'Séries dubladas', 'guias/novelinhas-verticais' => 'O que são novelinhas verticais', 'guias/perguntas-frequentes' => 'Quantos episódios são grátis', 'baixar-app' => 'Baixar o app'] as $c => $n): ?><li><a href="<?= e(dora_url($c)) ?>" target="_blank" rel="noopener"><?= $n ?></a></li><?php endforeach ?></ul></section></div>
<div class="pe-fim"><span class="marca" data-admin-logo><?= $simbolo ?><span>Portal <b>Dorama</b></span></span>
<nav aria-label="Rodapé"><?= $menu . $item('radio', 'Rádio') ?></nav>
<p>Cada matéria traz o link da fonte e o crédito da foto.</p></div>
</div></footer>
<aside class="player" aria-label="Rádio">
<div class="radio-caixa" id="radio-caixa" hidden>
<button type="button" class="tocar" data-tocar aria-label="Tocar a rádio"></button>
<div class="info"><b data-nome>Rádio Dorama</b><span data-agora aria-live="polite">Aperte o play para começar</span></div>
<label class="volume">Volume<input id="volume" type="range" min="0" max="100" value="80"></label>
</div>
<button type="button" class="radio-abre" data-abrir-radio aria-expanded="false" aria-controls="radio-caixa" aria-label="Abrir a rádio"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 18V6l10-2v12"/><circle cx="6.500" cy="18" r="2.500"/><circle cx="16.500" cy="16" r="2.500"/></svg></button>
</aside>
<script>window.RADIOS=<?= json_encode(require RAIZ . '/inc/radios.php', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<script src="<?= ativo('app.js') ?>"></script>
<script src="<?= ativo('entrar.js') ?>" defer></script>
</body>
</html><?php
}
