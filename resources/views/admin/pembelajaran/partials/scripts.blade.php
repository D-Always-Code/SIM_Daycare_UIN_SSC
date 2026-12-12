<script>
    function openCreateJadwalModal(hari = 'senin') {
        const selectHari = document.getElementById('create_jadwal_hari');
        if (selectHari) selectHari.value = hari;
        openModal('modal-create-jadwal');
    }

    function openEditJadwalModal(jadwal) {
        document.getElementById('form-edit-jadwal').action = `{{ url('admin/pembelajaran/jadwal') }}/${jadwal.id}`;
        document.getElementById('edit_jadwal_hari').value = jadwal.hari || 'senin';
        document.getElementById('edit_jadwal_waktu').value = (jadwal.waktu && jadwal.waktu >= '10:00') ? jadwal.waktu : '10:00';
        document.getElementById('edit_jadwal_topik').value = jadwal.topik_pembelajaran_id || '';
        document.getElementById('edit_jadwal_kelompok').value = jadwal.kelompok_id || '';
        document.getElementById('edit_jadwal_kegiatan').value = jadwal.nama_kegiatan || '';
        document.getElementById('edit_jadwal_deskripsi').value = jadwal.deskripsi || '';
        openModal('modal-edit-jadwal');
    }

    function openCreateTopikModal(semester = 1, urutan = 1) {
        document.getElementById('create_topik_semester').value = semester;
        document.getElementById('create_topik_urutan').value = urutan;
        openModal('modal-create-topik');
    }

    function openEditTopikModal(topik) {
        document.getElementById('form-edit-topik').action = `{{ url('admin/pembelajaran/topik') }}/${topik.id}`;
        document.getElementById('edit_topik_semester').value = topik.semester;
        document.getElementById('edit_topik_urutan').value = topik.urutan;
        document.getElementById('edit_topik_nama').value = topik.nama_topik;
        openModal('modal-edit-topik');
    }
</script>
