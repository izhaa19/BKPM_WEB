<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManagementUserController extends Controller
{
  
    // ACARA 6: /user → menampilkan mahasiswa

   public function indexMahasiswa()
{
    $nama = "izhaa";
    $pelajaran = ["Algoritma & Pemrograman", "Workshop Mobile", "Pemrograman Web"];

    return view('frontend.tugas_lama', compact('nama', 'pelajaran'));
}

    // ACARA 5: /management-user → resource polosan
    public function index()
    {
        return "Method ini nantinya akan digunakan untuk mengambil semua data user";
    }

    public function create()
    {
        return "Method ini nantinya akan digunakan untuk menampilkan form untuk menambah data user";
    }

    public function store(Request $request)
    {
        return "Method ini nantinya akan digunakan untuk menciptakan data user baru";
    }

    public function show($id)
    {
        return "Method ini nantinya akan digunakan untuk mengambil satu data user dengan id=" . $id;
    }

    public function edit($id)
    {
        return "Method ini nantinya akan digunakan untuk menampilkan form untuk mengubah data edit dengan id=" . $id;
    }

    public function update(Request $request, $id)
    {
        return "Method ini nantinya akan digunakan untuk mengubah data user dengan id=" . $id;
    }

    public function destroy($id)
    {
        return "Method ini nantinya akan digunakan untuk menghapus data user dengan id=" . $id;
    }
}