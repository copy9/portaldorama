<?php
/** Checagens de SEO e legibilidade do Hermes (as mesmas contas do Yoast), para o texto do portal. */
const HERMES_TRANSICOES = ['ademais', 'afinal', 'aliás', 'analogamente', 'anteriormente', 'assim', 'atualmente', 'certamente', 'conforme', 'conquanto', 'contudo', 'decerto', 'embora', 'enfim', 'enquanto', 'então', 'entretanto', 'eventualmente', 'igualmente', 'inegavelmente', 'inesperadamente', 'mas', 'ocasionalmente', 'outrossim', 'pois', 'porquanto', 'porque', 'portanto', 'posteriormente', 'precipuamente', 'primeiramente', 'primordialmente', 'principalmente', 'salvo', 'semelhantemente', 'similarmente', 'sobretudo', 'surpreendentemente', 'todavia', 'logo', 'inclusive', 'a fim de', 'a fim de que', 'a menos que', 'a princípio', 'a saber', 'acima de tudo', 'ainda assim', 'ainda mais', 'ainda que', 'além disso', 'antes de mais nada', 'antes de tudo', 'antes que', 'ao mesmo tempo', 'ao passo que', 'ao propósito', 'apesar de', 'apesar disso', 'às vezes', 'assim como', 'assim que', 'assim sendo', 'assim também', 'bem como', 'com a finalidade de', 'com efeito', 'com o fim de', 'com o intuito de', 'com o propósito de', 'com toda a certeza', 'como resultado', 'como se', 'da mesma forma', 'de acordo com', 'de conformidade com', 'de fato', 'de maneira idêntica', 'de tal forma que', 'de tal sorte que', 'depois que', 'desde que', 'dessa forma', 'dessa maneira', 'desse modo', 'do mesmo modo', 'é provável', 'em conclusão', 'em contrapartida', 'em contraste com', 'em outras palavras', 'em primeiro lugar', 'em princípio', 'em resumo', 'em seguida', 'em segundo lugar', 'em síntese', 'em suma', 'em terceiro lugar', 'em virtude de', 'finalmente', 'isto é', 'já que', 'juntamente com', 'logo após', 'logo depois', 'logo que', 'mesmo que', 'não apenas', 'nesse hiato', 'nesse ínterim', 'nesse meio tempo', 'nesse sentido', 'no entanto', 'no momento em que', 'ou por outra', 'ou seja', 'para que', 'pelo contrário', 'por analogia', 'por causa de', 'por certo', 'por conseguinte', 'por consequência', 'por conseqüência', 'porém', 'por exemplo', 'por fim', 'por isso', 'por mais que', 'por menos que', 'por outro lado', 'por vezes', 'posto que', 'se acaso', 'se bem que', 'seja como for', 'sem dúvida', 'sempre que', 'só para exemplificar', 'só para ilustrar', 'só que', 'sob o mesmo ponto de vista', 'talvez provavelmente', 'tanto quanto', 'todas as vezes que', 'todas as vezes em que', 'uma vez que', 'visto que', 'de repente', 'nada obstante', 'não obstante', 'de qualquer forma', 'diga-se de passagem', 'de qualquer jeito', 'de vez em quando', 'aos poucos', 'claro que', 'no geral', 'em geral', 'geralmente', 'subitamente', 'a despeito de', 'em razão de', 'em razão disso', 'razão pela qual', 'por essa razão', 'por motivo de', 'devido a', 'em todo o caso', 'de qualquer maneira', 'de todo modo', 'de todo a modo', 'de qualquer modo', 'de forma que', 'de modo que', 'de tempos em tempos', 'daí em diante', 'daí por diante', 'de hoje em diante', 'a partir de agora', 'de agora em diante'];
const HERMES_FUNCIONAIS = ['o', 'a', 'os', 'as', 'um', 'uma', 'uns', 'umas', 'de', 'do', 'da', 'dos', 'das', 'em', 'no', 'na', 'nos', 'nas', 'ao', 'aos', 'por', 'pelo', 'pela', 'pelos', 'pelas', 'para', 'com', 'sem', 'sob', 'sobre', 'e', 'ou', 'que', 'se', 'num', 'numa'];
const HERMES_INICIOS = ['o', 'a', 'os', 'as', 'um', 'uma', 'uns', 'umas', 'dois', 'tres', 'quatro', 'cinco', 'seis', 'sete', 'oito', 'nove', 'dez', 'este', 'estes', 'esta', 'estas', 'esse', 'esses', 'essa', 'essas', 'aquele', 'aqueles', 'aquela', 'aquelas', 'isto', 'isso', 'aquilo'];
const HERMES_PASSIVA = '/\b(sou|és|é|somos|sois|são|era|eras|éramos|éreis|eram|serei|serás|será|seremos|sereis|serão|sido|foste|foi|fomos|fostes|fora|foras|fôramos|fôreis|foram|seja|sejas|sejamos|sejais|sejam|fui|fosse|fosses|fôssemos|fôsseis|fossem|for|fores|formos|fordes|forem|seria|serias|seríamos|seríeis|seriam|ser|seres|sermos|serdes|serem)\s+(?:\p{L}+mente\s+)?\p{L}{2,}(ado|ada|ados|adas|ido|ida|idos|idas)\b/u';

