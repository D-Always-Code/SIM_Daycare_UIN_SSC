<script>
    function openCreateMenuModal(minggu = 1, hari = 'senin') {
        const selectMinggu = document.getElementById('create_menu_minggu');
        if (selectMinggu && minggu) {
            selectMinggu.value = minggu;
        }

        const selectHari = document.getElementById('create_menu_hari');
        if (selectHari && hari) {
            selectHari.value = hari;
        }

        document.getElementById('create_menu_nama').value = '';
        openModal('modal-create-menu');
    }

    function openEditMenuModal(menu) {
        const form = document.getElementById('form-edit-menu');
        form.action = `/admin/menu-makan/${menu.id}`;

        document.getElementById('edit_menu_minggu').value = menu.minggu_ke || 1;
        document.getElementById('edit_menu_hari').value = menu.hari || 'senin';
        document.getElementById('edit_menu_sesi').value = menu.sesi || 'siang';
        document.getElementById('edit_menu_kelompok_id').value = menu.kelompok_id || '';
        document.getElementById('edit_menu_nama').value = menu.nama_menu || '';

        openModal('modal-edit-menu');
    }

    function confirmDeleteMenu(id, namaMenu) {
        if (confirm(`Apakah Anda yakin ingin menghapus menu "${namaMenu}" dari jadwal?`)) {
            const form = document.getElementById('form-delete-menu');
            form.action = `/admin/menu-makan/${id}`;
            form.submit();
        }
    }
</script>
