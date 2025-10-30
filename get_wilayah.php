<?php
header("Content-Type: text/html");

require_once 'koneksi_wilayah.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $wil_config = [
        2 => ['length' => 5,  'name' => 'Kota/Kabupaten'],
        5 => ['length' => 8,  'name' => 'Kecamatan'],
        8 => ['length' => 13, 'name' => 'Kelurahan/Desa'],
    ];

    $id = $_GET['id'];
    $n = strlen($id);

    if (isset($wil_config[$n])) {
        $m = $wil_config[$n]['length'];
        $placeholder = $wil_config[$n]['name'];

        $query = $db_wilayah->prepare("SELECT kode, nama FROM wilayah WHERE LEFT(kode, :n) = :id AND CHAR_LENGTH(kode) = :m ORDER BY nama");
        $query->execute([':n' => $n, ':id' => $id, ':m' => $m]);
        
        echo "<option value=''>Pilih {$placeholder}</option>";
        while ($d = $query->fetch(PDO::FETCH_OBJ)) {
            echo "<option value='{$d->kode}'>{$d->nama}</option>";
        }
    }
} else {
    $query_prov = $db_wilayah->prepare("SELECT kode, nama FROM wilayah WHERE CHAR_LENGTH(kode)=2 ORDER BY nama");
    $query_prov->execute();
    echo "<option value=''>Pilih Provinsi</option>";
    while ($data_prov = $query_prov->fetch(PDO::FETCH_OBJ)) {
        echo '<option value="' . $data_prov->kode . '">' . $data_prov->nama . '</option>';
    }
}
?>