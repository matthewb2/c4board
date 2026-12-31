<?php
// Forward /c4bbs/ to the CI4 front controller (workaround for physical public/c4bbs directory).
$_SERVER['SCRIPT_NAME'] = '/c4bbs/index.php';
$_SERVER['SCRIPT_FILENAME'] = dirname(__DIR__) . '/index.php';
require dirname(__DIR__) . '/index.php';
