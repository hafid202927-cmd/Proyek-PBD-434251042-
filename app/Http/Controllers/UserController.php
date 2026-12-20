<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function viewuser(){

        $tabel = DB::select('select* from user_vu');

        return view('user', ['tabel'=>$tabel]);
    }
}
