<script>
    // Mapping data penjemput resmi per anak dari server
    const anakPenjemputMap = {
        @foreach($allAnaks as $a)
            "{{ $a->id }}": [
                @if($a->orangtua)
                    {
                        nama: "{{ addslashes($a->orangtua->name) }} (Orang Tua / Wali)",
                        nama_murni: "{{ addslashes($a->orangtua->name) }}",
                        hubungan: "Orang Tua Kandung",
                        telepon: "{{ $a->orangtua->no_hp ?? '' }}",
                        foto: "{{ $a->orangtua->foto_url ?? '' }}"
                    },
                @endif
                @foreach($a->penjemputResmis as $pr)
                    {
                        nama: "{{ addslashes($pr->nama_penjemput) }} ({{ $pr->hubungan }})",
                        nama_murni: "{{ addslashes($pr->nama_penjemput) }}",
                        hubungan: "{{ $pr->hubungan }}",
                        telepon: "{{ $pr->no_telepon ?? '' }}",
                        foto: "{{ $pr->foto_url ?? '' }}"
                    },
                @endforeach
            ],
        @endforeach
    };

    function toggleJamPulangInput(val) {
        const wrapper = document.getElementById('wrapper_jam_pulang');
        const input = document.getElementById('input_jam_pulang');
        const cardMenunggu = document.getElementById('card_opt_menunggu');
        const cardSudah = document.getElementById('card_opt_sudah_dijemput');

        if (val === 'sudah_dijemput') {
            if (wrapper) wrapper.classList.remove('hidden');
            if (input) {
                input.disabled = false;
                input.required = true;
            }
            if (cardSudah) {
                cardSudah.className = 'flex flex-col items-center justify-center p-3 rounded-xl border cursor-pointer transition-all text-center border-indigo-500 bg-indigo-50/80 dark:bg-indigo-950/30';
                const label = cardSudah.querySelector('span.text-xs');
                if (label) label.className = 'text-xs font-bold text-indigo-800 dark:text-indigo-300';
            }
            if (cardMenunggu) {
                cardMenunggu.className = 'flex flex-col items-center justify-center p-3 rounded-xl border cursor-pointer transition-all text-center border-slate-200 dark:border-slate-800 hover:border-amber-400';
                const label = cardMenunggu.querySelector('span.text-xs');
                if (label) label.className = 'text-xs font-bold text-slate-700 dark:text-slate-300';
            }
        } else {
            if (wrapper) wrapper.classList.add('hidden');
            if (input) {
                input.disabled = true;
                input.required = false;
            }
            if (cardMenunggu) {
                cardMenunggu.className = 'flex flex-col items-center justify-center p-3 rounded-xl border cursor-pointer transition-all text-center border-amber-500 bg-amber-50/80 dark:bg-amber-950/30';
                const label = cardMenunggu.querySelector('span.text-xs');
                if (label) label.className = 'text-xs font-bold text-amber-800 dark:text-amber-300';
            }
            if (cardSudah) {
                cardSudah.className = 'flex flex-col items-center justify-center p-3 rounded-xl border cursor-pointer transition-all text-center border-slate-200 dark:border-slate-800 hover:border-indigo-400';
                const label = cardSudah.querySelector('span.text-xs');
                if (label) label.className = 'text-xs font-bold text-slate-700 dark:text-slate-300';
            }
        }
    }

    function openModalCatatPenjemputan(anakId = '', namaAnak = '', usia = '', wali = '', catatan = '', targetPenjemput = '', status = 'menunggu') {
        const selectAnak = document.getElementById('modal_select_anak_penjemputan');
        const banner = document.getElementById('modal_catat_anak_banner');
        const wrapperSelect = document.getElementById('wrapper_select_anak');
        const catatanTextarea = document.getElementById('modal_catatan_penjemputan');

        // Pre-fill catatan
        if (catatanTextarea) catatanTextarea.value = catatan || '';

        // Reset radio button to status ('menunggu' or 'sudah_dijemput')
        const radio = document.querySelector(`input[name="status_penjemputan"][value="${status}"]`);
        if (radio) {
            radio.checked = true;
            toggleJamPulangInput(status);
        }

        if (anakId && selectAnak) {
            selectAnak.value = anakId;
            document.getElementById('modal_catat_display_nama').innerText = namaAnak;
            document.getElementById('modal_catat_display_initial').innerText = namaAnak.charAt(0).toUpperCase();
            document.getElementById('modal_catat_display_sub').innerText = (usia ? usia : '') + (wali ? ' • Wali: ' + wali : '');
            
            banner.classList.remove('hidden');
            wrapperSelect.classList.add('hidden');
            handlePilihAnak(anakId, targetPenjemput);
        } else {
            banner.classList.add('hidden');
            wrapperSelect.classList.remove('hidden');
            if (selectAnak) selectAnak.value = '';
            handlePilihAnak('');
        }

        openModal('modal-catat-penjemputan');
    }

    function resetAnakSelectionInModal() {
        document.getElementById('modal_catat_anak_banner').classList.add('hidden');
        document.getElementById('wrapper_select_anak').classList.remove('hidden');
        const select = document.getElementById('modal_select_anak_penjemputan');
        select.value = '';
        select.focus();
        handlePilihAnak('');
    }

    function handlePilihAnak(anakId, targetPenjemput = '') {
        const selectPenjemput = document.getElementById('modal_select_penjemput_resmi');
        selectPenjemput.innerHTML = '<option value="">-- Pilih Penjemput Terdaftar --</option>';

        if (!anakId) {
            handleSelectPenjemputChange('');
            return;
        }

        const list = anakPenjemputMap[anakId] || [];
        let matched = false;
        if (list.length > 0) {
            list.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.nama;
                opt.textContent = `✓ ${p.nama}`;
                if (targetPenjemput && (p.nama === targetPenjemput || p.nama.includes(targetPenjemput) || targetPenjemput.includes(p.nama_murni))) {
                    opt.selected = true;
                    matched = true;
                }
                selectPenjemput.appendChild(opt);
            });
        }

        // Opsi darurat
        const optLainnya = document.createElement('option');
        optLainnya.value = "__lainnya__";
        optLainnya.textContent = "➕ Penjemput Khusus / Izin Lainnya";
        if (targetPenjemput && !matched) {
            optLainnya.selected = true;
        }
        selectPenjemput.appendChild(optLainnya);

        if (targetPenjemput && !matched) {
            handleSelectPenjemputChange('__lainnya__');
            const inputManual = document.getElementById('modal_input_penjemput_manual');
            if (inputManual) inputManual.value = targetPenjemput;
        } else if (matched) {
            handleSelectPenjemputChange(targetPenjemput);
        } else if (list.length > 0) {
            selectPenjemput.selectedIndex = 1;
            handleSelectPenjemputChange(list[0].nama);
        } else {
            handleSelectPenjemputChange('');
        }
    }

    function handleSelectPenjemputChange(val) {
        const wrapperManual = document.getElementById('wrapper_penjemput_manual');
        const inputManual = document.getElementById('modal_input_penjemput_manual');

        if (val === '__lainnya__') {
            wrapperManual.classList.remove('hidden');
            inputManual.required = true;
            inputManual.focus();
        } else {
            wrapperManual.classList.add('hidden');
            inputManual.required = false;
        }
    }

    function setCustomSelectOption(selectEl, customValue) {
        const opt = document.createElement('option');
        opt.value = customValue;
        opt.textContent = customValue;
        opt.selected = true;
        selectEl.appendChild(opt);
        selectEl.value = customValue;
    }

    document.getElementById('form-catat-penjemputan').addEventListener('submit', function(e) {
        const selectPenjemput = document.getElementById('modal_select_penjemput_resmi');
        const inputManual = document.getElementById('modal_input_penjemput_manual');

        if (selectPenjemput.value === '__lainnya__') {
            const manualVal = inputManual.value.trim();
            if (manualVal === '') {
                e.preventDefault();
                alert('Silakan tuliskan nama penjemput khusus!');
                inputManual.focus();
                return;
            }
            setCustomSelectOption(selectPenjemput, manualVal);
        }
    });

    // Buka Modal Konfirmasi Ubah Menjadi 'Sudah Dijemput'
    function openModalKonfirmasiKepulangan(anakId, namaAnak, currentDijemputOleh = '', penjemputList = null, existingCatatan = '') {
        document.getElementById('konfirmasi_display_nama_anak').innerText = namaAnak;
        const select = document.getElementById('konfirmasi_select_penjemput');
        select.innerHTML = '';

        // Reset manual wrapper
        document.getElementById('wrapper_konfirmasi_manual').classList.add('hidden');
        document.getElementById('konfirmasi_input_manual').required = false;

        // Pre-fill catatan dari mode sebelumnya agar tidak dobel
        const catatanInput = document.getElementById('konfirmasi_catatan');
        if (catatanInput) {
            catatanInput.value = existingCatatan || '';
        }

        // Jam pulang default waktu sekarang
        const now = new Date();
        const hh = String(now.getHours()).padStart(2, '0');
        const mm = String(now.getMinutes()).padStart(2, '0');
        document.getElementById('konfirmasi_jam_pulang').value = `${hh}:${mm}`;

        const list = anakPenjemputMap[anakId] || [];
        if (list.length > 0) {
            list.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.nama;
                opt.textContent = `✓ ${p.nama}`;
                if (currentDijemputOleh && (p.nama.includes(currentDijemputOleh) || currentDijemputOleh.includes(p.nama_murni))) {
                    opt.selected = true;
                }
                select.appendChild(opt);
            });
        }

        if (currentDijemputOleh && !Array.from(select.options).some(o => o.value === currentDijemputOleh)) {
            const optCurrent = document.createElement('option');
            optCurrent.value = currentDijemputOleh;
            optCurrent.textContent = `✓ ${currentDijemputOleh}`;
            optCurrent.selected = true;
            select.appendChild(optCurrent);
        }

        // Opsi penjemput lainnya
        const optLainnya = document.createElement('option');
        optLainnya.value = "__lainnya__";
        optLainnya.textContent = "➕ Penjemput Khusus Lainnya";
        select.appendChild(optLainnya);

        document.getElementById('form-konfirmasi-kepulangan').action = `{{ url('pengasuh/penjemputan') }}/${anakId}/konfirmasi`;
        window._activeKonfirmasiAnakId = anakId;
        handleKonfirmasiPenjemputChange(select.value);
        openModal('modal-konfirmasi-kepulangan');
    }

    function renderPenjemputPreview(containerId, anakId, selectedVal) {
        const box = document.getElementById(containerId);
        if (!box) return;

        if (!selectedVal || selectedVal === '__lainnya__') {
            box.classList.add('hidden');
            box.classList.remove('flex');
            box.innerHTML = '';
            return;
        }

        const list = anakPenjemputMap[anakId] || [];
        const match = list.find(p => p.nama === selectedVal || selectedVal.includes(p.nama_murni));

        if (!match) {
            box.classList.add('hidden');
            box.classList.remove('flex');
            box.innerHTML = '';
            return;
        }

        const avatarHtml = match.foto
            ? `<button type="button" onclick="openZoomFotoPenjemput('${match.foto}', '${match.nama_murni}', '${match.hubungan}')" class="shrink-0 cursor-pointer" title="Perbesar Foto"><img src="${match.foto}" class="w-12 h-12 rounded-xl object-cover border border-slate-200"></button>`
            : `<div class="w-12 h-12 rounded-xl bg-slate-200 dark:bg-slate-700 flex items-center justify-center font-bold text-sm text-slate-600 dark:text-slate-300 shrink-0">${match.nama_murni.charAt(0).toUpperCase()}</div>`;

        box.innerHTML = `
            ${avatarHtml}
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold truncate" style="color: var(--text-primary);">${match.nama_murni}</p>
                <p class="text-[10px]" style="color: var(--text-muted);">${match.hubungan} ${match.telepon ? '• ' + match.telepon : ''}</p>
                <p class="text-[10px] text-amber-600 dark:text-amber-400 font-medium mt-0.5">
                    Cocokkan wajah &amp; nama sesuai KTP fisik penjemput.
                </p>
            </div>
        `;
        box.classList.remove('hidden');
        box.classList.add('flex');
    }

    function handleKonfirmasiPenjemputChange(val) {
        const wrapperManual = document.getElementById('wrapper_konfirmasi_manual');
        const inputManual = document.getElementById('konfirmasi_input_manual');

        if (val === '__lainnya__') {
            wrapperManual.classList.remove('hidden');
            inputManual.required = true;
            inputManual.focus();
        } else {
            wrapperManual.classList.add('hidden');
            inputManual.required = false;
        }

        if (window._activeKonfirmasiAnakId) {
            renderPenjemputPreview('konfirmasi_preview_penjemput', window._activeKonfirmasiAnakId, val);
        }
    }

    document.getElementById('form-konfirmasi-kepulangan').addEventListener('submit', function(e) {
        const select = document.getElementById('konfirmasi_select_penjemput');
        const input = document.getElementById('konfirmasi_input_manual');
        if (select.value === '__lainnya__') {
            const manualVal = input.value.trim();
            if (manualVal === '') {
                e.preventDefault();
                alert('Silakan tuliskan nama pihak penjemput!');
                input.focus();
                return;
            }
            setCustomSelectOption(select, manualVal);
        }
    });

    function showDetailPenjemputSah(namaAnak, list) {
        document.getElementById('detail_nama_anak_display').innerText = namaAnak;
        const container = document.getElementById('detail_penjemput_list_container');
        container.innerHTML = '';

        if (!list || list.length === 0) {
            container.innerHTML = '<div class="text-xs text-slate-500 italic py-6 text-center">Belum ada penjemput resmi tambahan terdaftar.</div>';
        } else {
            list.forEach(p => {
                const card = document.createElement('div');
                card.className = 'p-3 rounded-xl border flex items-center justify-between text-xs transition-colors';
                card.style.borderColor = 'var(--border-color)';
                card.style.backgroundColor = 'var(--bg-surface)';

                card.innerHTML = `
                    <div class="min-w-0 pr-2">
                        <span class="font-bold block truncate" style="color: var(--text-primary);">${p.nama_penjemput}</span>
                        <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-semibold bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 mt-0.5">${p.hubungan}</span>
                    </div>
                    <div class="shrink-0">
                        ${p.no_telepon ? `<a href="https://wa.me/${p.no_telepon.replace(/[^0-9]/g, '')}" target="_blank" class="px-2.5 py-1 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300 font-bold text-[11px] inline-flex items-center gap-1 transition-colors"><span>WA:</span><span>${p.no_telepon}</span></a>` : '<span class="text-slate-400 italic text-[11px]">-</span>'}
                    </div>
                `;
                container.appendChild(card);
            });
        }

        openModal('modal-detail-penjemput-sah');
    }

    function showFullCatatan(namaAnak, text) {
        document.getElementById('catatan_nama_anak_display').innerText = namaAnak;
        document.getElementById('catatan_full_text_display').innerText = text;
        openModal('modal-baca-catatan');
    }
</script>
