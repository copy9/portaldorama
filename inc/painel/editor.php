<?php $v = fn(string $k) => e((string)($editar[$k] ?? '')); ?>
<form class="editor" method="post" enctype="multipart/form-data" action="<?= $aqui ?>"><?= csrf() ?><input type="hidden" name="id" value="<?= $v('id') ?>">
<div class="pilha"><section class="cartao">
<label class="campo">Título<input class="grande" name="titulo" maxlength="160" required data-conta="70" value="<?= $v('titulo') ?>"></label>
<label class="campo">Resumo<textarea name="resumo" rows="2" maxlength="240" required data-conta="155"><?= $v('resumo') ?></textarea></label>
<label class="campo">Texto<textarea class="corpo" name="corpo" rows="22" required><?= $v('corpo') ?></textarea></label>
<details><summary>Como formatar o texto</summary><p>Deixe uma linha em branco entre parágrafos. Use <code>## Subtítulo</code>, <code>- item de lista</code>, <code>**negrito**</code>, <code>[texto](https://link)</code> e <code>:: Nome | 17,1</code> para barra de audiência.</p></details></section></div>
<div class="pilha"><section class="cartao"><h2>Publicação</h2>
<label class="marca-campo"><input type="checkbox" name="publicado"<?= !empty($editar['publicado']) ? ' checked' : '' ?>><span>Publicar<small>Desmarque para salvar como rascunho</small></span></label>
<label class="marca-campo"><input type="checkbox" name="destaque"<?= !empty($editar['destaque']) ? ' checked' : '' ?>><span>Manchete da página inicial</span></label>
<label class="campo">Data e hora<input type="datetime-local" name="data" required value="<?= e(str_replace(' ', 'T', substr((string)($editar['data'] ?? ''), 0, 16))) ?>"></label>
<div class="botoes"><button class="b" name="acao" value="salvar">Salvar</button><a class="b claro" href="?p=materias">Cancelar</a></div></section>
<section class="cartao"><h2>Classificação</h2>
<label class="campo">Língua<select name="lingua"><?php foreach (LINGUAS as $s => $d): ?><option value="<?= $s ?>"<?= ($v('lingua') ?: 'pt') === $s ? ' selected' : '' ?>><?= $d['nome'] ?></option><?php endforeach ?></select></label>
<label class="campo">Categoria<select name="categoria"><?php foreach (CATEGORIAS as $s => $c): ?><option value="<?= $s ?>"<?= $v('categoria') === $s ? ' selected' : '' ?>><?= $c[0] ?></option><?php endforeach ?></select></label>
<label class="campo">Etiqueta<input name="tag" maxlength="24" placeholder="Nome curto da série ou grupo" value="<?= $v('tag') ?>"></label>
<label class="campo">Palavra-chave<input name="foco" maxlength="60" placeholder="Como as pessoas buscam no Google" value="<?= $v('foco') ?>"></label></section>
<section class="cartao"><h2>Capa</h2>
<?php if (!empty($editar['imagem'])): ?><img class="previa" src="<?= e(url('uploads/' . $editar['imagem'])) ?>" alt="Foto atual"><label class="marca-campo"><input type="checkbox" name="sem_imagem"><span>Remover a foto atual</span></label><?php endif ?>
<label class="campo">Foto (JPG, PNG ou WebP, até 5 MB)<input type="file" name="imagem" accept="image/jpeg,image/png,image/webp"></label>
<label class="campo">Crédito da foto<input name="credito" maxlength="300" placeholder="Autor, licença" value="<?= $v('credito') ?>"></label>
<p class="dica">Sem foto, a capa mostra a etiqueta em destaque.</p><input type="hidden" name="cena" value="<?= $v('cena') ?: array_key_first(CENAS) ?>"></section>
<section class="cartao"><h2>Fonte</h2><label class="campo">Nome<input name="fonte_nome" value="<?= $v('fonte_nome') ?>"></label><label class="campo">Link<input type="url" name="fonte_url" value="<?= $v('fonte_url') ?>"></label></section></div></form>
