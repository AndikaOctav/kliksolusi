<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuideManagementController;
use App\Http\Controllers\Auth\PortalAuthController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\Volunteer\TicketWorkspaceController;
use Illuminate\Support\Facades\Route;

// Pengunjung Umum
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'about'])->name('tentang');
Route::redirect('/tentang-kami', '/tentang');

// Panduan & Pencarian
Route::get('/hasil-pencarian', [GuideController::class, 'search'])->name('hasil-pencarian');
Route::get('/cari', function () {
    return redirect()->route('hasil-pencarian', request()->only('q'));
});
Route::get('/katalog', [GuideController::class, 'catalog'])->name('katalog');
Route::get('/panduan-detail', [GuideController::class, 'show'])->name('panduan.detail');
Route::get('/panduan/{slug?}', [GuideController::class, 'show'])->name('panduan.show');

// Penilaian Panduan
Route::post('/panduan/penilaian', [FeedbackController::class, 'store'])->name('panduan.feedback.store');
Route::get('/konfirmasi-penilaian', [FeedbackController::class, 'confirmation'])->name('konfirmasi-penilaian');

// Tanya Relawan & Tiket
Route::get('/tanya-relawan', [TicketController::class, 'index'])->name('tanya-relawan');
Route::post('/tanya-relawan', [TicketController::class, 'store'])->name('tanya-relawan.store');
Route::get('/tiket-berhasil', [TicketController::class, 'success'])->name('tiket-berhasil');
Route::post('/tiket/{ticketNumber}/selesai', [TicketController::class, 'markResolved'])->name('tiket.resolve');

// Portal Pengelola (Auth)
Route::get('/portal-login', [PortalAuthController::class, 'showLogin'])->name('portal-login');
Route::post('/portal-login', [PortalAuthController::class, 'login'])->name('portal-login.submit');
Route::post('/portal-logout', [PortalAuthController::class, 'logout'])->name('portal-logout');
Route::redirect('/login', '/portal-login')->name('login');

// Dashboard Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/laporan/csv', [DashboardController::class, 'exportCsv'])->name('admin.laporan.csv');
    Route::get('/admin/panduan/tambah', [GuideManagementController::class, 'create'])->name('admin.panduan.create');
    Route::post('/admin/panduan', [GuideManagementController::class, 'store'])->name('admin.panduan.store');
    Route::redirect('/admin', '/admin/dashboard');
});

// Panel Relawan Digital
Route::middleware(['auth', 'role:volunteer,admin'])->group(function () {
    Route::get('/relawan/tiket', [TicketWorkspaceController::class, 'index'])->name('relawan.tiket');
    Route::post('/relawan/tiket/{ticket}/reply', [TicketWorkspaceController::class, 'reply'])->name('relawan.tiket.reply');
    Route::redirect('/relawan', '/relawan/tiket');
});
