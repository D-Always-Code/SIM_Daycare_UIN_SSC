<script>
    function handleOpenDetailAnakModal(btn) {
        const nama = btn.getAttribute('data-nama') || '-';
        const panggilan = btn.getAttribute('data-panggilan') || '';
        const nik = btn.getAttribute('data-nik') || '';
        const usia = btn.getAttribute('data-usia') || '-';
        const gender = btn.getAttribute('data-gender') || '-';
        const tempatLahir = btn.getAttribute('data-tempat-lahir') || '';
        const tanggalLahir = btn.getAttribute('data-tanggal-lahir') || '-';
        const kelompok = btn.getAttribute('data-kelompok') || '-';
        const pengasuh = btn.getAttribute('data-pengasuh') || '-';
        const ortuNama = btn.getAttribute('data-ortu-nama') || '-';
        const ortuHp = btn.getAttribute('data-ortu-hp') || '';
        const ortuAlamat = btn.getAttribute('data-ortu-alamat') || '';
        const alergi = btn.getAttribute('data-alergi') || '';
        const medis = btn.getAttribute('data-medis') || '';

        // Avatar Initial
        const firstLetter = nama.trim().charAt(0).toUpperCase() || 'A';
        const avatarEl = document.getElementById('detail_modal_avatar');
        if (avatarEl) avatarEl.innerText = firstLetter;

        // Nama & Subtitle
        const namaEl = document.getElementById('detail_modal_nama');
        if (namaEl) namaEl.innerText = nama;

        const subText = (panggilan && panggilan !== '-') 
            ? `Panggilan: ${panggilan} ${nik && nik !== '-' ? '• NIK: ' + nik : ''}`
            : (nik && nik !== '-' ? `NIK: ${nik}` : 'Siswa Aktif');
        const subEl = document.getElementById('detail_modal_sub');
        if (subEl) subEl.innerText = subText;

        // 6 Grid Items (Identik dengan Admin)
        const genderEl = document.getElementById('detail_modal_gender');
        if (genderEl) genderEl.innerText = gender;

        const usiaEl = document.getElementById('detail_modal_usia');
        if (usiaEl) usiaEl.innerText = usia;

        const tglEl = document.getElementById('detail_modal_tgl_lahir');
        if (tglEl) {
            tglEl.innerText = (tempatLahir && tempatLahir !== '-') 
                ? `${tempatLahir}, ${tanggalLahir}` 
                : tanggalLahir;
        }

        const kelompokEl = document.getElementById('detail_modal_kelompok');
        if (kelompokEl) kelompokEl.innerText = kelompok;

        const nikEl = document.getElementById('detail_modal_nik');
        if (nikEl) nikEl.innerText = (nik && nik !== '-') ? nik : '-';

        const pengasuhEl = document.getElementById('detail_modal_pengasuh');
        if (pengasuhEl) pengasuhEl.innerText = pengasuh;

        // Data Orang Tua
        const ortuNamaEl = document.getElementById('detail_modal_ortu_nama');
        if (ortuNamaEl) ortuNamaEl.innerText = ortuNama;

        let ortuKontak = '';
        if (ortuHp && ortuHp !== '-') {
            const cleanHp = ortuHp.replace(/[^0-9]/g, '');
            ortuKontak += `No. HP: <a href="https://wa.me/${cleanHp}" target="_blank" class="font-semibold text-emerald-600 hover:underline">${ortuHp}</a>`;
        }
        if (ortuAlamat && ortuAlamat !== '-') {
            ortuKontak += (ortuKontak ? ' • ' : '') + `Alamat: ${ortuAlamat}`;
        }
        const ortuKontakEl = document.getElementById('detail_modal_ortu_kontak');
        if (ortuKontakEl) ortuKontakEl.innerHTML = ortuKontak || '-';

        // Riwayat Alergi
        const alergiEl = document.getElementById('detail_modal_alergi');
        if (alergiEl) {
            alergiEl.innerText = (alergi && alergi.trim() !== '') 
                ? alergi 
                : 'Tidak ada riwayat alergi khusus.';
        }

        // Catatan Medis & Riwayat Penyakit
        const medisEl = document.getElementById('detail_modal_medis');
        if (medisEl) {
            medisEl.innerText = (medis && medis.trim() !== '') 
                ? medis 
                : 'Tidak ada catatan penyakit atau kondisi medis khusus (Sehat).';
        }

        // Parse Penjemput Resmi
        let penjemput = [];
        try {
            const raw = btn.getAttribute('data-penjemput');
            if (raw) penjemput = JSON.parse(raw);
        } catch (e) {
            console.error('Error parse penjemput', e);
        }

        const countEl = document.getElementById('detail_modal_penjemput_count');
        const listEl = document.getElementById('detail_modal_penjemput_list');

        if (countEl) countEl.innerText = `${penjemput.length} Orang Terdaftar`;
        if (listEl) {
            if (penjemput.length > 0) {
                listEl.innerHTML = penjemput.map(p => `
                    <div class="flex items-center justify-between p-2 rounded-lg border text-xs" style="background-color: var(--bg-app); border-color: var(--border-color);">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-300 font-bold flex items-center justify-center text-[10px]">
                                ${(p.nama || 'P').charAt(0).toUpperCase()}
                            </span>
                            <div>
                                <span class="font-bold block" style="color: var(--text-primary);">${p.nama}</span>
                                <span class="text-[10px]" style="color: var(--text-muted);">Hubungan: <strong>${p.hubungan || 'Keluarga'}</strong></span>
                            </div>
                        </div>
                        <div>
                            ${p.telp ? `
                                <a href="tel:${p.telp}" class="text-[11px] font-mono text-indigo-600 dark:text-indigo-400 hover:underline font-semibold">
                                    ${p.telp}
                                </a>
                            ` : '<span class="text-[10px] italic text-slate-400">-</span>'}
                        </div>
                    </div>
                `).join('');
            } else {
                listEl.innerHTML = `
                    <div class="p-2.5 rounded-lg border text-center text-xs" style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-muted);">
                        Belum ada penjemput resmi khusus yang didaftarkan. Penjemput utama adalah orang tua kandung.
                    </div>
                `;
            }
        }

        openModal('modal-detail-anak');
    }
</script>
