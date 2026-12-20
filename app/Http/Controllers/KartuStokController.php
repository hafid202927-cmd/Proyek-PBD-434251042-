<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function viewkartustok(){

        $tabel = DB::select('select* from stok_vu');

        return view('kartustok', ['tabel'=>$tabel]);
    }
}
