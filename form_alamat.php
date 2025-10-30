<?php 
include 'navbar.php'; 
?>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h3>Formulir Alamat Wilayah</h3>
            </div>
            <div class="card-body">
                <form action="proses_form.php" method="POST">
                    <h4 class="mb-3 fw-bold">Alamat Domisili</h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="provinsi" class="form-label">Provinsi</label>
                            <select class="form-select" id="provinsi" name="provinsi" required><option value="">Memuat...</option></select>
                            <input type="hidden" name="provinsi_nama" id="provinsi_nama">
                        </div>
                        <div class="col-md-6">
                            <label for="kabupaten" class="form-label">Kabupaten/Kota</label>
                            <select class="form-select" id="kabupaten" name="kabupaten" required><option value="">Pilih Provinsi Dahulu</option></select>
                            <input type="hidden" name="kabupaten_nama" id="kabupaten_nama">
                        </div>
                        <div class="col-md-6">
                            <label for="kecamatan" class="form-label">Kecamatan</label>
                            <select class="form-select" id="kecamatan" name="kecamatan" required><option value="">Pilih Kabupaten/Kota Dahulu</option></select>
                            <input type="hidden" name="kecamatan_nama" id="kecamatan_nama">
                        </div>
                        <div class="col-md-6">
                            <label for="desa" class="form-label">Desa/Kelurahan</label>
                            <select class="form-select" id="desa" name="desa" required><option value="">Pilih Kecamatan Dahulu</option></select>
                            <input type="hidden" name="desa_nama" id="desa_nama">
                        </div>
                        <div class="col-12">
                            <label for="alamat_lengkap" class="form-label">Alamat Lengkap (Nama Jalan, RT/RW, No. Rumah)</label>
                            <textarea class="form-control" id="alamat_lengkap" name="alamat_lengkap" rows="3" required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Simpan Alamat</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="assets/js/wilayah.js"></script>
</body>
</html>