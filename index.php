<?php
declare(strict_types=1);
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(32));

require_once __DIR__ . '/app/Core/Database.php';
require_once __DIR__ . '/app/Core/Router.php';
require_once __DIR__ . '/app/Models/SiswaRepository.php';
require_once __DIR__ . '/app/Controllers/SiswaController.php';
require_once __DIR__ . '/app/Controllers/KelasController.php';

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

try {
    $repo = new SiswaRepository(Database::koneksi());
    $siswa = new SiswaController($repo);
    $kelas = new KelasController($repo);
    $router = new Router();
    $router->get('siswa', [$siswa, 'index']);
    $router->get('siswa/edit', [$siswa, 'edit']);
    $router->get('kelas', [$kelas, 'index']);
    $router->post('siswa/tambah', [$siswa, 'tambah']);
    $router->post('siswa/ubah', [$siswa, 'ubah']);
    $router->post('siswa/hapus', [$siswa, 'hapus']);
    $route = $_GET['r'] ?? 'siswa';
    $router->dispatch($_SERVER['REQUEST_METHOD'], is_string($route) ? $route : '');
} catch (PDOException $ex) {
    http_response_code(500);
    exit(e('Database belum siap. Periksa MySQL, pdo_mysql dan impor database/sekolah.sql.'));
}
