<?php
declare(strict_types=1);
date_default_timezone_set('America/Sao_Paulo');

const CATEGORIAS = [
    'noticias'  => ['Notícias', 'Bastidores, prêmios e audiência das séries asiáticas'],
    'novidades' => ['Novidades', 'Estreias, trailers e o que vem por aí'],
    'resumos'   => ['Resumos', 'O que aconteceu em cada episódio, com spoilers'],
    'kpop'      => ['K-pop', 'Grupos, prêmios e lançamentos'],
];

define('RAIZ', dirname(__DIR__));
define('BASE', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/'));

/** O que muda em cada servidor (data/config.php): 'senha' é o hash do painel, 'site' o endereço oficial, como https://portal.exemplo.com, e 'oculto' o domínio escondido dos buscadores. */
function config(string $k): string
{
    static $c;
    $c ??= is_file(RAIZ . '/data/config.php') ? require RAIZ . '/data/config.php' : [];
    return (string)($c[$k] ?? '');
}

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url(string $caminho = ''): string { return BASE . '/' . ltrim($caminho, '/'); }
function ativo(string $arq): string { return url($arq) . '?v=' . filemtime(RAIZ . '/' . $arq); }

function site_url(string $caminho = ''): string
{
    // Com o endereço oficial definido, os links completos não dependem de como a página foi aberta.
    if ($site = rtrim(config('site'), '/')) return $site . '/' . ltrim($caminho, '/');
    $https = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . url($caminho);
}

/** Quem chega por outro endereço (domínio antigo, www ou http) vai para a mesma página no oficial. */
function ir_para_oficial(): void
{
    if (!$site = rtrim(config('site'), '/')) return;
    $https = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    if (strcasecmp(($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? ''), $site) === 0 && BASE === '') {
        // Site em montagem: 'oculto' traz o endereço que os buscadores não devem listar. Outro domínio não herda.
        if (strcasecmp(config('oculto'), (string)parse_url($site, PHP_URL_HOST)) === 0) header('X-Robots-Tag: noindex');
        return;
    }
    header('Location: ' . $site . '/' . ltrim(substr($_SERVER['REQUEST_URI'] ?? '/', strlen(BASE)), '/'), true, in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true) ? 301 : 308);
    exit;
}

require_once __DIR__ . '/linguas.php';
require_once __DIR__ . '/fotos-creditos.php';
require_once __DIR__ . '/guia.php';

