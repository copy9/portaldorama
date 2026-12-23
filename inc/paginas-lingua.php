<?php
/** Páginas das outras línguas: /en, /en/dramas, /en/kpop, /en/radio, /en/busca, /en/rss.xml e /en/{notícia}. Usa $rota, $partes, $agora e $cab de index.php. */
$l = lingua();
$onde = 'lingua=:l AND ' . PUBLICO;
$v = $agora + [':l' => $l];
$sub = implode('/', array_slice($partes, 1));

if ($sub === '') {
    $todas = consulta("SELECT * FROM artigos WHERE $onde ORDER BY destaque DESC, data DESC, id LIMIT 40", $v);
    $op = ['atual' => '', 'caminho' => $l, 'linguas' => true];
    if (!$todas) { pagina('Portal Dorama', t('descricao'), $cab('Portal Dorama', t('vazio')) . chamada_lingua() . bloco_radio(), $op); return; }
    $lead = array_shift($todas);
    $h = "<div class='abertura'><article class='manchete'><a href='" . e(link_artigo($lead)) . "'>" . capa($lead, '(max-width:760px) 100vw, 820px', true) . "<p class='k'>" . e(etiqueta($lead)) . '</p><h1>' . e($lead['titulo']) . '</h1><p>' . e($lead['resumo']) . "</p></a></article><div class='lado'>";
    if ($segunda = array_shift($todas)) $h .= cartao($segunda, 'segunda', '(max-width:760px) 40vw, 400px');
    if ($ult = array_splice($todas, 0, 4)) {
        $h .= '<h2>' . e(t('ultimas')) . "</h2><ul class='ultimas'>";
        foreach ($ult as $a) $h .= "<li><a href='" . e(link_artigo($a)) . "'><h3>" . e($a['titulo']) . '</h3><span>' . e(nome_categoria($a['categoria']) . ' · ' . data_local($a['data'])) . '</span></a></li>';
        $h .= '</ul>';
    }
    $h .= '</div></div>' . chamada_lingua();
    foreach (['dramas' => false, 'kpop' => true] as $k => $pop)
        if ($g = array_slice(array_values(array_filter($todas, fn($a) => ($a['categoria'] === 'kpop') === $pop)), 0, 4)) $h .= secao(e(t($k)), grade($g), "$l/$k", e(t('ver_tudo')));
    pagina('Portal Dorama', t('descricao'), $h . bloco_radio(), $op);
} elseif ($sub === 'dramas' || $sub === 'kpop') {
    $p = max(1, (int)($_GET['p'] ?? 1));
    $lista = consulta("SELECT * FROM artigos WHERE $onde AND categoria" . ($sub === 'kpop' ? '=' : '<>') . "'kpop' ORDER BY data DESC, id LIMIT 13 OFFSET " . ($p - 1) * 12, $v);
    $ir = fn(int $n, string $k) => "<a href='" . url("$l/$sub?p=$n") . "'>" . e(t($k)) . '</a>';
    $nav = ($p > 1 ? $ir($p - 1, 'recentes') : '') . (count($lista) > 12 ? $ir($p + 1, 'antigas') : '');
    pagina(t($sub), t($sub . '_desc'), $cab(t($sub), t($sub . '_desc')) . ($lista ? grade(array_slice($lista, 0, 12), 3) : '<p>' . e(t('vazio')) . '</p>') . "<p class='paginas'>$nav</p>" . chamada_lingua(), ['busca' => t($sub) . ': ' . rtrim(t($sub . '_desc'), '.。') . ' | Portal Dorama', 'atual' => $sub, 'caminho' => "$l/$sub"]);
} elseif ($sub === 'radio') {
    $k = consulta("SELECT * FROM artigos WHERE $onde AND categoria='kpop' ORDER BY data DESC LIMIT 2", $v);
    pagina(t('radio_nome'), t('radio_desc'), bloco_radio('h1') . ($k ? secao(e(t('continue')), grade($k, 2)) : ''), ['busca' => t('radio_nome') . ': ' . rtrim(t('radio_desc'), '.。') . ' | Portal Dorama', 'atual' => 'radio', 'caminho' => "$l/radio"]);
} elseif ($sub === 'busca') {
    $q = trim(is_string($_GET['q'] ?? null) ? $_GET['q'] : '');
    $lista = consulta("SELECT * FROM artigos WHERE $onde AND (titulo LIKE :b ESCAPE '\\' OR resumo LIKE :b ESCAPE '\\' OR corpo LIKE :b ESCAPE '\\') ORDER BY data DESC LIMIT 40", $v + [':b' => '%' . addcslashes($q, '%_\\') . '%']);
    pagina(t('buscar'), t('descricao'), $cab($q === '' ? t('ultimas') : t('busca_por', $q), $lista ? t('resultados', count($lista)) : t('nada')) . form_busca($q, 'q2') . ($lista ? grade($lista, 3) : chamada_lingua()), ['caminho' => "$l/busca"]);
} elseif ($sub === 'rss.xml') {
    rss(consulta("SELECT * FROM artigos WHERE $onde ORDER BY data DESC LIMIT 30", $v), t('descricao'));
} elseif (count($partes) === 2 && ($a = consulta("SELECT * FROM artigos WHERE slug=:s AND $onde", $v + [':s' => $sub])[0] ?? null)) {
    $outras = consulta("SELECT * FROM artigos WHERE id<>:id AND $onde ORDER BY categoria=:c DESC, data DESC LIMIT 12", $v + [':id' => $a['id'], ':c' => $a['categoria']]);
    $secao = $a['categoria'] === 'kpop' ? 'kpop' : 'dramas';
    pagina($a['titulo'], $a['resumo'], pagina_materia($a, url("$l/$secao"), data_local($a['data']), $outras, [t('dora_titulo'), array_keys(SERIES_LINGUAS[$l === 'es' ? 'es' : 'en'])]), ['atual' => $secao, 'caminho' => caminho_artigo($a), 'artigo' => $a]);
} else {
    http_response_code(404);
    pagina(t('nf'), t('nf_desc'), $cab(t('nf'), t('nf_desc')) . chamada_lingua());
}
