<?php
require __DIR__ . '/inc/base.php';
require __DIR__ . '/inc/cenas.php';
require __DIR__ . '/inc/hermes.php';
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => ($_SERVER['HTTPS'] ?? '') === 'on']);
session_name('portal');
session_start();
header('X-Frame-Options: DENY');
header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');

$_SESSION['csrf'] ??= bin2hex(random_bytes(20));
$cfg = is_file(__DIR__ . '/data/config.php') ? require __DIR__ . '/data/config.php' : null;
$aqui = url('admin.php');
$acao = (string)($_POST['acao'] ?? '');
$erro = '';

function voltar(string $aviso, string $q = ''): never
{
    $_SESSION['aviso'] = $aviso;
    header('Location: ' . url('admin.php') . $q);
    exit;
}
function texto(string $k): string { return trim(is_string($_POST[$k] ?? null) ? $_POST[$k] : ''); }
function csrf(): string { return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">'; }
function data_valida(string $f, string $v): bool { $d = DateTime::createFromFormat($f, $v); return $d && $d->format($f) === $v; }

function apagar_imagem(?string $img): void
{
    if ($img && is_file(RAIZ . '/uploads/' . basename($img))) unlink(RAIZ . '/uploads/' . basename($img));
}

/** Confere se o arquivo é mesmo uma imagem e grava com nome novo. */
function receber_imagem(): ?string
{
    $f = $_FILES['imagem'] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 5 * 1024 * 1024) throw new RuntimeException('A imagem precisa ter até 5 MB.');
    $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][@getimagesize($f['tmp_name'])[2] ?? 0] ?? null;
    if (!$ext) throw new RuntimeException('Envie uma imagem JPG, PNG ou WebP.');
    $nome = bin2hex(random_bytes(10)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], RAIZ . '/uploads/' . $nome)) throw new RuntimeException('Não consegui gravar a imagem.');
    return $nome;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], texto('csrf'))) voltar('A sessão expirou. Tente de novo.');
    if ($acao === 'entrar' && $cfg) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        db()->prepare('DELETE FROM tentativas WHERE quando<?')->execute([time() - 900]);
        if (consulta('SELECT COUNT(*) n FROM tentativas WHERE ip=?', [$ip])[0]['n'] >= 8) voltar('Muitas tentativas. Espere 15 minutos.');
        if (password_verify((string)($_POST['senha'] ?? ''), $cfg['senha'])) {
            session_regenerate_id(true);
            $_SESSION['ok'] = true;
            voltar('');
        }
        db()->prepare('INSERT INTO tentativas VALUES(?,?)')->execute([$ip, time()]);
        voltar('Senha incorreta.');
    }
    if (empty($_SESSION['ok'])) voltar('Entre para continuar.');
    if ($acao === 'sair') { $_SESSION = []; session_regenerate_id(true); header('Location: ' . $aqui); exit; }

    if (str_starts_with($acao, 'hermes_')) hermes_acao($acao);

    if ($acao === 'salvar') {
        $id = (int)texto('id');
        $antes = $id ? (consulta('SELECT * FROM artigos WHERE id=?', [$id])[0] ?? null) : null;
        if ($id && !$antes) voltar('Essa matéria não existe mais.');
        $c = ['categoria' => texto('categoria'), 'tag' => mb_substr(texto('tag'), 0, 24), 'titulo' => texto('titulo'), 'resumo' => texto('resumo'), 'corpo' => texto('corpo'), 'cena' => texto('cena'),
              'fonte_nome' => texto('fonte_nome'), 'fonte_url' => texto('fonte_url'), 'destaque' => (int)isset($_POST['destaque']), 'publicado' => (int)isset($_POST['publicado'])];
        $quando = str_replace('T', ' ', texto('data')) . ':00';
        try {
            if (!isset(CATEGORIAS[$c['categoria']], CENAS[$c['cena']])) throw new RuntimeException('Escolha categoria e capa.');
            if ($c['titulo'] === '' || $c['resumo'] === '' || $c['corpo'] === '') throw new RuntimeException('Preencha título, resumo e texto.');
            if ($c['fonte_url'] !== '' && !preg_match('~^https?://~', $c['fonte_url'])) throw new RuntimeException('O link da fonte precisa começar com http.');
            if (!data_valida('Y-m-d H:i:s', $quando)) throw new RuntimeException('Data inválida.');
            // O campo de data não tem segundos: mantém os originais se o minuto não mudou.
            $c['data'] = $antes && substr($antes['data'], 0, 16) === substr($quando, 0, 16) ? $antes['data'] : $quando;
            $nova = receber_imagem();
            $c['imagem'] = $nova ?? (isset($_POST['sem_imagem']) ? null : ($antes['imagem'] ?? null));
            if (!$antes) {
                $base = $slug = criar_slug($c['titulo']);
                for ($i = 2; consulta('SELECT 1 FROM artigos WHERE slug=?', [$slug]); $i++) $slug = "$base-$i";
                $c['slug'] = $slug;
            }
            db()->beginTransaction();
            if ($c['destaque']) db()->exec('UPDATE artigos SET destaque=0');
            $k = array_keys($c);
            if ($antes) db()->prepare('UPDATE artigos SET ' . implode('=?,', $k) . '=? WHERE id=?')->execute([...array_values($c), $id]);
            else db()->prepare('INSERT INTO artigos(' . implode(',', $k) . ') VALUES(' . rtrim(str_repeat('?,', count($k)), ',') . ')')->execute(array_values($c));
            db()->commit();
            if ($antes && $antes['imagem'] !== $c['imagem']) apagar_imagem($antes['imagem']);
            voltar(!$c['publicado'] ? 'Rascunho salvo.' : ($c['data'] > date('Y-m-d H:i:s') ? 'Matéria agendada.' : 'Matéria publicada.'));
        } catch (RuntimeException $x) {
            if (db()->inTransaction()) db()->rollBack();
            $erro = $x instanceof PDOException ? 'Não consegui salvar. Tente de novo.' : $x->getMessage();
        }
    }
    if ($acao === 'apagar') {
        $a = consulta('SELECT imagem FROM artigos WHERE id=?', [(int)texto('id')])[0] ?? null;
        db()->prepare('DELETE FROM artigos WHERE id=?')->execute([(int)texto('id')]);
        apagar_imagem($a['imagem'] ?? null);
        voltar('Matéria apagada.');
    }
    if ($acao === 'agenda') {
        if (!data_valida('Y-m-d', texto('data')) || texto('titulo') === '') voltar('Informe data e título.', '#agenda');
        db()->prepare('INSERT INTO agenda(data,titulo,onde,detalhe) VALUES(?,?,?,?)')->execute([texto('data'), texto('titulo'), texto('onde'), texto('detalhe')]);
        voltar('Estreia incluída.', '#agenda');
    }
    if ($acao === 'agenda_apagar') {
        db()->prepare('DELETE FROM agenda WHERE id=?')->execute([(int)texto('id')]);
        voltar('Estreia removida.', '#agenda');
    }
}
$aviso = $_SESSION['aviso'] ?? '';
unset($_SESSION['aviso']);
$dentro = !empty($_SESSION['ok']);
$editar = null;
if ($dentro && $erro) $editar = array_filter($_POST, 'is_string') + ['imagem' => null];
elseif ($dentro && isset($_GET['editar'])) $editar = consulta('SELECT * FROM artigos WHERE id=?', [(int)$_GET['editar']])[0] ?? null;
elseif ($dentro && isset($_GET['nova'])) $editar = ['publicado' => 1, 'data' => date('Y-m-d H:i')];
$v = fn(string $k) => e((string)($editar[$k] ?? ''));
?><!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Painel | Portal Dorama</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Onest:wght@400;600;800&family=Unbounded:wght@600;800&display=swap">
<link rel="stylesheet" href="<?= ativo('estilo.css') ?>">
<style>
.painel{max-width:900px;margin:auto;padding:34px 18px 80px;display:grid;gap:26px}.painel h1{font-size:34px}
form.f{display:grid;gap:18px;background:var(--cartao);padding:26px;border-radius:30px}label{display:grid;gap:7px;font-weight:600}
.painel input:not([type=checkbox]),select,textarea{width:100%;min-height:50px;padding:12px 18px;border:0;border-radius:18px;background:var(--campo);color:var(--tinta);font-weight:400}
.dois{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr));gap:18px}.m{display:flex;align-items:center;gap:12px;min-height:44px}.m input{width:22px;height:22px;accent-color:var(--rosa)}
.b{display:inline-grid;place-items:center;min-height:48px;padding:8px 26px;border:0;border-radius:99px;background:var(--rosa);color:#1b0713;font-weight:800;text-decoration:none;cursor:pointer}.b.s{background:var(--campo);color:var(--tinta)}
.l{display:grid;gap:10px}.l li{display:flex;gap:14px;align-items:center;padding:14px 18px;background:var(--cartao);border-radius:22px}.l li>div{flex:1}.l a.t{font-weight:700}
.barra{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between}.dica{color:var(--suave);font-size:15px}
</style></head><body><main class="painel">
<div class="barra"><h1>Painel</h1><div class="barra"><a href="<?= url() ?>">Ver o site</a><?php if ($dentro): ?><form method="post"><?= csrf() ?><button class="b s" name="acao" value="sair">Sair</button></form><?php endif ?></div></div>
<?php if ($aviso || $erro): ?><p class="aviso" role="status"><?= e($erro ?: $aviso) ?></p><?php endif ?>
<?php if (!$cfg): ?><p>O painel ainda não tem senha. No servidor, rode <code>php ferramentas/criar-senha.php</code>.</p>
<?php elseif (!$dentro): ?>
<form class="f" method="post"><?= csrf() ?><label>Senha<input type="password" name="senha" autocomplete="current-password" required autofocus></label><div><button class="b" name="acao" value="entrar">Entrar</button></div></form>
<?php elseif ($editar): ?>
<h2><?= empty($editar['id']) ? 'Nova matéria' : 'Editar matéria' ?></h2>
<form class="f" method="post" enctype="multipart/form-data" action="<?= $aqui ?>"><?= csrf() ?><input type="hidden" name="id" value="<?= $v('id') ?>">
<label>Título<input name="titulo" maxlength="160" required value="<?= $v('titulo') ?>"></label>
<label>Nome curto, como “Tantara” (aparece na etiqueta da capa)<input name="tag" maxlength="24" value="<?= $v('tag') ?>"></label>
<label>Resumo em uma frase<input name="resumo" maxlength="240" required value="<?= $v('resumo') ?>"></label>
<div class="dois"><label>Categoria<select name="categoria"><?php foreach (CATEGORIAS as $s => $c): ?><option value="<?= $s ?>"<?= $v('categoria') === $s ? ' selected' : '' ?>><?= $c[0] ?></option><?php endforeach ?></select></label>
<label>Publicar em<input type="datetime-local" name="data" required value="<?= e(str_replace(' ', 'T', substr((string)($editar['data'] ?? ''), 0, 16))) ?>"></label></div>
<label>Texto<textarea name="corpo" rows="16" required><?= $v('corpo') ?></textarea></label>
<p class="dica">Deixe uma linha em branco entre parágrafos. Use ## para subtítulo, - para lista, **negrito**, [texto](https://link) e “:: Nome | 17,1” para barra de audiência.</p>
<div class="dois"><label>Capa em 3D<select name="cena"><?php foreach (CENAS as $s => $n): ?><option value="<?= $s ?>"<?= $v('cena') === $s ? ' selected' : '' ?>><?= $n ?></option><?php endforeach ?></select></label>
<label>Ou envie uma foto (JPG, PNG, WebP)<input type="file" name="imagem" accept="image/jpeg,image/png,image/webp"></label></div>
<?php if (!empty($editar['imagem'])): ?><label class="m"><input type="checkbox" name="sem_imagem"> Remover a foto atual</label><?php endif ?>
<div class="dois"><label>Nome da fonte<input name="fonte_nome" value="<?= $v('fonte_nome') ?>"></label><label>Link da fonte<input type="url" name="fonte_url" value="<?= $v('fonte_url') ?>"></label></div>
<label class="m"><input type="checkbox" name="publicado"<?= !empty($editar['publicado']) ? ' checked' : '' ?>> Publicar (desmarque para rascunho)</label>
<label class="m"><input type="checkbox" name="destaque"<?= !empty($editar['destaque']) ? ' checked' : '' ?>> Manchete da página inicial</label>
<div class="barra"><button class="b" name="acao" value="salvar">Salvar</button><a href="<?= $aqui ?>">Cancelar</a></div></form>
<?php elseif (isset($_GET['hermes'])): require __DIR__ . '/inc/hermes-painel.php'; else: ?>
<div class="barra"><h2>Matérias</h2><div class="barra"><a class="b s" href="?hermes=1">Hermes</a><a class="b" href="?nova=1">Nova matéria</a></div></div>
<ul class="l"><?php foreach (consulta('SELECT id,titulo,categoria,data,publicado,destaque FROM artigos ORDER BY data DESC') as $a): ?>
<li><div><a class="t" href="?editar=<?= $a['id'] ?>"><?= e($a['titulo']) ?></a><p class="dica"><?= CATEGORIAS[$a['categoria']][0] ?? '' ?>, <?= data_br($a['data']) ?><?= !$a['publicado'] ? ', rascunho' : ($a['data'] > date('Y-m-d H:i:s') ? ', agendada' : '') ?><?= $a['destaque'] ? ', manchete' : '' ?></p></div>
<form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $a['id'] ?>"><button class="b s" name="acao" value="apagar" onclick="return confirm('Apagar esta matéria?')">Apagar</button></form></li><?php endforeach ?></ul>
<h2 id="agenda">Agenda</h2>
<form class="f" method="post"><?= csrf() ?><div class="dois"><label>Data<input type="date" name="data" required></label><label>Título<input name="titulo" required></label><label>Onde passa<input name="onde" required></label><label>Detalhe<input name="detalhe"></label></div><div><button class="b" name="acao" value="agenda">Incluir estreia</button></div></form>
<ul class="l"><?php foreach (consulta('SELECT * FROM agenda ORDER BY data') as $a): ?><li><div><b><?= e($a['titulo']) ?></b><p class="dica"><?= data_br($a['data']) ?>, <?= e($a['onde']) ?></p></div><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $a['id'] ?>"><button class="b s" name="acao" value="agenda_apagar">Remover</button></form></li><?php endforeach ?></ul>
<?php endif ?></main></body></html>
