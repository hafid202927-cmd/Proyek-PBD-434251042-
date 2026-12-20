<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function viewrole(){

        $tabel = DB::select('select* from role');

        return view('role', ['tabel'=>$tabel]);
    }
}
