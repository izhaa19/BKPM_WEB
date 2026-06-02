<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ManagementUserController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\DetailProfileController;

// AUTH ROUTES - Harus di atas agar /login dan /register berfungsi
Auth::routes();

/// ACARA 3
// 1. Route Bawaan: localhost:8000
Route::get('/', function () {
    return view('welcome');
});

// 2. Dasar Routing (Hal 23)
// localhost:8000/hello
Route::get('/hello', function () {
    return 'Hello World';
});

// localhost:8000/user/nama (maka muncul John)
Route::get('user/nama/{name?}', function ($name = 'John') {
    return $name;
});

// 3. Route Parameter (Hal 24)
// MENAMBAHKAN REGEX:where('id', '[0-9]+') agar tidak bentrok dengan rute 'user/create'
// localhost:8000/user/12345
Route::get('user/{id}', function ($id) {
    return 'User '.$id;
})->where('id', '[0-9]+');

// 4. Menentukan Lebih Dari Satu Parameter (Hal 24)
// localhost:8000/posts/01/comments/10`
Route::get('posts/{post}/comments/{comment}', function ($postId, $commentId) {
    return "Post ID: " . $postId . ", Comment ID: " . $commentId;
});

// 5. Parameter Opsional (Hal 25)
// localhost:8000/nama/izha (maka muncul izha)
Route::get('nama/{name?}', function ($name = null) {
    return $name;
});

// 6. Route Redirect & View ( Hal 25)
// localhost:8000/here (otomatis pindah ke /there)
Route::redirect('/here', '/there');
Route::get('/there', function () {
    return 'Halaman Tujuan Redirect';
});

// localhost:8000/welcome_laravel (langsung menampilkan view welcome)
Route::view('/welcome_laravel', 'welcome');

// 7. Regular Expression Constraints (Hal 26)
// localhost:8000/user/profile/izhaa (Berhasil karena huruf dan gagal kalau diisi angka)
Route::get('user/profile/{name}', function ($name) {
    return "Profil Nama: ".$name;
})->where('name', '[A-Za-z]+');

// localhost:8000/user/id/100 (Berhasil karena angka dan gagal kalau diisi huruf)
Route::get('user/id/{id}', function ($id) {
    return "User ID: ".$id;
})->where('id', '[0-9]+');



///ACARA 4
// ---- 1.Generate URL ke Route Bernama ----
Route::get('/profile', function () {
    return 'Halaman Profile';
})->name('profile');
Route::get('/test-url', function () {
    return route('profile');
});

// ---- 2.Memeriksa Rute saat ini ----
Route::get('/profile', function () {
    return 'Halaman Profile';
})->name('profile')->middleware('auth');

// ----3. Middleware ----
// Contoh penggunaan middleware group (sesuai modul Acara 12)
Route::middleware(['web', 'auth'])->group(function () {

    Route::get('user/profile', function (){
        return "MASUK KE ROUTE user/profile";
    });

});

// ---- 4. Namespace ----
//(namespace)alamat folder controller
Route::namespace('Admin')->group(function(){
    Route::get('/admin-test', function (){
        return 'TEST NAMESPACE';
    });
});

// ---- 5. Subdomain Routing ----
Route::domain('{account}.myapp.test')->group(function () {
    Route::get('/user/{id}', function ($account, $id) {
        return "Subdomain: $account | User ID: $id";
    });
});
// ---- 6. Route Prefixes ----
Route::prefix('admin')->group(function (){
    Route::get('users', function () {
        return 'HALAMAN ADMIN USERS';
        //Matches The "/admin/users" URL
    });
});

// ---- 7. Route Name Prefixes ----
Route::name('admin.')->group(function () {
    Route::get('users', function () {
        return "INI ROUTE NOMOR 7 — admin.users";
        //Route assigned name "admin.users"...
    });
});


/// ACARA 5
Route::resource('management-user', ManagementUserController::class);


/// ACARA 6
Route::get('/user', [ManagementUserController::class, 'indexMahasiswa']);

/// ACARA 7
Route::get('/home', [HomeController::class, 'index']);

/// ACARA 8 - Backend Dashboard (diproteksi middleware auth)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index')->middleware('auth');

/// ACARA 13 - CRUD Query Builder
use App\Http\Controllers\Backend\PengalamanKerjaController;

Route::resource('pengalaman_kerja', PengalamanKerjaController::class);

/// ACARA 15 & 16 - CRUD Eloquent Pendidikan
use App\Http\Controllers\Backend\PendidikanController;

Route::resource('pendidikan', PendidikanController::class);


// Contoh middleware group dengan prefix (Acara 12 - Grup Middleware)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/users', function () {
        return 'HALAMAN ADMIN USERS (protected)';
    });
});

// Route Logout Sementara (untuk testing)
Route::get('/logout-now', function() {
    Auth::logout();
    return redirect('/login');
});

/// ACARA 17 - Session dan Request
use App\Http\Controllers\SessionController;
use App\Http\Controllers\PegawaiController;

// Session
Route::get('/session/create', [SessionController::class, 'create']);
Route::get('/session/show',   [SessionController::class, 'show']);
Route::get('/session/delete', [SessionController::class, 'delete']);

// Request - Parameter Variable
Route::get('/pegawai/{nama}', [PegawaiController::class, 'index']);

// Request - Menangkap Data Melalui Inputan
Route::get('/formulir',         [PegawaiController::class, 'formulir']);
Route::post('/formulir/proses', [PegawaiController::class, 'proses']);

/// ACARA 18 - Validation Form dan Error Handling
use App\Http\Controllers\CobaController;

Route::get('/cobaerror',        [CobaController::class, 'index']);
Route::get('/cobaerror/{nama}', [CobaController::class, 'index']);

/// ACARA 19 - File Upload dan Manipulasi Gambar
use App\Http\Controllers\UploadController;

// Langkah 1: Route untuk menampilkan form upload dan proses upload biasa
Route::get('/upload',          [UploadController::class, 'upload'])->name('upload');
Route::post('/upload/proses',  [UploadController::class, 'proses_upload'])->name('upload.proses');

// Langkah 18: Route untuk upload dengan resize (Intervention Image)
Route::post('/upload/resize',  [UploadController::class, 'resize_upload'])->name('upload.resize');

/// ACARA 20 - Multiple Upload dengan Dropzone

// Langkah 1: Route dropzone image upload
Route::get('/dropzone',        [UploadController::class, 'dropzone'])->name('dropzone');
Route::post('/dropzone/store', [UploadController::class, 'dropzone_store'])->name('dropzone.store');

// Langkah 7: Route dropzone PDF upload
Route::get('/pdf_upload',      [UploadController::class, 'pdf_upload'])->name('pdf.upload');
Route::post('/pdf/store',      [UploadController::class, 'pdf_store'])->name('pdf.store');
