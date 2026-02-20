<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

// Contoh rute dasar untuk menampilkan teks
Route::get('/hello', function () {
    return 'Hello World';
});

// Mengambil parameter ID dari URL
Route::get('user/{id}', function ($id) {
    return 'User '.$id;
});

// Menentukan lebih dari satu parameter
Route::get('posts/{post}/comments/{comment}', function ($postId, $commentId) {
    return "Post ID: " . $postId . ", Comment ID: " . $commentId;
});