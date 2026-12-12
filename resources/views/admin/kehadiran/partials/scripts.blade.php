{{-- Scripts JavaScript Presensi Admin --}}
<script>
    function openEditPresensiModal(anakId, namaAnak, presensi) {
        document.getElementById('presensi_anak_id').value = anakId;
        document.getElementById('presensi_anak_nama').innerText = namaAnak;

        if (presensi) {
            document.getElementById('presensi_status').value = presensi.status || 'hadir';
            document.getElementById('presensi_jam_masuk').value = presensi.jam_masuk ? presensi.jam_masuk.substring(0, 5) : '';
            document.getElementById('presensi_jam_pulang').value = presensi.jam_pulang ? presensi.jam_pulang.substring(0, 5) : '';
            document.getElementById('presensi_dijemput_oleh').value = presensi.dijemput_oleh || '';
            document.getElementById('presensi_catatan').value = presensi.catatan || '';
            if (presensi.pengasuh_id) {
                document.getElementById('presensi_pengasuh_id').value = presensi.pengasuh_id;
            }
        } else {
            document.getElementById('presensi_status').value = 'hadir';
            const now = new Date();
            const timeStr = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
            document.getElementById('presensi_jam_masuk').value = timeStr;
            document.getElementById('presensi_jam_pulang').value = '';
            document.getElementById('presensi_dijemput_oleh').value = '';
            document.getElementById('presensi_catatan').value = '';
        }

        openModal('modal-presensi');
    }
</script>
