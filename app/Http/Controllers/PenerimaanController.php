<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PenerimaanController extends Controller
{
    public function viewpenerimaan(){

        $tabel = DB::select('select* from penerimaan_vu');
        $list = DB::select('select* from listpengadaan_vu');

        return view('penerimaan', ['tabel'=>$tabel, 'list'=>$list]);
    }

    public function store(Request $request){
        $iduser = Auth::id();
        DB::statement('CALL sp_insert_penerimaan(?, ?)', [(int) $request['idpengadaan'], $iduser]);

        return redirect()->route('penerimaan')->with('ok', 'Penerimaan baru berhasil ditambahkan.');
    }

    public function hapuspenerimaan($idpenerimaan){
        try {
            DB::statement('CALL sp_hapus_penerimaan(?)', [(int) $idpenerimaan]);
        } catch (QueryException $e) {
            if ($e->getCode() == '45000') {
                return redirect()->route('penerimaan')->withErrors(['hapus' => 'Penerimaan #' . $idpenerimaan . ' tidak bisa dihapus karena sudah memiliki detail barang atau retur.']);
            }
            throw $e;
        }

        return back()->with('ok', 'Penerimaan berhasil dihapus.');
    }

    public function viewdetail($id){
        $tabel = DB::select('CALL sp_select_detailpenerimaan(?);', [$id]);
        $p = DB::selectOne('select idpengadaan from penerimaan where idpenerimaan = ?', [$id]);

        $barang = DB::select('call sp_list_detailpenerimaan(?);', [$p->idpengadaan]);
        return view('penerimaan.detail', ['tabel'=>$tabel], ['barang'=>$barang])->with('penerimaan', $id);
    }

    public function storeDetail(Request $request, $id){
        $p = DB::selectOne('select idpengadaan from penerimaan where idpenerimaan = ?', [$id]);
        $list = DB::select('call sp_list_detailpenerimaan(?);', [$p->idpengadaan]);

        $sisa = 0;
        foreach ($list as $l) {
            if ($l->idbarang == (int) $request['idbarang']) {
                $sisa = (int) $l->sisa;
            }
        }

        if ((int) $request['jumlah'] < 1) {
            return back()->withInput()->withErrors(['jumlah' => 'Jumlah harus lebih dari 0.']);
        }

        if ((int) $request['jumlah'] > $sisa) {
            return back()->withInput()->withErrors(['jumlah' => 'Jumlah melebihi sisa (' . $sisa . ').']);
        }

        DB::statement('CALL sp_tambah_detailpenerimaan(?, ?, ?)', [
            (int) $id,
            (int) $request['idbarang'],
            (int) $request['jumlah']
        ]);

        return redirect()->route('penerimaan.viewdetail', $id)->with('ok', 'Penerimaan berhasil ditambahkan.');
    }

    public function hapusDetail($iddetail_penerimaan){
        DB::statement('CALL sp_hapus_detailpenerimaan(?)', [(int) $iddetail_penerimaan]);

        return back()->with('ok', 'Detail pengadaan berhasil dihapus.');
    }

    public function retur($id){
        $tabel = DB::select('CALL sp_select_detailretur(?);', [(int) $id]);

        return view('penerimaan.retur', ['tabel'=>$tabel, 'penerimaan'=>$id, 'barang'=>DB::select('CALL sp_list_returbarang(?);', [(int) $id])]);
    }

    public function storeRetur(Request $request, $id){
        $iduser = Auth::id();
        $request->validate([
            'iddetail_penerimaan' => 'required|integer',
            'jumlah' => 'required|integer|min:1',
            'alasan' => 'required|string|max:200',
        ]);

        $sisa = 0;
        foreach (DB::select('CALL sp_list_returbarang(?);', [(int) $id]) as $l) {
            if ($l->iddetail_penerimaan == (int) $request['iddetail_penerimaan']) {
                $sisa = (int) $l->sisa;
            }
        }

        if ((int) $request['jumlah'] > $sisa) {
            return back()->withInput()->withErrors(['jumlah' => 'Jumlah melebihi sisa (' . $sisa . ').']);
        }

        DB::statement('CALL sp_insert_retur(?, ?, ?, ?, ?)', [$iduser, (int) $id, (int) $request['jumlah'], $request['alasan'], (int) $request['iddetail_penerimaan']]);

        return redirect()->route('penerimaan.retur', $id)->with('ok', 'Retur baru berhasil ditambahkan.');
    }

    public function selesai($id){
        DB::statement('update penerimaan set status = (1) where idpenerimaan = (?)', [$id]);
        $p = DB::selectOne('select idpengadaan from penerimaan where idpenerimaan = ?', [$id]);
        $barang = DB::select('call sp_list_detailpenerimaan(?);', [$p->idpengadaan]);

        if (empty($barang)) {
            DB::statement('update pengadaan set status = (1) where idpengadaan = (?)', [$p->idpengadaan]);
        }

        return redirect()->route('penerimaan')->with('ok', 'Detail Penerimaan berhasil ditambahkan.');
    }
}
