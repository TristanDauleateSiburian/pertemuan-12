<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($judul) ?> | Ruang Kelas</title>
<link rel="stylesheet" href="public/style.css">
</head>
<body>
<header><div><strong><i>RK</i> Ruang Kelas</strong>
<nav><a href="index.php" class="<?= e($judul === 'Daftar siswa' ? 'aktif' : '') ?>">Daftar siswa</a>
<a href="?r=kelas" class="<?= e($judul === 'Rekap kelas' ? 'aktif' : '') ?>">Rekap kelas</a></nav>
</div></header>
<main>
<p class="label">DATA AKADEMIK</p>
<h1><?= e($judul) ?></h1>
