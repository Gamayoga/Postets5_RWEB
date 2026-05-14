<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/* Routing tanpa parameter */
Route::get('/home', function () {
    return "Halaman Home";
});

Route::get('/about', function () {
    return "Halaman About";
});

/* Routing menggunakan parameter */
Route::get('/mahasiswa/{nama}', function ($nama) {
    return "Nama Mahasiswa : " . $nama;
});

Route::get('/matkul/{matkul}', function ($matkul) {
    return "Mata Kuliah : " . $matkul;
});

Route::get('/nilai/{nama}/{nilai}', function ($nama, $nilai) {
    return "Mahasiswa " . $nama . " mendapatkan nilai " . $nilai;
});