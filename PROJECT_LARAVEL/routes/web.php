<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ManagementUserController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\DetailProfileController;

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
// localhost:8000/posts/01/comments/10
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


// ACARA 4
Route::get('/test-redirect', function() {
    return redirect()->route('profil');
});

//Percobaan
Route::get('/dashboard', function () {
    return "Halaman Dashboard";
})->name('dashboard');
Route::get('/test', function () {
    return view('test');
});
// Memeriksa Route Saat Ini
// request()->routeIs('dashboard');

//Middleware pada Route
Route::get('/admin', function () {
    return "Halaman Admin";
})->middleware('auth');

//Namespace pada Route
Route::namespace('Admin')->group(function () {
    Route::get('/admin/dashboard', 'DashboardController@index');
});

//Subdomain Routing
Route::domain('admin.localhost')->group(function () {
    Route::get('/dashboard', function () {
        return "Dashboard Subdomain Admin";
    });
});

//Route Prefixes
Route::prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return "Dashboard Admin";
    });

    Route::get('/user', function () {
        return "Data User Admin";
    });

});

//Route Name Prefixes
Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', function () {
        return "Dashboard Admin";
    })->name('dashboard');

});


/// ACARA 5
Route::resource('management-user', ManagementUserController::class);
// Route::get('/detail-profile', [DetailProfileController::class, 'index']);

/// ACARA 6
Route::get('/user', [ManagementUserController::class, 'indexMahasiswa']);

/// ACARA 7
Route::get('/home', [HomeController::class, 'index']);

/// ACARA 8
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

// /// 🔐 ROUTE LOGOUT (TAMBAHAN)
// Route::post('/logout', function () {
//     Auth::logout();
//     request()->session()->invalidate();
//     request()->session()->regenerateToken();
//     return redirect('/');
// })->name('logout');