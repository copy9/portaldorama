<?php
require __DIR__ . '/inc/base.php';
require __DIR__ . '/inc/cenas.php';
require __DIR__ . '/inc/layout.php';

$rota = trim(rawurldecode(substr(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/', strlen(BASE))), '/');
$partes = explode('/', $rota);
const PUBLICO = 'publicado=1 AND data<=:agora';
$agora = [':agora' => date('Y-m-d H:i:s')];
$futuros = fn(int $n) => consulta('SELECT * FROM agenda WHERE data>=? ORDER BY data,id LIMIT ' . $n, [date('Y-m-d')]);
$cab = fn(string $t, string $d) => "<section class='faixa abre'><div class='dentro'><h1>" . e($t) . '</h1><p>' . e($d) . '</p></div></section>';
$grade = fn(array $l) => "<div class='grade'>" . implode('', array_map('cartao', $l)) . '</div>';

if ($rota === '' || $rota === 'index.php') {
    $todos = consulta('SELECT * FROM artigos WHERE ' . PUBLICO . ' ORDER BY data DESC, id LIMIT 60', $agora);
    if (!$todos) { pagina('Portal Dorama', 'Notícias de doramas', $cab('Em breve', 'As primeiras matérias estão a caminho.') . bloco_radio()); exit; }
    $dest = current(array_filter($todos, fn($a) => $a['destaque'])) ?: $todos[0];
    $resto = array_filter($todos, fn($a) => $a['id'] !== $dest['id']);
    $de = fn(string $c, int $n) => array_slice(array_values(array_filter($resto, fn($a) => $a['categoria'] === $c)), 0, $n);
    $sec = function (string $c, int $n, string $classe = '') use ($de) {
        $l = $de($c, $n);
        return $l ? "<section class='faixa $classe'><div class='dentro'><div class='cabeca'><h2>" . CATEGORIAS[$c][0] . "</h2><a href='" . url($c) . "'>Ver tudo</a></div><div class='grade g" . count($l) . "'>" . implode('', array_map('cartao', $l)) . '</div></div></section>' : '';
    };
    $h = "<section class='manchete'><a href='" . e(link_artigo($dest)) . "'>" . capa($dest) . "<div class='dentro'><div class='texto'><p class='meta'><b>" . e(CATEGORIAS[$dest['categoria']][0]) . '</b> ' . data_br($dest['data']) . '</p><h1>' . e($dest['titulo']) . '</h1><p>' . e($dest['resumo']) . '</p></div></div></a></section>';
    $h .= $sec('noticias', 3) . bloco_radio() . $sec('resumos', 3);
    if ($ag = $futuros(5)) $h .= "<section class='faixa manteiga'><div class='dentro'><div class='cabeca'><h2>Agenda de estreias</h2><a href='" . url('agenda') . "'>Ver tudo</a></div>" . linhas_agenda($ag) . '</div></section>';
    $h .= $sec('novidades', 3) . $sec('kpop', 2, 'rosa');
    pagina('Portal Dorama', 'Notícias, novidades e resumos de doramas, com rádio K-pop ao vivo.', $h);
} elseif (isset(CATEGORIAS[$rota])) {
    [$nome, $desc] = CATEGORIAS[$rota];
    $p = max(1, (int)($_GET['p'] ?? 1));
    $l = consulta('SELECT * FROM artigos WHERE categoria=:c AND ' . PUBLICO . ' ORDER BY data DESC, id LIMIT 13 OFFSET ' . ($p - 1) * 12, $agora + [':c' => $rota]);
    $nav = ($p > 1 ? "<a href='" . url($rota) . '?p=' . ($p - 1) . "'>Mais recentes</a>" : '') . (count($l) > 12 ? "<a href='" . url($rota) . '?p=' . ($p + 1) . "'>Mais antigas</a>" : '');
    pagina($nome, $desc, $cab($nome, $desc) . "<section class='faixa'><div class='dentro'>" . ($l ? $grade(array_slice($l, 0, 12)) : '<p>Nenhuma matéria aqui ainda.</p>') . "<p class='paginas'>$nav</p></div></section>", ['atual' => $rota, 'caminho' => $rota]);
} elseif ($partes[0] === 'materia' && count($partes) === 2 && ($a = consulta('SELECT * FROM artigos WHERE slug=:s AND ' . PUBLICO, $agora + [':s' => $partes[1]])[0] ?? null)) {
    $mais = consulta('SELECT * FROM artigos WHERE id<>:id AND ' . PUBLICO . ' ORDER BY categoria=:c DESC, data DESC LIMIT 3', $agora + [':id' => $a['id'], ':c' => $a['categoria']]);
    $h = "<article class='materia'><div class='faixa abre'><div class='dentro'><p class='meta'><a href='" . url($a['categoria']) . "'>" . e(CATEGORIAS[$a['categoria']][0] ?? '') . '</a> ' . data_br($a['data']) . '</p><h1>' . e($a['titulo']) . '</h1><p>' . e($a['resumo']) . "</p></div></div><div class='foto'>" . capa($a) . "</div><div class='corpo'>";
    if ($a['categoria'] === 'resumos') $h .= "<p class='aviso'>Este texto conta o que acontece nos episódios.</p>";
    $h .= formatar($a['corpo']);
    if ($a['fonte_url']) $h .= "<p class='fonte'>Fonte: <a href='" . e($a['fonte_url']) . "' rel='noopener'>" . e($a['fonte_nome'] ?: $a['fonte_url']) . '</a></p>';
    $h .= "</div></article><section class='faixa manteiga'><div class='dentro'><div class='cabeca'><h2>Leia também</h2></div>" . $grade($mais) . '</div></section>';
    pagina($a['titulo'], $a['resumo'], $h, ['atual' => $a['categoria'], 'caminho' => 'materia/' . $a['slug'], 'artigo' => $a]);
} elseif ($rota === 'agenda') {
    $l = $futuros(100);
    pagina('Agenda de estreias', 'Datas de estreia de doramas.', $cab('Agenda de estreias', 'Datas na Coreia. A chegada ao Brasil pode variar conforme a plataforma.') . "<section class='faixa manteiga'><div class='dentro'>" . ($l ? linhas_agenda($l) : '<p>Nenhuma estreia marcada.</p>') . '</div></section>', ['atual' => 'agenda', 'caminho' => 'agenda']);
} elseif ($rota === 'radio') {
    $k = consulta("SELECT * FROM artigos WHERE categoria='kpop' AND " . PUBLICO . ' ORDER BY data DESC LIMIT 3', $agora);
    pagina('Rádio Dorama', 'K-pop 24 horas por dia.', bloco_radio('h1') . "<section class='faixa'><div class='dentro'><div class='cabeca'><h2>Para ler ouvindo</h2></div><div class='grade g" . count($k) . "'>" . implode('', array_map('cartao', $k)) . '</div></div></section>', ['atual' => 'radio', 'caminho' => 'radio']);
} elseif ($rota === 'busca') {
    $q = trim((string)($_GET['q'] ?? ''));
    $b = '%' . addcslashes($q, '%_\\') . '%';
    $l = consulta("SELECT * FROM artigos WHERE (titulo LIKE :b ESCAPE '\\' OR resumo LIKE :b ESCAPE '\\' OR corpo LIKE :b ESCAPE '\\') AND " . PUBLICO . ' ORDER BY data DESC LIMIT 40', $agora + [':b' => $b]);
    pagina('Busca', 'Busca no Portal Dorama', $cab($q === '' ? 'Todas as matérias' : "Busca por “{$q}”", count($l) === 1 ? '1 matéria encontrada' : count($l) . ' matérias encontradas') . "<section class='faixa'><div class='dentro'>" . $grade($l) . '</div></section>', ['q' => $q, 'caminho' => 'busca']);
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
