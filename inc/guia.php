<?php
/** Páginas de texto: os guias (textos em inc/guias.php) e as matérias. */

/**
 * Capa de cada guia. Foto: [arquivo em img/fotos/, posição, legenda]. Palavra: [em destaque, as outras], para os guias de língua e país.
 * Cartazes: [2, 3] são a posição de duas das séries indicadas no próprio guia. Quem não está aqui usa as duas primeiras.
 */
const GUIAS_CAPA = [
    'doramas-para-chorar' => ['perfect-crown', '50% 14%', 'IU, de Se a Vida Te Der Tangerinas e My Mister, em abril de 2026.'],
    'doramas-de-vinganca' => ['song-hye-kyo', '60% 20%', 'Song Hye Kyo, protagonista de A Lição, em dezembro de 2026.'],
    'doramas-de-viagem-no-tempo' => ['lee-je-hoon', '50% 26%', 'Lee Je Hoon, de Signal, em 2023.'],
    'doramas-medicos' => ['jung-kyung-ho', '50% 15%', 'Jung Kyung Ho, de Hospital Playlist, em 2021.'],
    'doramas-comedia-romantica' => ['kim-seon-ho', '50% 15%', 'Kim Seon Ho, de Hometown Cha-Cha-Cha, em 2026.'],
    'doramas-com-idols-de-kpop' => ['suzy', '50% 18%', 'Suzy, que começou no grupo miss A, em março de 2026.'],
    'atores-coreanos' => ['tantara-elenco', '50% 60%', 'Gong Yoo, no centro, com o elenco de Tantara, em dezembro de 2026.'],
    'dicionario-do-kpop' => ['bts-madri3', '50% 60%', 'Show do BTS em Madri, em junho de 2026.'],
    'grupos-de-kpop-mais-ouvidos' => ['bts', '50% 40%', 'BTS no show da final da Copa do Mundo, em julho de 2026.'],
    'oppa-unnie-hyung-noona' => ['오빠', '언니 형 누나'],
    'frases-em-coreano-dos-doramas' => ['사랑해', '진짜? 대박 화이팅'],
    'doramas-japoneses' => ['ドラマ', '日本'],
    'doramas-tailandeses' => ['ละคร', 'ไทย'],
    'doramas-curtos' => [1, 3],
    'doramas-com-ceo' => [1, 2],
    'doramas-parecidos-com-pousando-no-amor' => [0, 2],
    'doramas-de-epoca' => [0, 3],
    'doramas-escolares' => [1, 3],
    'doramas-de-acao' => [0, 3],
    'doramas-parecidos-com-beleza-verdadeira' => [0, 2],
    'doramas-parecidos-com-a-imperatriz-se-casou-novamente' => [0, 3],
    'doramas-de-terror' => [1, 2],
    'doramas-2027' => [2, 3],
    'novelinhas-de-bilionario' => [2, 3],
    'novelinhas-de-mafia' => [1, 3],
    'novelinhas-dubladas' => [0, 3],
    'novela-das-frutas' => [0, 2],
];

/** A imagem do guia: foto, palavra ou dois cartazes lado a lado. */
function arte_guia(string $slug, array $g, bool $topo = false): string
{
    $c = GUIAS_CAPA[$slug] ?? null;
    $carga = $topo ? " fetchpriority='high'" : " loading='lazy'";
    if ($c && count($c) === 3) {
        $src = fn(string $fim) => e(url("img/fotos/$c[0]$fim.jpg"));
        return "<div class='arte'><img src='{$src('')}' srcset='{$src('-p')} 640w, {$src('')} 1280w' sizes='" . ($topo ? '(max-width:760px) 100vw, 600px' : '(max-width:760px) 100vw, 400px') . "' alt='" . ($topo ? e($c[2]) : '') . "' style='object-position:$c[1]'$carga></div>";
    }
    if ($c && is_string($c[0])) return "<div class='arte palavra' aria-hidden='true'><b>$c[0]</b><span>$c[1]</span></div>";
    $h = '';
    foreach ($c ?? [0, 1] as $i) $h .= "<img src='" . e(url("img/series/{$g['dora'][1][$i]}.webp")) . "' width='450' height='600' alt=''$carga>";
    return "<div class='arte par'>$h</div>";
}

