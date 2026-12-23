<?php
const LUPA = '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6"/><path d="m15.200 15.200 5 5"/></svg>';
function etiqueta(array $a): string { return $a['tag'] !== '' ? $a['tag'] : nome_categoria($a['categoria']); }
/** Nas outras línguas as categorias se resumem a duas: séries e K-pop. */
function nome_categoria(string $c): string { return lingua() === 'pt' ? CATEGORIAS[$c][0] ?? '' : t($c === 'kpop' ? 'kpop' : ($c === 'resumos' ? 'resumos' : 'dramas')); }

/** Foto da matéria: a enviada pelo painel ou, nas matérias iniciais, a de inc/fotos.php. */
function foto(array $a): ?array
{
    static $fixas;
    $fixas ??= require RAIZ . '/inc/fotos.php';
    if ($a['imagem']) return ['src' => 'uploads/' . $a['imagem'], 'menor' => '', 'pos' => '50% 22%', 'legenda' => '', 'credito' => $a['credito'] ?? ''];
    // As notícias iniciais das dez línguas trazem [arquivo, posição, legenda] junto do texto.
    if ($n = noticias_iniciais($a['lingua'] ?? 'pt')[$a['slug']]['foto'] ?? null) $f = [...$n, FOTOS_CREDITOS[$n[0]] ?? ''];
    elseif (!$f = $fixas[$a['slug']] ?? null) return null;
    if (!is_file(RAIZ . "/img/fotos/$f[0].jpg")) return null;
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

/** As estações com o nome na língua da página. */
function radios(): array
{
    $l = require RAIZ . '/inc/radios.php';
    if (lingua() !== 'pt') foreach ($l as $i => $r) if (isset(ESTACOES[$i])) $l[$i]['nome'] = t(ESTACOES[$i]);
    return $l;
}
const ESTACOES = ['estacao0', 'estacao1'];

function bloco_radio(string $h = 'h2'): string
{
    $op = '';
    foreach (radios() as $i => $r) $op .= "<button type='button' data-estacao='$i'>" . e($r['nome']) . '</button>';
    return "<section class='estudio'><div><$h>" . e(t('radio_nome')) . "</$h><p>" . e(t('radio_desc')) . "</p><div class='estacoes' role='group' aria-label='" . e(t('estacoes')) . "'>$op</div></div>"
        . "<div class='mesa'><button type='button' class='tocar' data-tocar aria-label='" . e(t('tocar')) . "'></button><div><p>" . e(t('tocando')) . '</p><b data-agora>' . e(t('play')) . "</b></div></div>"
        . "<p class='credito'>" . e(t('radio_credito')) . " <a href='https://listen.moe' rel='noopener'>LISTEN.moe</a></p></section>";
}

function form_busca(string $q = '', string $id = 'q'): string
{
    return '<form class="busca" action="' . url(na_lingua('busca')) . '" role="search"><input id="' . $id . '" type="search" name="q" placeholder="' . e(t('placeholder')) . '" aria-label="' . e(t('buscar')) . '" value="' . e($q) . '"><button>' . e(t('buscar')) . '</button></form>';
}

/** Página da matéria, em qualquer língua. $fim entra depois da fonte. */
function materia(array $a, string $secao, string $data, string $fim = ''): string
{
    $foto = foto($a);
    [$larg, $alt] = ($foto ? @getimagesize(RAIZ . '/' . $foto['src']) : null) ?: [0, 0];
    $h = "<article class='materia" . ($alt > $larg ? ' em-pe' : '') . "'><header><p class='k'><a href='$secao'>" . e(nome_categoria($a['categoria'])) . '</a></p><h1>' . e($a['titulo']) . "</h1><p class='linha'>" . e($a['resumo']) . "</p><p class='meta'><time datetime='" . date('c', strtotime($a['data'])) . "'>" . e($data) . '</time></p></header>';
    if ($foto) {
        $legenda = trim($foto['legenda'] . ($foto['credito'] !== '' ? ' ' . t('foto') . ': ' . $foto['credito'] : ''));
        $h .= "<figure><img src='" . e(url($foto['src'])) . "' alt='" . e($foto['legenda'] ?: $a['titulo']) . "' style='object-position:$foto[pos]' fetchpriority='high'>" . ($legenda !== '' ? '<figcaption>' . formatar($legenda) . '</figcaption>' : '') . '</figure>';
    }
    $h .= "<div class='corpo'>" . ($a['categoria'] === 'resumos' ? "<p class='aviso'>" . e(t('spoilers')) . '</p>' : '') . formatar($a['corpo']);
    if ($a['fonte_url']) $h .= "<p class='fonte'>" . e(t('fonte')) . ": <a href='" . e($a['fonte_url']) . "' rel='noopener'>" . e($a['fonte_nome'] ?: $a['fonte_url']) . '</a></p>';
    return "$h$fim</div></article>";
}

function rss(array $artigos, string $descricao): void
{
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?><rss version="2.0"><channel><title>Portal Dorama</title><link>' . e(site_url(na_lingua())) . '</link><description>' . e($descricao) . '</description><language>' . LINGUAS[lingua()]['html'] . '</language>';
    foreach ($artigos as $a) {
        $fim = e(site_url(caminho_artigo($a)));
        echo '<item><title>' . e($a['titulo']) . "</title><link>$fim</link><guid>$fim</guid><pubDate>" . date(DATE_RSS, strtotime($a['data'])) . '</pubDate><description>' . e($a['resumo']) . '</description></item>';
    }
    echo '</channel></rss>';
}

/** Links do rodapé com as palavras mais buscadas do país, cada uma para a notícia mais nova sobre ela. */
function assuntos(): string
{
    $h = '';
    foreach (consulta("SELECT slug,lingua,foco FROM artigos WHERE lingua=? AND foco<>'' AND publicado=1 AND data<=? GROUP BY foco ORDER BY MAX(data) DESC LIMIT 12", [lingua(), date('Y-m-d H:i:s')]) as $a)
        $h .= '<li><a href="' . e(link_artigo($a)) . '">' . e($a['foco']) . '</a></li>';
    return $h;
}

function pagina(string $titulo, string $descricao, string $conteudo, array $op = []): void
{
    $cheio = $titulo === 'Portal Dorama' ? 'Portal Dorama: ' . (lingua() === 'pt' ? 'notícias, resumos e rádio K-pop' : t('titulo')) : $op['busca'] ?? "$titulo | Portal Dorama";
    $atual = $op['atual'] ?? '';
    $item = fn(string $s, string $n) => '<a href="' . url(na_lingua($s)) . '"' . ($atual === $s ? ' aria-current="page"' : '') . '>' . $n . '</a>';
    $menu = '';
    $pt = lingua() === 'pt';
    if ($pt) {
        foreach (CATEGORIAS as $s => $c) $menu .= $item($s, $c[0]);
        $menu .= $item('guias', 'Guias') . $item('agenda', 'Agenda');
    } else $menu = $item('dramas', t('dramas')) . $item('kpop', t('kpop'));
    $menu .= $item('radio', t('radio'));
    $linguas = '';
    foreach (LINGUAS as $l => $d) $linguas .= '<a href="' . url(na_lingua('', $l)) . '" lang="' . $d['html'] . '" hreflang="' . $d['html'] . '"' . ($l === lingua() ? ' aria-current="true"' : '') . ">$d[nome]</a>";
    $simbolo = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"><rect width="48" height="48" rx="9" fill="#d3122f"/><path fill="#fff" fill-rule="evenodd" d="M13 10h10.500C32 10 37 15.500 37 24s-5 14-13.500 14H13zm7 6.200v15.600h3c4.500 0 6.800-2.700 6.800-7.800s-2.300-7.800-6.800-7.800z"/></svg>';
    $canon = site_url($op['caminho'] ?? '');
    $foto = isset($op['artigo']) ? foto($op['artigo']) : null;
    $ld = isset($op['artigo']) ? ['@context' => 'https://schema.org', '@type' => 'NewsArticle', 'inLanguage' => LINGUAS[lingua()]['html'], 'headline' => $titulo, 'description' => $descricao, 'datePublished' => date('c', strtotime($op['artigo']['data'])), 'mainEntityOfPage' => $canon, 'publisher' => ['@type' => 'Organization', 'name' => 'Portal Dorama']] + ($foto ? ['image' => site_url($foto['src'])] : []) : ($op['ld'] ?? null);
    ?><!DOCTYPE html>
<html lang="<?= LINGUAS[lingua()]['html'] ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($cheio) ?></title>
<meta name="description" content="<?= e($descricao) ?>">
<meta name="theme-color" content="#ffffff">
<link rel="canonical" href="<?= e($canon) ?>">
<?php if (!empty($op['linguas'])) foreach (['x-default' => ''] + array_combine(array_column(LINGUAS, 'html'), array_map(fn($l) => na_lingua('', $l), array_keys(LINGUAS))) as $h => $c): ?><link rel="alternate" hreflang="<?= $h ?>" href="<?= e(site_url($c)) ?>">
<?php endforeach ?><meta property="og:site_name" content="Portal Dorama">
<meta property="og:title" content="<?= e($titulo) ?>">
<meta property="og:description" content="<?= e($descricao) ?>">
<meta property="og:type" content="<?= $ld ? 'article' : 'website' ?>">
<meta property="og:url" content="<?= e($canon) ?>">
<?php if ($foto): ?><meta property="og:image" content="<?= e(site_url($foto['src'])) ?>">
<?php endif; if ($ld): ?><script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endif; ?><link rel="icon" href="data:image/svg+xml,<?= rawurlencode($simbolo) ?>">
<link rel="alternate" type="application/rss+xml" title="Portal Dorama" href="<?= url(na_lingua('rss.xml')) ?>">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@75..100,400..900&display=swap">
<link rel="stylesheet" href="<?= ativo('estilo.css') ?>">
</head>
<body>
<a class="pular" href="#conteudo"><?= e(t('pular')) ?></a>
<header class="topo">
<div class="d">
<a class="marca" href="<?= url(na_lingua()) ?>" aria-label="Portal Dorama, <?= e(mb_strtolower(t('inicio'))) ?>">Portal <b>Dorama</b></a>
<nav class="menu" aria-label="<?= e(t('principal')) ?>"><?= $menu ?></nav>
<a class="assistir" href="<?= e(dora_url($pt ? '' : lingua())) ?>" target="_blank" rel="noopener"><?= t('assistir') ?></a>
<details class="idiomas"><summary aria-label="<?= e(t('idioma') . ': ' . LINGUAS[lingua()]['nome']) ?>"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3.500 6 3.500 9s-.5 6-3.500 9c-3-3-3.500-6-3.500-9s.5-6 3.500-9z"/></svg><b><?= strtoupper(lingua()) ?></b></summary><div><?= $linguas ?></div></details>
<a class="lupa" href="<?= url(na_lingua('busca')) ?>" data-busca aria-label="<?= e(t('buscar')) ?>"><?= LUPA ?></a>
</div>
<div class="faixa" id="faixa-busca" hidden><?= form_busca() ?></div>
</header>
<main id="conteudo" class="d" tabindex="-1"><?= $conteudo ?></main>
<footer class="pe"><div class="d">
<?php if ($pt): ?><div class="pe-guias"><?php foreach (GRUPOS_GUIAS as $k => $n): ?><section><h2><?= $n ?></h2><ul><?php foreach (guias() as $s => $g) if ($g['grupo'] === $k) { ?><li><a href="<?= url("guias/$s") ?>"><?= e($g['menu']) ?></a></li><?php } ?></ul></section><?php endforeach ?>
<section><h2>Doraimando</h2><ul><?php foreach (['catalogo' => 'Catálogo de séries', 'genero/dublado' => 'Séries dubladas', 'guias/novelinhas-verticais' => 'O que são novelinhas verticais', 'guias/perguntas-frequentes' => 'Quantos episódios são grátis', 'baixar-app' => 'Baixar o app'] as $c => $n): ?><li><a href="<?= e(dora_url($c)) ?>" target="_blank" rel="noopener"><?= $n ?></a></li><?php endforeach ?></ul></section></div>
<?php elseif ($buscas = assuntos()): ?><div class="pe-guias pe-assuntos"><section><h2><?= e(t('assuntos')) ?></h2><ul><?= $buscas ?></ul></section></div>
<?php endif ?><div class="pe-fim"><span class="marca" data-admin-logo><?= $simbolo ?><span>Portal <b>Dorama</b></span></span>
<nav aria-label="<?= $pt ? 'Rodapé' : e(t('inicio')) ?>"><?= $menu ?></nav>
<p><?= e(t('rodape')) ?></p></div>
</div></footer>
<aside class="player" aria-label="<?= e(t('radio')) ?>">
<div class="radio-caixa" id="radio-caixa" hidden>
<button type="button" class="tocar" data-tocar aria-label="<?= e(t('tocar')) ?>"></button>
<div class="info"><b data-nome><?= e(t('radio_nome')) ?></b><span data-agora aria-live="polite"><?= e(t('play')) ?></span></div>
<label class="volume"><?= e(t('volume')) ?><input id="volume" type="range" min="0" max="100" value="80"></label>
</div>
<button type="button" class="radio-abre" data-abrir-radio aria-expanded="false" aria-controls="radio-caixa" aria-label="<?= e(t('abrir')) ?>"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 18V6l10-2v12"/><circle cx="6.500" cy="18" r="2.500"/><circle cx="16.500" cy="16" r="2.500"/></svg></button>
</aside>
<script>window.RADIOS=<?= json_encode(radios(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;window.TXT=<?php $txt = []; foreach (['radio_nome', 'play', 'tocar', 'pausar', 'abrir', 'fechar', 'sintonizando', 'no_ar', 'fraco', 'pausada', 'toque'] as $k) $txt[$k] = t($k); echo json_encode($txt, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<script src="<?= ativo('app.js') ?>"></script>
<script src="<?= ativo('entrar.js') ?>" defer></script>
</body>
</html><?php
}
