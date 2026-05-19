<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/* Routing tanpa parameter (Menggunakan View) */
Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

/* Routing menggunakan parameter */
Route::get('/mahasiswa/{nama}', function ($nama) {
    return "Nama Mahasiswa : " . $nama;
});

Route::get('/matkul/{matkul}', function ($matkul) {
    return "Mata Kuliah : " . $matkul;
});

/* Batasan (Constraint) Parameter: {nilai} HANYA boleh berisi angka */
Route::get('/nilai/{nama}/{nilai}', function ($nama, $nilai) {
    return "Mahasiswa " . $nama . " mendapatkan nilai " . $nilai;
})->where('nilai', '[0-9]+');

/* Route Fallback (Halaman 404 Kustom) */
Route::fallback(function () {
    return "<h1 style='text-align:center; margin-top:100px; font-family:sans-serif;'>Maaf, halaman tidak ditemukan (404) 🥲</h1>
            <p style='text-align:center; font-family:sans-serif;'><a href='/home'>Kembali ke Home</a></p>";
});