{{-- JavaScript untuk Modal Penjemputan Resmi --}}
<script>
    function openCreatePenjemputModal(anakId = null) {
        const select = document.getElementById('create_anak_id');
        if (select) {
            select.value = anakId ? anakId : '';
        }
        openModal('modal-create-penjemput');
    }

    function openEditPenjemputModal(p) {
        const form = document.getElementById('form-edit-penjemput');
        form.action = `/admin/penjemputan/${p.id}`;

        document.getElementById('edit_nama_penjemput').value = p.nama_penjemput || '';
        document.getElementById('edit_hubungan').value = p.hubungan || '';
        document.getElementById('edit_no_telepon').value = p.no_telepon || '';
        document.getElementById('edit_status_aktif_penjemput').value = p.status_aktif ? '1' : '0';

        openModal('modal-edit-penjemput');
    }

    function confirmDeletePenjemput(id, name) {
        const form = document.getElementById('form-delete-penjemput');
        form.action = `/admin/penjemputan/${id}`;
        document.getElementById('delete_penjemput_nama').innerText = name;
        openModal('modal-delete-penjemput');
    }
</script>
