<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class AkunController extends Controller
{
    public function index()
{
    $user = Auth::user();
 
    $surats = DB::table('surats')
        ->where('user_id', $user->id)
        ->latest()->get();
 
    $pengaduans = DB::table('pengaduans')
        ->where('user_id', $user->id)
        ->latest()->get();
 
    return view('akun.index', compact(
        'surats', 'pengaduans'
    ));
}
}
