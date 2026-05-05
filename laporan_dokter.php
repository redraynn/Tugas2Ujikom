<?php
require_once 'DokterRepository.php';

/**
 * Menangani request GET untuk laporan rekap kunjungan dokter.
 * Mengembalikan output dalam format JSON.
 */

// 1. Set Header Content-Type menjadi JSON
header('Content-Type: application/json');

// 2. Ambil parameter bulan dan tahun dari request GET
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : (int)date('m');
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');

try {
    // 3. Panggil Repository untuk mengambil data
    $repository = new DokterRepository();
    $data = $repository->getRekapKunjungan($bulan, $tahun);

    // 4. Kirim response sukses
    echo json_encode([
        'status' => 'success',
        'periode' => ['bulan' => $bulan, 'tahun' => $tahun],
        'data' => $data
    ]);
} catch (Exception $e) {
    // 5. Kirim response error jika terjadi masalah
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}