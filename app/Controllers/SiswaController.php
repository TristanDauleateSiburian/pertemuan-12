<?php
declare(strict_types=1);

final class SiswaController
{
    public function __construct(private SiswaRepository $repo) {}

    public function index(): void
    {
        $this->tampil(0, ['nis'=>'', 'nama'=>'', 'kelas_id'=>0]);
    }

    private function tampil(int $id, array $form, string $error = ''): void
    {
        $kelas = $this->repo->kelas();
        $data = $this->repo->semua();
        $token = $_SESSION['token'];
        $pesan = $_SESSION['pesan'] ?? '';
        unset($_SESSION['pesan']);
        $judul = 'Daftar siswa';
        require __DIR__ . '/../Views/siswa.php';
    }

    private function ambilSiswa($nilai): array
    {
        $id = filter_var($nilai, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        $siswa = $id ? $this->repo->cari($id) : null;
        if (!$siswa) {
            http_response_code(404);
            exit(e('Siswa tidak ditemukan.'));
        }
        return $siswa;
    }

    public function edit(): void
    {
        $siswa = $this->ambilSiswa($_GET['id'] ?? null);
        $this->tampil((int)$siswa['id'], $siswa);
    }

    public function tambah(): void
    {
        $this->simpan(0);
    }

    public function ubah(): void
    {
        $siswa = $this->ambilSiswa($_POST['id'] ?? null);
        $this->simpan((int)$siswa['id']);
    }

    private function simpan(int $id): void
    {
        $nis = is_string($_POST['nis'] ?? null) ? trim($_POST['nis']) : '';
        $nama = is_string($_POST['nama'] ?? null) ? trim($_POST['nama']) : '';
        $k = filter_var($_POST['kelas_id'] ?? '', FILTER_VALIDATE_INT);
        $form = ['nis'=>$nis, 'nama'=>$nama, 'kelas_id'=>$k];
        if (!preg_match('/^[0-9]{1,15}$/D', $nis)) {
            $error = 'NIS harus berisi 1 sampai 15 angka.';
        } elseif (!preg_match('/^.{1,100}$/uD', $nama) || !isset($this->repo->kelas()[$k])) {
            $error = 'Lengkapi nama dan pilih kelas yang tersedia.';
        } else {
            try {
                if ($id) {
                    $this->repo->ubah($id, $nis, $nama, $k);
                    $this->kembali('Data siswa berhasil diubah.');
                }
                $this->repo->tambah($nis, $nama, $k);
                $this->kembali('Siswa berhasil ditambahkan.');
            } catch (PDOException $ex) {
                if (($ex->errorInfo[1] ?? 0) !== 1062) {
                    throw $ex;
                }
                $error = 'NIS sudah terdaftar. Gunakan NIS lain.';
            }
        }
        $this->tampil($id, $form, $error);
    }

    public function hapus(): void
    {
        $siswa = $this->ambilSiswa($_POST['id'] ?? null);
        $this->repo->hapus((int)$siswa['id']);
        $this->kembali('Siswa berhasil dihapus.');
    }

    private function kembali(string $pesan): void
    {
        $_SESSION['pesan'] = $pesan;
        header('Location: index.php', true, 303);
        exit;
    }
}
