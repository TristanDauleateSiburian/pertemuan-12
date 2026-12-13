<?php require __DIR__ . '/header.php' ?>
<p>Kelola nomor induk, nama, dan penempatan kelas siswa.</p>
<?php if ($pesan): ?><p class="notice" role="status"><?= e($pesan) ?></p><?php endif ?>
<div class="grid">
<section>
<div class="top"><h2>Data terdaftar</h2><span><?= e(count($data)) ?> siswa</span></div>
<div class="scroll"><table>
<thead><tr><th>NIS</th><th>Nama lengkap</th><th>Kelas</th><th>Aksi</th></tr></thead>
<tbody>
<?php if (!$data): ?><tr><td colspan="4">Belum ada siswa. Isi formulir untuk menambah data pertama.</td></tr><?php endif ?>
<?php foreach ($data as $s): ?>
<tr><td><?= e($s['nis']) ?></td><td><b><?= e($s['nama']) ?></b></td><td><span><?= e($s['kelas']) ?></span></td>
<td><form method="post" action="index.php?r=siswa/hapus" onsubmit="return confirm('Hapus data siswa ini?')">
<input type="hidden" name="token" value="<?= e($token) ?>">
<input type="hidden" name="id" value="<?= e($s['id']) ?>">
<a href="?r=siswa/edit&amp;id=<?= e($s['id']) ?>#form">Ubah</a>
<button class="hapus">Hapus</button></form></td></tr>
<?php endforeach ?>
</tbody></table></div>
</section>
<section id="form">
<h2><?= e($id ? 'Ubah siswa' : 'Tambah siswa') ?></h2>
<?php if ($error): ?><p role="alert"><?= e($error) ?></p><?php endif ?>
<form method="post" action="index.php?r=<?= e($id ? 'siswa/ubah' : 'siswa/tambah') ?>">
<input type="hidden" name="token" value="<?= e($token) ?>">
<input type="hidden" name="id" value="<?= e($id) ?>">
<label>NIS<input name="nis" inputmode="numeric" pattern="[0-9]{1,15}" maxlength="15" required placeholder="Contoh 004" value="<?= e($form['nis']) ?>"></label>
<label>Nama lengkap<input name="nama" maxlength="100" required placeholder="Masukkan nama siswa" value="<?= e($form['nama']) ?>"></label>
<label>Kelas<select name="kelas_id" required><option value="">Pilih kelas</option>
<?php foreach ($kelas as $key => $namaKelas): ?>
<option value="<?= e($key) ?>" <?= e((int)$form['kelas_id'] === $key ? 'selected' : '') ?>><?= e($namaKelas) ?></option>
<?php endforeach ?>
</select></label>
<button><?= e($id ? 'Simpan perubahan' : 'Tambah siswa') ?></button>
<?php if ($id): ?><a class="batal" href="index.php">Batal</a><?php endif ?>
</form></section>
</div></main></body></html>
