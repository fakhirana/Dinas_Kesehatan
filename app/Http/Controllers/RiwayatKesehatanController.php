<?php

namespace App\Http\Controllers;

use App\Models\RiwayatKesehatan;
use Illuminate\Http\Request;

class RiwayatKesehatanController extends Controller
{
    // Ambil semua data
    public function index()
    {
        return response()->json(RiwayatKesehatan::all());
    }

    // Ambil data berdasarkan NIK
    public function show($nik)
    {
        $data = RiwayatKesehatan::where('nik', $nik)->first();

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($data);
    }

    // Tambah data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|numeric|unique:riwayat_kesehatan,nik',
            'nama' => 'required|string',
            'riwayat_penyakit' => 'required|string',
            'faskes' => 'required|string',
            'tahun' => 'required|numeric',
        ]);

        $data = RiwayatKesehatan::create($validated);
        return response()->json($data, 201);
    }
}
