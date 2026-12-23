<?php
require __DIR__ . '/inc/base.php';
require __DIR__ . '/inc/cenas.php';
require __DIR__ . '/inc/hermes.php';
ir_para_oficial();
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => ($_SERVER['HTTPS'] ?? '') === 'on']);
session_name('portal');
session_start();
header('X-Frame-Options: DENY');
header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');
hermes_db();

$_SESSION['csrf'] ??= bin2hex(random_bytes(20));
$cfg = is_file(__DIR__ . '/data/config.php') ? require __DIR__ . '/data/config.php' : null;
$aqui = url('admin.php');
$acao = (string)($_POST['acao'] ?? '');
$erro = '';

/** Volta para uma tela do painel com um aviso. */
function voltar(string $aviso, string $q = ''): void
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

/** Resposta para a janela de login do site (entrar.js). */
function responder(array $r): void
{
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($r, JSON_UNESCAPED_UNICODE);
    exit;
}

/** Confere a senha. No máximo 5 erros por endereço a cada 15 minutos. */
function entrar(?array $cfg): void
{
    if (!$cfg) responder(['ok' => false, 'aviso' => 'O painel ainda não tem senha. No servidor, rode php ferramentas/criar-senha.php.']);
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    // Em IPv6 uma mesma conexão tem muitos endereços: conta pela rede (/64).
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) $ip = bin2hex(substr((string)inet_pton($ip), 0, 8));
    db()->prepare('DELETE FROM tentativas WHERE quando<?')->execute([time() - 900]);
    // Conta antes de conferir, para vários pedidos ao mesmo tempo não passarem do limite.
    db()->prepare('INSERT INTO tentativas VALUES(?,?)')->execute([$ip, time()]);
    $id = (int)db()->lastInsertId();
    $n = (int)consulta('SELECT COUNT(*) n FROM tentativas WHERE ip=? AND rowid<=?', [$ip, $id])[0]['n'];
    if ($n > 5) {
        db()->prepare('DELETE FROM tentativas WHERE rowid=?')->execute([$id]);
        $min = max(1, (int)ceil((consulta('SELECT MIN(quando) q FROM tentativas WHERE ip=?', [$ip])[0]['q'] + 900 - time()) / 60));
        responder(['ok' => false, 'aviso' => "Muitas tentativas. Tente de novo em $min " . ($min === 1 ? 'minuto.' : 'minutos.')]);
    }
    if (!password_verify(is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '', $cfg['senha'])) {
        responder(['ok' => false, 'aviso' => 'Senha incorreta. ' . ($n === 5 ? 'Espere 15 minutos para tentar de novo.' : ($n === 4 ? 'Resta 1 tentativa.' : 'Restam ' . (5 - $n) . ' tentativas.'))]);
    }
    db()->prepare('DELETE FROM tentativas WHERE ip=?')->execute([$ip]);
    session_regenerate_id(true);
    $_SESSION['ok'] = true;
    $_SESSION['csrf'] = bin2hex(random_bytes(20));
    responder(['ok' => true]);
}

