<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PengadaanController extends Controller
{
    public function viewpengadaan(){

        $tabel = DB::select('select* from pengadaan_vu');
        $vendor = DB::select('select* from listvendor_vu');

        return view('pengadaan', ['tabel'=>$tabel, 'vendor'=>$vendor]);
    }

    public function store(Request $request){
        $iduser = Auth::id();
        DB::statement('CALL sp_insert_pengadaan(?, ?)', [$iduser, (int) $request['vendor_idvendor']]);

        return redirect()->route('pengadaan')->with('ok', 'Pengadaan baru berhasil ditambahkan.');
    }

    public function detail($id){
        $tabel = DB::select('CALL sp_select_detailpengadaan(?);', [$id]);

        $barang = DB::select('Select* from barang');
        return view('pengadaan.detail', ['tabel'=>$tabel], ['barang'=>$barang])->with('pengadaan', $id);
    }

    public function storeDetail(Request $request, $id){

        DB::statement('CALL sp_tambah_detailpengadaan(?, ?, ?, ?)', [
            $request['idbarang'],
            (int) $request['harga'],
            (int) $request['jumlah'],
            (int) $id,
        ]);

        return redirect()->route('pengadaan.detail', $id)->with('ok', 'Barang berhasil ditambahkan.');
    }

    public function hapus($id){
        DB::statement('CALL sp_hapus_pengadaam(?)', [(int) $id]);

        return redirect()->route('pengadaan')->with('ok', 'Pengadaan #' . $id . ' berhasil dihapus.');
    }

    public function hapusDetail($iddetail){
        DB::statement('CALL sp_hapus_detailpengadaan(?)', [(int) $iddetail]);

        return back()->with('ok', 'Detail pengadaan berhasil dihapus.');
    }

    public function hapusPengadaan($idpengadaan){
        try {
            DB::statement('CALL sp_hapus_pengadaan(?)', [(int) $idpengadaan]);
        } catch (QueryException $e) {
            if ($e->getCode() == '45000') {
                return redirect()->route('pengadaan')->withErrors(['hapus' => 'Pengadaan #' . $idpengadaan . ' tidak bisa dihapus karena sudah memiliki detail barang atau penerimaan.']);
            }
            throw $e;
        }

        return back()->with('ok', 'Pengadaan berhasil dihapus.');
    }
}
