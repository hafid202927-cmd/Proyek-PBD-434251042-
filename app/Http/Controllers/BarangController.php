<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class BarangController extends Controller
{
    public function viewbarang(Request $request){
        $jenis = $request->input('jenis') ?: 'semua';
        if ($jenis == 'semua'){
            $a = 'A';
            $b = 'B';
        } elseif ($jenis == 'A') {
            $a = 'A';
            $b = 'A';
        } else {
            $a = 'B';
            $b = 'B';
        }

        $fnjumlah = DB::select('SELECT fn_jumlah_barang(?,?) AS total;', [$a, $b]);
        $jumlah = (string) $fnjumlah[0]->total;
        $hasil = DB::select('CALL sp_tabel(?, ?)', [$a, $b]);
        $satuan = DB::select('select idsatuan, nama_satuan from satuan where status = 1');
        return view('barang', ['barang'=>$hasil, 'satuan'=>$satuan], ['jumlah'=>$jumlah]);
    }

    public function store(Request $request){
        $request->validate([
            'jenis' => 'required|in:A,B',
            'nama' => 'required|string|max:45',
            'idsatuan' => 'required|integer',
            'harga' => 'required|integer|min:0',
        ], [
            'jenis.required' => 'Jenis wajib dipilih.',
            'jenis.in' => 'Jenis tidak valid.',
            'nama.required' => 'Nama barang wajib diisi.',
            'nama.max' => 'Nama barang maksimal 45 karakter.',
            'idsatuan.required' => 'Satuan wajib dipilih.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.min' => 'Harga tidak boleh negatif.',
        ]);

        DB::statement('CALL sp_insert_barang(?, ?, ?, ?)', [
            $request['jenis'],
            $request['nama'],
            (int) $request['idsatuan'],
            (int) $request['harga'],
        ]);

        return redirect()->route('barang')->with('ok', 'Barang baru berhasil ditambahkan.');
    }

    public function hapus($id){
        try {
            DB::delete('delete from barang where idbarang = ?', [$id]);
        } catch (QueryException $e) {
            return back()->withErrors('Barang tidak bisa dihapus karena sedang digunakan.');
        }

        return back()->with('ok', 'Barang berhasil dihapus.');
    }
}
