<?php
require_once __DIR__ . '/../config/config.php';
function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function redirect(string $url): void { header('Location: ' . $url); exit; }
function room_pin(): string { return (string)random_int(100000, 999999); }
function urlp(string $path=''): string { return rtrim(BASE_PATH, '/') . '/' . ltrim($path, '/'); }
function app_url(string $path=''): string { return rtrim(APP_URL, '/') . '/' . ltrim($path, '/'); }
function json_out(array $data): void { header('Content-Type: application/json; charset=utf-8'); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
function short_text($s,$len=90): string { return mb_strimwidth((string)$s,0,$len,'...','UTF-8'); }
