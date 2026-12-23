<?php
register_shutdown_function('hermes_apos_visita');
$h = hermes_config();
$marca = fn(string $k, string $t) => '<label class="m"><input type="checkbox" name="' . $k . '"' . ($h[$k] === '1' ? ' checked' : '') . "> $t</label>";
$trabalhando = $h['pedido'] === '1' || hermes_trabalhando();
$prox = null;
if ($h['ativo'] === '1') foreach (['today', 'tomorrow'] as $dia) foreach (hermes_horarios($h['horarios']) as $hr) if (!$prox && strtotime("$dia $hr") > time()) $prox = ($dia === 'today' ? 'hoje' : 'amanhã') . " às $hr";
?>
<div class="barra"><h2>Hermes</h2><a href="<?= $aqui ?>">Voltar às matérias</a></div>
<p><?= $h['ativo'] === '1' ? 'Postagem automática ligada. Próxima rodada ' . e($prox) . '.' : 'Postagem automática desligada.' ?></p>
<form class="f" method="post" action="<?= $aqui ?>"><?= csrf() ?>
<?= $marca('ativo', 'Postar automaticamente') ?>
<?php foreach (['chave' => ['Chave do Google Gemini', 'https://aistudio.google.com/apikey'], 'groq' => ['Chave do Groq (reserva, opcional)', 'https://console.groq.com/keys'], 'openrouter' => ['Chave do OpenRouter (reserva, opcional)', 'https://openrouter.ai/keys'], 'pexels' => ['Chave do Pexels (fotos, opcional)', 'https://www.pexels.com/api/']] as $k => [$nome, $onde]): ?>
<div><label><?= $nome ?><input type="password" name="<?= $k ?>" autocomplete="off" placeholder="<?= $h[$k] !== '' ? 'Chave salva. Preencha só para trocar.' : 'Cole a chave aqui' ?>"></label>
<?php if ($h[$k] !== ''): ?><label class="m"><input type="checkbox" name="sem_<?= $k ?>"> Apagar esta chave</label><?php else: ?><p class="dica">Grátis em <a href="<?= $onde ?>" target="_blank" rel="noopener"><?= substr($onde, 8) ?></a></p><?php endif ?></div>
<?php endforeach ?>
<label>Fontes, uma por linha: Nome | endereço do feed RSS<textarea name="fontes" rows="5"><?= e($h['fontes']) ?></textarea></label>
<label>Buscas por assunto, uma por linha (opcional)<textarea name="buscas" rows="3" placeholder="dorama Netflix"><?= e($h['buscas']) ?></textarea></label>
<label>Estilo do texto (opcional)<textarea name="estilo" rows="3"><?= e($h['estilo']) ?></textarea></label>
<label>Horários (de Brasília)<input name="horarios" value="<?= e($h['horarios']) ?>"></label>
<div class="dois"><label>Matérias por rodada<input type="number" name="por_rodada" min="1" max="10" value="<?= e($h['por_rodada']) ?>"></label>
<label>Palavras por matéria<input type="number" name="palavras" min="200" max="1200" value="<?= e($h['palavras']) ?>"></label>
<label>Idade máxima da notícia, em horas<input type="number" name="idade" min="1" max="168" value="<?= e($h['idade']) ?>"></label></div>
<?= $marca('rascunho', 'Salvar como rascunho para eu revisar antes') ?>
<?= $marca('fotos', 'Buscar foto de licença livre (sem uma boa, usa a capa em 3D)') ?>
<?= $marca('rede', 'Receber e publicar matérias da Rede Hermes') ?>
<div><button class="b" name="acao" value="hermes_salvar">Salvar</button></div></form>
<?php if (!$trabalhando): ?><form method="post" action="<?= $aqui ?>"><?= csrf() ?><button class="b s" name="acao" value="hermes_agora">Escrever uma matéria agora</button> <span class="dica">Leva alguns minutos.</span></form><?php endif ?>
<h2 id="registro">Registro</h2>
<?php if ($trabalhando): ?><p class="aviso" role="status">O Hermes está trabalhando. O registro se atualiza sozinho.</p>
<script>
const olha = setInterval(async () => {
  const d = new DOMParser().parseFromString(await (await fetch(location.href)).text(), 'text/html');
  const novo = d.querySelector('#registro ~ ul');
  if (novo) document.querySelector('#registro ~ ul').replaceWith(novo);
  if (!d.querySelector('#registro ~ .aviso')) { clearInterval(olha); document.querySelector('#registro ~ .aviso').textContent = 'O Hermes terminou.'; }
}, 8000);
</script><?php endif ?>
<ul class="l"><?php foreach (consulta('SELECT * FROM hermes_registro ORDER BY id DESC LIMIT 30') as $r): ?><li><div><?= $r['tipo'] === 'erro' ? '<b>Erro.</b> ' : '' ?><?= e($r['texto']) ?><p class="dica"><?= data_br($r['quando']) ?>, <?= substr($r['quando'], 11, 5) ?></p></div></li><?php endforeach ?></ul>