/** Minúsculas, sem acento nem pontuação. */
function hermes_norma(string $s): string { return $s === '' ? '' : trim(preg_replace('/[^a-z0-9]+/', ' ', strtr(mb_strtolower($s), HERMES_ACENTOS))); }
const HERMES_ACENTOS = ['á'=>'a','à'=>'a','â'=>'a','ã'=>'a','ä'=>'a','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','í'=>'i','ì'=>'i','î'=>'i','ï'=>'i','ó'=>'o','ò'=>'o','ô'=>'o','õ'=>'o','ö'=>'o','ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u','ç'=>'c','ñ'=>'n'];
function hermes_palavras(string $s): int { $n = hermes_norma($s); return $n === '' ? 0 : count(explode(' ', $n)); }
function hermes_vezes(string $texto, string $frase): int
{
    $f = hermes_norma($frase);
    return $f === '' ? 0 : preg_match_all('/(?<= )' . $f . '(?= )/', ' ' . hermes_norma($texto) . ' ');
}
function hermes_frases(string $s): array { return array_values(array_filter(array_map('trim', preg_split('/(?<=[.!?…])["”»)]?\s+(?=[\p{L}"“«0-9])/u', trim($s))))); }
function hermes_conteudo(string $frase): array { return array_values(array_diff(array_filter(explode(' ', hermes_norma($frase))), HERMES_FUNCIONAIS)); }

