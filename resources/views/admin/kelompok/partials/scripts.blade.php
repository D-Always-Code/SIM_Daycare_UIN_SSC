{{-- JavaScript untuk Kelompok, Filter Anak, Real-time Update Pengasuh & Modals --}}
<script>
    // Data Pemetaan Kelompok ke Pengasuh-Pengasuh Bertugas
    const kelompokPengasuhMap = {
        @foreach($kelompoks as $k)
            {{ $k->id }}: [
                @foreach($k->pengasuhs as $p)
                    { id: {{ $p->id }}, name: "{{ addslashes($p->name) }}" },
                @endforeach
            ],
        @endforeach
    };

    // 1. Filter Anak Berdasarkan Dropdown Pengasuh di Kartu Kelompok
    function filterAnakKelompokDropdown(kelompokId, filterVal) {
        const items = document.querySelectorAll('.anak-item-' + kelompokId);
        items.forEach(item => {
            const itemPengasuh = item.getAttribute('data-pengasuh');
            if (filterVal === 'all') {
                item.style.display = 'flex';
            } else if (filterVal === 'none' && (!itemPengasuh || itemPengasuh === 'none' || itemPengasuh === '')) {
                item.style.display = 'flex';
            } else if (String(itemPengasuh) === String(filterVal)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    }

    // Filter Anak (Fallback Legacy Buttons jika dipanggil)
    function filterAnakKelompok(kelompokId, filterVal, btnEl) {
        filterAnakKelompokDropdown(kelompokId, filterVal);
    }

    // 2. Quick Update Pengasuh Anak Langsung via Dropdown (AJAX)
    function quickUpdatePengasuhAnak(selectEl, anakId, kelompokId) {
        const pengasuhId = selectEl.value;
        const parentRow = document.getElementById('anak-row-' + anakId);

        selectEl.disabled = true;
        selectEl.classList.add('opacity-50');

        fetch("{{ route('admin.kelompok.pindah-anak') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            },
            body: JSON.stringify({
                anak_id: anakId,
                kelompok_id: kelompokId,
                pengasuh_id: pengasuhId ? pengasuhId : null
            })
        })
        .then(res => res.json())
        .then(data => {
            selectEl.disabled = false;
            selectEl.classList.remove('opacity-50');

            if (data.success) {
                if (parentRow) {
                    parentRow.setAttribute('data-pengasuh', pengasuhId ? pengasuhId : 'none');
                }

                const filterSelect = document.getElementById('filter-pengasuh-select-' + kelompokId);
                if (filterSelect) {
                    filterAnakKelompokDropdown(kelompokId, filterSelect.value);
                }

                if (pengasuhId) {
                    selectEl.className = 'h-7.5 px-2.5 pr-7 text-xs font-semibold rounded-lg border outline-none appearance-none cursor-pointer transition-all bg-[var(--bg-surface)] text-[var(--text-primary)] border-[var(--border-color)]';
                } else {
                    selectEl.className = 'h-7.5 px-2.5 pr-7 text-xs font-semibold rounded-lg border outline-none appearance-none cursor-pointer transition-all bg-amber-50 text-amber-800 border-amber-300 dark:bg-amber-950/40 dark:text-amber-300';
                }

                showQuickToast(data.message, 'success');
            } else {
                showQuickToast(data.message || 'Gagal memperbarui pengasuh', 'danger');
            }
        })
        .catch(err => {
            selectEl.disabled = false;
            selectEl.classList.remove('opacity-50');
            showQuickToast('Terjadi kesalahan koneksi server', 'danger');
        });
    }

    // 3. Notifikasi Toast Mengambang
    function showQuickToast(message, type = 'success') {
        const container = document.getElementById('quick-toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        const bgStyles = type === 'success' 
            ? 'bg-emerald-600 text-white shadow-md' 
            : 'bg-rose-600 text-white shadow-md';

        toast.className = `px-3.5 py-2.5 rounded-lg text-xs font-semibold flex items-center gap-2 transform transition-all duration-200 translate-y-2 opacity-0 pointer-events-auto ${bgStyles}`;
        toast.innerHTML = `
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                ${type === 'success' ? '<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />' : '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />'}
            </svg>
            <span>${message}</span>
        `;

        container.appendChild(toast);

        // Animate in
        setTimeout(() => {
            toast.classList.remove('translate-y-2', 'opacity-0');
        }, 10);

        // Auto remove after 3s
        setTimeout(() => {
            toast.classList.add('translate-y-2', 'opacity-0');
            setTimeout(() => toast.remove(), 200);
        }, 3000);
    }

    // 4. Sinkronisasi Dropdown Koordinator Kelompok Secara Dinamis
    function syncKoordinatorSelect(mode, preselectId = null) {
        const select = document.getElementById(mode + '_pengasuh_utama_id');
        if (!select) return;

        const currentVal = preselectId !== null ? preselectId : select.value;
        select.innerHTML = '<option value="">-- Tanpa Koordinator / Belum Ditentukan --</option>';

        const checkboxes = document.querySelectorAll(`.${mode}-pengasuh-check:checked`);
        let hasMatch = false;

        checkboxes.forEach(cb => {
            const id = cb.getAttribute('data-id');
            const name = cb.getAttribute('data-name');
            const opt = document.createElement('option');
            opt.value = id;
            opt.innerText = `👩‍🏫 ${name} (Koordinator)`;
            if (currentVal && String(id) === String(currentVal)) {
                opt.selected = true;
                hasMatch = true;
            }
            select.appendChild(opt);
        });

        if (!hasMatch) {
            select.value = '';
        }
    }

    // 5. Buka Modal Tambah Kelompok
    function openCreateKelompokModal() {
        document.querySelectorAll('.create-pengasuh-check').forEach(cb => cb.checked = false);
        syncKoordinatorSelect('create');
        openModal('modal-create-kelompok');
    }

    // 6. Buka Modal Edit Kelompok & Filter Pengasuh
    function openEditKelompokModal(kelompok) {
        const form = document.getElementById('form-edit-kelompok');
        form.action = `/admin/kelompok/${kelompok.id}`;

        document.getElementById('edit_nama_kelompok').value = kelompok.nama_kelompok || '';
        document.getElementById('edit_rentang_usia').value = kelompok.rentang_usia || '';
        document.getElementById('edit_kapasitas').value = kelompok.kapasitas || 15;
        document.getElementById('edit_deskripsi').value = kelompok.deskripsi || '';

        const allPengasuhIds = (kelompok.pengasuh_ids || []).map(id => parseInt(id));

        document.querySelectorAll('.edit-pengasuh-wrapper').forEach(wrapper => {
            const assignedKelompokId = wrapper.getAttribute('data-assigned-kelompok-id');
            const cb = wrapper.querySelector('.edit-pengasuh-check');
            const badge = wrapper.querySelector('.edit-pengasuh-badge');
            const pId = parseInt(cb.value);

            if (!assignedKelompokId || assignedKelompokId === '' || parseInt(assignedKelompokId) === parseInt(kelompok.id)) {
                wrapper.style.display = 'block';
                cb.checked = allPengasuhIds.includes(pId);
                if (badge) {
                    if (allPengasuhIds.includes(pId)) {
                        badge.innerText = 'Di Kelompok Ini';
                        badge.className = 'edit-pengasuh-badge text-[9px] px-1.5 py-0.5 rounded font-medium bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 shrink-0';
                    } else {
                        badge.innerText = 'Tersedia';
                        badge.className = 'edit-pengasuh-badge text-[9px] px-1.5 py-0.5 rounded font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 shrink-0';
                    }
                }
            } else {
                wrapper.style.display = 'none';
                cb.checked = false;
            }
        });

        syncKoordinatorSelect('edit', kelompok.pengasuh_utama_id);
        openModal('modal-edit-kelompok');
    }

    // 7. Buka Modal Pindah / Ploting Anak
    function openModalPindahAnak(anakId, currentKelompokId, namaAnak, currentPengasuhId) {
        document.getElementById('pindah_anak_id').value = anakId;
        document.getElementById('pindah_anak_nama').innerText = namaAnak || 'Anak Terpilih';

        const selectKelompok = document.getElementById('pindah_kelompok_id');
        if (currentKelompokId) {
            selectKelompok.value = currentKelompokId;
            updatePengasuhOptionsForKelompok(currentKelompokId, currentPengasuhId);
        } else {
            selectKelompok.value = '';
            updatePengasuhOptionsForKelompok(null, currentPengasuhId);
        }

        openModal('modal-pindah-anak');
    }

    function updatePengasuhOptionsForKelompok(kelompokId, preselectPengasuhId) {
        const selectPengasuh = document.getElementById('pindah_pengasuh_id');
        selectPengasuh.innerHTML = '<option value="">-- Pilih Pengasuh Penanggung Jawab --</option>';

        if (kelompokId && kelompokPengasuhMap[kelompokId] && kelompokPengasuhMap[kelompokId].length > 0) {
            kelompokPengasuhMap[kelompokId].forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.id;
                opt.innerText = '👩‍🏫 ' + p.name;
                if (preselectPengasuhId && p.id == preselectPengasuhId) {
                    opt.selected = true;
                }
                selectPengasuh.appendChild(opt);
            });
        }
    }

    // 8. Konfirmasi Hapus Kelompok
    function confirmDeleteKelompok(id, nama, totalAnak) {
        const form = document.getElementById('form-delete-kelompok');
        form.action = `/admin/kelompok/${id}`;

        document.getElementById('delete_kelompok_nama').innerText = nama;
        const warning = document.getElementById('delete_kelompok_warning');
        if (totalAnak > 0) {
            warning.innerText = `Perhatian: Ada ${totalAnak} anak yang saat ini terdaftar di kelompok ini. Status penempatan kelompok mereka akan di-reset menjadi kosong setelah kelompok dihapus.`;
        } else {
            warning.innerText = 'Kelompok ini tidak memiliki anak terdaftar dan aman untuk dihapus.';
        }

        openModal('modal-delete-kelompok');
    }
</script>
