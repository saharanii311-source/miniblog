<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalArtikelTayang = DB::table('posts')->where('status', 'publish')->whereNull('deleted_at')->count();
        $totalDraft = DB::table('posts')->where('status', 'draft')->whereNull('deleted_at')->count();
        $totalPenulisAktif = DB::table('users')
            ->where('role', 'author')
            ->where('is_active', true)
            ->count();

        return view('dashboard', compact(
            'totalArtikelTayang',
            'totalDraft',
            'totalPenulisAktif'
        ));
    }
}
