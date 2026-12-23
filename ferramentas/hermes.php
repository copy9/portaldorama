<?php
// Cron do Hermes, a cada 10 minutos: php /caminho/do/site/ferramentas/hermes.php
if (PHP_SAPI !== 'cli') exit;
require dirname(__DIR__) . '/inc/base.php';
require dirname(__DIR__) . '/inc/cenas.php';
require dirname(__DIR__) . '/inc/hermes.php';
touch(RAIZ . '/data/cron'); // Com o cron vivo, as visitas não disparam rodadas (ver hermes_apos_visita).
hermes_no_horario();
