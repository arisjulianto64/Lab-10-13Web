<?php
ob_start();
session_start();
foreach (['Database', 'Form', 'Auth'] as $c) require_once __DIR__ . "/class/$c.php";
function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

$seg = array_values(array_filter(explode('/', trim($_SERVER['PATH_INFO'] ?? '', '/'))));
$key = ($seg[0] ?? 'artikel') . '/' . ($seg[1] ?? 'index');
$routes = ['artikel/index', 'artikel/tambah', 'artikel/ubah', 'artikel/hapus', 'artikel/api-demo',
    'auth/register', 'auth/login', 'auth/logout', 'dashboard/index', 'dashboard/profil', 'admin/kelola'];
if (in_array($key, ['artikel/index', 'artikel/tambah', 'artikel/ubah', 'artikel/hapus', 'artikel/api-demo', 'dashboard/index', 'dashboard/profil'], true)) Auth::requireLogin();
if ($key === 'admin/kelola') Auth::requireRole('admin');

include __DIR__ . '/template/header.php';
if (in_array($key, $routes, true)) require __DIR__ . "/module/$key.php";
else { http_response_code(404); echo '<h2>404 - Halaman tidak ditemukan</h2>'; }
include __DIR__ . '/template/footer.php';
