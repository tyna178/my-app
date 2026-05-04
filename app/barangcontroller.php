<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BarangService;
use Exception;

class BarangController extends Controller
{
    protected $barangService;

    public function __construct(BarangService $barangService)
    {
        $this->barangService = $barangService;
    }

    // ✅ Tampilkan Data
    public function index()
    {
        $data = $this->barangService->getAll();
        return response()->json($data);
    }

    // ✅ Tambah Data (VALIDATION + ERROR HANDLING)
    public function store(Request $request)
    {
        try {
            // VALIDASI
            $validated = $request->validate([
                'nama_barang' => 'required',
                'harga' => 'required|numeric',
                'stok' => 'required|numeric'
            ]);

            $barang = $this->barangService->create($validated);

            return response()->json([
                'message' => 'Data berhasil ditambahkan',
                'data' => $barang
            ]);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Terjadi error',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // ✅ Update Data
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'nama_barang' => 'required',
                'harga' => 'required|numeric',
                'stok' => 'required|numeric'
            ]);

            $barang = $this->barangService->update($id, $validated);

            return response()->json([
                'message' => 'Data berhasil diupdate',
                'data' => $barang
            ]);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error update',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // ✅ Hapus Data
    public function destroy($id)
    {
        try {
            $this->barangService->delete($id);

            return response()->json([
                'message' => 'Data berhasil dihapus'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error hapus',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}