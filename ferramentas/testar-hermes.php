<?php
// Uso: php ferramentas/testar-hermes.php        testa as IAs com chave (sem mostrar a chave) e a busca de notícias de cada país
//      php ferramentas/testar-hermes.php vi     escreve e publica uma matéria na língua pedida
//      php ferramentas/testar-hermes.php vi assunto   só mostra quais notícias o Hermes aceitaria, sem escrever nem publicar
//      php ferramentas/testar-hermes.php fotos  procura foto para as matérias do Hermes que estão sem
if (PHP_SAPI !== 'cli') exit;
require dirname(__DIR__) . '/inc/base.php';
require dirname(__DIR__) . '/inc/cenas.php';
require dirname(__DIR__) . '/inc/hermes.php';
$c = hermes_config();
if (($argv[1] ?? '') === 'fotos') {
    $n = hermes_sozinho(fn() => hermes_fotos_que_faltam($c));
    echo $n === null ? "Já há uma rodada em andamento.\n" : "Fotos novas: $n\n";
    foreach (array_reverse(consulta('SELECT texto FROM hermes_registro ORDER BY id DESC LIMIT 12')) as $r) echo "- {$r['texto']}\n";
    exit;
}
if ($l = $argv[1] ?? '') {
    if (!isset(LINGUAS[$l])) exit('Línguas: ' . implode(', ', array_keys(LINGUAS)) . "\n");
    if (($argv[2] ?? '') === 'assunto') {
        foreach (hermes_palavras_da_vez($l) as $p) foreach (array_slice(hermes_buscar($p, time() - 3 * 86400, $l) ?? [], 0, 4) as $i) {
            try {
                $m = hermes_texto_da_pagina($i['link']) ?: $i['texto'];
                $r = mb_strlen($m) < (in_array($l, ['zh', 'ja'], true) ? 350 : 900) ? 'pouco texto' : hermes_fora_do_tema($c, $i['titulo'], $m) ?? 'SERVE';
            } catch (RuntimeException $x) { $r = 'erro: ' . $x->getMessage(); }
            echo "[$p] {$i['titulo']} ({$i['fonte']}): $r\n";
        }
        exit;
    }
    $n = hermes_sozinho(fn() => hermes_rodada($c, 1, $l));
    echo $n === null ? "Já há uma rodada em andamento.\n" : "Matérias criadas: $n\n";
    foreach (array_reverse(consulta('SELECT texto FROM hermes_registro ORDER BY id DESC LIMIT 8')) as $r) echo "- {$r['texto']}\n";
    exit;
}
foreach (hermes_ias($c, false) as [$quem, $m]) {
    $t = microtime(true);
    [$cod, $r] = hermes_chamar($c, $quem, $m, 'Responda só com um JSON.', ['{"ok": true}']);
    $msg = $cod === 200 ? 'funcionou' : mb_substr((string)(json_decode($r, true)['error']['message'] ?? 'sem resposta'), 0, 140);
    printf("%-11s %-36s HTTP %d em %.0f s: %s\n", $quem, $m, $cod, microtime(true) - $t, str_replace(array_filter(array_map(fn($k) => $c[$k], HERMES_CHAVES)), '***', $msg));
}
foreach (LINGUAS as $l => $d) {
    $p = hermes_palavras_da_vez($l)[0];
    $i = hermes_buscar($p, time() - 3 * 86400, $l);
    echo "$l “{$p}”: " . ($i === null ? 'não consegui ler' : count($i) . ' notícias' . ($i ? ", como “{$i[0]['titulo']}” ({$i[0]['fonte']})" : '')) . "\n";
}
