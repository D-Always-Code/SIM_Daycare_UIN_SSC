<script>
    function openMulaiTidurModal(anakId = '', namaAnak = '') {
        const select = document.getElementById('modal_mulai_select_anak');
        if (anakId && select) {
            select.value = anakId;
        }
        openModal('modal-mulai-tidur');
    }

    function openCatatBangunModal(anakId, namaAnak, jamMulai = '12:15', jamBangun = '', kualitas = 'Nyenyak', catatan = '') {
        document.getElementById('bangun_input_anak_id').value = anakId;
        document.getElementById('bangun_display_nama_anak').innerText = namaAnak;
        document.getElementById('bangun_input_jam_mulai').value = jamMulai || '12:15';
        
        if (jamBangun) {
            document.getElementById('bangun_input_jam_bangun').value = jamBangun;
        } else {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            document.getElementById('bangun_input_jam_bangun').value = `${hours}:${minutes}`;
        }

        if (kualitas) {
            document.getElementById('bangun_select_kualitas').value = kualitas;
        }
        if (catatan) {
            document.getElementById('bangun_catatan').value = catatan;
        }

        recalculateDuration();
        openModal('modal-catat-bangun');
    }

    function recalculateDuration() {
        const mulaiVal = document.getElementById('bangun_input_jam_mulai').value;
        const bangunVal = document.getElementById('bangun_input_jam_bangun').value;
        const display = document.getElementById('display_durasi_kalkulasi');

        if (!mulaiVal || !bangunVal) {
            display.innerText = 'Pilih jam mulai dan bangun';
            return;
        }

        const [mH, mM] = mulaiVal.split(':').map(Number);
        const [bH, bM] = bangunVal.split(':').map(Number);

        let startMinutes = mH * 60 + mM;
        let endMinutes = bH * 60 + bM;

        if (endMinutes < startMinutes) {
            endMinutes += 24 * 60; // Lewat tengah hari/malam
        }

        const diffMinutes = endMinutes - startMinutes;
        const hours = Math.floor(diffMinutes / 60);
        const minutes = diffMinutes % 60;

        let str = '';
        if (hours > 0) {
            str += `${hours} jam `;
        }
        str += `${minutes} menit`;

        display.innerText = str + ` (${diffMinutes} menit tidur)`;
    }

    let allBangunChecked = true;
    function toggleAllAnakBangunBatch() {
        allBangunChecked = !allBangunChecked;
        document.querySelectorAll('.batch-bangun-checkbox').forEach(cb => cb.checked = allBangunChecked);
    }
</script>
