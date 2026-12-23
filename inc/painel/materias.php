<?php
$g = fn(string $k) => is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : '';
$filtro = ['q' => $g('q'), 'categoria' => $g('categoria'), 'situacao' => $g('situacao'), 'origem' => $g('origem'), 'lingua' => $g('lingua')];
$onde = ['1=1'];
$v = [];
if ($filtro['q'] !== '') { $onde[] = "(titulo LIKE ? ESCAPE '\\' OR tag LIKE ? ESCAPE '\\')"; array_push($v, ...array_fill(0, 2, '%' . addcslashes($filtro['q'], '%_\\') . '%')); }
if (isset(CATEGORIAS[$filtro['categoria']])) { $onde[] = 'categoria=?'; $v[] = $filtro['categoria']; }
if ($filtro['situacao'] === 'rascunho') $onde[] = 'publicado=0';
elseif (in_array($filtro['situacao'], ['publicada', 'agendada'], true)) { $onde[] = 'publicado=1 AND data' . ($filtro['situacao'] === 'agendada' ? '>?' : '<=?'); $v[] = date('Y-m-d H:i:s'); }
$origens = ['hermes' => 'Hermes', 'rede' => 'Rede Hermes', 'manual' => 'Manual'];
if (isset($origens[$filtro['origem']])) { $onde[] = 'origem=?'; $v[] = $filtro['origem'] === 'manual' ? '' : $filtro['origem']; }
if (isset(LINGUAS[$filtro['lingua']])) { $onde[] = 'lingua=?'; $v[] = $filtro['lingua']; }
$onde = implode(' AND ', $onde);
$total = (int)consulta("SELECT COUNT(*) n FROM artigos WHERE $onde", $v)[0]['n'];
$paginas = max(1, (int)ceil($total / 20));
$pg = max(1, min($paginas, (int)$g('pg')));
$lista = consulta("SELECT * FROM artigos WHERE $onde ORDER BY data DESC, id DESC LIMIT 20 OFFSET " . ($pg - 1) * 20, $v);
$opcoes = function (string $k, string $todas, array $l) use ($filtro): string {
    $h = "<select name='$k' aria-label='$todas'><option value=''>$todas</option>";
    foreach ($l as $c => $t) $h .= "<option value='$c'" . ($filtro[$k] === $c ? ' selected' : '') . '>' . e($t) . '</option>';
    return "$h</select>";
};
$ir = fn(int $n) => '?' . e(http_build_query(['p' => 'materias', 'pg' => $n] + array_filter($filtro)));
?>
<section class="cartao tabela">
<form class="filtros" method="get"><input type="hidden" name="p" value="materias"><input type="search" name="q" placeholder="Buscar por título ou etiqueta" aria-label="Buscar" value="<?= e($filtro['q']) ?>">
<?= $opcoes('lingua', 'Todas as línguas', array_map(fn($l) => $l['nome'], LINGUAS)) ?><?= $opcoes('categoria', 'Todas as categorias', array_map(fn($c) => $c[0], CATEGORIAS)) ?><?= $opcoes('situacao', 'Todas as situações', ['publicada' => 'Publicada', 'agendada' => 'Agendada', 'rascunho' => 'Rascunho']) ?><?= $opcoes('origem', 'Todas as origens', $origens) ?>
<button class="b claro">Filtrar</button><?php if (array_filter($filtro)): ?><a href="?p=materias">Limpar</a><?php endif ?></form>
<?php if ($lista): ?><table><thead><tr><th>Matéria</th><th>Língua</th><th>Categoria</th><th>Situação</th><th>Origem</th><th>Data</th><th><span class="so">Ações</span></th></tr></thead><tbody>
<?php foreach ($lista as $a): $no_ar = $a['publicado'] && $a['data'] <= date('Y-m-d H:i:s'); ?>
<tr><td class="nome"><a href="?editar=<?= $a['id'] ?>"><?= e($a['titulo']) ?></a><?= $a['destaque'] ? ' <span class="selo">Manchete</span>' : '' ?></td>
<td data-t="Língua"><?= LINGUAS[$a['lingua']]['nome'] ?? '' ?></td><td data-t="Categoria"><?= e(CATEGORIAS[$a['categoria']][0] ?? '') ?></td><td data-t="Situação"><?= situacao($a) ?></td><td data-t="Origem"><?= $origens[$a['origem'] ?: 'manual'] ?? '' ?></td><td data-t="Data" class="data"><?= hora($a['data']) ?></td>
<td class="acoes"><?php if ($no_ar): ?><a href="<?= e(link_artigo($a)) ?>" target="_blank">Ver</a><?php endif ?>
<?= botao('alternar', $a['publicado'] ? 'Despublicar' : 'Publicar', 'elo', ['id' => $a['id']]) ?><?= botao('apagar', 'Apagar', 'elo perigo', ['id' => $a['id']], 'Apagar esta matéria? Não dá para desfazer.') ?></td></tr>
<?php endforeach ?></tbody></table>
<footer><span><?= $total === 1 ? '1 matéria' : "$total matérias" ?></span><?php if ($paginas > 1): ?><nav aria-label="Páginas"><?= $pg > 1 ? "<a href='{$ir($pg - 1)}'>Anterior</a>" : '' ?><span>Página <?= $pg ?> de <?= $paginas ?></span><?= $pg < $paginas ? "<a href='{$ir($pg + 1)}'>Próxima</a>" : '' ?></nav><?php endif ?></footer>
<?php else: ?><p class="vazio"><?= array_filter($filtro) ? 'Nenhuma matéria com esses filtros.' : 'Nenhuma matéria ainda.' ?></p><?php endif ?></section>
