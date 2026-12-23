<?php
$agora = date('Y-m-d H:i:s');
$n = consulta("SELECT COALESCE(SUM(publicado=1 AND data<=:a),0) no_ar, COALESCE(SUM(publicado=1 AND data>:a),0) agendadas, COALESCE(SUM(publicado=0),0) rascunhos,
    COALESCE(SUM(publicado=1 AND data<=:a AND data>=:s),0) semana, COALESCE(SUM(origem='hermes' AND data>=:s),0) robo FROM artigos", [':a' => $agora, ':s' => date('Y-m-d H:i:s', time() - 7 * 86400)])[0];
$prox = hermes_proxima($h);
?>
<div class="numeros">
<a href="?p=materias&amp;situacao=publicada"><span>No ar</span><strong><?= $n['no_ar'] ?></strong><small><?= $n['semana'] ?> nos últimos 7 dias</small></a>
<a href="?p=materias&amp;situacao=agendada"><span>Agendadas</span><strong><?= $n['agendadas'] ?></strong><small>Saem sozinhas na data</small></a>
<a href="?p=materias&amp;situacao=rascunho"><span>Rascunhos</span><strong><?= $n['rascunhos'] ?></strong><small>Esperando revisão</small></a>
<a href="?p=materias&amp;origem=hermes"><span>Escritas pelo Hermes</span><strong><?= $n['robo'] ?></strong><small>Nos últimos 7 dias</small></a>
</div>
<div class="duas">
<section class="cartao"><header><h2>Últimas matérias</h2><a href="?p=materias">Ver todas</a></header>
<ul class="linhas"><?php foreach (consulta('SELECT * FROM artigos ORDER BY data DESC LIMIT 7') as $a): ?><li><div><a href="?editar=<?= $a['id'] ?>"><?= e($a['titulo']) ?></a><small><?= e(CATEGORIAS[$a['categoria']][0] ?? '') ?> · <?= hora($a['data']) ?></small></div><?= situacao($a) ?></li><?php endforeach ?></ul></section>
<div class="pilha">
<section class="cartao"><header><h2>Hermes</h2><span class="selo <?= $trabalhando ? 'alerta' : ($h['ativo'] === '1' ? 'bom' : 'neutro') ?>"><?= $trabalhando ? 'Trabalhando' : ($h['ativo'] === '1' ? 'Automático ligado' : 'Automático pausado') ?></span></header>
<dl class="dados"><div><dt>Próxima rodada</dt><dd><?= $prox ? hora(date('Y-m-d H:i:s', $prox)) : 'Nenhuma marcada' ?></dd></div><div><dt>Fontes e buscas</dt><dd><?= count(hermes_fontes($h['fontes'])) + count(hermes_linhas($h['buscas'])) ?></dd></div><div><dt>Erros em 24 horas</dt><dd><?= $erros ? "<a href='?p=hermes&amp;s=registro&amp;so=erro'>$erros</a>" : '0' ?></dd></div></dl>
<a class="b claro" href="?p=hermes">Abrir o Hermes</a></section>
<section class="cartao"><header><h2>Próximas estreias</h2><a href="?p=agenda">Agenda</a></header>
<?php $ag = consulta('SELECT * FROM agenda WHERE data>=? ORDER BY data LIMIT 4', [date('Y-m-d')]); ?>
<?php if ($ag): ?><ul class="linhas"><?php foreach ($ag as $a): ?><li><div><?= e($a['titulo']) ?><small><?= e($a['onde']) ?></small></div><span class="data"><?= data_br($a['data']) ?></span></li><?php endforeach ?></ul><?php else: ?><p class="vazio">Nenhuma estreia marcada.</p><?php endif ?></section>
</div></div>
