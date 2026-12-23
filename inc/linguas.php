<?php
/**
 * As dez línguas do portal, as mesmas da Doraimando. O português fica na raiz e as outras em /en, /es...
 * "palavras": buscas com mais de 10 mil por mês no Google do país, segundo o Ahrefs (dezembro de 2026). O Hermes dá prioridade a elas.
 * "buscas": o que procurar nas notícias, quando as palavras do Google trazem outros assuntos ou quase nada.
 * "bing": país e língua da busca de notícias. "catalogo": caminho do catálogo na Doraimando.
 */
const LINGUAS = [
    'pt' => ['nome' => 'Português', 'html' => 'pt-BR', 'pais' => 'Brasil', 'escrita' => 'português do Brasil', 'bing' => ['BR', 'pt-br'], 'fuso' => 'America/Sao_Paulo', 'catalogo' => 'catalogo',
        'palavras' => ['BTS', 'dorama', 'doramas Netflix', 'melhores doramas Netflix', 'dorama online', 'drama coreano', 'kpop', 'Guerreiras do K-pop', 'KPop Demon Hunters', 'Meu Namorado Coreano', 'Beleza Verdadeira', 'Pousando no Amor', 'Cha Eun Woo', 'membros do BTS', 'novela turca']],
    'en' => ['nome' => 'English', 'html' => 'en', 'pais' => 'Estados Unidos', 'escrita' => 'inglês dos Estados Unidos', 'bing' => ['US', 'en-us'], 'fuso' => 'America/New_York', 'catalogo' => 'en/catalog',
        'palavras' => ['BTS', 'kdrama', 'korean drama', 'kpop', 'KPop Demon Hunters', 'KPop Demon Hunters 2', 'kpop news', 'BTS members', 'BTS tour', 'BTS concert', 'BTS tickets', 'Our Universe kdrama', 'Perfect Crown kdrama', 'Good Boy kdrama', 'kpop girl groups']],
    'es' => ['nome' => 'Español', 'html' => 'es', 'pais' => 'México', 'escrita' => 'espanhol do México', 'bing' => ['MX', 'es-mx'], 'fuso' => 'America/Mexico_City', 'catalogo' => 'es/catalogo',
        'palavras' => ['BTS', 'Guerreras K-pop', 'KPop Demon Hunters', 'kpop', 'BTS México', 'miembros de BTS', 'Arirang BTS', 'Rumi K-pop', 'Huntrix K-pop']],
    'vi' => ['nome' => 'Tiếng Việt', 'html' => 'vi', 'pais' => 'Vietnã', 'escrita' => 'vietnamita', 'bing' => ['VN', 'vi-vn'], 'fuso' => 'Asia/Ho_Chi_Minh', 'catalogo' => 'vi/catalog',
        'palavras' => ['phim Hàn Quốc', 'phim Hàn', 'phim Trung Quốc']],
    'id' => ['nome' => 'Bahasa Indonesia', 'html' => 'id', 'pais' => 'Indonésia', 'escrita' => 'indonésio', 'bing' => ['ID', 'id-id'], 'fuso' => 'Asia/Jakarta', 'catalogo' => 'id/catalog',
        'palavras' => ['drakor', 'drakor terbaru', 'drama Korea', 'drama Korea terbaru', 'rekomendasi drakor', 'drakor romantis', 'dracin', 'drama China', 'drama China terbaru', 'nonton drakor']],
    'ms' => ['nome' => 'Bahasa Melayu', 'html' => 'ms', 'pais' => 'Malásia', 'escrita' => 'malaio da Malásia, sem usar indonésio', 'bing' => ['MY', 'ms-my'], 'fuso' => 'Asia/Kuala_Lumpur', 'catalogo' => 'ms/catalog',
        'palavras' => ['BTS', 'KPop Demon Hunters', 'konsert BTS Malaysia', 'BTS concert Malaysia']],
    'th' => ['nome' => 'ไทย', 'html' => 'th', 'pais' => 'Tailândia', 'escrita' => 'tailandês', 'bing' => ['TH', 'th-th'], 'fuso' => 'Asia/Bangkok', 'catalogo' => 'th/catalog',
        'palavras' => ['ซีรี่ย์', 'ดูซีรี่ย์', 'หนังเกาหลี', 'เกาหลี', 'แปลภาษาเกาหลี'],
        'buscas' => ['ซีรี่ย์เกาหลี', 'ซีรีส์จีน', 'หนังเกาหลี', 'K-POP']],
    'fil' => ['nome' => 'Filipino', 'html' => 'fil', 'pais' => 'Filipinas', 'escrita' => 'filipino, com os termos em inglês que os filipinos usam no dia a dia', 'bing' => ['PH', 'en-ph'], 'fuso' => 'Asia/Manila', 'catalogo' => 'fil/catalog',
        'palavras' => ['kdrama', 'kdrama to watch', 'Our Universe kdrama', 'Chinese drama', 'kpop', 'KPop Demon Hunters']],
    'zh' => ['nome' => '繁體中文', 'html' => 'zh-Hant', 'pais' => 'Taiwan', 'escrita' => 'chinês tradicional de Taiwan, nunca em caracteres simplificados', 'bing' => ['TW', 'zh-hant'], 'fuso' => 'Asia/Taipei', 'catalogo' => 'zh/catalog',
        'palavras' => ['短劇', '短劇線上看', '韓劇線上看', '陸劇', '陸劇推薦', '陸劇線上看', '大陸劇'],
        'buscas' => ['韓劇', '陸劇', '短劇', 'K-pop']],
    'ja' => ['nome' => '日本語', 'html' => 'ja', 'pais' => 'Japão', 'escrita' => 'japonês', 'bing' => ['JP', 'ja-jp'], 'fuso' => 'Asia/Tokyo', 'catalogo' => 'ja/catalog',
        'palavras' => ['韓国ドラマ', '韓国ドラマ おすすめ', '韓国ドラマ 人気', '韓国ドラマ Netflix', '中国ドラマ', 'KPOP', 'KPOP アイドル']],
];

