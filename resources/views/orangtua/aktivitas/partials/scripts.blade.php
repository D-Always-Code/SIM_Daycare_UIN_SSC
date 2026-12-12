{{-- Scripts JavaScript Aktivitas Orang Tua (Read Only) --}}
<script>
    function openDetailAktivitasModal(namaAnak, judul, waktu, kategori, deskripsi, fotoUrl = '') {
        document.getElementById('detail_akt_anak').innerText = namaAnak;
        document.getElementById('detail_akt_judul').innerText = judul;
        document.getElementById('detail_akt_waktu').innerText = waktu + ' WIB';
        document.getElementById('detail_akt_kategori').innerText = kategori;
        document.getElementById('detail_akt_deskripsi').innerText = deskripsi || '- Tidak ada catatan tambahan -';

        const fotoWrapper = document.getElementById('detail_akt_foto_wrapper');
        const fotoImg = document.getElementById('detail_akt_foto_img');

        if (fotoUrl && fotoUrl.trim() !== '') {
            fotoImg.src = fotoUrl;
            fotoWrapper.classList.remove('hidden');
        } else {
            fotoImg.src = '';
            fotoWrapper.classList.add('hidden');
        }

        openModal('modal-detail-aktivitas');
    }
</script>
