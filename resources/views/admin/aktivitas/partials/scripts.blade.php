{{-- Scripts JavaScript Aktivitas Admin --}}
<script>
    function openCreateAktivitasModal(anakId = '', namaAnak = '') {
        const hiddenInput   = document.getElementById('create_anak_id_hidden');
        const selectWrapper = document.getElementById('create_anak_select_wrapper');
        const infoBox       = document.getElementById('create_anak_info');
        const namaDisplay   = document.getElementById('create_anak_nama_display');
        const selectEl      = document.getElementById('create_select_anak');

        if (anakId) {
            hiddenInput.value       = anakId;
            namaDisplay.innerText   = namaAnak;
            infoBox.classList.remove('hidden');
            selectWrapper.classList.add('hidden');
            selectEl.removeAttribute('required');
        } else {
            hiddenInput.value = '';
            infoBox.classList.add('hidden');
            selectWrapper.classList.remove('hidden');
            selectEl.setAttribute('required', 'required');
        }

        openModal('modal-create-aktivitas');
    }

    function openDetailAktivitasModal(namaAnak, judul, waktu, kategori, deskripsi, fotoUrl = '') {
        document.getElementById('detail_akt_anak').innerText     = namaAnak;
        document.getElementById('detail_akt_judul').innerText    = judul;
        document.getElementById('detail_akt_waktu').innerText    = waktu + ' WIB';
        document.getElementById('detail_akt_kategori').innerText = kategori;
        document.getElementById('detail_akt_deskripsi').innerText = deskripsi;

        const fotoWrapper = document.getElementById('detail_akt_foto_wrapper');
        const fotoImg     = document.getElementById('detail_akt_foto_img');

        if (fotoUrl && fotoUrl.trim() !== '') {
            fotoImg.src = fotoUrl;
            fotoWrapper.classList.remove('hidden');
        } else {
            fotoImg.src = '';
            fotoWrapper.classList.add('hidden');
        }

        openModal('modal-detail-aktivitas');
    }

    // Handle form submit: inject anak_id dari select bila tidak dari card
    document.getElementById('form-create-aktivitas').addEventListener('submit', function () {
        const hidden   = document.getElementById('create_anak_id_hidden');
        const selectEl = document.getElementById('create_select_anak');

        if (!hidden.value && selectEl && selectEl.value) {
            hidden.value = selectEl.value;
        }
    });
</script>
