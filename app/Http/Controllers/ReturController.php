<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReturController extends Controller
{
    public function viewretur(){

        $tabel = DB::select('select* from retur_vu');

        return view('retur', ['tabel'=>$tabel]);
    }
}
