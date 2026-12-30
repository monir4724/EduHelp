<?php

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$publicFile = realpath(__DIR__.'/public/'.ltrim(urldecode($path), '/'));
$publicRoot = realpath(__DIR__.'/public');

if (
    $publicFile
    && $publicRoot
    && str_starts_with($publicFile, $publicRoot.DIRECTORY_SEPARATOR)
    && is_file($publicFile)
) {
    return false;
}

require __DIR__.'/public/index.php';