/** Guias em cartões com imagem. */
function lista_guias(array $slugs, string $h = 'h3'): string
{
    $r = '';
    foreach ($slugs as $s) if ($g = guias()[$s] ?? null) $r .= "<li><a href='" . url("guias/$s") . "'>" . arte_guia($s, $g) . "<div><$h>" . e($g['titulo']) . "</$h><p>" . e($g['desc']) . '</p></div></a></li>';
    return "<ul class='guias'>$r</ul>";
}

/**
 * Arruma as listas do texto: classificação ("1º Nome"), nome e valor ("Ingresso A: 25,00") e cartões (nome em negrito, dados entre parênteses, descrição).
 * Outras listas ficam como estão.
 */
function fichas(string $html): string
{
    return preg_replace_callback('~<ul><li>(.*?)</li></ul>~s', function ($m) {
        $itens = explode('</li><li>', $m[1]);
        $lista = fn(string $classe, array $l) => "<ul class='$classe'><li>" . implode('</li><li>', $l) . '</li></ul>';
        $todos = fn(callable $f) => in_array(null, $l = array_map($f, $itens), true) ? null : $l;
        if ($l = $todos(fn($i) => preg_match('~^(\d+)º <strong>([^<]*)</strong>$~', $i, $x) ? "<i>$x[1]</i><strong>$x[2]</strong>" : null)) return $lista('rank', $l);
        if (count($itens) > 1 && ($l = $todos(fn($i) => preg_match('~^(<strong>[^<]+</strong>|[^:：<]{2,60})[:：]\s*([^<]{1,24})$~u', $i, $x) && preg_match('/\d/', $x[2]) ? "<span>" . strip_tags($x[1]) . "</span><b>$x[2]</b>" : null))) return $lista('valores', $l);
        $l = $todos(function ($i) {
            if (!str_starts_with($i, '<strong>')) return null;
            // O nome vai até o primeiro ":" ou "," fora do negrito e dos parênteses. Sem eles, vale só o negrito.
            preg_match('~^((?:<strong>.*?</strong>|[(（][^)）]*[)）]|[^:：,，(（<])+)(?:[:：,，]\s*)?(.*)$~su', $i, $p);
            [, $nome, $txt] = $p;
            if ($txt === '' && preg_match('~^(<strong>.*?</strong>(?:\s*[(（][^)）]*[)）])?+)\s+(\S.*)$~su', $i, $p)) [, $nome, $txt] = $p;
            $info = preg_match('~^(.*?)\s*[(（]([^()（）]*)[)）]\s*$~su', $nome, $x) ? $x[2] : '';
            if ($info !== '') $nome = $x[1];
            $txt = preg_replace_callback('~^((?:<[^>]+>)*)(\p{Ll})~u', fn($x) => $x[1] . mb_strtoupper($x[2]), $txt);
            return '<h3>' . strip_tags($nome, '<a>') . '</h3>' . ($info !== '' ? "<small>$info</small>" : '') . ($txt !== '' ? "<p>$txt</p>" : '');
        });
        return $l ? $lista('fichas', $l) : $m[0];
    }, $html);
}

/** Dia e mês, e número de episódios, como aparecem nas dez línguas. */
const DIA_MES = '~\b\d{1,2} de [a-zç]{4,10}\b|\b(?:January|February|March|April|May|June|July|August|September|October|November|December|Enero|Pebrero|Marso|Abril|Mayo|Hunyo|Hulyo|Agosto|Setyembre|Oktubre|Nobyembre|Disyembre) \d{1,2}\b|\b\d{1,2} (?:Januari|Februari|Mac|Maret|April|Mei|Jun[ie]?|Jul[iy]?|Julai|Ogos|Agustus|September|Oktober|November|Disember|Desember)\b|\b\d{1,2}/\d{1,2}\b|\d{1,2} (?:มกราคม|กุมภาพันธ์|มีนาคม|เมษายน|พฤษภาคม|มิถุนายน|กรกฎาคม|สิงหาคม|กันยายน|ตุลาคม|พฤศจิกายน|ธันวาคม)|\d{1,2}月\d{1,2}日~u';
const EPISODIOS = '~\b\d+[ -](?:epis[óo]dios|episodes?|episod|tập)\b|\d+ ตอน|\d+集|全?\d+話~u';

