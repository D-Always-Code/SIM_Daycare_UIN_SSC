{{-- JavaScript: openEditAnak, confirmDeleteAnak, showDetailAnak --}}
<script>
    function openEditAnak(anak) {
        const form = document.getElementById('form-edit-anak');
        form.action = `/admin/anak/${anak.id}`;

        document.getElementById('edit_nama_lengkap').value = anak.nama_lengkap || '';
        document.getElementById('edit_nama_panggilan').value = anak.nama_panggilan || '';
        document.getElementById('edit_nik').value = anak.nik || '';
        document.getElementById('edit_jenis_kelamin').value = anak.jenis_kelamin || 'L';

        if (anak.tanggal_lahir) {
            const dateStr = anak.tanggal_lahir.substring(0, 10);
            document.getElementById('edit_tanggal_lahir').value = dateStr;
        }

        document.getElementById('edit_kelompok_id').value = anak.kelompok_id || '';
        document.getElementById('edit_user_id').value = anak.user_id || '';
        document.getElementById('edit_status_aktif').value = anak.status_aktif ? '1' : '0';
        document.getElementById('edit_riwayat_alergi').value = anak.riwayat_alergi || '';
        document.getElementById('edit_catatan_medis').value = anak.catatan_medis || '';

        openModal('modal-edit-anak');
    }

    function confirmDeleteAnak(id, nama) {
        const form = document.getElementById('form-delete-anak');
        form.action = `/admin/anak/${id}`;
        document.getElementById('delete-anak-nama').innerText = nama;
        openModal('modal-delete-anak');
    }

    function showDetailAnak(id) {
        openModal('modal-detail-anak');
        const container = document.getElementById('detail-anak-content');
        container.innerHTML = '<div class="py-8 text-center text-xs" style="color: var(--text-muted);">Memuat profil anak...</div>';

        fetch(`/admin/anak/${id}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(res => {
            if (!res.success) throw new Error();
            const a = res.data;
            container.innerHTML = `
                <div class="flex items-center gap-3.5 pb-3 border-b" style="border-color: var(--border-color);">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-base bg-blue-100 text-blue-700">
                        ${a.nama_lengkap ? a.nama_lengkap.charAt(0) : 'A'}
                    </div>
                    <div>
                        <h4 class="font-bold text-sm" style="color: var(--text-primary);">${a.nama_lengkap}</h4>
                        <p class="text-xs" style="color: var(--text-secondary);">${a.nama_panggilan ? 'Panggilan: ' + a.nama_panggilan : 'NIK: ' + (a.nik || '-')}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="p-2.5 rounded-lg border" style="border-color: var(--border-color); background-color: var(--bg-app);">
                        <span style="color: var(--text-secondary);">Jenis Kelamin</span>
                        <p class="font-semibold mt-0.5" style="color: var(--text-primary);">${a.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'}</p>
                    </div>
                    <div class="p-2.5 rounded-lg border" style="border-color: var(--border-color); background-color: var(--bg-app);">
                        <span style="color: var(--text-secondary);">Usia</span>
                        <p class="font-semibold mt-0.5" style="color: var(--text-primary);">${res.usia}</p>
                    </div>
                    <div class="p-2.5 rounded-lg border" style="border-color: var(--border-color); background-color: var(--bg-app);">
                        <span style="color: var(--text-secondary);">Tanggal Lahir</span>
                        <p class="font-semibold mt-0.5" style="color: var(--text-primary);">${res.formatted_tanggal_lahir}</p>
                    </div>
                    <div class="p-2.5 rounded-lg border" style="border-color: var(--border-color); background-color: var(--bg-app);">
                        <span style="color: var(--text-secondary);">Kelompok</span>
                        <p class="font-semibold mt-0.5" style="color: var(--text-primary);">${a.kelompok ? a.kelompok.nama_kelompok : '-'}</p>
                    </div>
                    <div class="p-2.5 rounded-lg border" style="border-color: var(--border-color); background-color: var(--bg-app);">
                        <span style="color: var(--text-secondary);">NIK</span>
                        <p class="font-semibold mt-0.5" style="color: var(--text-primary);">${a.nik ? a.nik : '-'}</p>
                    </div>
                    <div class="p-2.5 rounded-lg border" style="border-color: var(--border-color); background-color: var(--bg-app);">
                        <span style="color: var(--text-secondary);">Pengasuh Ananda</span>
                        <p class="font-semibold mt-0.5" style="color: var(--text-primary);">${a.pengasuh ? a.pengasuh.name : '<span class="text-amber-600 dark:text-amber-400 font-medium">Belum Diploting</span>'}</p>
                    </div>
                </div>

                <div class="p-3 rounded-lg border space-y-1 text-xs" style="border-color: var(--border-color); background-color: var(--bg-app);">
                    <span class="font-semibold" style="color: var(--text-primary);">Data Orang Tua:</span>
                    <p class="font-medium" style="color: var(--text-primary);">${a.orangtua ? a.orangtua.name : '-'}</p>
                    <p style="color: var(--text-secondary);">${a.orangtua && a.orangtua.no_hp ? 'No. HP: ' + a.orangtua.no_hp : 'Email: ' + (a.orangtua ? a.orangtua.email : '-')}</p>
                </div>

                <div class="p-3 rounded-lg border space-y-1 text-xs" style="border-color: var(--border-color); background-color: var(--bg-app);">
                    <span class="font-semibold text-amber-600 dark:text-amber-400">⚠️ Riwayat Alergi:</span>
                    <p style="color: var(--text-secondary);">${a.riwayat_alergi ? a.riwayat_alergi : 'Tidak ada riwayat alergi khusus.'}</p>
                </div>

                <div class="p-3 rounded-lg border space-y-1 text-xs" style="border-color: var(--border-color); background-color: var(--bg-app);">
                    <span class="font-semibold text-rose-600 dark:text-rose-400">🏥 Catatan Medis & Riwayat Penyakit:</span>
                    <p style="color: var(--text-secondary);">${a.catatan_medis ? a.catatan_medis : 'Tidak ada catatan penyakit atau kondisi medis khusus (Sehat).'}</p>
                </div>
            `;
        })
        .catch(err => {
            container.innerHTML = '<div class="py-6 text-center text-xs text-red-500">Gagal memuat detail anak.</div>';
        });
    }
</script>