function db(): PDO
{
    static $db;
    if ($db) return $db;
    $db = new PDO('sqlite:' . RAIZ . '/data/portal.sqlite', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $db->exec('PRAGMA busy_timeout=4000');
    if (!$db->query("SELECT 1 FROM sqlite_master WHERE name='artigos'")->fetch()) {
        $db->beginTransaction();
        $db->exec('CREATE TABLE artigos(id INTEGER PRIMARY KEY, slug TEXT UNIQUE NOT NULL, categoria TEXT NOT NULL,
            tag TEXT NOT NULL DEFAULT \'\', titulo TEXT NOT NULL, resumo TEXT NOT NULL, corpo TEXT NOT NULL, cena TEXT NOT NULL, imagem TEXT,
            fonte_nome TEXT, fonte_url TEXT, destaque INTEGER DEFAULT 0, publicado INTEGER DEFAULT 1, data TEXT NOT NULL)');
        $db->exec('CREATE TABLE agenda(id INTEGER PRIMARY KEY, data TEXT NOT NULL, titulo TEXT NOT NULL, onde TEXT NOT NULL, detalhe TEXT NOT NULL)');
        $db->exec('CREATE TABLE tentativas(ip TEXT NOT NULL, quando INTEGER NOT NULL)');
        require RAIZ . '/inc/sementes.php';
        semear($db);
        $db->commit();
    }
    migrar_linguas($db);
    return $db;
}

function consulta(string $sql, array $p = []): array
{
    $s = db()->prepare($sql);
    $s->execute($p);
    return $s->fetchAll();
}

function data_br(string $iso, bool $semana = false): string
{
    $m = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
    $d = ['domingo', 'segunda', 'terça', 'quarta', 'quinta', 'sexta', 'sábado'];
    $t = strtotime($iso);
    $txt = date('j', $t) . ' ' . $m[(int)date('n', $t) - 1];
    return $semana ? $d[(int)date('w', $t)] : $txt . ' ' . date('Y', $t);
}

/** Hora para as matérias de hoje e data curta para as outras. */
function quando(string $iso): string
{
    return substr($iso, 0, 10) === date('Y-m-d') ? date('H\\hi', strtotime($iso)) : implode(' ', array_slice(explode(' ', data_br($iso)), 0, 2));
}

/** Todos os guias de inc/guias.php, ou um só. */
function guias(): array { static $g; return $g ??= require RAIZ . '/inc/guias.php'; }

/** Guia que combina com a matéria: o termo precisa aparecer no título, na etiqueta ou no resumo. */
function guia_da_materia(array $a): ?string
{
    $limpo = fn(string $s) => ' ' . trim(preg_replace('/[^\p{L}\p{N}]+/u', ' ', mb_strtolower($s))) . ' ';
    [$alto, $texto] = [$limpo($a['titulo'] . ' ' . $a['tag'] . ' ' . $a['resumo']), $limpo($a['corpo'])];
    $melhor = null;
    $max = 0;
    foreach (guias() as $slug => $g) {
        $n = 0;
        foreach ($g['termos'] as $t) if ($x = substr_count($alto, $limpo($t))) $n += 5 * $x + min(3, substr_count($texto, $limpo($t)));
        if ($n > $max) [$melhor, $max] = [$slug, $n];
    }
    return $melhor;
}

function criar_slug(string $s): string
{
    $s = strtr(mb_strtolower($s), ['á'=>'a','à'=>'a','â'=>'a','ã'=>'a','é'=>'e','ê'=>'e','í'=>'i','ó'=>'o','ô'=>'o','õ'=>'o','ú'=>'u','ü'=>'u','ç'=>'c']);
    return trim(substr(trim(preg_replace('/[^a-z0-9]+/', '-', $s), '-'), 0, 80), '-') ?: 'artigo';
}

/** Texto simples do painel para HTML ([link](/materia/...) aponta para o próprio site): ## subtítulo, - lista, **negrito**, *itálico*, [link](https://...), ":: Nome | 17,1" vira barra. */
function formatar(string $txt): string
{
    $txt = str_replace('](/', '](' . site_url(), $txt); // Link interno.
    $linha = function (string $s): string {
        $s = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', e($s));
        $s = preg_replace('/(?<![*\w])\*([^*\s][^*]*)\*(?![*\w])/u', '<em>$1</em>', $s);
        $s = preg_replace('~\[([^\]]+)\]\((https?://[^\s)]+)\)~u', '<a href="$2" rel="noopener">$1</a>', $s);
        return preg_replace_callback('~(?<=href=")[^"]+~', fn($m) => preg_replace_callback('/[^\x00-\x7F]+/', fn($x) => rawurlencode($x[0]), $m[0]), $s);
    };
    $html = '';
    foreach (preg_split('/\R{2,}/u', trim($txt)) as $bloco) {
        $ls = preg_split('/\R/u', trim($bloco));
        if (str_starts_with($ls[0], '## ')) {
            $html .= '<h2>' . $linha(substr(array_shift($ls), 3)) . '</h2>';
            if (!$ls) continue;
        }
        if (str_starts_with($ls[0], '- ')) {
            $html .= '<ul>' . implode('', array_map(fn($l) => '<li>' . $linha(preg_replace('/^- /', '', $l)) . '</li>', $ls)) . '</ul>';
        } elseif (str_starts_with($ls[0], ':: ')) {
            $itens = array_map(fn($l) => array_map('trim', explode('|', substr($l, 3) . '|0')), $ls);
            $num = fn($v) => (float)str_replace(',', '.', $v);
            $max = max(array_map(fn($i) => $num($i[1]), $itens)) ?: 1;
            $html .= '<ul class="barras">';
            foreach ($itens as $i) $html .= '<li><span>' . e($i[0]) . '</span><b>' . e($i[1]) . '%</b><i style="width:' . round($num($i[1]) / $max * 100) . '%"></i></li>';
            $html .= '</ul>';
        } else {
            $html .= '<p>' . implode('<br>', array_map($linha, $ls)) . '</p>';
        }
    }
    return $html;
}
