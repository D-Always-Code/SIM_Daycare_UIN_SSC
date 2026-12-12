<script>
    function openTambahPenjemputModal(anakId = '', namaAnak = '') {
        const select = document.getElementById('input_tambah_anak_id');
        if (anakId && select) {
            select.value = anakId;
        }
        openModal('modal-tambah-penjemput');
    }

    function openEditPenjemputModal(btn) {
        const id = btn.getAttribute('data-id');
        const nama = btn.getAttribute('data-nama');
        const hubungan = btn.getAttribute('data-hubungan');
        const telp = btn.getAttribute('data-telepon');
        const status = btn.getAttribute('data-status');

        document.getElementById('form-edit-penjemput').action = `{{ url('orangtua/penjemput') }}/${id}`;
        document.getElementById('edit_nama_penjemput').value = nama || '';
        document.getElementById('edit_hubungan').value = hubungan || '';
        document.getElementById('edit_no_telepon').value = telp || '';
        document.getElementById('edit_status_aktif').value = status || '1';

        openModal('modal-edit-penjemput');
    }

    function openBiodataModal(btn) {
        document.getElementById('bio_modal_nama').innerText = btn.getAttribute('data-nama') || '-';
        document.getElementById('bio_modal_panggilan').innerText = btn.getAttribute('data-panggilan') || '-';
        document.getElementById('bio_modal_nik').innerText = btn.getAttribute('data-nik') || '-';
        document.getElementById('bio_modal_usia').innerText = btn.getAttribute('data-usia') || '-';
        document.getElementById('bio_modal_gender').innerText = btn.getAttribute('data-gender') || '-';
        document.getElementById('bio_modal_tempat_lahir').innerText = btn.getAttribute('data-tempat-lahir') || '-';
        document.getElementById('bio_modal_tanggal_lahir').innerText = btn.getAttribute('data-tanggal-lahir') || '-';
        document.getElementById('bio_modal_kelompok').innerText = btn.getAttribute('data-kelompok') || '-';

        const alergi = btn.getAttribute('data-alergi');
        document.getElementById('bio_modal_alergi').innerText = (alergi && alergi.trim() !== '') ? alergi : 'Tidak ada riwayat alergi khusus.';

        const medis = btn.getAttribute('data-medis');
        document.getElementById('bio_modal_medis').innerText = (medis && medis.trim() !== '') ? medis : 'Kondisi fisik sehat, tidak ada catatan medis/penyakit.';

        openModal('modal-biodata-anak');
    }
</script>
