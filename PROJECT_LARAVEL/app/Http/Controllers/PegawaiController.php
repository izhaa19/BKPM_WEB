<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    // Parameter Variable - menangkap dari URL
    public function index(Request $request)
    {
        return $request->segment(2);
    }

    // Menampilkan form input
    public function formulir()
    {
        return view('formulir');
    }

    // Memproses data dari form
    public function proses(Request $request)
    {
        $messages = [
            'required' => 'Input :attribute wajib diisi!',
            'min'      => 'Input :attribute harus diisi minimal :min karakter!',
            'max'      => 'Input :attribute harus diisi maksimal :max karakter!',
        ];

        $this->validate($request, [
            'nama'   => 'required|min:5|max:20',
            'alamat' => 'required|alpha',
        ], $messages);

        $nama   = $request->input('nama');
        $alamat = $request->input('alamat');

        return "Nama : " . $nama . ", Alamat : " . $alamat;
    }
}
