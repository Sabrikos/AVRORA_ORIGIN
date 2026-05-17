<?php
$documentRoot = realpath(__DIR__ . '/..');

if ($documentRoot) {
    $_SERVER['DOCUMENT_ROOT'] = $_SERVER['DOCUMENT_ROOT'] ?? $documentRoot;

    if (empty($_SERVER['DOCUMENT_ROOT']) || $_SERVER['DOCUMENT_ROOT'] === '/') {
        $_SERVER['DOCUMENT_ROOT'] = $documentRoot;
    }

    if (empty($_SERVER['SCRIPT_FILENAME']) && isset($_SERVER['argv'][0])) {
        $_SERVER['SCRIPT_FILENAME'] = realpath($_SERVER['argv'][0]) ?: $_SERVER['argv'][0];
    }

    if (empty($_SERVER['REQUEST_URI']) && !empty($_SERVER['SCRIPT_FILENAME'])) {
        $script = realpath($_SERVER['SCRIPT_FILENAME']);
        if ($script && str_starts_with($script, $documentRoot)) {
            $relative = str_replace('\\', '/', substr($script, strlen($documentRoot)));
            $_SERVER['REQUEST_URI'] = preg_replace('~/index\.php$~', '/', $relative);
        }
    }
}

$_SERVER['HTTP_HOST'] = $_SERVER['HTTP_HOST'] ?? '127.0.0.1:5500';
$_SERVER['SERVER_NAME'] = $_SERVER['SERVER_NAME'] ?? '127.0.0.1';
$_SERVER['SERVER_PORT'] = $_SERVER['SERVER_PORT'] ?? '5500';
$_SERVER['REQUEST_METHOD'] = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$_SERVER['REMOTE_ADDR'] = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

if (empty($_SERVER['REQUEST_URI'])) {
    $_SERVER['REQUEST_URI'] = '/';
}
