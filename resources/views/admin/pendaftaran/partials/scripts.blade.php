{{-- JavaScript untuk Verifikasi Pendaftaran & Modal --}}
<script>
    let currentAnakTanggalLahir = null;

    // Menghitung usia otomatis dari tanggal lahir (Tahun & Bulan)
    function hitungUsiaDetail(tanggalLahirStr) {
        if (!tanggalLahirStr) return { label: '-', months: 0 };
        const birth = new Date(tanggalLahirStr);
        if (isNaN(birth.getTime())) return { label: '-', months: 0 };
        const now = new Date();
        let months = (now.getFullYear() - birth.getFullYear()) * 12 + (now.getMonth() - birth.getMonth());
        if (now.getDate() < birth.getDate()) months--;
        months = Math.max(0, months);
        const years = Math.floor(months / 12);
        const remMonths = months % 12;
        let label = '';
        if (years > 0) {
            label = `${years} Thn ${remMonths} Bln`;
        } else {
            label = `${remMonths} Bulan`;
        }
        return { label, months };
    }

    // Otomatis memilih opsi kelompok yang cocok berdasarkan rentang usia (bulan)
    function autoSelectKelompokByAge(tanggalLahirStr) {
        if (!tanggalLahirStr) return;
        const { months, label } = hitungUsiaDetail(tanggalLahirStr);
        const kelompokSelect = document.getElementById('modal-select-kelompok');
        if (!kelompokSelect) return;

        const autoInfoEl = document.getElementById('modal-kelompok-auto-info');
        const autoNameEl = document.getElementById('modal-kelompok-auto-name');
        let matchedOption = null;

        for (let i = 0; i < kelompokSelect.options.length; i++) {
            const opt = kelompokSelect.options[i];
            if (!opt.value) continue;
            const minM = parseInt(opt.getAttribute('data-min-months') || '0', 10);
            const maxM = parseInt(opt.getAttribute('data-max-months') || '999', 10);
            if (months >= minM && months <= maxM) {
                matchedOption = opt;
                break;
            }
        }

        if (matchedOption) {
            kelompokSelect.value = matchedOption.value;
            if (autoInfoEl && autoNameEl) {
                const groupName = matchedOption.text.split('(')[0].trim();
                autoNameEl.innerText = `${groupName} (Usia anak: ${label})`;
                autoInfoEl.classList.remove('hidden');
            }
        } else if (autoInfoEl) {
            autoInfoEl.classList.add('hidden');
        }
    }

    // Toggle container kelompok & auto-select saat status "diterima"
    function handleStatusChange(status) {
        const container = document.getElementById('kelompok-container');
        const autoInfoEl = document.getElementById('modal-kelompok-auto-info');

        if (status === 'diterima') {
            container.style.display = 'block';
            if (currentAnakTanggalLahir) {
                autoSelectKelompokByAge(currentAnakTanggalLahir);
            }
        } else {
            container.style.display = 'none';
            if (autoInfoEl) autoInfoEl.classList.add('hidden');
        }
    }

    function openVerifikasiModal(pendaftaran) {
        const form = document.getElementById('form-verifikasi');
        form.action = `/admin/pendaftaran/${pendaftaran.id}/verifikasi`;

        const anak = pendaftaran.anak || {};
        const ortu = pendaftaran.orangtua || {};
        currentAnakTanggalLahir = anak.tanggal_lahir || null;

        // Nomor & Status Banner
        const noReg = '#' + String(pendaftaran.id).padStart(4, '0');
        document.getElementById('modal-nomor').innerText = noReg;
        
        const banner = document.getElementById('modal-status-banner');
        const badgeContainer = document.getElementById('modal-badge-container');
        const statusText = document.getElementById('modal-status-text');
        const status = pendaftaran.status || 'menunggu';

        if (status === 'diterima') {
            banner.className = 'p-3.5 rounded-xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/30 flex items-center justify-between';
            statusText.innerText = 'Pendaftaran Diterima & Aktif';
            statusText.className = 'text-[11px] font-medium text-emerald-700 dark:text-emerald-300';
            badgeContainer.innerHTML = '<span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-600 text-white">Diterima</span>';
        } else if (status === 'ditolak') {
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

        // Calon Anak Profile
        document.getElementById('modal-anak-nama').innerText = anak.nama_lengkap || '-';
        document.getElementById('modal-nama-panggilan').innerText = anak.nama_panggilan || '-';
        document.getElementById('modal-paket-badge').innerText = pendaftaran.paket_layanan || 'Paket Reguler';

        const imgEl = document.getElementById('modal-foto-img');
        const placeholderEl = document.getElementById('modal-foto-placeholder');
        if (anak.foto) {
            imgEl.src = anak.foto.startsWith('http') || anak.foto.startsWith('/uploads') || anak.foto.startsWith('uploads')
                ? (anak.foto.startsWith('/') ? anak.foto : '/' + anak.foto)
                : '/storage/' + anak.foto;
            imgEl.classList.remove('hidden');
            placeholderEl.classList.add('hidden');
        } else {
            imgEl.classList.add('hidden');
            placeholderEl.classList.remove('hidden');
            placeholderEl.innerText = (anak.nama_panggilan || anak.nama_lengkap || 'A').substring(0, 2).toUpperCase();
        }

        // Meta Anak (JK, Usia Otomatis, TTL, NIK)
        document.getElementById('modal-jenis-kelamin').innerText = anak.jenis_kelamin === 'L' ? 'Laki-laki' : (anak.jenis_kelamin === 'P' ? 'Perempuan' : '-');
        
        // Perhitungan Usia Otomatis
        const usiaResult = hitungUsiaDetail(anak.tanggal_lahir);
        document.getElementById('modal-usia').innerText = anak.usia || usiaResult.label;
        
        let tglLahirFormatted = '-';
        if (anak.tanggal_lahir) {
            try {
                const dateObj = new Date(anak.tanggal_lahir);
                tglLahirFormatted = dateObj.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
            } catch (e) {
                tglLahirFormatted = anak.tanggal_lahir.substring(0, 10);
            }
        }
        document.getElementById('modal-ttl').innerText = (anak.tempat_lahir ? anak.tempat_lahir + ', ' : '') + tglLahirFormatted;
        document.getElementById('modal-nik').innerText = anak.nik || '-';

        // Riwayat Alergi & Catatan Medis Khusus
        const riwayatAlergi = anak.riwayat_alergi && anak.riwayat_alergi.trim() !== '' ? anak.riwayat_alergi : null;
        const alergiBox = document.getElementById('modal-riwayat-alergi-box');
        const alergiText = document.getElementById('modal-riwayat-alergi');
        const alergiStatus = document.getElementById('modal-riwayat-alergi-status');

        if (riwayatAlergi) {
            alergiText.innerText = riwayatAlergi;
            alergiText.className = 'leading-relaxed text-amber-900 dark:text-amber-200 font-medium';
            alergiStatus.innerHTML = '⚠️ <span class="font-bold text-amber-600 dark:text-amber-400">Riwayat Alergi:</span>';
            alergiBox.className = 'p-2.5 rounded-lg border border-amber-300 dark:border-amber-700 bg-amber-50 dark:bg-amber-950/40 text-xs';
        } else {
            alergiText.innerText = 'Tidak ada riwayat alergi yang dilaporkan.';
            alergiText.className = 'leading-relaxed italic text-slate-500';
            alergiStatus.innerHTML = '<span class="font-semibold text-slate-500">Riwayat Alergi:</span>';
            alergiBox.className = 'p-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/40 text-xs';
        }

        const catatanMedis = anak.catatan_medis && anak.catatan_medis.trim() !== '' ? anak.catatan_medis : null;
        const medisBox = document.getElementById('modal-catatan-medis-box');
        const medisText = document.getElementById('modal-catatan-medis');
        const medisStatus = document.getElementById('modal-catatan-medis-status');

        if (catatanMedis) {
            medisText.innerText = catatanMedis;
            medisText.className = 'leading-relaxed text-rose-900 dark:text-rose-200 font-medium';
            medisStatus.innerHTML = '🏥 <span class="font-bold text-rose-600 dark:text-rose-400">Catatan Medis Khusus:</span>';
            medisBox.className = 'p-2.5 rounded-lg border border-rose-300 dark:border-rose-700 bg-rose-50 dark:bg-rose-950/40 text-xs';
        } else {
            medisText.innerText = 'Tidak ada catatan penyakit atau kondisi medis khusus (Kondisi Sehat).';
            medisText.className = 'leading-relaxed italic text-slate-500';
            medisStatus.innerHTML = '<span class="font-semibold text-slate-500">Catatan Medis Khusus:</span>';
            medisBox.className = 'p-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/40 text-xs';
        }

        // Berkas Akta
        const aktaEl = document.getElementById('modal-berkas-akta');
        if (pendaftaran.berkas_akta) {
            aktaEl.innerHTML = `<a href="/${pendaftaran.berkas_akta}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100">
                📄 Buka Akta
            </a>`;
        } else {
            aktaEl.innerHTML = `<span class="text-[11px] text-slate-400 italic">Belum dilampirkan</span>`;
        }

        // Berkas KK
        const kkEl = document.getElementById('modal-berkas-kk');
        if (pendaftaran.berkas_kk) {
            kkEl.innerHTML = `<a href="/${pendaftaran.berkas_kk}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100">
                📄 Buka KK
            </a>`;
        } else {
            kkEl.innerHTML = `<span class="text-[11px] text-slate-400 italic">Belum dilampirkan</span>`;
        }

        // Bukti Pembayaran
        const bayarEl = document.getElementById('modal-berkas-bukti-pembayaran');
        if (bayarEl) {
            if (pendaftaran.bukti_pembayaran) {
                bayarEl.innerHTML = `<a href="/${pendaftaran.bukti_pembayaran}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-950/50 border border-blue-200 dark:border-blue-800 hover:bg-blue-100">
                    💳 Buka Bukti
                </a>`;
            } else {
                bayarEl.innerHTML = `<span class="text-[11px] text-slate-400 italic">Belum dilampirkan</span>`;
            }
        }

        // Info Orang Tua
        document.getElementById('modal-ortu-nama').innerText = ortu.name || '-';
        
        const kontakContainer = document.getElementById('modal-ortu-kontak-container');
        if (ortu.no_hp) {
            const cleanHp = ortu.no_hp.replace(/[^0-9]/g, '');
            kontakContainer.innerHTML = `<a href="https://wa.me/${cleanHp}" target="_blank" class="font-semibold text-emerald-600 dark:text-emerald-400 hover:underline inline-flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                ${ortu.no_hp}
            </a>`;
        } else {
            kontakContainer.innerHTML = `<span class="font-semibold" style="color: var(--text-primary);">${ortu.email || '-'}</span>`;
        }

        // Tanggal Daftar
        let tglDaftarFormatted = '-';
        if (pendaftaran.tanggal_daftar) {
            try {
                const dateObj = new Date(pendaftaran.tanggal_daftar);
                tglDaftarFormatted = dateObj.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            } catch (e) {
                tglDaftarFormatted = pendaftaran.tanggal_daftar.substring(0, 10);
            }
        }
        document.getElementById('modal-tanggal-daftar').innerText = tglDaftarFormatted;

        // Kelompok Saat Ini
        const kelompokSaatIniEl = document.getElementById('modal-kelompok-saat-ini');
        if (anak.kelompok) {
            kelompokSaatIniEl.innerText = anak.kelompok.nama_kelompok;
            kelompokSaatIniEl.className = 'font-bold text-emerald-600 dark:text-emerald-400';
        } else {
            kelompokSaatIniEl.innerText = 'Belum Ditetapkan';
            kelompokSaatIniEl.className = 'font-semibold text-amber-600 dark:text-amber-400';
        }

        // Radio Status
        if (status === 'diterima') {
            document.getElementById('status-diterima').checked = true;
            handleStatusChange('diterima');
        } else if (status === 'ditolak') {
            document.getElementById('status-ditolak').checked = true;
            handleStatusChange('ditolak');
        } else {
            document.getElementById('status-menunggu').checked = true;
            handleStatusChange('menunggu');
        }

        // Kelompok Select Value (jika sudah ada sebelumnya tetap prioritaskan, jika belum ada otomatis usia)
        const kelompokSelect = document.getElementById('modal-select-kelompok');
        if (anak && anak.kelompok_id) {
            kelompokSelect.value = anak.kelompok_id;
        } else if (status === 'diterima' && currentAnakTanggalLahir) {
            autoSelectKelompokByAge(currentAnakTanggalLahir);
        }

        // Catatan Admin
        document.getElementById('modal-catatan-admin').value = pendaftaran.catatan_admin || '';

        openModal('modal-verifikasi');
    }

    function confirmDeletePendaftaran(id) {
        const form = document.getElementById('form-delete-pendaftaran');
        form.action = `/admin/pendaftaran/${id}`;
        openModal('modal-delete-pendaftaran');
    }
</script>
