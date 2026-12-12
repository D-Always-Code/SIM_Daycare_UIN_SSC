<script>
    function showFullCatatanKondisi(namaAnak, deskripsi, suhu, kondisi, waktu) {
        document.getElementById('modal-anak-nama').textContent = 'Catatan Kesehatan: ' + namaAnak;
        document.getElementById('modal-catatan').textContent = deskripsi;
        document.getElementById('modal-suhu').textContent = suhu || '-';
        document.getElementById('modal-kondisi').textContent = kondisi || '-';
        document.getElementById('modal-waktu').textContent = waktu || '-';

        const modal = document.getElementById('modal-detail-catatan');
        modal.classList.remove('hidden');
    }

    function closeDetailModal() {
        const modal = document.getElementById('modal-detail-catatan');
        modal.classList.add('hidden');
    }

    // Tutup modal jika user klik di luar container modal
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('modal-detail-catatan');
        if (modal && e.target === modal) {
            closeDetailModal();
        }
    });
</script>
