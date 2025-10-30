<?php

require_once 'koneksi_aplikasi.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Akses tidak sah.");
}

$provinsi_kode    = $_POST['provinsi'] ?? null;
$provinsi_nama    = $_POST['provinsi_nama'] ?? null;
$kabupaten_kode   = $_POST['kabupaten'] ?? null;
$kabupaten_nama   = $_POST['kabupaten_nama'] ?? null;
$kecamatan_kode   = $_POST['kecamatan'] ?? null;
$kecamatan_nama   = $_POST['kecamatan_nama'] ?? null;
$desa_kode        = $_POST['desa'] ?? null;
$desa_nama        = $_POST['desa_nama'] ?? null;
$alamat_lengkap   = $_POST['alamat_lengkap'] ?? null;

$sql = "INSERT INTO alamat_tersimpan (
            provinsi_kode, provinsi_nama, 
            kabupaten_kode, kabupaten_nama, 
            kecamatan_kode, kecamatan_nama, 
            desa_kode, desa_nama, 
            alamat_lengkap
        ) VALUES (
            :prov_kode, :prov_nama, 
            :kab_kode, :kab_nama, 
            :kec_kode, :kec_nama, 
            :desa_kode, :desa_nama, 
            :alamat
        )";

$stmt = $db_aplikasi->prepare($sql);

$stmt->bindParam(':prov_kode', $provinsi_kode);
$stmt->bindParam(':prov_nama', $provinsi_nama);
$stmt->bindParam(':kab_kode', $kabupaten_kode);
$stmt->bindParam(':kab_nama', $kabupaten_nama);
$stmt->bindParam(':kec_kode', $kecamatan_kode);
$stmt->bindParam(':kec_nama', $kecamatan_nama);
$stmt->bindParam(':desa_kode', $desa_kode);
$stmt->bindParam(':desa_nama', $desa_nama);
$stmt->bindParam(':alamat', $alamat_lengkap);

try {
    $stmt->execute();
    
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Sukses</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Sukses!',
                text: 'Data alamat berhasil disimpan ke database.',
                confirmButtonText: 'OK'
            }).then(function() {
                window.location.href = 'form_alamat.php';
            });
        </script>
    </body>
    </html>
    ";

} catch (PDOException $e) {
    $errorMessage = json_encode("Terjadi kesalahan saat menyimpan data: " . $e->getMessage());

    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Gagal</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: {$errorMessage},
                confirmButtonText: 'Kembali'
            }).then(function() {
                window.history.back();
            });
        </script>
    </body>
    </html>
    ";
}
?>