/** Parágrafo que começa pelo nome de uma série e diz quantos episódios ela tem vira cartão, com a data e os episódios em destaque. */
function obras(string $html): string
{
    return preg_replace_callback('~<p>(<strong>.*?)</p>~s', function ($m) {
        $t = strip_tags($m[1]);
        if (!preg_match(EPISODIOS, $t, $n)) return $m[0];
        return "<div class='obra'><p>$m[1]</p><p class='dados'>" . (preg_match(DIA_MES, $t, $d) ? "<span>$d[0]</span>" : '') . "<span>$n[0]</span></p></div>";
    }, $html);
}

/**
 * Página de texto, usada pelos guias e pelas matérias: título e imagem no alto, texto à esquerda, índice e $lateral à direita, séries da Doraimando no meio.
 * $p: classe, secao [endereço, nome], titulo, resumo, data [ISO, texto], figura, corpo, rotulo (do índice), lateral, series (HTML), fim.
 */
function pagina_texto(array $p): string
{
    // Cada subtítulo ganha um endereço, para o índice.
    $indice = [];
    $corpo = preg_replace_callback('~<h2>(.*?)</h2>~s', function ($m) use (&$indice) {
        $nome = strip_tags($m[1]);
        $id = criar_slug($nome);
        if ($id === 'artigo' || isset($indice[$id])) $id = 'parte-' . (count($indice) + 1);
        $indice[$id] = $nome;
        return "<h2 id='$id'>$m[1]</h2>";
    }, $p['corpo']);
    // As séries entram no meio do texto, entre dois subtítulos. Em texto curto, no fim.
    $ps = preg_split('/(?=<h2 )/', $corpo);
    $meio = count($ps) > 2 ? intdiv(count($ps) + 1, 2) : count($ps);
    $lis = '';
    foreach ($indice as $id => $nome) $lis .= "<li><a href='#$id'>$nome</a></li>";
    $nav = count($indice) > 2 ? "<nav aria-label='" . e($p['rotulo']) . "'><h2>" . e($p['rotulo']) . "</h2><ol>$lis</ol></nav>" : '';
    return "<article class='" . rtrim("guia $p[classe]") . "'><header><div><p class='k'><a href='{$p['secao'][0]}'>" . e($p['secao'][1]) . '</a></p><h1>' . e($p['titulo']) . "</h1><p class='linha'>" . e($p['resumo']) . "</p><p class='meta'>{$p['data']}</p></div>$p[figura]</header>"
        . "<div class='guia-d'><aside>$nav$p[lateral]</aside><div class='corpo'>" . implode('', array_slice($ps, 0, $meio)) . $p['series'] . implode('', array_slice($ps, $meio)) . $p['fim'] . '</div></div></article>';
}

/** As séries no meio do texto. $link: [caminho na Doraimando, texto do botão]. */
function faixa_series(string $titulo, array $slugs, ?array $link = null): string
{
    $link ??= [LINGUAS[lingua()]['catalogo'], t('dora_botao')];
    return "<section class='series'><h2>" . e($titulo) . '</h2>' . cartazes($slugs) . "<a class='botao' href='" . e(dora_url($link[0])) . "' target='_blank' rel='noopener'>" . e($link[1]) . '</a></section>';
}

/** Cartazes na lateral. */
function lateral_series(string $titulo, array $slugs): string
{
    return "<div class='ver'><h2>" . e($titulo) . '</h2>' . cartazes($slugs) . "<a class='tudo' href='" . e(dora_url(LINGUAS[lingua()]['catalogo'])) . "' target='_blank' rel='noopener'>" . e(t('dora_botao')) . '</a></div>';
}

function pagina_guia(string $slug, array $g): string
{
    $c = GUIAS_CAPA[$slug] ?? [];
    $legenda = count($c) === 3 ? '<figcaption>' . formatar("$c[2] Foto: " . (FOTOS_CREDITOS[$c[0]] ?? GUIAS_CREDITOS[$c[0]])) . '</figcaption>' : '';
    return pagina_texto(['classe' => '', 'secao' => [url('guias'), 'Guias'], 'titulo' => $g['titulo'], 'resumo' => $g['desc'], 'rotulo' => 'Neste guia',
        'data' => "Atualizado em <time datetime='" . GUIAS_DATA . "'>" . data_br(GUIAS_DATA) . '</time>',
        'figura' => '<figure>' . arte_guia($slug, $g, true) . "$legenda</figure>",
        'corpo' => fichas(formatar($g['corpo'])), 'series' => faixa_series(...$g['dora']), 'fim' => '',
        'lateral' => lateral_series('Novelinhas em alta', array_slice(array_values(array_diff(SERIES_CAPA, $g['dora'][1])), 0, 3))])
        . secao('Veja também', lista_guias($g['mais']), 'guias', 'Todos os guias');
}

