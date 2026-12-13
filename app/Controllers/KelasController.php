<?php
declare(strict_types=1);

final class KelasController
{
    public function __construct(private SiswaRepository $repo) {}

    public function index(): void
    {
        $judul = 'Rekap kelas';
        $kelas = $this->repo->kelas();
        $daftar = array_fill_keys(array_keys($kelas), []);
        foreach ($this->repo->semua() as $siswa) {
            $daftar[$siswa['kelas_id']][] = $siswa['nama'];
        }
        require __DIR__ . '/../Views/kelas.php';
    }
}
