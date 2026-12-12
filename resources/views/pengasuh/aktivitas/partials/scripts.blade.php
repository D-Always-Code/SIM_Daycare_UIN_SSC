<script>
    function openCreateAktivitasForAnak(anakId, namaAnak) {
        document.getElementById('create_akt_anak_id').value = anakId;
        document.getElementById('create_akt_nama_anak').innerText = namaAnak;
        document.getElementById('create_akt_judul').value = '';
        document.getElementById('create_akt_deskripsi').value = '';
        openModal('modal-create-aktivitas');
    }

    function openBatchAktivitasModal() {
        document.querySelectorAll('.batch-akt-anak-checkbox').forEach(cb => cb.checked = true);
        openModal('modal-batch-aktivitas');
    }

    let allAktChecked = true;
    function toggleAllAnakAktivitasBatch() {
        allAktChecked = !allAktChecked;
        document.querySelectorAll('.batch-akt-anak-checkbox').forEach(cb => cb.checked = allAktChecked);
    }

    function openDetailAktivitasModal(namaAnak, judul, waktu, kategori, deskripsi, fotoUrl = '') {
        document.getElementById('detail_akt_anak').innerText = namaAnak;
        document.getElementById('detail_akt_judul').innerText = judul;
        document.getElementById('detail_akt_waktu').innerText = waktu + ' WIB';
        document.getElementById('detail_akt_kategori').innerText = kategori;
        document.getElementById('detail_akt_deskripsi').innerText = deskripsi;

        const fotoWrapper = document.getElementById('detail_akt_foto_wrapper');
        const fotoImg = document.getElementById('detail_akt_foto_img');
        if (fotoUrl && fotoUrl.trim() !== '') {
            fotoImg.src = fotoUrl;
            fotoWrapper.classList.remove('hidden');
        } else {
            fotoImg.src = '';
            fotoWrapper.classList.add('hidden');
        }

        openModal('modal-detail-aktivitas');
    }

    function openEditAktivitasModal(id, namaAnak, waktu, judul, deskripsi) {
        document.getElementById('edit_display_nama_anak').innerText = namaAnak;
        document.getElementById('form-edit-aktivitas').action = `{{ url('pengasuh/aktivitas') }}/${id}`;
        if (waktu && waktu.length > 5) {
            waktu = waktu.substring(0, 5);
        }
        document.getElementById('edit_input_waktu').value = waktu || '';
        document.getElementById('edit_input_judul').value = judul || '';
        document.getElementById('edit_input_deskripsi').value = deskripsi || '';
        openModal('modal-edit-aktivitas');
    }
</script>
