<?php
include 'navbar.php';
require_once 'koneksi_aplikasi.php';

$stmt = $db_aplikasi->prepare("SELECT * FROM alamat_tersimpan ORDER BY id DESC");
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h3>Riwayat Alamat Tersimpan</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Provinsi</th>
                            <th>Kabupaten/Kota</th>
                            <th>Kecamatan</th>
                            <th>Desa/Kelurahan</th>
                            <th>Alamat Lengkap</th>
                            <th>Waktu Simpan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($results) > 0): ?>
                            <?php $nomor = 1; ?>
                            <?php foreach ($results as $row): ?>
                                <tr>
                                    <td><?= $nomor++; ?></td>
                                    <td><?= htmlspecialchars($row['provinsi_nama']); ?></td>
                                    <td><?= htmlspecialchars($row['kabupaten_nama']); ?></td>
                                    <td><?= htmlspecialchars($row['kecamatan_nama']); ?></td>
                                    <td><?= htmlspecialchars($row['desa_nama']); ?></td>
                                    <td><?= nl2br(htmlspecialchars($row['alamat_lengkap'])); ?></td>
                                    <td><?= htmlspecialchars($row['waktu_simpan']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data alamat yang tersimpan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body> </html>