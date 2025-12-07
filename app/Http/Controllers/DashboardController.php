<?php

namespace App\Http\Controllers;

use App\LaporanEvaluasiAkhirSemester;
use App\LaporanEvaluasiBulanan;
use App\LaporanEvaluasiTengahSemester;
use App\PerkembanganHarian;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $ph = PerkembanganHarian::count();
        $leb = LaporanEvaluasiBulanan::count();
        $lets = LaporanEvaluasiTengahSemester::count();
        $leas = LaporanEvaluasiAkhirSemester::count();
        return view('pages.dashboard', compact('ph','leb','lets','leas'));
    }
}
