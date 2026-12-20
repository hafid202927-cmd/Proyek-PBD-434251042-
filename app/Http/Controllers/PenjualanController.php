<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PenjualanController extends Controller
{
    public function viewpenjualan(){

        $tabel = DB::select('select* from penjualan_vu');

        return view('penjualan', ['tabel'=>$tabel]);
    }

    public function store(Request $request){
        $iduser = Auth::id();
        DB::statement('CALL sp_insert_penjualan(?)', [$iduser]);

        return redirect()->route('penjualan')->with('ok', 'Penjualan baru berhasil ditambahkan.');
    }

    public function detail($id){
        $tabel = DB::select('CALL sp_list_detailpenjualan(?);', [$id]);

        $barang = DB::select('CALL sp_barang_ready()');
        return view('penjualan.detail', ['tabel'=>$tabel, 'penjualan'=>$id, 'barang'=>$barang]);
    }

    public function storeDetail(Request $request, $id){
        $stok = DB::select('select stock from barang_vu where idbarang = ?', [(int) $request['idbarang']]);
        $tersedia = $stok ? (int) $stok[0]->stock : 0;

        if ((int) $request['jumlah'] > $tersedia) {
            return back()->withInput()->withErrors(['jumlah' => 'Jumlah melebihi stok tersedia (' . $tersedia . ').']);
        }

        DB::statement('CALL sp_insert_detail_penjualan(?, ?, ?)', [
            (int) $id,
            (int) $request['idbarang'],
            (int) $request['jumlah'],
        ]);

        return redirect()->route('penjualan.detail', $id)->with('ok', 'Barang berhasil ditambahkan.');
    }

    public function hapus($id){
        try {
            DB::statement('CALL sp_hapus_penjualan(?)', [(int) $id]);
        } catch (QueryException $e) {
            if ($e->getCode() == '45000') {
                return redirect()->route('penjualan')->withErrors(['hapus' => 'Penjualan #' . $id . ' tidak bisa dihapus karena sudah memiliki detail barang.']);
            }
            throw $e;
        }

        return redirect()->route('penjualan')->with('ok', 'Penjualan #' . $id . ' berhasil dihapus.');
    }
}
