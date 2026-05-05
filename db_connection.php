<?php

/**
 * Membuat koneksi ke database menggunakan PDO.
 * 
 * @return PDO Instance koneksi database.
 * @throws PDOException Jika terjadi kesalahan koneksi.
 */
function getConnection(): PDO
{
    $host = '127.0.0.1';
    $dbname = 'simrs'; // Sesuaikan dengan nama database Anda
    $user = 'root';
    $pass = '';

    try {
        $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        return new PDO($dsn, $user, $pass, $options);
    } catch (PDOException $e) {
        die("Koneksi gagal: " . $e->getMessage());
    }
}