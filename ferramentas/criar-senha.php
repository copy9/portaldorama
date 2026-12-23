<?php
// Uso: php ferramentas/criar-senha.php   (pergunta a senha e grava só o hash em data/config.php)
if (PHP_SAPI !== 'cli') exit;
$senha = getenv('PORTAL_SENHA') ?: readline('Senha do painel (12 ou mais caracteres): ');
if (strlen((string)$senha) < 12) { fwrite(STDERR, "Use pelo menos 12 caracteres.\n"); exit(1); }
file_put_contents(dirname(__DIR__) . '/data/config.php', '<?php return ' . var_export(['senha' => password_hash($senha, PASSWORD_DEFAULT)], true) . ";\n");
echo "Senha gravada.\n";