if (isset($_GET['entrar'])) responder(['csrf' => $_SESSION['csrf']]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $certo = hash_equals($_SESSION['csrf'], texto('csrf'));
    if ($acao === 'entrar') { if ($certo) entrar($cfg); responder(['ok' => false, 'aviso' => 'A sessão expirou. Tente de novo.']); }
    if (!$certo) voltar('A sessão expirou. Tente de novo.');
    if (empty($_SESSION['ok'])) voltar('Entre para continuar.');
    if ($acao === 'sair') { $_SESSION = []; session_regenerate_id(true); header('Location: ' . url()); exit; }

    if (str_starts_with($acao, 'hermes_')) hermes_acao($acao);

    if ($acao === 'salvar') {
        $id = (int)texto('id');
        $antes = $id ? (consulta('SELECT * FROM artigos WHERE id=?', [$id])[0] ?? null) : null;
        if ($id && !$antes) voltar('Essa matéria não existe mais.', '?p=materias');
        $c = ['lingua' => texto('lingua'), 'foco' => mb_substr(texto('foco'), 0, 60), 'categoria' => texto('categoria'), 'tag' => mb_substr(texto('tag'), 0, 24), 'titulo' => texto('titulo'), 'resumo' => texto('resumo'), 'corpo' => texto('corpo'), 'cena' => texto('cena'),
              'credito' => mb_substr(texto('credito'), 0, 300), 'fonte_nome' => texto('fonte_nome'), 'fonte_url' => texto('fonte_url'), 'destaque' => (int)isset($_POST['destaque']), 'publicado' => (int)isset($_POST['publicado'])];
        $quando = str_replace('T', ' ', texto('data')) . ':00';
        try {
            if (!isset(LINGUAS[$c['lingua']])) throw new RuntimeException('Escolha a língua.');
            if (!isset(CATEGORIAS[$c['categoria']], CENAS[$c['cena']])) throw new RuntimeException('Escolha categoria e capa.');
            if ($c['titulo'] === '' || $c['resumo'] === '' || $c['corpo'] === '') throw new RuntimeException('Preencha título, resumo e texto.');
            if ($c['fonte_url'] !== '' && !preg_match('~^https?://~', $c['fonte_url'])) throw new RuntimeException('O link da fonte precisa começar com http.');
            if (!data_valida('Y-m-d H:i:s', $quando)) throw new RuntimeException('Data inválida.');
            // O campo de data não tem segundos: mantém os originais se o minuto não mudou.
            $c['data'] = $antes && substr($antes['data'], 0, 16) === substr($quando, 0, 16) ? $antes['data'] : $quando;
            $nova = receber_imagem();
            $c['imagem'] = $nova ?? (isset($_POST['sem_imagem']) ? null : ($antes['imagem'] ?? null));
            if (!$antes) {
                $base = $slug = hermes_slug($c, $c['lingua']);
                for ($i = 2; consulta('SELECT 1 FROM artigos WHERE slug=?', [$slug]); $i++) $slug = "$base-$i";
                $c['slug'] = $slug;
            }
            db()->beginTransaction();
            if ($c['destaque']) db()->prepare('UPDATE artigos SET destaque=0 WHERE lingua=?')->execute([$c['lingua']]);
            $k = array_keys($c);
            if ($antes) db()->prepare('UPDATE artigos SET ' . implode('=?,', $k) . '=? WHERE id=?')->execute([...array_values($c), $id]);
            else db()->prepare('INSERT INTO artigos(' . implode(',', $k) . ') VALUES(' . rtrim(str_repeat('?,', count($k)), ',') . ')')->execute(array_values($c));
            db()->commit();
            if ($antes && $antes['imagem'] !== $c['imagem']) apagar_imagem($antes['imagem']);
            voltar(!$c['publicado'] ? 'Rascunho salvo.' : ($c['data'] > date('Y-m-d H:i:s') ? 'Matéria agendada.' : 'Matéria publicada.'), '?p=materias');
        } catch (RuntimeException $x) {
            if (db()->inTransaction()) db()->rollBack();
            $erro = $x instanceof PDOException ? 'Não consegui salvar. Tente de novo.' : $x->getMessage();
        }
    }
    if ($acao === 'apagar') {
        $a = consulta('SELECT imagem FROM artigos WHERE id=?', [(int)texto('id')])[0] ?? null;
        db()->prepare('DELETE FROM artigos WHERE id=?')->execute([(int)texto('id')]);
        apagar_imagem($a['imagem'] ?? null);
        voltar('Matéria apagada.', '?p=materias');
    }
    if ($acao === 'alternar') {
        db()->prepare('UPDATE artigos SET publicado=1-publicado WHERE id=?')->execute([(int)texto('id')]);
        voltar('Situação da matéria alterada.', '?p=materias');
    }
    if ($acao === 'agenda') {
        if (!data_valida('Y-m-d', texto('data')) || texto('titulo') === '') voltar('Informe data e título.', '?p=agenda');
        db()->prepare('INSERT INTO agenda(data,titulo,onde,detalhe) VALUES(?,?,?,?)')->execute([texto('data'), texto('titulo'), texto('onde'), texto('detalhe')]);
        voltar('Estreia incluída.', '?p=agenda');
    }
    if ($acao === 'agenda_apagar') {
        db()->prepare('DELETE FROM agenda WHERE id=?')->execute([(int)texto('id')]);
        voltar('Estreia removida.', '?p=agenda');
    }
}
$aviso = $_SESSION['aviso'] ?? '';
unset($_SESSION['aviso']);
$dentro = !empty($_SESSION['ok']);
// Sem login não há página própria: volta ao site com a janela de entrada aberta.
if (!$dentro) { header('Location: ' . url() . '#entrar'); exit; }

register_shutdown_function('hermes_apos_visita');
$h = hermes_config();
$trabalhando = $h['pedido'] === '1' || hermes_trabalhando();
$editar = null;
if ($erro) $editar = array_filter($_POST, 'is_string') + ['imagem' => null];
elseif (isset($_GET['editar'])) $editar = consulta('SELECT * FROM artigos WHERE id=?', [(int)$_GET['editar']])[0] ?? null;
elseif (isset($_GET['nova'])) $editar = ['publicado' => 1, 'data' => date('Y-m-d H:i')];
$telas = ['visao' => 'Visão geral', 'materias' => 'Matérias', 'agenda' => 'Agenda', 'hermes' => 'Hermes'];
$tela = $editar ? 'editor' : (isset($_GET['hermes']) ? 'hermes' : (is_string($_GET['p'] ?? null) && isset($telas[$_GET['p']]) ? $_GET['p'] : 'visao'));
require __DIR__ . '/inc/painel/pagina.php';
