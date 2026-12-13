<?php require __DIR__ . '/header.php' ?>
<p>Jumlah siswa dan daftar nama di setiap kelas mengikuti data pendaftaran terbaru.</p>
<section class="rekap"><div class="scroll">
<table><thead><tr><th>Kelas</th><th>Jumlah siswa</th><th>Nama siswa</th></tr></thead>
<tbody>
<?php foreach ($kelas as $id => $nama): ?>
<tr><td><span><?= e($nama) ?></span></td><td><?= e(count($daftar[$id])) ?></td>
<td><?= e(implode(', ', $daftar[$id]) ?: 'Belum ada siswa') ?></td></tr>
<?php endforeach ?>
</tbody></table>
</div></section></main></body></html>