/** Língua da página atual. Com argumento, troca. */
function lingua(?string $nova = null): string
{
    static $l = 'pt';
    if ($nova !== null) $l = $nova;
    return $l;
}

/** Caminho dentro da língua: '' e 'radio' viram 'en' e 'en/radio'; em português ficam iguais. */
function na_lingua(string $caminho = '', ?string $l = null): string
{
    $l ??= lingua();
    return $l === 'pt' ? $caminho : rtrim("$l/$caminho", '/');
}

function caminho_artigo(array $a): string { return ($l = $a['lingua'] ?? 'pt') === 'pt' ? 'materia/' . $a['slug'] : "$l/" . rawurlencode($a['slug']); }
function link_artigo(array $a): string { return url(caminho_artigo($a)); }

/** Texto da interface na língua da página. */
function t(string $chave, string|int ...$v): string
{
    static $textos = [];
    $l = lingua();
    $textos[$l] ??= require RAIZ . "/inc/textos/$l.php";
    return $v ? sprintf($textos[$l][$chave], ...$v) : $textos[$l][$chave];
}

/** Data curta no costume e no fuso do país. */
function data_local(string $iso): string
{
    $d = (new DateTime($iso))->setTimezone(new DateTimeZone(LINGUAS[lingua()]['fuso']));
    [$a, $m, $dia] = [(int)$d->format('Y'), (int)$d->format('n') - 1, $d->format('j')];
    $mes = fn(string $lista) => explode(' ', $lista)[$m];
    return match (lingua()) {
        'en' => $mes('Jan Feb Mar Apr May Jun Jul Aug Sep Oct Nov Dec') . " $dia, $a",
        'fil' => $mes('Ene Peb Mar Abr May Hun Hul Ago Set Okt Nob Dis') . " $dia, $a",
        'es' => "$dia " . $mes('ene feb mar abr may jun jul ago sep oct nov dic') . " $a",
        'id' => "$dia " . $mes('Jan Feb Mar Apr Mei Jun Jul Agu Sep Okt Nov Des') . " $a",
        'ms' => "$dia " . $mes('Jan Feb Mac Apr Mei Jun Jul Ogo Sep Okt Nov Dis') . " $a",
        'th' => "$dia " . $mes('ม.ค. ก.พ. มี.ค. เม.ย. พ.ค. มิ.ย. ก.ค. ส.ค. ก.ย. ต.ค. พ.ย. ธ.ค.') . ' ' . ($a + 543),
        'vi' => $d->format('d/m/Y'),
        'zh', 'ja' => $d->format('Y年n月j日'),
        default => data_br($iso),
    };
}

/** Notícias que vêm com o portal em cada língua, por endereço. O banco guarda o texto; daqui sai a foto. */
function noticias_iniciais(string $l): array
{
    static $n = [];
    return $n[$l] ??= is_file($f = RAIZ . "/inc/noticias/$l.php") ? require $f : [];
}

/** Cria as colunas de língua e inclui, uma única vez, as notícias iniciais. Nada do que já existe muda. */
function migrar_linguas(PDO $db): void
{
    if ((int)$db->query('PRAGMA user_version')->fetchColumn() >= 1) return;
    $db->exec('BEGIN IMMEDIATE');
    if ((int)$db->query('PRAGMA user_version')->fetchColumn() < 1) {
        $tem = array_column($db->query('PRAGMA table_info(artigos)')->fetchAll(), 'name');
        foreach (['lingua' => "'pt'", 'foco' => "''"] as $c => $v) if (!in_array($c, $tem, true)) $db->exec("ALTER TABLE artigos ADD COLUMN $c TEXT NOT NULL DEFAULT $v");
        $db->exec('CREATE INDEX IF NOT EXISTS artigos_lingua ON artigos(lingua, data)');
        $s = $db->prepare('INSERT OR IGNORE INTO artigos(slug,lingua,foco,categoria,cena,tag,titulo,resumo,corpo,fonte_nome,fonte_url,data) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)');
        foreach (array_keys(LINGUAS) as $l) {
            $i = 0;
            foreach (noticias_iniciais($l) as $slug => $a)
                $s->execute([$slug, $l, $a['foco'], $a['categoria'], 'tv', $a['tag'], $a['titulo'], $a['resumo'], $a['corpo'], $a['fonte'][0], $a['fonte'][1], date('Y-m-d H:i:s', time() - 60 * $i++)]);
        }
        $db->exec('PRAGMA user_version=1');
    }
    $db->exec('COMMIT');
}
