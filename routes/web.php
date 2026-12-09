<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('landing');
});

Route::get('/welcome', function () {
    return view('welcome');
});

Route::post('/welcome', function () {
    return 'form succeed';
});

Route::get('/map', function () {
    return view('map');
});

Route::get('/component', function () {
    return view('component');
});

Route::get('/carousel', function () {
    return view('carousel');
});

Route::get('/data', function () {
    $karakters = [
        ['nama' => 'Haitaraku', 'jabatan' => 'BAJOU Member.', 'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.', 'url' => 'https://'],
        ['nama' => 'FIELDMAKER', 'jabatan' => 'Dimensioner.', 'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.', 'url' => 'https://'],
        ['nama' => 'Emily Natshushi', 'jabatan' => 'Luck.', 'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.', 'url' => 'https://'],
        ['nama' => 'Finilux Santio', 'jabatan' => 'NOAH Ark Spy.', 'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.', 'url' => 'https://'],
        ['nama' => 'Elly Natshushi', 'jabatan' => 'NOAH Ark Socialize Maintenance.', 'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.', 'url' => 'https://'],
        ['nama' => '...', 'jabatan' => '....', 'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.', 'url' => 'https://'],
    ];
    $beritas = [
        ['tanggal' => 'Senin, 30 November 2026', 'judul' => 'Tim Ilmuwan BAJOU Berhasil Membawa Tiga Lukisan Kuno'],
        ['tanggal' => 'Senin, 30 November 2026', 'judul' => 'Putra Mahkota Orca Tidak Menjawab Pertanyaan Wartawan Mengenai Mata-Mata Kenn-An'],
        ['tanggal' => 'Kamis, 26 November 2026', 'judul' => 'Tuduhan Lukisan Kuno Palsu Membuat Geram Para Putra Putri Mahkota'],
    ];
    $pengumumans = [
        ['tanggal' => '07 Des 2026, 10:00 WIB', 'judul' => 'Tim Penjuru Pertama Memulai Ekspedisi Lukisan Bintang Laut Pada Hari Ini'],
        ['tanggal' => '07 Des 2026, 09:00 WIB', 'judul' => 'Pembukaan Ruangan Kerja Baru Di Bahtera NOAH'],
        ['tanggal' => '03 Des 2026, 09:00 WIB', 'judul' => 'Pendaftaran Ekspedisi Lukisan Bintang Laut Telah Dibuka'],
    ];
    $banners = [
        ['judul' => 'penyu laut', 'alt' => 'penyu laut berenang', 'gambar' => 'https://images.unsplash.com/photo-1437622368342-7a3d73a34c8f?w=1563&h=647&fit=crop&q=80'],
        ['judul' => 'hiu', 'alt' => 'hiu berenang di laut', 'gambar' => 'https://images.unsplash.com/photo-1560275619-4662e36fa65c?w=1563&h=647&fit=crop&q=80'],
        ['judul' => 'ubur-ubur', 'alt' => 'ubur-ubur di laut', 'gambar' => 'https://images.unsplash.com/photo-1582967788606-a171c1080cb0?w=1563&h=647&fit=crop&q=80'],
        ['judul' => 'ombak lautan', 'alt' => 'ombak besar di lautan', 'gambar' => 'https://images.unsplash.com/photo-1439405326854-014607f694d7?w=1563&h=647&fit=crop&q=80'],
        ['judul' => 'snorkeling terumbu karang', 'alt' => 'snorkeling di terumbu karang', 'gambar' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1563&h=647&fit=crop&q=80'],
        ['judul' => 'terumbu karang', 'alt' => 'terumbu karang bawah laut', 'gambar' => 'https://images.unsplash.com/photo-1505118380757-91f5f5632de0?w=1563&h=647&fit=crop&q=80'],
        ['judul' => 'lautan biru', 'alt' => 'lautan biru dari atas', 'gambar' => 'https://images.unsplash.com/photo-1559825481-12a05cc00344?w=1563&h=647&fit=crop&q=80'],
    ];
    $galeris = [
        ['gambar' => 'https://images.unsplash.com/photo-1437622368342-7a3d73a34c8f?w=600&h=400&fit=crop', 'keterangan' => 'Penyu laut di perairan dalam'],
        ['gambar' => 'https://images.unsplash.com/photo-1560275619-4662e36fa65c?w=600&h=400&fit=crop', 'keterangan' => 'Hiu paus melintas'],
        ['gambar' => 'https://images.unsplash.com/photo-1544552866-d3ed42536cfd?w=600&h=400&fit=crop', 'keterangan' => 'Snorkeling di terumbu karang'],
    ];
    return view('data', compact('karakters', 'beritas', 'pengumumans', 'banners', 'galeris'));
});

Route::get('/beranda', function () {
    return view('beranda');
});

/*
|--------------------------------------------------------------------------
| Authentication (guests only)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Authenticated area
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::patch('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});
