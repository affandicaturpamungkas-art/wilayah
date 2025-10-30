<?php
// File: koneksi_wilayah.php

//--- Konfigurasi Database Wilayah---
$dbhost_wilayah = 'localhost';
$dbuser_wilayah = 'u215075621_docwilayah';
$dbpass_wilayah = 'Bismillah4miin';
$dbname_wilayah = 'u215075621_docwilayah';
$dbdsn_wilayah = "mysql:dbname={$dbname_wilayah};host={$dbhost_wilayah}";

try {
    // Buat objek koneksi PDO
    $db_wilayah = new PDO($dbdsn_wilayah, $dbuser_wilayah, $dbpass_wilayah);
    // Atur mode error untuk menampilkan exception jika terjadi kesalahan
    $db_wilayah->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Jika koneksi gagal, hentikan skrip dan tampilkan pesan error
    die("Error: Koneksi ke database wilayah gagal. " . $e->getMessage());
}