<?php

$documentRoot = __DIR__ . '/..';
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = realpath($documentRoot . $path);

if ($file && strpos($file, realpath($documentRoot)) === 0 && is_file($file)) {
    return false;
}

if ($file && is_dir($file) && is_file($file . '/index.php')) {
    require $file . '/index.php';
    return true;
}

require $documentRoot . '/bitrix/urlrewrite.php';

