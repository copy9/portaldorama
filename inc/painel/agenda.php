<div class="duas"><section class="cartao tabela"><header><h2>Estreias</h2></header>
<?php if ($l = consulta('SELECT * FROM agenda ORDER BY data>=? DESC, data', [date('Y-m-d')])): ?><table><thead><tr><th>Título</th><th>Onde passa</th><th>Data</th><th><span class="so">Ações</span></th></tr></thead><tbody>
<?php foreach ($l as $a): ?><tr<?= $a['data'] < date('Y-m-d') ? ' class="passou"' : '' ?>><td class="nome"><?= e($a['titulo']) ?><small><?= e($a['detalhe']) ?></small></td><td data-t="Onde passa"><?= e($a['onde']) ?></td><td data-t="Data" class="data"><?= data_br($a['data']) ?></td><td class="acoes"><?= botao('agenda_apagar', 'Remover', 'elo perigo', ['id' => $a['id']], 'Remover esta estreia?') ?></td></tr><?php endforeach ?></tbody></table>
<?php else: ?><p class="vazio">Nenhuma estreia marcada.</p><?php endif ?></section>
<section class="cartao"><h2>Incluir estreia</h2><form method="post" action="<?= $aqui ?>"><?= csrf() ?>
<label class="campo">Título<input name="titulo" required></label><label class="campo">Data<input type="date" name="data" required></label><label class="campo">Onde passa<input name="onde" required></label><label class="campo">Detalhe<input name="detalhe"></label>
<button class="b" name="acao" value="agenda">Incluir</button></form></section></div>
