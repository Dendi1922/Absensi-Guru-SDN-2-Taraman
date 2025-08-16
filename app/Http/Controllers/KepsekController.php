<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\User;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;


class KepsekController extends Controller
{
    /**
     * Tampilkan laporan absensi guru dengan filter tanggal (default: hari ini)
     */
    public function index(Request $request)
    {
        $tanggal = $request->query('tanggal');

        if (!$tanggal) {
            $tanggal = Carbon::now()->format('Y-m-d');
        }

        $absensi = Absensi::with('user')
             ->whereHas('user', function ($query) {
                 $query->where('role', 'guru');
         }) // <-- Kurung kurawal penutup harus di sini     
            ->whereDate('tanggal', $tanggal)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam', 'desc')
            ->get();

        return view('kepsek.dashboard', compact('absensi', 'tanggal'));
    }

    /**
     * Ekspor laporan absensi ke dalam PDF
     */
   public function exportPDF(Request $request)
    {
    // Ambil tanggal dari query string, default: hari ini
    $tanggal = $request->query('tanggal', now()->format('Y-m-d'));

    // Ambil bulan dan tahun dari tanggal untuk laporan bulanan
    $bulan = \Carbon\Carbon::parse($tanggal)->format('m');
    $tahun = \Carbon\Carbon::parse($tanggal)->format('Y');

    // Ambil semua absensi untuk bulan & tahun tersebut, hanya milik guru
    $absensi = \App\Models\Absensi::with('user')
        ->whereHas('user', function ($query) {
            $query->where('role', 'guru');
        })
        ->whereMonth('tanggal', $bulan)
        ->whereYear('tanggal', $tahun)
        ->orderBy('tanggal', 'asc')
        ->orderBy('jam', 'asc')
        ->get();

    // Load view dan generate PDF
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('kepsek.laporan_pdf', compact('absensi', 'tanggal'))
                ->setPaper('a4', 'landscape');

    return $pdf->download("laporan-absensi-{$bulan}-{$tahun}.pdf");
    }

   public function dataGuru()
    {
    $guru = User::where('role', 'guru')->get();
    return view('kepsek.DataGuru', compact('guru'));
    }


}
