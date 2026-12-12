<?php

use App\Http\Controllers\Admin\AktivitasController as AdminAktivitasController;
use App\Http\Controllers\Admin\AnakController as AdminAnakController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KehadiranController as AdminKehadiranController;
use App\Http\Controllers\Admin\KelompokController as AdminKelompokController;
use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaranController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Orangtua\ProfileController as OrangtuaProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing Page Publik
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Autentikasi Tamu (Guest) dengan Rate Limiting anti-brute force
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:5,1');
    // [DEMO MODE] Login cepat 1-klik untuk akun demo (dikontrol oleh DEMO_QUICK_LOGIN di .env)
    Route::post('/demo-login/{user}', [AuthController::class, 'demoLogin'])->name('demo.login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post')->middleware('throttle:6,1');
});

// Logout (Semua Role Terotentikasi)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Role: Admin Daycare
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('anak', AdminAnakController::class);
    Route::resource('pendaftaran', AdminPendaftaranController::class)->only(['index', 'show', 'destroy']);
    Route::post('pendaftaran/{id}/verifikasi', [AdminPendaftaranController::class, 'verifikasi'])->name('pendaftaran.verifikasi');
    Route::resource('kelompok', AdminKelompokController::class);
    Route::post('kelompok/pindah-anak', [AdminKelompokController::class, 'pindahAnak'])->name('kelompok.pindah-anak');
    Route::delete('kelompok/{kelompokId}/pengasuh/{pengasuhId}', [AdminKelompokController::class, 'copotPengasuh'])->name('kelompok.copot-pengasuh');

    // Rekap Kehadiran
    Route::get('kehadiran', [AdminKehadiranController::class, 'index'])->name('kehadiran.index');
    Route::post('kehadiran', [AdminKehadiranController::class, 'store'])->name('kehadiran.store');

    // Log Aktivitas Harian
    Route::get('aktivitas', [AdminAktivitasController::class, 'index'])->name('aktivitas.index');
    Route::post('aktivitas', [AdminAktivitasController::class, 'store'])->name('aktivitas.store');
    Route::delete('aktivitas/{id}', [AdminAktivitasController::class, 'destroy'])->name('aktivitas.destroy');

    // Manajemen Akun Orang Tua & Pengasuh
    Route::get('orangtua', [\App\Http\Controllers\Admin\UserController::class, 'orangtua'])->name('orangtua.index');
    Route::get('pengasuh', [\App\Http\Controllers\Admin\UserController::class, 'pengasuh'])->name('pengasuh.index');
    Route::post('users', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
    Route::put('users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    Route::delete('users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Penjemputan Resmi
    Route::resource('penjemputan', \App\Http\Controllers\Admin\PenjemputanController::class)->only(['index', 'store', 'update', 'destroy']);

    // Kondisi Anak (Kesehatan & Insiden Darurat)
    Route::get('kondisi', [\App\Http\Controllers\Admin\KondisiController::class, 'index'])->name('kondisi.index');
    Route::post('kondisi', [\App\Http\Controllers\Admin\KondisiController::class, 'store'])->name('kondisi.store');
    Route::put('kondisi/{id}', [\App\Http\Controllers\Admin\KondisiController::class, 'update'])->name('kondisi.update');
    Route::delete('kondisi/{id}', [\App\Http\Controllers\Admin\KondisiController::class, 'destroy'])->name('kondisi.destroy');

    // Menu Makan Harian Terencana
    Route::resource('menu-makan', \App\Http\Controllers\Admin\MenuMakanController::class)->only(['index', 'store', 'update', 'destroy']);

    // Jadwal & Topik Pembelajaran Mingguan (2 Semester)
    Route::get('pembelajaran', [\App\Http\Controllers\Admin\PembelajaranController::class, 'index'])->name('pembelajaran.index');
    Route::post('pembelajaran/jadwal', [\App\Http\Controllers\Admin\PembelajaranController::class, 'storeJadwal'])->name('pembelajaran.jadwal.store');
    Route::put('pembelajaran/jadwal/{jadwalPembelajaran}', [\App\Http\Controllers\Admin\PembelajaranController::class, 'updateJadwal'])->name('pembelajaran.jadwal.update');
    Route::delete('pembelajaran/jadwal/{jadwalPembelajaran}', [\App\Http\Controllers\Admin\PembelajaranController::class, 'destroyJadwal'])->name('pembelajaran.jadwal.destroy');
    Route::post('pembelajaran/topik', [\App\Http\Controllers\Admin\PembelajaranController::class, 'storeTopik'])->name('pembelajaran.topik.store');
    Route::put('pembelajaran/topik/{topikPembelajaran}', [\App\Http\Controllers\Admin\PembelajaranController::class, 'updateTopik'])->name('pembelajaran.topik.update');
    Route::patch('pembelajaran/topik/{topikPembelajaran}/aktifkan', [\App\Http\Controllers\Admin\PembelajaranController::class, 'aktifkanTopik'])->name('pembelajaran.topik.aktifkan');
    Route::delete('pembelajaran/topik/{topikPembelajaran}', [\App\Http\Controllers\Admin\PembelajaranController::class, 'destroyTopik'])->name('pembelajaran.topik.destroy');

    // Laporan
    Route::get('laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('laporan.index');

    // Pusat Notifikasi Admin
    Route::get('notifikasi', [\App\Http\Controllers\NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::patch('notifikasi/baca-semua', [\App\Http\Controllers\NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    Route::patch('notifikasi/{notifikasi}/baca', [\App\Http\Controllers\NotifikasiController::class, 'baca'])->name('notifikasi.baca');
    Route::delete('notifikasi/{notifikasi}', [\App\Http\Controllers\NotifikasiController::class, 'destroy'])->name('notifikasi.destroy');
});

// Role: Pengasuh Daycare
Route::prefix('pengasuh')->name('pengasuh.')->middleware(['auth', 'role:pengasuh'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Pengasuh\DashboardController::class, 'index'])->name('dashboard');

    // Profil Anak Tanggung Jawab (Binaan Kelompok)
    Route::get('anak', [\App\Http\Controllers\Pengasuh\AnakController::class, 'index'])->name('anak.index');

    // Presensi & Kehadiran Harian
    Route::get('kehadiran', [\App\Http\Controllers\Pengasuh\KehadiranController::class, 'index'])->name('kehadiran.index');
    Route::post('kehadiran/checkin', [\App\Http\Controllers\Pengasuh\KehadiranController::class, 'checkin'])->name('kehadiran.checkin');
    Route::post('kehadiran/checkout', [\App\Http\Controllers\Pengasuh\KehadiranController::class, 'checkout'])->name('kehadiran.checkout');
    Route::post('kehadiran/status', [\App\Http\Controllers\Pengasuh\KehadiranController::class, 'updateStatus'])->name('kehadiran.status');
    Route::post('kehadiran/bulk-checkin', [\App\Http\Controllers\Pengasuh\KehadiranController::class, 'bulkCheckin'])->name('kehadiran.bulk-checkin');

    // Aktivitas Harian & Dokumentasi Foto (Target 2 Foto / Hari)
    Route::get('aktivitas', [\App\Http\Controllers\Pengasuh\AktivitasController::class, 'index'])->name('aktivitas.index');
    Route::post('aktivitas', [\App\Http\Controllers\Pengasuh\AktivitasController::class, 'store'])->name('aktivitas.store');
    Route::post('aktivitas/batch', [\App\Http\Controllers\Pengasuh\AktivitasController::class, 'storeBatch'])->name('aktivitas.batch');
    Route::put('aktivitas/{id}', [\App\Http\Controllers\Pengasuh\AktivitasController::class, 'update'])->name('aktivitas.update');
    Route::post('aktivitas/foto', [\App\Http\Controllers\Pengasuh\AktivitasController::class, 'uploadFoto'])->name('aktivitas.upload-foto');
    Route::delete('aktivitas/{id}', [\App\Http\Controllers\Pengasuh\AktivitasController::class, 'destroy'])->name('aktivitas.destroy');

    // Pemantauan & Pencatatan Makan (3 Sesi: Pagi, Siang, Sore)
    Route::get('makan', [\App\Http\Controllers\Pengasuh\MakanController::class, 'index'])->name('makan.index');
    Route::post('makan', [\App\Http\Controllers\Pengasuh\MakanController::class, 'store'])->name('makan.store');
    Route::post('makan/batch', [\App\Http\Controllers\Pengasuh\MakanController::class, 'storeBatch'])->name('makan.batch');
    Route::put('makan/{id}', [\App\Http\Controllers\Pengasuh\MakanController::class, 'update'])->name('makan.update');
    Route::delete('makan/{id}', [\App\Http\Controllers\Pengasuh\MakanController::class, 'destroy'])->name('makan.destroy');

    // Pemantauan Tidur Siang (Jam Mulai, Bangun, Durasi Otomatis)
    Route::get('tidur', [\App\Http\Controllers\Pengasuh\TidurController::class, 'index'])->name('tidur.index');
    Route::post('tidur/mulai', [\App\Http\Controllers\Pengasuh\TidurController::class, 'mulaiTidur'])->name('tidur.mulai');
    Route::post('tidur/bangun', [\App\Http\Controllers\Pengasuh\TidurController::class, 'catatBangun'])->name('tidur.bangun');
    Route::post('tidur/bulk-mulai', [\App\Http\Controllers\Pengasuh\TidurController::class, 'bulkMulai'])->name('tidur.bulk-mulai');
    Route::post('tidur/bulk-bangun', [\App\Http\Controllers\Pengasuh\TidurController::class, 'bulkBangun'])->name('tidur.bulk-bangun');
    Route::delete('tidur/{id}', [\App\Http\Controllers\Pengasuh\TidurController::class, 'destroy'])->name('tidur.destroy');

    // Kondisi Kesehatan Anak & Tanggap Darurat Penjemputan
    Route::get('kondisi', [\App\Http\Controllers\Pengasuh\KondisiController::class, 'index'])->name('kondisi.index');
    Route::post('kondisi', [\App\Http\Controllers\Pengasuh\KondisiController::class, 'store'])->name('kondisi.store');
    Route::post('kondisi/batch', [\App\Http\Controllers\Pengasuh\KondisiController::class, 'storeBatch'])->name('kondisi.batch');
    Route::put('kondisi/{id}', [\App\Http\Controllers\Pengasuh\KondisiController::class, 'update'])->name('kondisi.update');
    Route::delete('kondisi/{id}', [\App\Http\Controllers\Pengasuh\KondisiController::class, 'destroy'])->name('kondisi.destroy');

    // Penjemputan Anak & Verifikasi Penjemput Resmi
    Route::get('penjemputan', [\App\Http\Controllers\Pengasuh\PenjemputanController::class, 'index'])->name('penjemputan.index');
    Route::post('penjemputan/catat', [\App\Http\Controllers\Pengasuh\PenjemputanController::class, 'catat'])->name('penjemputan.catat');
    Route::post('penjemputan/{id}/konfirmasi', [\App\Http\Controllers\Pengasuh\PenjemputanController::class, 'konfirmasi'])->name('penjemputan.konfirmasi');
    Route::post('penjemputan/{id}/batal', [\App\Http\Controllers\Pengasuh\PenjemputanController::class, 'batal'])->name('penjemputan.batal');

    // Profil Akun Pengasuh
    Route::get('profil', [\App\Http\Controllers\Pengasuh\ProfileController::class, 'index'])->name('profil.index');
    Route::put('profil', [\App\Http\Controllers\Pengasuh\ProfileController::class, 'update'])->name('profil.update');
    Route::put('profil/password', [\App\Http\Controllers\Pengasuh\ProfileController::class, 'updatePassword'])->name('profil.password');

    // Pusat Notifikasi Pengasuh
    Route::get('notifikasi', [\App\Http\Controllers\NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::patch('notifikasi/baca-semua', [\App\Http\Controllers\NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    Route::patch('notifikasi/{notifikasi}/baca', [\App\Http\Controllers\NotifikasiController::class, 'baca'])->name('notifikasi.baca');
    Route::delete('notifikasi/{notifikasi}', [\App\Http\Controllers\NotifikasiController::class, 'destroy'])->name('notifikasi.destroy');
});

// Role: Orang Tua / Wali
Route::prefix('orangtua')->name('orangtua.')->middleware(['auth', 'role:orangtua'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Orangtua\DashboardController::class, 'index'])->name('dashboard');

    // Profil Akun Orang Tua
    Route::get('profil', [OrangtuaProfileController::class, 'index'])->name('profil.index');
    Route::put('profil', [OrangtuaProfileController::class, 'update'])->name('profil.update');
    Route::put('profil/password', [OrangtuaProfileController::class, 'updatePassword'])->name('profil.password');

    // Profil Anak Saya & Manajemen Penjemput Resmi
    Route::get('anak', [\App\Http\Controllers\Orangtua\AnakController::class, 'index'])->name('anak.index');
    Route::post('anak/{id}/foto', [\App\Http\Controllers\Orangtua\AnakController::class, 'updateFoto'])->name('anak.foto');
    Route::post('penjemput', [\App\Http\Controllers\Orangtua\AnakController::class, 'storePenjemput'])->name('penjemput.store');
    Route::put('penjemput/{id}', [\App\Http\Controllers\Orangtua\AnakController::class, 'updatePenjemput'])->name('penjemput.update');
    Route::delete('penjemput/{id}', [\App\Http\Controllers\Orangtua\AnakController::class, 'destroyPenjemput'])->name('penjemput.destroy');

    // Operasional: Kehadiran Anak
    Route::get('kehadiran', [\App\Http\Controllers\Orangtua\KehadiranController::class, 'index'])->name('kehadiran.index');

    // Operasional: Aktivitas Anak & Jurnal Harian
    Route::get('aktivitas', [\App\Http\Controllers\Orangtua\AktivitasController::class, 'index'])->name('aktivitas.index');

    // Operasional: Pemantauan Makan & Asupan Gizi Ananda
    Route::get('makan', [\App\Http\Controllers\Orangtua\MakanController::class, 'index'])->name('makan.index');

    // Operasional: Pemantauan Tidur Siang Ananda
    Route::get('tidur', [\App\Http\Controllers\Orangtua\TidurController::class, 'index'])->name('tidur.index');

    // Operasional: Pemantauan Kondisi Kesehatan & Suhu Ananda
    Route::get('kondisi', [\App\Http\Controllers\Orangtua\KondisiController::class, 'index'])->name('kondisi.index');

    // Pendaftaran Anak Baru
    Route::get('pendaftaran', [\App\Http\Controllers\Orangtua\PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::post('pendaftaran', [\App\Http\Controllers\Orangtua\PendaftaranController::class, 'store'])->name('pendaftaran.store');
    Route::put('pendaftaran/{id}', [\App\Http\Controllers\Orangtua\PendaftaranController::class, 'update'])->name('pendaftaran.update');
    Route::delete('pendaftaran/{id}', [\App\Http\Controllers\Orangtua\PendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');

    // Pusat Notifikasi Orang Tua
    Route::get('notifikasi', [\App\Http\Controllers\NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::patch('notifikasi/baca-semua', [\App\Http\Controllers\NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    Route::patch('notifikasi/{notifikasi}/baca', [\App\Http\Controllers\NotifikasiController::class, 'baca'])->name('notifikasi.baca');
    Route::delete('notifikasi/{notifikasi}', [\App\Http\Controllers\NotifikasiController::class, 'destroy'])->name('notifikasi.destroy');
});

// Halaman Preview Desain (Opsional)
Route::get('/admin-preview', function () {
    return view('admin-preview');
});

Route::get('/orangtua-preview', function () {
    return view('orangtua-preview');
});

Route::get('/table-preview', function () {
    return view('table-preview');
});
