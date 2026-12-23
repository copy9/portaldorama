<?php
$secoes = ['' => 'Automação', 'fontes' => 'Fontes', 'chaves' => 'Chaves', 'registro' => 'Registro'];
$s = is_string($_GET['s'] ?? null) && isset($secoes[$_GET['s']]) ? $_GET['s'] : '';
$prox = hermes_proxima($h);
$ultima = consulta("SELECT quando FROM hermes_registro WHERE tipo='ok' ORDER BY id DESC LIMIT 1")[0]['quando'] ?? null;
$falta = hermes_falta($h);
$marca = fn(string $k, string $t, string $d) => '<label class="marca-campo"><input type="checkbox" name="' . $k . '"' . ($h[$k] === '1' ? ' checked' : '') . "><span>$t<small>$d</small></span></label>";
$vazias = fn(array $l, $v) => $l ?: [$v];
?>
<section class="cartao estado"><div><span class="selo <?= $trabalhando ? 'alerta' : ($h['ativo'] === '1' ? 'bom' : 'neutro') ?>" id="estado"><?= $trabalhando ? 'Trabalhando agora' : ($h['ativo'] === '1' ? 'Automático ligado' : 'Automático pausado') ?></span>
<dl class="dados"><div><dt>Próxima rodada</dt><dd><?= $prox ? hora(date('Y-m-d H:i:s', $prox)) : 'Nenhuma marcada' ?></dd></div><div><dt>Última matéria</dt><dd><?= $ultima ? hora($ultima) : 'Nenhuma ainda' ?></dd></div><div><dt>Erros em 24 horas</dt><dd><?= $erros ?></dd></div></dl></div>
<div class="botoes"><?= $h['ativo'] === '1' ? botao('hermes_pausar', 'Pausar automático') : botao('hermes_ligar', 'Ligar automático', 'b') ?><?php if (!$trabalhando): ?><?= botao('hermes_agora', 'Escrever uma matéria agora') ?><?php endif ?></div></section>
<?php if ($falta): ?><p class="aviso">Para o Hermes funcionar, falta <?= $falta ?>.</p><?php endif ?>
<nav class="abas" aria-label="Seções do Hermes"><?php foreach ($secoes as $k => $t): ?><a href="?p=hermes<?= $k ? "&amp;s=$k" : '' ?>"<?= $k === $s ? ' aria-current="page"' : '' ?>><?= $t ?></a><?php endforeach ?></nav>
<?php if ($s === 'registro'): $so = ($_GET['so'] ?? '') === 'erro'; $l = consulta('SELECT * FROM hermes_registro' . ($so ? " WHERE tipo='erro'" : '') . ' ORDER BY id DESC LIMIT 100'); ?>
<section class="cartao tabela" id="registro"<?= $trabalhando ? ' data-vivo' : '' ?>><header><h2><?= $trabalhando ? 'O Hermes está trabalhando' : 'Atividade' ?></h2><a href="?p=hermes&amp;s=registro<?= $so ? '' : '&amp;so=erro' ?>"><?= $so ? 'Ver tudo' : 'Ver só os erros' ?></a></header>
<?php if ($l): ?><table><thead><tr><th>Quando</th><th>Tipo</th><th>O que aconteceu</th></tr></thead><tbody><?php foreach ($l as $r): ?><tr><td class="data"><?= hora($r['quando']) ?></td><td><span class="selo <?= ['ok' => 'bom', 'erro' => 'ruim'][$r['tipo']] ?? 'neutro' ?>"><?= ['ok' => 'Matéria', 'erro' => 'Erro'][$r['tipo']] ?? 'Andamento' ?></span></td><td class="nome"><?= e($r['texto']) ?></td></tr><?php endforeach ?></tbody></table>
<?php else: ?><p class="vazio"><?= $so ? 'Nenhum erro registrado.' : 'O Hermes ainda não rodou.' ?></p><?php endif ?></section>
<?php else: ?>
<form method="post" action="<?= $aqui ?>" class="pilha"><?= csrf() ?><input type="hidden" name="secao" value="<?= $s ?>">
<?php if ($s === 'fontes'): ?>
<section class="cartao"><h2>Sites que o Hermes lê</h2><p class="dica">Use o endereço do feed RSS. Se colocar o endereço do site, o Hermes tenta achar o feed.</p>
<div class="varios"><?php foreach ($vazias(hermes_fontes($h['fontes']), ['', '']) as [$nome, $end]): ?><div class="item fonte"><input name="fonte_nome[]" placeholder="Nome" aria-label="Nome da fonte" value="<?= e($nome) ?>"><input name="fonte_url[]" placeholder="https://site.com/feed" aria-label="Endereço do feed" value="<?= e($end) ?>"><button type="button" class="elo perigo" data-tirar>Remover</button></div><?php endforeach ?></div>
<button type="button" class="b claro" data-mais>Adicionar fonte</button></section>
<section class="cartao"><h2>Buscas por assunto</h2><p class="dica">Além dos sites, o Hermes procura estes assuntos no Bing Notícias.</p>
<div class="varios"><?php foreach ($vazias(hermes_linhas($h['buscas']), '') as $b): ?><div class="item"><input name="busca[]" placeholder="dorama Netflix" aria-label="Assunto" value="<?= e($b) ?>"><button type="button" class="elo perigo" data-tirar>Remover</button></div><?php endforeach ?></div>
<button type="button" class="b claro" data-mais>Adicionar busca</button></section>
<?php elseif ($s === 'chaves'): ?>
<section class="cartao"><h2>Chaves de acesso</h2><p class="dica">A do Gemini é obrigatória. As outras são opcionais. Deixe em branco para manter a chave salva.</p>
<?php foreach (['chave' => ['Google Gemini', 'Escreve as matérias', 'https://aistudio.google.com/apikey'], 'groq' => ['Groq', 'Reserva quando a cota do Gemini acaba', 'https://console.groq.com/keys'], 'openrouter' => ['OpenRouter', 'Segunda reserva', 'https://openrouter.ai/keys'], 'pexels' => ['Pexels', 'Mais opções de foto', 'https://www.pexels.com/api/']] as $k => [$nome, $uso, $onde]): ?>
<div class="chave"><div><strong><?= $nome ?></strong> <span class="selo <?= $h[$k] !== '' ? 'bom' : 'neutro' ?>"><?= $h[$k] !== '' ? 'Configurada' : 'Sem chave' ?></span><small><?= $uso ?>. <a href="<?= $onde ?>" target="_blank" rel="noopener">Pegar chave grátis</a></small></div>
<div><input type="password" name="<?= $k ?>" autocomplete="off" aria-label="Chave do <?= $nome ?>" placeholder="<?= $h[$k] !== '' ? 'Cole aqui para trocar' : 'Cole a chave aqui' ?>"><?php if ($h[$k] !== ''): ?><label class="marca-campo"><input type="checkbox" name="sem_<?= $k ?>"><span>Apagar esta chave</span></label><?php endif ?></div></div>
<?php endforeach ?></section>
<?php else: ?>
<section class="cartao"><h2>Horários</h2><p class="dica">Horário de Brasília. Em cada um, o Hermes lê as fontes e escreve as matérias da rodada.</p>
<div class="varios horas"><?php foreach ($vazias(hermes_horarios($h['horarios']), '') as $hr): ?><div class="item"><input type="time" name="horario[]" aria-label="Horário" value="<?= $hr ?>"><button type="button" class="elo perigo" data-tirar>Remover</button></div><?php endforeach ?></div>
<button type="button" class="b claro" data-mais>Adicionar horário</button></section>
<section class="cartao"><h2>Matérias</h2><div class="tres"><label class="campo">Por rodada<input type="number" name="por_rodada" min="1" max="10" value="<?= e($h['por_rodada']) ?>"></label><label class="campo">Por dia em cada outra língua<input type="number" name="por_dia_linguas" min="0" max="3" value="<?= e($h['por_dia_linguas']) ?>"></label><label class="campo">Tamanho, em palavras<input type="number" name="palavras" min="200" max="1200" value="<?= e($h['palavras']) ?>"></label><label class="campo">Idade máxima, em horas<input type="number" name="idade" min="1" max="168" value="<?= e($h['idade']) ?>"></label></div>
<?php $rod = count(hermes_horarios($h['horarios'])); $pt = $rod * (int)$h['por_rodada']; $ou = $rod ? (int)$h['por_dia_linguas'] : 0; ?>
<p class="dica">Por dia: até <?= $pt ?> em português<?= $ou ? " e $ou em cada uma das outras " . (count(LINGUAS) - 1) . ' línguas, ' . ($pt + $ou * (count(LINGUAS) - 1)) . ' no total' : '' ?>. Cada língua escreve sobre o que é mais buscado no seu país. Se a cota grátis das IAs acabar, o resto do dia fica para depois.</p>
<label class="campo">Orientações de estilo (opcional)<textarea name="estilo" rows="3" placeholder="Por exemplo: evite gírias e explique quem são os atores"><?= e($h['estilo']) ?></textarea></label></section>
<section class="cartao"><h2>Publicação</h2><?= $marca('rascunho', 'Salvar como rascunho', 'As matérias esperam a sua revisão antes de ir ao ar') ?><?= $marca('fotos', 'Buscar foto de licença livre', 'Sem uma foto boa, usa a capa padrão') ?><?= $marca('rede', 'Receber matérias da Rede Hermes', 'Só funciona com o site no domínio definitivo') ?></section>
<?php endif ?><div class="botoes"><button class="b" name="acao" value="hermes_salvar">Salvar alterações</button></div></form><?php endif ?>
