<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function viewvendor(){

        $tabel = DB::select('select* from vendor_vu');

        return view('vendor', ['tabel'=>$tabel]);
    }

    public function store(Request $request){
        $request->validate([
            'namavendor' => 'required|string|max:100',
            'badanhukum' => 'required|string|size:1',
        ], [
            'namavendor.required' => 'Nama vendor wajib diisi.',
            'namavendor.max' => 'Nama vendor maksimal 100 karakter.',
            'badanhukum.required' => 'Badan hukum wajib diisi.',
            'badanhukum.size' => 'Badan hukum harus 1 karakter.',
        ]);

        DB::statement('CALL sp_insert_vendor(?, ?)', [$request['namavendor'], $request['badanhukum']]);

        return redirect()->route('vendor')->with('ok', 'Vendor baru berhasil ditambahkan.');
    }

    public function setStatus($id){
        DB::statement('CALL sp_set_vendor(?)', [(int) $id]);

        return redirect()->route('vendor')->with('ok', 'Status vendor id ' . $id . ' berhasil diubah.');
    }

    public function hapus($id){
        try {
            $hapus = DB::delete('delete from vendor where idvendor = ?', [(int) $id]);
        } catch (QueryException $e) {
            if ($e->getCode() == '23000') {
                return redirect()->route('vendor')->withErrors(['hapus' => 'Vendor #' . $id . ' tidak bisa dihapus karena masih dipakai data pengadaan.']);
            }
            throw $e;
        }

        if ($hapus === 0) {
            return redirect()->route('vendor')->withErrors(['hapus' => 'Vendor #' . $id . ' tidak ditemukan.']);
        }

        return redirect()->route('vendor')->with('ok', 'Vendor #' . $id . ' berhasil dihapus.');
    }
}
