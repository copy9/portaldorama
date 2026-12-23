<?php
// Uso: php ferramentas/criar-senha.php   (pergunta a senha e grava só o hash em data/config.php)
if (PHP_SAPI !== 'cli') exit;
$senha = getenv('PORTAL_SENHA') ?: readline('Senha do painel (12 ou mais caracteres): ');
if (strlen((string)$senha) < 12) { fwrite(STDERR, "Use pelo menos 12 caracteres.\n"); exit(1); }
$arq = dirname(__DIR__) . '/data/config.php';
$c = is_file($arq) ? require $arq : [];
$c['senha'] = password_hash($senha, PASSWORD_DEFAULT);
file_put_contents($arq, '<?php return ' . var_export($c, true) . ";\n");
echo "Senha gravada.\n";
