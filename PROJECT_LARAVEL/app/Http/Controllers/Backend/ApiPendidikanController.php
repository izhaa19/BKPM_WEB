<?php

namespace App\Http\Controllers\Backend;

use App\Models\Pendidikan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Response;

class ApiPendidikanController extends Controller
{
    // ACARA 21 - Langkah 3: GET semua data pendidikan
    public function getAll()
    {
        $pendidikan = Pendidikan::all();
        return Response::json($pendidikan, 200);
    }

    // ACARA 22 - Langkah 1: GET satu data pendidikan berdasarkan id
    public function getPen($id)
    {
        $pendidikan = Pendidikan::find($id);
        return Response::json($pendidikan, 200);
    }

    // ACARA 22 - Langkah 1: POST tambah data pendidikan baru
    public function createPen(Request $request)
    {
        Pendidikan::create($request->all());

        return response()->json([
            'status'  => 'ok',
            'message' => 'Pendidikan berhasil ditambahkan!'
        ], 201);
    }

    // ACARA 22 - Langkah 5: PUT update data pendidikan
    public function updatePen($id, Request $request)
    {
        Pendidikan::find($id)->update($request->all());

        return response()->json([
            'status'  => 'ok',
            'message' => 'Pendidikan berhasil dirubah!'
        ], 201);
    }

    // ACARA 22 - Langkah 5: DELETE hapus data pendidikan
    public function deletePen($id)
    {
        Pendidikan::destroy($id);

        return response()->json([
            'status'  => 'ok',
            'message' => 'Pendidikan berhasil dihapus!'
        ], 201);
    }
}
