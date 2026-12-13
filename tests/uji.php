<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') exit;
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Models/SiswaRepository.php';

function cek(bool $benar, string $label): void
{
    if (!$benar) throw new RuntimeException("Gagal - $label");
    echo "OK - $label", PHP_EOL;
}

$db = Database::koneksi();
$repo = new SiswaRepository($db);
$db->beginTransaction();
try {
    $kelas = array_key_first($repo->kelas());
    if (!$kelas) throw new RuntimeException('Impor sekolah.sql terlebih dahulu.');
    $nis = '00' . random_int(100000000, 999999999);
    $id = $repo->tambah($nis, "D'Angga", $kelas);
    cek($id > 0, 'Tambah siswa');
    $row = $repo->cari($id);
    cek($row['nis'] === $nis && $row['nama'] === "D'Angga", 'NIS dan nama bertanda petik tetap utuh');
    cek(in_array($id, array_column($repo->semua(), 'id')), 'Siswa muncul di daftar');
    $repo->ubah($id, $nis, 'Dina', $kelas);
    cek($repo->cari($id)['nama'] === 'Dina', 'Ubah nama');
    $repo->hapus($id);
    cek($repo->cari($id) === null, 'Hapus siswa');
} finally {
    $db->rollBack();
}

