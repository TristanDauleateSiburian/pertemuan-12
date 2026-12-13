<?php
declare(strict_types=1);

final class SiswaRepository
{
    public function __construct(private PDO $db) {}

    public function kelas(): array
    {
        return $this->db->query('SELECT id, nama FROM kelas ORDER BY nama')->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function semua(): array
    {
        return $this->db->query('SELECT s.*, k.nama AS kelas FROM siswa s
            JOIN kelas k ON k.id = s.kelas_id ORDER BY s.id')->fetchAll();
    }

    public function cari(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM siswa WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function tambah(string $nis, string $nama, int $kelas): int
    {
        $stmt = $this->db->prepare('INSERT INTO siswa (nis, nama, kelas_id) VALUES (?, ?, ?)');
        $stmt->execute([$nis, $nama, $kelas]);
        return (int) $this->db->lastInsertId();
    }

    public function ubah(int $id, string $nis, string $nama, int $kelas): void
    {
        $stmt = $this->db->prepare('UPDATE siswa SET nis = ?, nama = ?, kelas_id = ? WHERE id = ?');
        $stmt->execute([$nis, $nama, $kelas, $id]);
    }

    public function hapus(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM siswa WHERE id = ?');
        $stmt->execute([$id]);
    }
}
