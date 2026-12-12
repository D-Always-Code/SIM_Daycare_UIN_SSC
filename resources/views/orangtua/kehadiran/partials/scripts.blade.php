<script>
    function handleOpenDetailCatatanModal(button) {
        const nama = button.getAttribute('data-nama') || '-';
        const catatan = button.getAttribute('data-catatan') || 'Tidak ada catatan khusus.';

        document.getElementById('detail_catatan_display_nama').innerText = nama;
        document.getElementById('detail_catatan_display_teks').innerText = catatan;

        openModal('modal-detail-catatan');
    }
</script>
