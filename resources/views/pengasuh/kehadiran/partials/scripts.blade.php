<script>
    function toggleCheckinWaktu(status) {
        const waktuWrapper = document.getElementById('checkin_waktu_wrapper');
        const jamInput = document.getElementById('checkin_input_jam_masuk');
        const catatanLabel = document.getElementById('checkin_catatan_label');
        const catatanInput = document.getElementById('checkin_catatan');

        if (status === 'hadir') {
            if (waktuWrapper) waktuWrapper.style.display = 'block';
            if (jamInput) jamInput.disabled = false;
            if (catatanLabel) catatanLabel.innerText = 'Catatan Pengantar / Pesan Orang Tua (Opsional)';
            if (catatanInput) catatanInput.placeholder = 'Contoh: Diantar oleh Ibu, sudah sarapan, titip obat batuk diminum siang...';
        } else {
            if (waktuWrapper) waktuWrapper.style.display = 'none';
            if (jamInput) jamInput.disabled = true;
            const statusCapitalized = status.charAt(0).toUpperCase() + status.slice(1);
            if (catatanLabel) catatanLabel.innerText = 'Keterangan Alasan ' + statusCapitalized + ' (Bebas)';
            if (catatanInput) catatanInput.placeholder = 'Contoh: Orang tua mengabarkan anak ' + status + ' sejak pagi, istirahat di rumah...';
        }
    }

    function handleOpenCheckinModal(btn) {
        const anakId = btn.getAttribute('data-anak-id');
        const namaAnak = btn.getAttribute('data-nama');
        const jamMasuk = btn.getAttribute('data-jam') || '';
        const status = btn.getAttribute('data-status') || 'hadir';
        const catatan = btn.getAttribute('data-catatan') || '';
        const onlyHadir = btn.getAttribute('data-only-hadir') === '1';

        openCheckinModal(anakId, namaAnak, jamMasuk, status, catatan, onlyHadir);
    }

    function openCheckinModal(anakId, namaAnak, jamMasuk = '', status = 'hadir', catatan = '', onlyHadir = false) {
        document.getElementById('checkin_input_anak_id').value = anakId;
        document.getElementById('checkin_display_nama_anak').innerText = namaAnak;

        const selectStatus = document.getElementById('checkin_select_status');
        const activeStatus = onlyHadir ? 'hadir' : (['hadir', 'sakit', 'izin', 'alpa'].includes(status) ? status : 'hadir');
        if (selectStatus) {
            Array.from(selectStatus.options).forEach(opt => {
                opt.disabled = onlyHadir && opt.value !== 'hadir';
            });
            selectStatus.value = activeStatus;
        }
        toggleCheckinWaktu(activeStatus);

        const jamInput = document.getElementById('checkin_input_jam_masuk');
        if (jamInput) {
            if (jamMasuk && jamMasuk.length >= 5) {
                jamInput.value = jamMasuk.substring(0, 5);
            } else {
                const nowJam = "{{ \Carbon\Carbon::now()->format('H:i') }}";
                jamInput.value = (nowJam >= '07:00' && nowJam <= '18:00') ? nowJam : '07:30';
            }
        }

        const catatanInput = document.getElementById('checkin_catatan');
        if (catatanInput) {
            catatanInput.value = catatan || '';
        }

        openModal('modal-checkin');
    }

    function handleOpenDetailCatatanModal(btn) {
        const namaAnak = btn.getAttribute('data-nama') || '-';
        const catatan = btn.getAttribute('data-catatan') || '-';
        openDetailCatatanModal(namaAnak, catatan);
    }

    function openDetailCatatanModal(namaAnak, catatan) {
        document.getElementById('detail_catatan_anak').innerText = namaAnak;
        document.getElementById('detail_catatan_teks').innerText = catatan || '-';
        openModal('modal-detail-catatan');
    }
</script>
