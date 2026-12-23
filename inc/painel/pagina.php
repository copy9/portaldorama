<?php
/** Moldura do painel: menu lateral, cabeçalho e a tela escolhida em $tela. */
const DESENHOS = [
    'visao' => 'M4 4h7v7H4zM13 4h7v4h-7zM13 10h7v10h-7zM4 13h7v7H4z',
    'materias' => 'M5 4h14v16H5zM8 8h8M8 12h8M8 16h5',
    'agenda' => 'M4 6h16v14H4zM4 10h16M8 3v4M16 3v4',
    'hermes' => 'M13 3 5 14h6l-1 7 8-11h-6z',
    'site' => 'M14 4h6v6M20 4l-9 9M18 14v6H4V6h6',
    'sair' => 'M10 4H5v16h5M9 12h11M16 8l4 4-4 4',
];
function desenho(string $n): string { return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . DESENHOS[$n] . '"/></svg>'; }

function situacao(array $a): string
{
    [$c, $t] = !$a['publicado'] ? ['neutro', 'Rascunho'] : ($a['data'] > date('Y-m-d H:i:s') ? ['alerta', 'Agendada'] : ['bom', 'Publicada']);
    return "<span class='selo $c'>$t</span>";
}
function hora(string $iso): string
{
    $d = substr($iso, 0, 10);
    return ($d === date('Y-m-d') ? 'Hoje' : ($d === date('Y-m-d', strtotime('yesterday')) ? 'Ontem' : ($d === date('Y-m-d', strtotime('tomorrow')) ? 'Amanhã' : data_br($iso)))) . ', ' . substr($iso, 11, 5);
}
/** Botão que envia uma ação do painel. */
function botao(string $acao, string $texto, string $classe = 'b claro', array $campos = [], string $confirma = ''): string
{
    $h = '<form method="post" action="' . url('admin.php') . '"' . ($confirma ? ' data-confirma="' . e($confirma) . '"' : '') . '>' . csrf();
    foreach ($campos as $k => $v) $h .= '<input type="hidden" name="' . $k . '" value="' . e((string)$v) . '">';
    return "$h<button class='$classe' name='acao' value='$acao'>" . e($texto) . '</button></form>';
}
$erros = (int)consulta("SELECT COUNT(*) n FROM hermes_registro WHERE tipo='erro' AND quando>=?", [date('Y-m-d H:i:s', time() - 86400)])[0]['n'];
$titulo = $tela === 'editor' ? (empty($editar['id']) ? 'Nova matéria' : 'Editar matéria') : $telas[$tela];
?><!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= $titulo ?> | Painel Portal Dorama</title>
<link rel="stylesheet" href="<?= ativo('painel.css') ?>"></head><body>
<aside class="lado"><p class="marca">Portal Dorama</p>
<nav aria-label="Painel"><?php foreach ($telas as $k => $t): ?><a href="?p=<?= $k ?>"<?= $tela === $k || ($tela === 'editor' && $k === 'materias') ? ' aria-current="page"' : '' ?>><?= desenho($k) ?><?= $t ?><?= $k === 'hermes' && $erros ? "<b class='conta' title='Erros nas últimas 24 horas'>$erros</b>" : '' ?></a><?php endforeach ?></nav>
<div class="pe"><a href="<?= url() ?>" target="_blank"><?= desenho('site') ?>Ver o site</a><form method="post" action="<?= $aqui ?>"><?= csrf() ?><button name="acao" value="sair"><?= desenho('sair') ?>Sair</button></form></div></aside>
<main><header class="topo"><h1><?= $titulo ?></h1><?php if ($tela !== 'editor' && $tela !== 'hermes'): ?><a class="b" href="?nova=1">Nova matéria</a><?php endif ?></header>
<?php if ($aviso || $erro): ?><p class="aviso<?= $erro ? ' ruim' : '' ?>" role="status"><?= e($erro ?: $aviso) ?></p><?php endif ?>
<?php require __DIR__ . "/$tela.php" ?>
</main><script src="<?= ativo('painel.js') ?>"></script></body></html>
