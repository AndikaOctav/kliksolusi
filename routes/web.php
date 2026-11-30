<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hasil-pencarian', function () {
    return view('hasil-pencarian');
})->name('hasil-pencarian');

Route::get('/cari', function () {
    return redirect('/hasil-pencarian' . (request('q') ? '?q=' . urlencode(request('q')) : ''));
});

Route::get('/katalog', function () {
    return view('katalog');
})->name('katalog');

Route::get('/tanya-relawan', function () {
    return view('tanya-relawan');
})->name('tanya-relawan');

Route::get('/tiket-berhasil', function () {
    return view('tiket-berhasil');
})->name('tiket-berhasil');

Route::get('/portal-login', function () {
    return view('portal-login');
})->name('portal-login');

Route::get('/login', function () {
    return redirect('/portal-login');
});

Route::get('/admin/dashboard', function () {
    return view('admin-dashboard');
})->name('admin.dashboard');

Route::get('/admin', function () {
    return redirect('/admin/dashboard');
});

Route::get('/relawan/tiket', function () {
    return view('relawan-panel');
})->name('relawan.tiket');

Route::get('/relawan', function () {
    return redirect('/relawan/tiket');
});

Route::get('/konfirmasi-penilaian', function () {
    return view('konfirmasi-penilaian');
})->name('konfirmasi-penilaian');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::get('/tentang-kami', function () {
    return redirect('/tentang');
});

Route::get('/panduan-detail', function () {
    return view('panduan-detail');
})->name('panduan.detail');

Route::get('/panduan/{slug?}', function ($slug = null) {
    return view('panduan-detail', ['slug' => $slug]);
})->name('panduan.show');
