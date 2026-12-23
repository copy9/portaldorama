<?php
// Uso local: php -S localhost:8080 ferramentas/servidor.php   (faz o papel do .htaccess)
$raiz = dirname(__DIR__);
$p = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (preg_match('~^/(inc|data|ferramentas)(/|$)|/\.~', $p)) { http_response_code(403); exit; }
if ($p !== '/' && is_file($raiz . $p)) return false;
$_SERVER['SCRIPT_NAME'] = '/index.php';
require $raiz . '/index.php';
