<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    public function viewsatuan(){

        $tabel = DB::select('select* from satuan_vu');

        return view('satuan', ['tabel'=>$tabel]);
    }
}
