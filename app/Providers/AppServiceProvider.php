<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

View::composer('partials.carousel', function ($view) {
    $view->with('banners', [
        [
            'judul'  => 'penyu laut',
            'alt'    => 'penyu laut berenang',
            'gambar' => 'https://images.unsplash.com/photo-1437622368342-7a3d73a34c8f?w=1563&h=647&fit=crop&q=80',
        ],
        [
            'judul'  => 'hiu',
            'alt'    => 'hiu berenang di laut',
            'gambar' => 'https://images.unsplash.com/photo-1560275619-4662e36fa65c?w=1563&h=647&fit=crop&q=80',
        ],
        [
            'judul'  => 'ubur-ubur',
            'alt'    => 'ubur-ubur di laut',
            'gambar' => 'https://images.unsplash.com/photo-1582967788606-a171c1080cb0?w=1563&h=647&fit=crop&q=80',
        ],
        [
            'judul'  => 'ombak lautan',
            'alt'    => 'ombak besar di lautan',
            'gambar' => 'https://images.unsplash.com/photo-1439405326854-014607f694d7?w=1563&h=647&fit=crop&q=80',
        ],
        [
            'judul'  => 'snorkeling terumbu karang',
            'alt'    => 'snorkeling di terumbu karang',
            'gambar' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1563&h=647&fit=crop&q=80',
        ],
        [
            'judul'  => 'terumbu karang',
            'alt'    => 'terumbu karang bawah laut',
            'gambar' => 'https://images.unsplash.com/photo-1505118380757-91f5f5632de0?w=1563&h=647&fit=crop&q=80',
        ],
        [
            'judul'  => 'lautan biru',
            'alt'    => 'lautan biru dari atas',
            'gambar' => 'https://images.unsplash.com/photo-1559825481-12a05cc00344?w=1563&h=647&fit=crop&q=80',
        ],
    ]);
});

view::composer('partials.karakter', function ($view) {
    $view->with('karakters', [
        ['nama' => 'Haitaraku', 'jabatan' => 'BAJOU Member.', 'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.', 'url' => 'https://'],
        ['nama' => 'FIELDMAKER', 'jabatan' => 'Dimensioner.', 'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.', 'url' => 'https://'],
        ['nama' => 'Emily Natshushi', 'jabatan' => 'Luck.', 'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.', 'url' => 'https://'],
        ['nama' => 'Finilux Santio', 'jabatan' => 'NOAH Ark Spy.', 'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.', 'url' => 'https://'],
        ['nama' => 'Elly Natshushi', 'jabatan' => 'NOAH Ark Socialize Maintenance.', 'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.', 'url' => 'https://'],
        ['nama' => '...', 'jabatan' => '....', 'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.', 'url' => 'https://'],
    ]);
});

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
