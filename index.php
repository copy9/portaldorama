<?php
require __DIR__ . '/inc/base.php';
require __DIR__ . '/inc/cenas.php';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/hermes.php';
if (isset($_GET['hermes'])) { ignore_user_abort(true); http_response_code(204); hermes_no_horario(); exit; }
register_shutdown_function('hermes_apos_visita');

$rota = trim(rawurldecode(substr(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/', strlen(BASE))), '/');
$partes = explode('/', $rota);
const PUBLICO = 'publicado=1 AND data<=:agora';
$agora = [':agora' => date('Y-m-d H:i:s')];
$futuros = fn(int $n) => consulta('SELECT * FROM agenda WHERE data>=? ORDER BY data,id LIMIT ' . $n, [date('Y-m-d')]);
$cab = fn(string $t, string $d) => "<section class='abre'><h1>" . e($t) . '</h1><p>' . e($d) . '</p></section>';
$grade = fn(array $l) => "<div class='grade'>" . implode('', array_map('cartao', $l)) . '</div>';
$titulo = fn(string $t, string $link = '', string $extra = '') => "<div class='cabeca'><h2>$t</h2><div>" . ($link ? "<a class='mais' href='" . url($link) . "'>Ver tudo</a>" : '') . "$extra</div></div>";

if ($rota === '' || $rota === 'index.php') {
    $todos = consulta('SELECT * FROM artigos WHERE ' . PUBLICO . ' ORDER BY data DESC, id LIMIT 60', $agora);
    if (!$todos) { pagina('Portal Dorama', 'Notícias de doramas', $cab('Em breve', 'As primeiras matérias estão a caminho.') . bloco_radio(), ['atual' => 'inicio']); exit; }

    // Vitrine: a manchete escolhida no painel e a mais nova de cada outra categoria.
    $vitrine = [current(array_filter($todos, fn($a) => $a['destaque'])) ?: $todos[0]];
    foreach (['kpop', 'resumos', 'noticias', 'novidades'] as $c) foreach ($todos as $a)
        if ($a['categoria'] === $c && $c !== $vitrine[0]['categoria'] && $a['tag'] !== $vitrine[0]['tag']) { $vitrine[] = $a; break; }
    $h = "<section class='vitrine' aria-label='Destaques'><div class='palcos' id='vitrine'>";
    foreach ($vitrine as $i => $a) {
        $t = $i ? 'h2' : 'h1';
        $h .= "<article class='slide " . cor($a) . ($a['imagem'] ? ' comfoto' : '') . "'><a href='" . e(link_artigo($a)) . "'>" . capa($a) . "<div class='texto'><span class='pilula'>" . e(CATEGORIAS[$a['categoria']][0]) . "</span><$t>" . e($a['titulo']) . "</$t><p>" . e($a['resumo']) . "</p><span class='botao'>Ler agora " . icone('seta') . '</span></div></a></article>';
    }
    $h .= "</div><div class='pontos'>" . implode('', array_map(fn($i) => "<button type='button' data-slide='$i' aria-label='Destaque " . ($i + 1) . "'></button>", array_keys($vitrine))) . '</div></section>';

    $vistos = [];
    $h .= "<section class='secao'><h2 class='so'>Em alta</h2><div class='historias'>";
    foreach ($todos as $a) {
        if (isset($vistos[$a['tag']]) || $a['tag'] === '' || count($vistos) >= 12) continue;
        $vistos[$a['tag']] = 1;
        $h .= "<a href='" . e(link_artigo($a)) . "'><span class='anel'><span class='" . cor($a) . "'>" . capa($a) . '</span></span>' . e($a['tag']) . '</a>';
    }
    $h .= '</div></section>';

    $de = fn(string $c, int $n) => array_slice(array_values(array_filter($todos, fn($a) => $a['categoria'] === $c)), 0, $n);
    if ($l = $de('noticias', 3)) $h .= "<section class='secao'>" . $titulo('Notícias', 'noticias') . "<div class='bento b" . count($l) . "'>" . implode('', array_map('cartao', $l)) . '</div></section>';
    if ($l = $de('resumos', 8)) $h .= "<section class='secao'>" . $titulo('Perdeu o episódio?', 'resumos', setas('t-resumos')) . trilho('t-resumos', implode('', array_map(fn($a) => cartao($a, 'poster'), $l))) . '</section>';
    $h .= bloco_radio();
    if ($ag = $futuros(8)) $h .= "<section class='secao'>" . $titulo('Marca na agenda', 'agenda', setas('t-agenda')) . "<ul class='trilho' id='t-agenda'>" . ingressos($ag) . '</ul></section>';
    if ($l = array_filter($de('novidades', 9), fn($a) => $a['id'] !== $vitrine[0]['id'])) $h .= "<section class='secao'>" . $titulo('Vem aí', 'novidades', setas('t-novidades')) . trilho('t-novidades', implode('', array_map(fn($a) => cartao($a, 'largo'), $l))) . '</section>';
    if ($l = $de('kpop', 2)) $h .= "<section class='secao'>" . $titulo('K-pop', 'kpop') . "<div class='dupla'>" . implode('', array_map('cartao', $l)) . '</div></section>';
    pagina('Portal Dorama', 'Notícias, novidades e resumos de doramas, com rádio K-pop ao vivo.', $h, ['atual' => 'inicio']);
} elseif (isset(CATEGORIAS[$rota])) {
    [$nome, $desc] = CATEGORIAS[$rota];
    $p = max(1, (int)($_GET['p'] ?? 1));
    $l = consulta('SELECT * FROM artigos WHERE categoria=:c AND ' . PUBLICO . ' ORDER BY data DESC, id LIMIT 13 OFFSET ' . ($p - 1) * 12, $agora + [':c' => $rota]);
    $nav = ($p > 1 ? "<a href='" . url($rota) . '?p=' . ($p - 1) . "'>Mais recentes</a>" : '') . (count($l) > 12 ? "<a href='" . url($rota) . '?p=' . ($p + 1) . "'>Mais antigas</a>" : '');
    pagina($nome, $desc, $cab($nome, $desc) . "<section class='secao'>" . ($l ? $grade(array_slice($l, 0, 12)) : '<p>Nenhuma matéria aqui ainda.</p>') . "<p class='paginas'>$nav</p></section>", ['atual' => $rota, 'caminho' => $rota]);
} elseif ($partes[0] === 'materia' && count($partes) === 2 && ($a = consulta('SELECT * FROM artigos WHERE slug=:s AND ' . PUBLICO, $agora + [':s' => $partes[1]])[0] ?? null)) {
    $mais = consulta('SELECT * FROM artigos WHERE id<>:id AND ' . PUBLICO . ' ORDER BY categoria=:c DESC, data DESC LIMIT 3', $agora + [':id' => $a['id'], ':c' => $a['categoria']]);
    $h = "<article class='materia'><header class='capa-materia " . cor($a) . ($a['imagem'] ? ' comfoto' : '') . "'>" . capa($a) . "<div class='texto'><p class='meta'><a class='pilula' href='" . url($a['categoria']) . "'>" . e(CATEGORIAS[$a['categoria']][0] ?? '') . '</a> ' . data_br($a['data']) . '</p><h1>' . e($a['titulo']) . '</h1><p>' . e($a['resumo']) . "</p></div></header><div class='corpo'>";
    if ($a['categoria'] === 'resumos') $h .= "<p class='aviso'>Contém spoilers dos episódios</p>";
    $h .= formatar($a['corpo']);
    if ($a['imagem'] && ($a['credito'] ?? '') !== '') $h .= formatar('Foto: ' . $a['credito']);
    if ($a['fonte_url']) $h .= "<p class='fonte'>Fonte: <a href='" . e($a['fonte_url']) . "' rel='noopener'>" . e($a['fonte_nome'] ?: $a['fonte_url']) . '</a></p>';
    $h .= "</div></article><section class='secao'>" . $titulo('Continue lendo') . $grade($mais) . '</section>';
    pagina($a['titulo'], $a['resumo'], $h, ['atual' => $a['categoria'], 'caminho' => 'materia/' . $a['slug'], 'artigo' => $a]);
} elseif ($rota === 'agenda') {
    $l = $futuros(100);
    pagina('Agenda de estreias', 'Datas de estreia de doramas.', $cab('Agenda de estreias', 'Datas na Coreia. A chegada ao Brasil pode variar conforme a plataforma.') . "<section class='secao'>" . ($l ? "<ul class='grade'>" . ingressos($l) . '</ul>' : '<p>Nenhuma estreia marcada.</p>') . '</section>', ['atual' => 'agenda', 'caminho' => 'agenda']);
} elseif ($rota === 'radio') {
    $k = consulta("SELECT * FROM artigos WHERE categoria='kpop' AND " . PUBLICO . ' ORDER BY data DESC LIMIT 2', $agora);
    pagina('Rádio Dorama', 'K-pop 24 horas por dia.', bloco_radio('h1') . "<section class='secao'>" . $titulo('Para ler ouvindo') . "<div class='dupla'>" . implode('', array_map('cartao', $k)) . '</div></section>', ['atual' => 'radio', 'caminho' => 'radio']);
} elseif ($rota === 'busca') {
    $q = trim((string)($_GET['q'] ?? ''));
    $b = '%' . addcslashes($q, '%_\\') . '%';
    $l = consulta("SELECT * FROM artigos WHERE (titulo LIKE :b ESCAPE '\\' OR resumo LIKE :b ESCAPE '\\' OR corpo LIKE :b ESCAPE '\\') AND " . PUBLICO . ' ORDER BY data DESC LIMIT 40', $agora + [':b' => $b]);
    pagina('Busca', 'Busca no Portal Dorama', $cab($q === '' ? 'Todas as matérias' : "Busca por “{$q}”", count($l) === 1 ? '1 matéria encontrada' : count($l) . ' matérias encontradas') . "<section class='secao'>" . $grade($l) . '</section>', ['q' => $q, 'caminho' => 'busca']);
} elseif ($rota === 'rss.xml' || $rota === 'sitemap.xml') {
    header('Content-Type: application/xml; charset=utf-8');
    $l = consulta('SELECT * FROM artigos WHERE ' . PUBLICO . ' ORDER BY data DESC LIMIT ' . ($rota === 'rss.xml' ? 30 : 5000), $agora);
    echo '<?xml version="1.0" encoding="UTF-8"?>';
    if ($rota === 'rss.xml') {
        echo '<rss version="2.0"><channel><title>Portal Dorama</title><link>' . e(site_url()) . '</link><description>Notícias, novidades e resumos de doramas</description><language>pt-br</language>';
        foreach ($l as $a) echo '<item><title>' . e($a['titulo']) . '</title><link>' . e(site_url('materia/' . $a['slug'])) . '</link><guid>' . e(site_url('materia/' . $a['slug'])) . '</guid><pubDate>' . date(DATE_RSS, strtotime($a['data'])) . '</pubDate><description>' . e($a['resumo']) . '</description></item>';
        echo '</channel></rss>';
    } else {
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach (['', ...array_keys(CATEGORIAS), 'agenda', 'radio'] as $c) echo '<url><loc>' . e(site_url($c)) . '</loc></url>';
        foreach ($l as $a) echo '<url><loc>' . e(site_url('materia/' . $a['slug'])) . '</loc><lastmod>' . date('Y-m-d', strtotime($a['data'])) . '</lastmod></url>';
        echo '</urlset>';
    }
} else {
    http_response_code(404);
    pagina('Página não encontrada', 'Página não encontrada', $cab('Página não encontrada', 'O endereço mudou ou a matéria saiu do ar.') . bloco_radio());
}