/**
 * Página da matéria, em qualquer língua, com as relacionadas no fim. $outras: as demais matérias, a começar pelas da mesma categoria.
 * $guia: endereço do guia do assunto. $dora: [título, séries, botão].
 */
function pagina_materia(array $a, string $secao, string $data, array $outras, array $dora, ?string $guia = null): string
{
    $foto = foto($a);
    $legenda = $foto ? trim($foto['legenda'] . ($foto['credito'] !== '' ? ' ' . t('foto') . ': ' . $foto['credito'] : '')) : '';
    $mais = array_slice($outras, 0, 3);
    $ultimas = array_slice($outras, 3);
    usort($ultimas, fn($x, $y) => $y['data'] <=> $x['data']);
    $lis = '';
    foreach (array_slice($ultimas, 0, 4) as $u) $lis .= "<li><a href='" . e(link_artigo($u)) . "'>" . capa($u, '84px') . '<h3>' . e($u['titulo']) . '</h3></a></li>';
    [$titulo, $series] = $dora;
    $lateral = $lis ? "<div class='ver'><h2>" . e(t('ultimas')) . "</h2><ul class='mini'>$lis</ul></div>" : lateral_series(t('dora_titulo'), array_slice($series, 4, 3) ?: array_slice(array_values(array_diff(SERIES_CAPA, $series)), 0, 3));
    $fim = $a['fonte_url'] ? "<p class='fonte'>" . e(t('fonte')) . ": <a href='" . e($a['fonte_url']) . "' rel='noopener'>" . e($a['fonte_nome'] ?: $a['fonte_url']) . '</a></p>' : '';
    if ($guia && ($g = guias()[$guia] ?? null)) $fim .= "<a class='ler-guia' href='" . url("guias/$guia") . "'>" . arte_guia($guia, $g) . "<div><p class='k'>Guia</p><h3>" . e($g['titulo']) . '</h3><p>' . e($g['desc']) . '</p></div></a>';
    return pagina_texto(['classe' => 'noticia', 'secao' => [$secao, nome_categoria($a['categoria'])], 'titulo' => $a['titulo'], 'resumo' => $a['resumo'], 'rotulo' => t('nesta'),
        'data' => "<time datetime='" . date('c', strtotime($a['data'])) . "'>" . e($data) . '</time>',
        'figura' => '<figure>' . capa($a, '(max-width:760px) 100vw, 600px', true) . ($legenda !== '' ? '<figcaption>' . formatar($legenda) . '</figcaption>' : '') . '</figure>',
        'corpo' => ($a['categoria'] === 'resumos' ? "<p class='aviso'>" . e(t('spoilers')) . '</p>' : '') . obras(fichas(formatar($a['corpo']))),
        'series' => faixa_series($titulo, array_slice($series, 0, 4), $dora[2] ?? null), 'fim' => $fim, 'lateral' => $lateral])
        . ($mais ? secao(e(t('continue')), grade($mais, 3), na_lingua(lingua() === 'pt' ? $a['categoria'] : ($a['categoria'] === 'kpop' ? 'kpop' : 'dramas')), e(t('ver_tudo'))) : '');
}
const GUIAS_CREDITOS = [
    'lee-je-hoon' => '[K-POPIT, CC BY 3.0, Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Lee_Je-Hoon_%EC%9D%B4%EC%A0%9C%ED%9B%88_at_CHANEL_photo_call_05.jpg)',
    'jung-kyung-ho' => '[셀러게이트, CC BY 3.0, Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Jung_Kyung-ho%2C_in_2021.png)',
    'suzy' => '[TV10, CC BY 4.0, Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Suzy_at_the_Longines_2026_new_product_presentation%2C_25_March_2026_04.png)',
];
