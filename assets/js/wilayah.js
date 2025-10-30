document.addEventListener("DOMContentLoaded", function() {
    if (document.getElementById("provinsi")) {
        const provinsiSelect = document.getElementById("provinsi");
        const kabupatenSelect = document.getElementById("kabupaten");
        const kecamatanSelect = document.getElementById("kecamatan");
        const desaSelect = document.getElementById("desa");

        const provinsiNamaInput = document.getElementById("provinsi_nama");
        const kabupatenNamaInput = document.getElementById("kabupaten_nama");
        const kecamatanNamaInput = document.getElementById("kecamatan_nama");
        const desaNamaInput = document.getElementById("desa_nama");

        async function fetchWilayah(parentId = "") {
            try {
                const url = `get_wilayah.php?id=${parentId}&sid=${Math.random()}`;
                const response = await fetch(url);
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                return await response.text();
            } catch (error) {
                console.error("Gagal mengambil data wilayah:", error);
                return "<option value=''>Gagal memuat</option>";
            }
        }

        function updateHiddenInput(selectElement, inputElement) {
            if (selectElement.value) {
                inputElement.value = selectElement.options[selectElement.selectedIndex].text;
            } else {
                inputElement.value = "";
            }
        }

        provinsiSelect.addEventListener('change', async function() {
            const provId = this.value;
            updateHiddenInput(this, provinsiNamaInput);
            
            kabupatenSelect.innerHTML = '<option value="">Pilih Kabupaten/Kota</option>';
            kecamatanSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
            desaSelect.innerHTML = '<option value="">Pilih Desa</option>';

            if (provId) {
                kabupatenSelect.innerHTML = await fetchWilayah(provId);
            }
        });

        kabupatenSelect.addEventListener('change', async function() {
            const kabId = this.value;
            updateHiddenInput(this, kabupatenNamaInput);
            
            kecamatanSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
            desaSelect.innerHTML = '<option value="">Pilih Desa</option>';

            if (kabId) {
                kecamatanSelect.innerHTML = await fetchWilayah(kabId);
            }
        });
        
        kecamatanSelect.addEventListener('change', async function() {
            const kecId = this.value;
            updateHiddenInput(this, kecamatanNamaInput);

            desaSelect.innerHTML = '<option value="">Pilih Desa</option>';

            if (kecId) {
                desaSelect.innerHTML = await fetchWilayah(kecId);
            }
        });

        desaSelect.addEventListener('change', function() {
            updateHiddenInput(this, desaNamaInput);
        });

        // Inisialisasi: Muat daftar provinsi saat halaman pertama kali dibuka
        fetchWilayah().then(htmlOptions => {
            provinsiSelect.innerHTML = htmlOptions;
        });
    }
});