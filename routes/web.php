<?php

// Mengimpor class Route agar kita dapat membuat routing di Laravel.
use Illuminate\Support\Facades\Route;

// Mengimpor StudentController yang akan menangani proses CRUD data mahasiswa.
use App\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| File ini digunakan untuk mendefinisikan semua URL (route) aplikasi.
| Setiap route akan diarahkan ke function tertentu.
|--------------------------------------------------------------------------
*/

/**
 * Route untuk halaman utama (/)
 * Ketika user membuka http://localhost:8000/
 * maka Laravel akan menampilkan file resources/views/welcome.blade.php
 */
Route::get('/', function () {
    return view('welcome');
});

/**
 * Route untuk menampilkan semua data mahasiswa.
 * URL    : /students
 * Method : GET
 * Fungsi : Memanggil method index() pada StudentController
 */
Route::get('students', [StudentController::class, 'index']);

/**
 * Route untuk menampilkan form tambah data mahasiswa.
 * URL    : /students/create
 * Method : GET
 * Fungsi : Memanggil method create()
 */
Route::get('students/create', [StudentController::class, 'create']);

/**
 * Route untuk menyimpan data mahasiswa ke database.
 * URL    : /students
 * Method : POST
 * Fungsi : Memanggil method store()
 *
 * Route ini dipanggil ketika tombol Submit pada form tambah data ditekan.
 */
Route::post('students', [StudentController::class, 'store']);

/**
 * Route untuk menampilkan form edit data mahasiswa.
 * URL    : /students/{id}/edit
 * Method : GET
 * Fungsi : Memanggil method edit($id)
 *
 * {id} adalah parameter dinamis.
 * Contoh:
 * /students/1/edit
 * /students/5/edit
 */
Route::get('students/{id}/edit', [StudentController::class, 'edit']);

/**
 * Route untuk memperbarui data mahasiswa.
 * URL    : /students/{id}
 * Method : PUT
 * Fungsi : Memanggil method update(Request $request, $id)
 *
 * Route ini dipanggil saat form edit disubmit.
 * Karena HTML form hanya mendukung GET dan POST,
 * Laravel menggunakan @method('PUT') untuk mensimulasikan PUT.
 */
Route::put('students/{id}', [StudentController::class, 'update']);

/**
 * Route untuk menghapus data mahasiswa.
 * URL    : /students/{id}
 * Method : DELETE
 * Fungsi : Memanggil method destroy($id)
 *
 * Route ini dipanggil saat tombol Delete ditekan.
 * Pada form delete digunakan @method('DELETE').
 */
Route::delete('students/{id}', [StudentController::class, 'destroy']);