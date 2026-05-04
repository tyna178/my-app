<?php

namespace App\Services;

use App\Models\Barang;

class BarangService
{
    public function getAll()
    {
        return Barang::all();
    }

    public function create($data)
    {
        return Barang::create($data);
    }

    public function update($id, $data)
    {
        $barang = Barang::findOrFail($id);
        $barang->update($data);
        return $barang;
    }

    public function delete($id)
    {
        $barang = Barang::findOrFail($id);
        return $barang->delete();
    }
}