/** @return string[] o que precisa ser corrigido; vazio quando está tudo certo. */
function hermes_seo(array $a, int $alvo): array
{
    $p = [];
    $foco = (string)$a['foco'];
    preg_match_all('#<(p|h2|li)>(.*?)</\1>#s', formatar($a['corpo']), $m, PREG_SET_ORDER);
    $blocos = array_map(fn($b) => [$b[1], html_entity_decode(strip_tags(str_replace('<br>', ' ', $b[2])), ENT_QUOTES, 'UTF-8')], $m);
    $texto = implode(' ', array_column($blocos, 1));
    $total = hermes_palavras($texto);
    $nf = hermes_palavras($foco);
    $nc = count(hermes_conteudo($foco));

    if ($nf < 2 || $nf > 5 || $nc > 4) $p[] = "O foco deve ter de 2 a 4 palavras. Atual: \"$foco\".";
    if (($n = mb_strlen($a['titulo'])) < 40 || $n > 70) $p[] = "O titulo deve ter entre 40 e 70 caracteres (tem $n).";
    if (!hermes_vezes($a['titulo'], $foco)) $p[] = "O titulo deve conter o foco exato \"$foco\", de preferência no começo.";
    if (($n = mb_strlen($a['resumo'])) < 110 || $n > 155) $p[] = "O resumo deve ter entre 110 e 155 caracteres (tem $n).";
    if (!hermes_vezes($a['resumo'], $foco)) $p[] = "O resumo deve conter o foco exato \"$foco\" uma vez.";
    $minimo = min(350, (int)($alvo * 0.7));
    if ($total < $minimo) $p[] = "O texto tem $total palavras; precisa de pelo menos $minimo, sem inventar fatos.";

    $ha = hermes_vezes($texto, $foco);
    $min = max(3, (int)ceil(0.5 * $total / (100 * (0.7 + max(1, $nc) / 3))) + 1);
    $max = max($min, (int)floor(3 * $total / (100 * (0.7 + max(1, $nf) / 3))) - 1);
    if ($ha < $min || $ha > $max) $p[] = "O foco \"$foco\" aparece $ha vezes; use de $min a $max vezes, distribuídas pelo texto.";
    $ps = array_values(array_filter($blocos, fn($b) => $b[0] === 'p'));
    if (!$ps || !hermes_vezes(hermes_frases($ps[0][1])[0] ?? '', $foco)) $p[] = "A primeira frase do primeiro parágrafo deve conter o foco exato \"$foco\".";

    $subs = array_values(array_filter($blocos, fn($b) => $b[0] === 'h2'));
    $q = max(2, min(3, intdiv($alvo, 200)));
    if (count($subs) < $q) $p[] = "Use pelo menos $q subtítulos com ## (há " . count($subs) . ').';
    $secao = $maior = 0;
    foreach ($blocos as [$tipo, $t]) { $secao = $tipo === 'h2' ? 0 : $secao + hermes_palavras($t); $maior = max($maior, $secao); }
    if ($maior > 250) $p[] = 'Há trecho com mais de 250 palavras sem subtítulo. Coloque um a cada 150 a 250 palavras.';
    foreach ($ps as $b) if (hermes_palavras($b[1]) > 110) { $p[] = 'Há parágrafo com mais de 110 palavras. Divida em parágrafos de 2 a 4 frases.'; break; }

    $frases = [];
    foreach ($blocos as [$tipo, $t]) if ($tipo !== 'h2') array_push($frases, ...hermes_frases($t));
    if (!$frases) return $p;
    $pc = fn(callable $f) => (int)round(100 * count(array_filter($frases, $f)) / count($frases));
    if (($n = $pc(fn($f) => hermes_palavras($f) > 22)) > 20) $p[] = "$n% das frases têm mais de 22 palavras; o máximo é 20%. Encurte as longas.";
    if (($n = $pc(fn($f) => (bool)preg_match('/ (' . implode('|', array_map('hermes_norma', HERMES_TRANSICOES)) . ') /', ' ' . hermes_norma($f) . ' '))) < 35) $p[] = "Só $n% das frases têm palavras de transição (além disso, porém, assim, por isso, enquanto, de acordo com, em seguida...). O mínimo é 35%.";
    if (($n = $pc(fn($f) => (bool)preg_match(HERMES_PASSIVA, mb_strtolower($f)))) > 7) $p[] = "$n% das frases estão na voz passiva; o máximo é 7%. Passe para a voz ativa.";
    $antes = '';
    $seguidas = 0;
    foreach ($frases as $f) {
        $w = explode(' ', hermes_norma($f));
        $i = $w[0] . (in_array($w[0], HERMES_INICIOS, true) && isset($w[1]) ? ' ' . $w[1] : '');
        $seguidas = $i !== '' && $i === $antes ? $seguidas + 1 : 1;
        $antes = $i;
        if ($seguidas >= 3) { $p[] = "Há 3 frases seguidas começando com \"$i\". Varie o início."; break; }
    }
    return $p;
}
