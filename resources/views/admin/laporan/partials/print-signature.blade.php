{{-- Bagian Tanda Tangan Khusus Print --}}
<div class="hidden print:grid grid-cols-2 pt-12 text-center text-xs">
    <div>
        <p>Mengetahui,</p>
        <p class="font-bold mt-16 underline">Kepala Pengelola Daycare</p>
    </div>
    <div>
        <p>Cirebon, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p>Administrator Sistem,</p>
        <p class="font-bold mt-16 underline">Admin Daycare UIN SSC</p>
    </div>
</div>
