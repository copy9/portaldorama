<?php
require __DIR__ . '/inc/base.php';
require __DIR__ . '/inc/cenas.php';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/doraimando.php';
require __DIR__ . '/inc/hermes.php';
ir_para_oficial();
if (isset($_GET['hermes'])) { ignore_user_abort(true); http_response_code(204); hermes_no_horario(); exit; }
register_shutdown_function('hermes_apos_visita');

guias(); // Também define os grupos usados no menu e no rodapé.

$rota = trim(rawurldecode(substr(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/', strlen(BASE))), '/');
$partes = explode('/', $rota);
const PUBLICO = 'publicado=1 AND data<=:agora';
const EM_PT = "lingua='pt' AND " . PUBLICO;
$agora = [':agora' => date('Y-m-d H:i:s')];
$futuros = fn(int $n) => consulta('SELECT * FROM agenda WHERE data>=? ORDER BY data,id LIMIT ' . $n, [date('Y-m-d')]);
if ($partes[0] !== 'pt' && isset(LINGUAS[$partes[0]])) lingua($partes[0]);
$cab = fn(string $t, string $d) => "<header class='abre'><h1>" . e($t) . '</h1><p>' . e($d) . '</p></header>';

if (lingua() !== 'pt') {
    require __DIR__ . '/inc/paginas-lingua.php';
} elseif ($rota === '' || $rota === 'index.php') {
    $todos = consulta('SELECT * FROM artigos WHERE ' . EM_PT . ' ORDER BY data DESC, id LIMIT 60', $agora);
    if (!$todos) { pagina('Portal Dorama', 'Notícias de doramas', $cab('Em breve', 'As primeiras matérias estão a caminho.') . bloco_radio(), ['atual' => 'inicio']); exit; }

    // Topo: a manchete escolhida no painel, uma segunda matéria com foto e as últimas.
    $lead = current(array_filter($todos, fn($a) => $a['destaque'])) ?: $todos[0];
    $resto = array_filter($todos, fn($a) => $a['id'] !== $lead['id']);
    $outras = array_filter($resto, fn($a) => $a['tag'] !== $lead['tag'] && foto($a));
    $segunda = current($outras) ?: current($resto);
    $usadas = [$lead['id'], $segunda['id'] ?? 0];
    $h = "<div class='abertura'><article class='manchete'><a href='" . e(link_artigo($lead)) . "'>" . capa($lead, '(max-width:760px) 100vw, 820px', true) . "<p class='k'>" . e(etiqueta($lead)) . '</p><h1>' . e($lead['titulo']) . '</h1><p>' . e($lead['resumo']) . "</p></a></article><div class='lado'>";
    if ($segunda) $h .= cartao($segunda, 'segunda', '(max-width:760px) 40vw, 400px');
    if ($ult = array_slice(array_filter($resto, fn($a) => !in_array($a['id'], $usadas)), 0, 4)) {
        $h .= "<h2>Últimas</h2><ul class='ultimas'>";
        foreach ($ult as $a) $h .= "<li><a href='" . e(link_artigo($a)) . "'><h3>" . e($a['titulo']) . '</h3><span>' . e(CATEGORIAS[$a['categoria']][0] ?? '') . ', ' . quando($a['data']) . '</span></a></li>';
        $h .= '</ul>';
    }
    $h .= '</div></div>';

    $de = fn(string $c, int $n) => array_slice(array_values(array_filter($todos, fn($a) => $a['categoria'] === $c && !in_array($a['id'], $usadas))), 0, $n);
    if ($l = $de('noticias', 4)) $h .= secao('Notícias', grade($l), 'noticias', 'Ver todas');
    if ($l = $de('resumos', 3)) $h .= secao('Resumos de episódios', grade($l, 3, 'retrato'), 'resumos', 'Ver todos');

    $h .= chamada_dora('Novelinhas para ver agora', SERIES_CAPA);

    // Audiência: os números da matéria mais recente que traz o ranking.
    $ranking = current(array_filter($todos, fn($a) => stripos($a['tag'] . $a['titulo'], 'audiência') !== false && preg_match('/^:: /m', $a['corpo'])));
    $dupla = ($ag = $futuros(5)) ? secao('Agenda', lista_agenda($ag), 'agenda', 'Ver completa') : '';
    if ($ranking) {
        preg_match_all('/^:: .+$/m', $ranking['corpo'], $m);
        $dupla .= secao('Audiência na Coreia', formatar(implode("\n", array_slice($m[0], 0, 5))), 'materia/' . $ranking['slug'], 'Ler a matéria');
    }
    if ($dupla) $h .= "<div class='dupla'>$dupla</div>";
    if ($l = $de('novidades', 4)) $h .= secao('Novidades', grade($l), 'novidades', 'Ver todas');
    if ($l = $de('kpop', 2)) $h .= secao('K-pop', grade($l, 2), 'kpop');
    $h .= secao('O que assistir', lista_guias(['doramas-parecidos-com-a-imperatriz-se-casou-novamente', 'doramas-parecidos-com-beleza-verdadeira', 'novela-das-frutas', 'atores-coreanos', 'novelinhas-de-bilionario', 'doramas-de-acao']), 'guias', 'Ver todos');
    pagina('Portal Dorama', t('descricao'), $h, ['atual' => 'inicio', 'linguas' => true]);
} elseif (isset(CATEGORIAS[$rota])) {
    [$nome, $desc] = CATEGORIAS[$rota];
    $p = max(1, (int)($_GET['p'] ?? 1));
    $l = consulta('SELECT * FROM artigos WHERE categoria=:c AND ' . EM_PT . ' ORDER BY data DESC, id LIMIT 13 OFFSET ' . ($p - 1) * 12, $agora + [':c' => $rota]);
    $nav = ($p > 1 ? "<a href='" . url($rota) . '?p=' . ($p - 1) . "'>Mais recentes</a>" : '') . (count($l) > 12 ? "<a href='" . url($rota) . '?p=' . ($p + 1) . "'>Mais antigas</a>" : '');
    pagina($nome, $desc, $cab($nome, $desc) . ($l ? ($p === 1 ? cartao(array_shift($l), 'abre-lista', '(max-width:760px) 100vw, 760px') : '') . grade(array_slice($l, 0, $p === 1 ? 11 : 12), 3) : '<p>Nenhuma matéria aqui ainda.</p>') . "<p class='paginas'>$nav</p>", ['atual' => $rota, 'caminho' => $rota]);
} elseif ($partes[0] === 'materia' && count($partes) === 2 && ($a = consulta('SELECT * FROM artigos WHERE slug=:s AND ' . EM_PT, $agora + [':s' => $partes[1]])[0] ?? null)) {
    $mais = consulta('SELECT * FROM artigos WHERE id<>:id AND ' . EM_PT . ' ORDER BY categoria=:c DESC, data DESC LIMIT 3', $agora + [':id' => $a['id'], ':c' => $a['categoria']]);
    // Toda matéria, escrita à mão ou pelo Hermes, termina com séries da Doraimando e o guia do assunto.
    $gs = guia_da_materia($a);
    $g = $gs ? guias()[$gs] : null;
    $h = materia($a, url($a['categoria']), data_br($a['data']) . ', ' . date('H\\hi', strtotime($a['data'])), $g ? "<p class='leia'>Guia: <a href='" . url("guias/$gs") . "'>" . e($g['titulo']) . '</a></p>' : '') . chamada_dora(...($g['dora'] ?? ['Novelinhas para ver agora', SERIES_CAPA])) . ($mais ? secao('Continue lendo', grade($mais, 3)) : '');
    pagina($a['titulo'], $a['resumo'], $h, ['atual' => $a['categoria'], 'caminho' => 'materia/' . $a['slug'], 'artigo' => $a]);
} elseif ($rota === 'guias') {
    $h = $cab('Guias', 'Listas para escolher o próximo dorama, novelinhas para ver no celular e o significado das palavras que todo fã usa.');
    foreach (GRUPOS_GUIAS as $k => $nome) {
        $h .= secao($nome, lista_guias(array_keys(array_filter(guias(), fn($g) => $g['grupo'] === $k))));
        if ($k === 'novelinhas') $h .= chamada_dora('Novelinhas para ver agora', array_slice(SERIES_CAPA, 0, 4));
    }
    pagina('Guias de doramas e novelinhas', 'O que assistir por gênero, novelinhas verticais, frases em coreano e dicionário do K-pop.', $h, ['atual' => 'guias', 'caminho' => 'guias']);
} elseif ($partes[0] === 'guias' && count($partes) === 2 && ($g = guias()[$partes[1]] ?? null)) {
    $caminho = 'guias/' . $partes[1];
    // A chamada entra no meio do texto, entre dois subtítulos.
    $corpo = formatar($g['corpo']);
    $ps = preg_split('/(?=<h2>)/', $corpo);
    $meio = intdiv(count($ps), 2);
    $h = "<article class='materia guia'><header><p class='k'><a href='" . url('guias') . "'>Guias</a></p><h1>" . e($g['titulo']) . "</h1><p class='linha'>" . e($g['desc']) . "</p><p class='meta'>Atualizado em <time datetime='" . GUIAS_DATA . "'>" . data_br(GUIAS_DATA) . '</time></p></header>'
        . "<div class='corpo'>" . implode('', array_slice($ps, 0, $meio)) . '</div>' . chamada_dora(...$g['dora']) . "<div class='corpo'>" . implode('', array_slice($ps, $meio)) . '</div></article>'
        . secao('Veja também', lista_guias($g['mais']));
    $quem = ['@type' => 'Organization', 'name' => 'Portal Dorama', 'url' => site_url()];
    $ld = ['@context' => 'https://schema.org', '@graph' => [
        ['@type' => 'Article', 'headline' => $g['titulo'], 'description' => $g['desc'], 'datePublished' => GUIAS_DATA, 'dateModified' => GUIAS_DATA, 'mainEntityOfPage' => site_url($caminho), 'author' => $quem, 'publisher' => $quem],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'Guias', 'item' => site_url('guias')], ['@type' => 'ListItem', 'position' => 2, 'name' => $g['titulo'], 'item' => site_url($caminho)]]],
    ]];
    pagina($g['titulo'], $g['desc'], $h, ['busca' => $g['busca'], 'atual' => 'guias', 'caminho' => $caminho, 'ld' => $ld]);
} elseif ($rota === 'robots.txt') {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nDisallow: " . url('admin.php') . "\nDisallow: " . url('busca') . "\nDisallow: " . url('*/busca') . "\n\nSitemap: " . site_url('sitemap.xml') . "\n";
} elseif ($rota === 'agenda') {
    $l = $futuros(100);
    pagina('Agenda de estreias', 'Datas de estreia de doramas.', $cab('Agenda de estreias', 'Datas na Coreia. A chegada ao Brasil pode variar conforme a plataforma.') . ($l ? lista_agenda($l, true) : '<p>Nenhuma estreia marcada.</p>'), ['atual' => 'agenda', 'caminho' => 'agenda']);
} elseif ($rota === 'radio') {
    $k = consulta("SELECT * FROM artigos WHERE categoria='kpop' AND " . EM_PT . ' ORDER BY data DESC LIMIT 2', $agora);
    pagina('Rádio Dorama', 'K-pop 24 horas por dia.', bloco_radio('h1') . ($k ? secao('Para ler ouvindo', grade($k, 2), 'kpop') : ''), ['atual' => 'radio', 'caminho' => 'radio']);
} elseif ($rota === 'busca') {
    $q = trim((string)($_GET['q'] ?? ''));
    $b = '%' . addcslashes($q, '%_\\') . '%';
    $l = consulta("SELECT * FROM artigos WHERE (titulo LIKE :b ESCAPE '\\' OR resumo LIKE :b ESCAPE '\\' OR corpo LIKE :b ESCAPE '\\') AND " . EM_PT . ' ORDER BY data DESC LIMIT 40', $agora + [':b' => $b]);
    $gs = $q === '' ? [] : array_slice(array_keys(array_filter(guias(), fn($g) => mb_stripos($g['titulo'] . ' ' . $g['busca'] . ' ' . $g['desc'] . ' ' . implode(' ', $g['termos']) . ' ' . $g['corpo'], $q) !== false)), 0, 6);
    pagina('Busca', 'Busca no Portal Dorama', $cab($q === '' ? 'Todas as matérias' : "Busca por “{$q}”", count($l) === 1 ? '1 matéria encontrada' : count($l) . ' matérias encontradas') . form_busca($q, 'q2') . ($l ? grade($l, 3) : '') . ($gs ? secao('Guias', lista_guias($gs)) : '') . (!$l && !$gs ? chamada_dora('Procurando algo para assistir?', array_slice(SERIES_CAPA, 0, 4)) : ''), ['caminho' => 'busca']);
} elseif ($rota === 'rss.xml') {
    rss(consulta('SELECT * FROM artigos WHERE ' . EM_PT . ' ORDER BY data DESC LIMIT 30', $agora), t('descricao'));
} elseif ($rota === 'sitemap.xml') {
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach (['', ...array_keys(CATEGORIAS), 'guias', 'agenda', 'radio'] as $c) echo '<url><loc>' . e(site_url($c)) . '</loc></url>';
    foreach (array_keys(LINGUAS) as $l) if ($l !== 'pt') foreach (['', 'dramas', 'kpop', 'radio'] as $c) echo '<url><loc>' . e(site_url(na_lingua($c, $l))) . '</loc></url>';
    foreach (array_keys(guias()) as $s) echo '<url><loc>' . e(site_url("guias/$s")) . '</loc><lastmod>' . GUIAS_DATA . '</lastmod></url>';
    foreach (consulta('SELECT slug,lingua,data FROM artigos WHERE ' . PUBLICO . ' ORDER BY data DESC LIMIT 20000', $agora) as $a) echo '<url><loc>' . e(site_url(caminho_artigo($a))) . '</loc><lastmod>' . date('Y-m-d', strtotime($a['data'])) . '</lastmod></url>';
    echo '</urlset>';
} else {
    http_response_code(404);
    pagina('Página não encontrada', 'Página não encontrada', $cab('Página não encontrada', 'O endereço mudou ou a matéria saiu do ar.') . bloco_radio());
}
