<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardGuruController extends Controller
{
    public function index()
    {
        $absensi = Absensi::where('user_id', auth()->id())->latest()->get();
    return view('dashboard-guru', compact('absensi'));
    }
}
