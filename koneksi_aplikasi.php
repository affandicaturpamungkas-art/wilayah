<?php
// File: koneksi_aplikasi.php
// Koneksi ini digunakan untuk database utama aplikasi (penyimpanan alamat).

$dbhost_aplikasi = 'localhost';
$dbuser_aplikasi = 'u215075621_db_lokasi_user';        // Ganti dengan user Anda
$dbpass_aplikasi = 'Bismillah4miin';            // Ganti dengan password Anda
$dbname_aplikasi = 'u215075621_db_lokasi_user'; // Ganti dengan NAMA DATABASE UTAMA ANDA
$dbdsn_aplikasi  = "mysql:dbname={$dbname_aplikasi};host={$dbhost_aplikasi}";

try {
    $db_aplikasi = new PDO($dbdsn_aplikasi, $dbuser_aplikasi, $dbpass_aplikasi);
    $db_aplikasi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Jika koneksi gagal, hentikan skrip dan tampilkan pesan error
    die("Error: Koneksi ke database aplikasi gagal. " . $e->getMessage());
}
?>