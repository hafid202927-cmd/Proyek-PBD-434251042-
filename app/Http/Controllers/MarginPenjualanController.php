<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MarginPenjualanController extends Controller
{
    public function viewmarginpenjualan(){

        $tabel = DB::select('select* from Marginpenjualan_vu');

        return view('marginpenjualan', ['tabel'=>$tabel]);
    }

    public function store(Request $request){
        $iduser = Auth::id();
        DB::statement('CALL sp_insert_margin(?, ?)', [(float) $request['persen'], $iduser]);

        return redirect()->route('marginpenjualan')->with('ok', 'Margin penjualan baru berhasil ditambahkan.');
    }

    public function aktifkan($idmargin){
        DB::statement('CALL sp_aktifkan_margin(?)', [(int) $idmargin]);

        return back()->with('ok', 'Margin penjualan berhasil diaktifkan.');
    }

    public function hapusmargin($idmargin){
        DB::statement('CALL sp_hapus_margin(?)', [(int) $idmargin]);

        return back()->with('ok', 'Margin penjualan berhasil dihapus.');
    }
}
