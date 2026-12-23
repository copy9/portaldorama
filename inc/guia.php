<?php
/** Páginas dos guias: capa, índice, cartões e a lista de guias. Os textos ficam em inc/guias.php. */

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

/** Listas em que todo item começa por um nome em negrito viram cartões: nome, ano e episódios, descrição. */
function fichas(string $html): string
{
    // Classificação: "1º Nome".
    $html = preg_replace_callback('~<ul>((?:<li>\d+º <strong>[^<]*</strong></li>)+)</ul>~', fn($m) => "<ul class='rank'>" . preg_replace('~<li>(\d+)º ~', '<li><i>$1</i>', $m[1]) . '</ul>', $html);
    return preg_replace_callback('~<ul>(<li><strong>.*?)</ul>~s', function ($m) {
        preg_match_all('~<li>(.*?)</li>~s', $m[1], $li);
        $h = '';
        foreach ($li[1] as $i) {
            if (!str_starts_with($i, '<strong>')) return $m[0];
            // O nome vai até o primeiro ":" fora do negrito e dos parênteses, ou até a vírgula.
            preg_match('~^((?:<strong>.*?</strong>|\([^)]*\)|[^:,(<])+)(?:[:,]\s*)?(.*)$~s', $i, $p);
            [, $nome, $txt] = $p;
            $info = preg_match('~^(.*?)\s*\(([^()]*)\)\s*$~s', $nome, $x) ? $x[2] : '';
            if ($info !== '') $nome = $x[1];
            $txt = preg_replace_callback('~^((?:<[^>]+>)*)(\p{Ll})~u', fn($x) => $x[1] . mb_strtoupper($x[2]), $txt);
            $h .= '<li><h3>' . strip_tags($nome, '<a>') . '</h3>' . ($info !== '' ? "<small>$info</small>" : '') . ($txt !== '' ? "<p>$txt</p>" : '') . '</li>';
        }
        return "<ul class='fichas'>$h</ul>";
    }, $html);
}

function pagina_guia(string $slug, array $g): string
{
    // Cada subtítulo ganha um endereço, para o índice.
    $indice = '';
    $corpo = preg_replace_callback('~<h2>(.*?)</h2>~s', function ($m) use (&$indice) {
        $id = criar_slug(strip_tags($m[1]));
        $indice .= "<li><a href='#$id'>" . strip_tags($m[1]) . '</a></li>';
        return "<h2 id='$id'>$m[1]</h2>";
    }, fichas(formatar($g['corpo'])));
    // As séries entram no meio do texto, entre dois subtítulos.
    $ps = preg_split('/(?=<h2 )/', $corpo);
    $meio = intdiv(count($ps) + 1, 2);
    [$titulo, $series, $link] = $g['dora'] + [2 => [LINGUAS['pt']['catalogo'], t('dora_botao')]];
    $c = GUIAS_CAPA[$slug] ?? [];
    $legenda = count($c) === 3 ? '<figcaption>' . formatar("$c[2] Foto: " . (FOTOS_CREDITOS[$c[0]] ?? GUIAS_CREDITOS[$c[0]])) . '</figcaption>' : '';
    $botao = "<a class='botao' href='" . e(dora_url($link[0])) . "' target='_blank' rel='noopener'>" . e($link[1]) . '</a>';
    $outras = array_slice(array_values(array_diff(SERIES_CAPA, $series)), 0, 3);

    return "<article class='guia'><header><div><p class='k'><a href='" . url('guias') . "'>Guias</a></p><h1>" . e($g['titulo']) . "</h1><p class='linha'>" . e($g['desc']) . "</p><p class='meta'>Atualizado em <time datetime='" . GUIAS_DATA . "'>" . data_br(GUIAS_DATA) . '</time></p></div>'
        . '<figure>' . arte_guia($slug, $g, true) . "$legenda</figure></header>"
        . "<div class='guia-d'><aside><nav aria-label='Neste guia'><h2>Neste guia</h2><ol>$indice</ol></nav><div class='ver'><h2>Novelinhas em alta</h2>" . cartazes($outras) . "<a class='tudo' href='" . e(dora_url(LINGUAS['pt']['catalogo'])) . "' target='_blank' rel='noopener'>Ver o catálogo</a></div></aside>"
        . "<div class='corpo'>" . implode('', array_slice($ps, 0, $meio)) . "<section class='series'><h2>" . e($titulo) . '</h2>' . cartazes($series) . $botao . '</section>' . implode('', array_slice($ps, $meio)) . '</div></div></article>'
        . secao('Veja também', lista_guias($g['mais']), 'guias', 'Todos os guias');
}
const GUIAS_CREDITOS = [
    'lee-je-hoon' => '[K-POPIT, CC BY 3.0, Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Lee_Je-Hoon_%EC%9D%B4%EC%A0%9C%ED%9B%88_at_CHANEL_photo_call_05.jpg)',
    'jung-kyung-ho' => '[셀러게이트, CC BY 3.0, Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Jung_Kyung-ho%2C_in_2021.png)',
    'suzy' => '[TV10, CC BY 4.0, Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Suzy_at_the_Longines_2026_new_product_presentation%2C_25_March_2026_04.png)',
];
