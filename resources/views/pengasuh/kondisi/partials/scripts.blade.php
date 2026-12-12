<script>
    function openCatatKondisiModal(anakId = '', namaAnak = '') {
        const selectAnak = document.getElementById('modal_kondisi_select_anak');
        if (anakId && selectAnak) {
            selectAnak.value = anakId;
        }
        openModal('modal-catat-kondisi');
    }

    function openEditKondisiModal(id, namaAnak, waktu, suhu, kondisi, statusPenanganan, tindakan) {
        document.getElementById('edit_display_nama_anak').innerText = namaAnak;
        document.getElementById('form-edit-kondisi').action = `{{ url('pengasuh/kondisi') }}/${id}`;

        // Format waktu (misal "08:00:00" -> "08:00")
        if (waktu && waktu.length > 5) {
            waktu = waktu.substring(0, 5);
        }
        document.getElementById('edit_kondisi_waktu').value = waktu || '';
        document.getElementById('edit_kondisi_input_suhu').value = suhu || '';
        document.getElementById('edit_kondisi_select_kondisi').value = kondisi || 'Sehat';
        document.getElementById('edit_kondisi_select_penanganan').value = statusPenanganan || 'normal';
        document.getElementById('edit_kondisi_tindakan').value = tindakan || '';

        openModal('modal-edit-kondisi');
    }

    function handleKondisiChange(kondisi) {
        const selectPenanganan = document.getElementById('modal_select_penanganan');
        const inputSuhu = document.getElementById('modal_kondisi_input_suhu');
        const textareaTindakan = document.getElementById('kondisi_tindakan');

        if (kondisi === 'Demam') {
            if (selectPenanganan) selectPenanganan.value = 'perlu_dijemput';
            if (inputSuhu && (parseFloat(inputSuhu.value) < 37.5 || !inputSuhu.value)) {
                inputSuhu.value = '38.0';
            }
            if (textareaTindakan && !textareaTindakan.value.trim()) {
                textareaTindakan.placeholder = 'Suhu tubuh tinggi. Kompres air hangat di UKS, istirahat, orang tua segera dihubungi...';
            }
        } else if (kondisi === 'Kurang Sehat') {
            if (selectPenanganan) selectPenanganan.value = 'dalam_observasi';
            if (textareaTindakan && !textareaTindakan.value.trim()) {
                textareaTindakan.placeholder = 'Anak tampak kurang fit / lesu, diberikan waktu istirahat tambahan di UKS dan dipantau berkala...';
            }
        } else if (kondisi === 'Batuk') {
            if (selectPenanganan && selectPenanganan.value === 'perlu_dijemput') selectPenanganan.value = 'normal';
            if (textareaTindakan && !textareaTindakan.value.trim()) {
                textareaTindakan.placeholder = 'Diberikan minum air hangat dan dipantau batuk/pileknya...';
            }
        } else if (kondisi === 'Rewel') {
            if (selectPenanganan && selectPenanganan.value === 'perlu_dijemput') selectPenanganan.value = 'normal';
            if (textareaTindakan && !textareaTindakan.value.trim()) {
                textareaTindakan.placeholder = 'Ditenangkan dengan sabar oleh pengasuh, dipeluk, dan diajak bermain santai...';
            }
        } else if (kondisi === 'Sehat') {
            if (selectPenanganan) selectPenanganan.value = 'normal';
            if (inputSuhu && parseFloat(inputSuhu.value) >= 37.5) {
                inputSuhu.value = '36.5';
            }
            if (textareaTindakan && !textareaTindakan.value.trim()) {
                textareaTindakan.placeholder = 'Kosongkan jika kondisi sehat normal (otomatis terisi catatan sehat)...';
            }
        }
    }

    function handleEditKondisiChange(kondisi) {
        const selectPenanganan = document.getElementById('edit_kondisi_select_penanganan');
        const inputSuhu = document.getElementById('edit_kondisi_input_suhu');
        if (kondisi === 'Demam') {
            if (selectPenanganan) selectPenanganan.value = 'perlu_dijemput';
            if (inputSuhu && (parseFloat(inputSuhu.value) < 37.5 || !inputSuhu.value)) {
                inputSuhu.value = '38.0';
            }
        } else if (kondisi === 'Kurang Sehat') {
            if (selectPenanganan) selectPenanganan.value = 'dalam_observasi';
        } else if (kondisi === 'Sehat') {
            if (selectPenanganan) selectPenanganan.value = 'normal';
        }
    }

    function handleSuhuCheck(val) {
        if (!val) return;
        const cleanVal = val.toString().replace(',', '.');
        const num = parseFloat(cleanVal);
        if (isNaN(num)) return;

        const selectKondisi = document.getElementById('modal_kondisi_select_kondisi');
        const selectPenanganan = document.getElementById('modal_select_penanganan');
        const textareaTindakan = document.getElementById('kondisi_tindakan');

        if (num >= 37.5) {
            if (selectKondisi) selectKondisi.value = 'Demam';
            if (selectPenanganan) selectPenanganan.value = 'perlu_dijemput';
            if (textareaTindakan && !textareaTindakan.value.trim()) {
                textareaTindakan.placeholder = `Suhu tubuh tinggi (${num}°C). Anak diberikan kompres air hangat di UKS, dan orang tua segera dihubungi.`;
            }
        }
    }

    function handleEditSuhuCheck(val) {
        if (!val) return;
        const cleanVal = val.toString().replace(',', '.');
        const num = parseFloat(cleanVal);
        if (isNaN(num)) return;

        const selectKondisi = document.getElementById('edit_kondisi_select_kondisi');
        const selectPenanganan = document.getElementById('edit_kondisi_select_penanganan');

        if (num >= 37.5) {
            if (selectKondisi) selectKondisi.value = 'Demam';
            if (selectPenanganan) selectPenanganan.value = 'perlu_dijemput';
        }
    }

    function showFullCatatanKondisi(namaAnak, catatan) {
        document.getElementById('display_catatan_kondisi_nama').innerText = namaAnak;
        document.getElementById('display_catatan_kondisi_teks').innerText = catatan;
        openModal('modal-baca-catatan-kondisi');
    }

    function openBatchKondisiModal() {
        document.querySelectorAll('.batch-kondisi-checkbox').forEach(cb => cb.checked = true);
        openModal('modal-batch-kondisi');
    }

    let allKondisiChecked = true;
    function toggleAllAnakKondisiBatch() {
        allKondisiChecked = !allKondisiChecked;
        document.querySelectorAll('.batch-kondisi-checkbox').forEach(cb => cb.checked = allKondisiChecked);
    }
</script>
