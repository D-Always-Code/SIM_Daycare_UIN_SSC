{{-- Scripts JavaScript Kondisi Anak Admin --}}
<script>
    function openCatatKondisiModal(anakId = '', namaAnak = '') {
        const selectAnak = document.getElementById('modal_kondisi_select_anak');
        if (anakId && selectAnak) {
            selectAnak.value = anakId;
        }

        const now = new Date();
        const timeStr = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
        const waktuInput = document.querySelector('#form-catat-kondisi input[name="waktu"]');
        if (waktuInput) waktuInput.value = timeStr;

        openModal('modal-catat-kondisi');
    }

    function openEditKondisiModal(id, namaAnak, waktu, suhu, kondisi, statusPenanganan, tindakan) {
        document.getElementById('edit_display_nama_anak').innerText = namaAnak;
        document.getElementById('form-edit-kondisi').action = `{{ url('admin/kondisi') }}/${id}`;

        if (waktu && waktu.length > 5) {
            waktu = waktu.substring(0, 5);
        }
        document.getElementById('edit_kondisi_waktu').value = waktu || '';
        document.getElementById('edit_kondisi_suhu').value = suhu || '';

        const kondisiSelect = document.getElementById('edit_kondisi_select');
        if (kondisiSelect) kondisiSelect.value = kondisi || 'Sehat';

        const penangananSelect = document.getElementById('edit_penanganan_select');
        if (penangananSelect) penangananSelect.value = statusPenanganan || 'normal';

        document.getElementById('edit_kondisi_tindakan').value = tindakan || '';

        openModal('modal-edit-kondisi');
    }

    function showFullCatatanKondisi(namaAnak, catatan) {
        document.getElementById('modal_catatan_anak_nama').innerText = namaAnak;
        document.getElementById('modal_catatan_isi').innerText = catatan;
        openModal('modal-catatan-lengkap');
    }

    function handleSuhuCheck(val) {
        const num = parseFloat(val);
        const kondisiSelect = document.getElementById('modal_kondisi_select_kondisi');
        const penangananSelect = document.getElementById('modal_select_penanganan');
        if (num >= 37.5) {
            if (kondisiSelect && kondisiSelect.value === 'Sehat') {
                kondisiSelect.value = 'Demam';
            }
            if (penangananSelect && penangananSelect.value === 'normal') {
                penangananSelect.value = 'dalam_observasi';
            }
        }
    }

    function handleKondisiChange(val) {
        const penangananSelect = document.getElementById('modal_select_penanganan');
        if (val === 'Demam' && penangananSelect && penangananSelect.value === 'normal') {
            penangananSelect.value = 'dalam_observasi';
        }
    }

    function handleEditSuhuCheck(val) {
        const num = parseFloat(val);
        const kondisiSelect = document.getElementById('edit_kondisi_select');
        const penangananSelect = document.getElementById('edit_penanganan_select');
        if (num >= 37.5) {
            if (kondisiSelect && kondisiSelect.value === 'Sehat') {
                kondisiSelect.value = 'Demam';
            }
            if (penangananSelect && penangananSelect.value === 'normal') {
                penangananSelect.value = 'dalam_observasi';
            }
        }
    }

    function handleEditKondisiChange(val) {
        const penangananSelect = document.getElementById('edit_penanganan_select');
        if (val === 'Demam' && penangananSelect && penangananSelect.value === 'normal') {
            penangananSelect.value = 'dalam_observasi';
        }
    }
</script>
