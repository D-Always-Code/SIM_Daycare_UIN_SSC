{{-- JAVASCRIPT LOGIC UNTUK MODAL PENDAFTARAN ORANG TUA --}}
<script>
    // Fallback modal jika window.openModal belum terinjeksi dari layout
    window.openModal = window.openModal || function(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeModal = window.closeModal || function(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }
    };

    // 1. Modal Buka Tambah Pendaftaran
    window.openTambahPendaftaranModal = function() {
        const form = document.getElementById('form-tambah-pendaftaran');
        if (form) {
            form.reset();
            form.action = '{{ route('orangtua.pendaftaran.store') }}';
        }
        const methodInput = document.getElementById('pendaftaran_method');
        if (methodInput) methodInput.value = 'POST';
        const btnText = document.getElementById('btn-submit-pendaftaran-text');
        if (btnText) btnText.innerText = 'Kirim Pendaftaran';
        window.openModal('modal-tambah-pendaftaran');
    };

    // 1b. Modal Buka Edit & Ajukan Ulang Pendaftaran
    window.openEditPendaftaranModal = function(data) {
        const form = document.getElementById('form-tambah-pendaftaran');
        if (!form) return;

        form.reset();
        form.action = '{{ url("/orangtua/pendaftaran") }}/' + data.id;
        const methodInput = document.getElementById('pendaftaran_method');
        if (methodInput) methodInput.value = 'PUT';
        const btnText = document.getElementById('btn-submit-pendaftaran-text');
        if (btnText) btnText.innerText = 'Simpan & Ajukan Ulang';

        form.querySelector('[name="nama_lengkap"]').value = data.nama_lengkap || '';
        form.querySelector('[name="nama_panggilan"]').value = data.nama_panggilan || '';
        form.querySelector('[name="jenis_kelamin"]').value = data.jenis_kelamin_raw || '';
        form.querySelector('[name="nik"]').value = data.nik || '';
        form.querySelector('[name="tempat_lahir"]').value = data.tempat_lahir || '';
        form.querySelector('[name="tanggal_lahir"]').value = data.tanggal_lahir_raw || '';
        form.querySelector('[name="riwayat_alergi"]').value = data.riwayat_alergi || '';
        form.querySelector('[name="catatan_medis"]').value = data.catatan_medis || '';

        const paketInput = form.querySelector('[name="paket_layanan"]');
        if (paketInput) {
            paketInput.value = data.paket_layanan || 'Paket Reguler (Full Day Bulanan)';
        }

        window.openModal('modal-tambah-pendaftaran');
    };

    // 2. Modal Buka Detail Pendaftaran
    window.openDetailPendaftaranModal = function(data) {
        document.getElementById('detail-nomor').innerText = data.nomor;
        document.getElementById('detail-nama-lengkap').innerText = data.nama_lengkap;
        document.getElementById('detail-nama-panggilan').innerText = data.nama_panggilan;
        document.getElementById('detail-jenis-kelamin').innerText = data.jenis_kelamin;
        document.getElementById('detail-usia').innerText = data.usia;
        document.getElementById('detail-ttl').innerText = data.tempat_lahir + ', ' + data.tanggal_lahir;
        document.getElementById('detail-nik').innerText = data.nik || '-';
        
        // Riwayat Alergi
        const alergiBox = document.getElementById('detail-riwayat-alergi-box');
        const alergiText = document.getElementById('detail-riwayat-alergi');
        if (data.riwayat_alergi && data.riwayat_alergi.trim() !== '') {
            alergiText.innerText = data.riwayat_alergi;
            alergiText.className = 'leading-relaxed text-amber-900 dark:text-amber-200 font-medium';
            alergiBox.className = 'p-2.5 rounded-lg border border-amber-300 dark:border-amber-700 bg-amber-50 dark:bg-amber-950/40 text-xs';
        } else {
            alergiText.innerText = 'Tidak ada riwayat alergi khusus.';
            alergiText.className = 'leading-relaxed italic text-slate-500';
            alergiBox.className = 'p-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/40 text-xs';
        }

        // Catatan Medis
        const medisBox = document.getElementById('detail-catatan-medis-box');
        const medisText = document.getElementById('detail-catatan-medis');
        if (data.catatan_medis && data.catatan_medis.trim() !== '') {
            medisText.innerText = data.catatan_medis;
            medisText.className = 'leading-relaxed text-rose-900 dark:text-rose-200 font-medium';
            medisBox.className = 'p-2.5 rounded-lg border border-rose-300 dark:border-rose-700 bg-rose-50 dark:bg-rose-950/40 text-xs';
        } else {
            medisText.innerText = 'Kondisi fisik sehat, tidak ada catatan medis khusus.';
            medisText.className = 'leading-relaxed italic text-slate-500';
            medisBox.className = 'p-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/40 text-xs';
        }

        // Berkas Akta Kelahiran
        const aktaEl = document.getElementById('detail-berkas-akta');
        if (data.berkas_akta_url) {
            aktaEl.innerHTML = `<a href="${data.berkas_akta_url}" target="_blank" class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100">
                📄 Buka Akta
            </a>`;
        } else {
            aktaEl.innerHTML = `<span class="text-[11px] text-slate-400 italic">Belum dilampirkan</span>`;
        }

        // Berkas KK
        const kkEl = document.getElementById('detail-berkas-kk');
        if (data.berkas_kk_url) {
            kkEl.innerHTML = `<a href="${data.berkas_kk_url}" target="_blank" class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100">
                📄 Buka KK
            </a>`;
        } else {
            kkEl.innerHTML = `<span class="text-[11px] text-slate-400 italic">Belum dilampirkan</span>`;
        }

        // Bukti Pembayaran (Pihak Ketiga)
        const bayarEl = document.getElementById('detail-bukti-pembayaran');
        if (bayarEl) {
            if (data.bukti_pembayaran_url) {
                bayarEl.innerHTML = `<a href="${data.bukti_pembayaran_url}" target="_blank" class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-semibold text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-950/50 border border-blue-200 dark:border-blue-800 hover:bg-blue-100">
                    💳 Buka Bukti
                </a>`;
            } else {
                bayarEl.innerHTML = `<span class="text-[11px] text-slate-400 italic">Belum dilampirkan</span>`;
            }
        }

        document.getElementById('detail-paket').innerText = data.paket_layanan;
        document.getElementById('detail-tgl-daftar').innerText = data.tanggal_daftar;
        document.getElementById('detail-kelompok').innerText = data.kelompok;
        document.getElementById('detail-verifikator').innerText = data.diverifikasi_oleh + ' (' + data.tanggal_verifikasi + ')';
        document.getElementById('detail-catatan-admin').innerText = data.catatan_admin;

        // Foto Calon Anak
        const imgEl = document.getElementById('detail-foto-img');
        const placeholderEl = document.getElementById('detail-foto-placeholder');
        if (data.foto_url) {
            imgEl.src = data.foto_url;
            imgEl.classList.remove('hidden');
            placeholderEl.classList.add('hidden');
        } else {
            imgEl.classList.add('hidden');
            placeholderEl.classList.remove('hidden');
            placeholderEl.innerText = (data.nama_panggilan || data.nama_lengkap || 'A').substring(0, 2).toUpperCase();
        }

        // Status Styling Flat (No Gradient)
        const banner = document.getElementById('detail-status-banner');
        const badgeContainer = document.getElementById('detail-badge-container');
        const statusText = document.getElementById('detail-status-text');

        if (data.status === 'diterima') {
            banner.className = 'p-3.5 rounded-xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/30 flex items-center justify-between';
            statusText.innerText = 'Pendaftaran Diterima & Aktif';
            statusText.className = 'text-[11px] font-medium text-emerald-700 dark:text-emerald-300';
            badgeContainer.innerHTML = '<span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-600 text-white">Diterima</span>';
        } else if (data.status === 'ditolak') {
            banner.className = 'p-3.5 rounded-xl border border-rose-200 dark:border-rose-800 bg-rose-50 dark:bg-rose-950/30 flex items-center justify-between';
            statusText.innerText = 'Pengajuan Pendaftaran Ditolak';
            statusText.className = 'text-[11px] font-medium text-rose-700 dark:text-rose-300';
            badgeContainer.innerHTML = '<span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-600 text-white">Ditolak</span>';
        } else {
            banner.className = 'p-3.5 rounded-xl border border-amber-200 dark:border-amber-800 bg-amber-50 dark:bg-amber-950/30 flex items-center justify-between';
            statusText.innerText = 'Menunggu Verifikasi Administrasi Admin';
            statusText.className = 'text-[11px] font-medium text-amber-700 dark:text-amber-300';
            badgeContainer.innerHTML = '<span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-500 text-white">Menunggu</span>';
        }

        window.openModal('modal-detail-pendaftaran');
    };

    // 3. Modal Batal Pendaftaran
    window.openBatalPendaftaranModal = function(id, nama) {
        document.getElementById('batal-nama-anak').innerText = nama;
        const form = document.getElementById('form-batal-pendaftaran');
        form.action = '{{ url("/orangtua/pendaftaran") }}/' + id;
        window.openModal('modal-batal-pendaftaran');
    };
</script>
