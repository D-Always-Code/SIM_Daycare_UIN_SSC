<script>
    const menuPlans = {
        pagi: @json($menuPagiAdmin?->nama_menu ?? ''),
        siang: @json($menuSiangAdmin?->nama_menu ?? ''),
        sore: @json($menuSoreAdmin?->nama_menu ?? '')
    };

    function openBatchMakanModal(sesi = 'siang', defaultMenu = '') {
        document.getElementById('batch_input_sesi').value = sesi;
        
        let label = 'Makan Siang (11:30)';
        let icon = '☀️';
        if (sesi === 'pagi') {
            label = 'Snack Pagi (09:00)';  
            icon = '🌅';
        } else if (sesi === 'sore') {
            label = 'Snack Sore (14:30)';
            icon = '🌆';
        }
        
        document.getElementById('batch_sesi_display').innerText = label;
        document.getElementById('batch_sesi_icon').innerText = icon;
        
        const menuToFill = defaultMenu || menuPlans[sesi] || '';
        document.getElementById('batch_input_menu').value = menuToFill;

        // Reset seluruh checklist anak binaan menjadi tercentang
        document.querySelectorAll('.batch-anak-checkbox').forEach(cb => cb.checked = true);

        openModal('modal-batch-makan');
    }

    let allCheckedState = true;
    function toggleAllAnakBatch(btn) {
        allCheckedState = !allCheckedState;
        document.querySelectorAll('.batch-anak-checkbox').forEach(cb => cb.checked = allCheckedState);
    }

    function confirmDeleteMakan(id, namaAnak, sesiLabel) {
        if (confirm(`Hapus catatan makan ${sesiLabel} untuk "${namaAnak}"? Data yang sudah dihapus tidak dapat dikembalikan.`)) {
            const form = document.getElementById('form-delete-makan-global');
            form.action = `{{ url('pengasuh/makan') }}/${id}`;
            form.submit();
        }
    }

    function openCatatMakanForAnak(anakId, namaAnak) {
        // Open the batch modal pre-filled for a single child
        document.getElementById('batch_input_sesi').value = 'siang';
        document.getElementById('batch_sesi_display').innerText = 'Makan Siang (11:30)';
        document.getElementById('batch_sesi_icon').innerText = '☀️';
        document.getElementById('batch_input_menu').value = menuPlans['siang'] || '';

        // Uncheck all, then check only this child
        document.querySelectorAll('.batch-anak-checkbox').forEach(cb => {
            cb.checked = (cb.value === anakId);
        });

        openModal('modal-batch-makan');
    }

    function openEditMakanModal(id, namaAnak, sesi, waktu, porsi, menu, mandiri, catatan) {
        document.getElementById('edit_display_nama_anak').innerText = namaAnak;
        document.getElementById('form-edit-makan').action = `{{ url('pengasuh/makan') }}/${id}`;

        const selectSesi = document.getElementById('edit_select_sesi');
        if (selectSesi && sesi) {
            selectSesi.value = sesi;
        }

        if (waktu && waktu.length > 5) {
            waktu = waktu.substring(0, 5);
        }
        document.getElementById('edit_input_waktu').value = waktu || '';

        // Radio Porsi
        if (porsi === 'Habis') {
            document.getElementById('edit_porsi_habis').checked = true;
        } else if (porsi === 'Setengah') {
            document.getElementById('edit_porsi_setengah').checked = true;
        } else if (porsi === 'Tidak Makan') {
            document.getElementById('edit_porsi_tidak').checked = true;
        }

        document.getElementById('edit_input_menu').value = menu || '';

        // Radio Mandiri
        if (mandiri == '1' || mandiri === true || mandiri === 'true') {
            document.getElementById('edit_mandiri_1').checked = true;
        } else {
            document.getElementById('edit_mandiri_0').checked = true;
        }

        document.getElementById('edit_catatan_makan').value = catatan || '';

        openModal('modal-edit-makan');
    }
</script>
