<?php

header("Content-Security-Policy: default-src 'self'; script-src 'self' 'wasm-unsafe-eval'; style-src 'self'; img-src 'self' data: blob: https://sipinjam.sedulang.web.id; font-src 'self' data:; connect-src 'self' https://sipinjam.sedulang.web.id; worker-src 'self' blob:; frame-src 'none'; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'");
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header('Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=()');

$documentRoot = realpath(__DIR__ . '/../build/web');
if ($documentRoot === false) {
    http_response_code(500);
    exit('Web build directory not found');
}

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$relativePath = is_string($requestPath) ? rawurldecode($requestPath) : '/';
$candidate = realpath($documentRoot . DIRECTORY_SEPARATOR . ltrim(str_replace('/', DIRECTORY_SEPARATOR, $relativePath), DIRECTORY_SEPARATOR));

if ($candidate !== false && is_dir($candidate)) {
    $candidate = realpath($candidate . DIRECTORY_SEPARATOR . 'index.html');
}

$rootPrefix = rtrim($documentRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
if ($candidate === false || strpos(strtolower($candidate), strtolower($rootPrefix)) !== 0 || !is_file($candidate)) {
    http_response_code(404);
    exit('Not Found');
}

$contentTypes = [
    'css' => 'text/css; charset=utf-8',
    'html' => 'text/html; charset=utf-8',
    'ico' => 'image/x-icon',
    'jpeg' => 'image/jpeg',
    'jpg' => 'image/jpeg',
    'js' => 'application/javascript; charset=utf-8',
    'json' => 'application/json; charset=utf-8',
    'mjs' => 'application/javascript; charset=utf-8',
    'otf' => 'font/otf',
    'png' => 'image/png',
    'svg' => 'image/svg+xml',
    'ttf' => 'font/ttf',
    'wasm' => 'application/wasm',
    'webp' => 'image/webp',
    'woff' => 'font/woff',
    'woff2' => 'font/woff2',
];
$extension = strtolower(pathinfo($candidate, PATHINFO_EXTENSION));
header('Content-Type: ' . ($contentTypes[$extension] ?? 'application/octet-stream'));
header('Content-Length: ' . filesize($candidate));

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
    readfile($candidate);
}
