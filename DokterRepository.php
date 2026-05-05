<?php
require_once 'db_connection.php';

class DokterRepository
{
    private PDO $pdo;

    /**
     * Inisialisasi koneksi database melalui constructor.
     */
    public function __construct()
    {
        $this->pdo = getConnection();
    }

    /**
     * Mengambil rekap kunjungan dokter berdasarkan bulan dan tahun.
     * 
     * @param int $bulan Bulan dalam format angka (1-12).
     * @param int $tahun Tahun dalam format angka (YYYY).
     * @return array Data rekap kunjungan dokter.
     */
    public function getRekapKunjungan(int $bulan, int $tahun): array
    {
        $sql = "SELECT 
                    d.nama AS nama_dokter, 
                    d.spesialisasi, 
                    COUNT(p.id_pendaftaran) AS total_kunjungan, 
                    SUM(t.total_biaya) AS total_pendapatan, 
                    AVG(rm.id_rm) AS rata_rata_kepuasan 
                FROM dokter d
                JOIN jadwal_dokter jd ON d.id_dokter = jd.id_dokter
                LEFT JOIN pendaftaran p ON jd.id_jadwal = p.id_jadwal 
                    AND MONTH(p.tgl_daftar) = :bulan 
                    AND YEAR(p.tgl_daftar) = :tahun
                LEFT JOIN tagihan t ON p.id_pendaftaran = t.id_pendaftaran
                LEFT JOIN rekam_medis rm ON p.id_pendaftaran = rm.id_pendaftaran
                WHERE d.status_aktif = 1
                GROUP BY d.id_dokter, d.nama, d.spesialisasi";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':bulan' => $bulan,
            ':tahun' => $tahun
        ]);

        return $stmt->fetchAll();
    }
}