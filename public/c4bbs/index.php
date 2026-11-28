<?php
// Forward /c4bbs/ to the CI4 front controller (workaround for physical public/c4bbs directory).
chdir(dirname(__DIR__));
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = dirname(__DIR__) . '/index.php';
require dirname(__DIR__) . '/index.php';
