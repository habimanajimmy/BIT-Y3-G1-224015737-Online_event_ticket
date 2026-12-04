<?php
session_start();

require_once __DIR__ . '/database.php';

$database = new Database();
$db = $database->getConnection();

$baseUrl = rtrim(str_replace('/public/index.php', '', $_SERVER['SCRIPT_NAME']), '/');
if ($baseUrl === '') {
    $baseUrl = '';
}

function assetUrl(string $path): string
{
    global $baseUrl;
    return $baseUrl . '/public/assets/' . ltrim($path, '/');
}
