<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\User;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->query('tanggal') ?? Carbon::now()->format('Y-m-d');

        $absensi = Absensi::with('user')
            ->where('user_id', Auth::id())
            ->whereDate('tanggal', $tanggal)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam', 'desc')
            ->get();

        return view('guru.dashboard', compact('absensi', 'tanggal'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'guru') {
            abort(403, 'Hanya guru yang boleh mengisi absensi.');
        }

        $request->validate([
            'jenis_absen' => 'required|in:hadir,izin,sakit',
            'tipe_absen' => 'nullable|in:masuk,pulang',
            'alasan' => 'nullable|string|max:255',
            'surat_sakit' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $absensi = new Absensi();
        $absensi->user_id = Auth::id();
        $absensi->jenis_absen = $request->jenis_absen;
        $absensi->tipe_absen = $request->jenis_absen === 'hadir' ? $request->tipe_absen : null;
        $absensi->alasan = $request->jenis_absen === 'izin' ? $request->alasan : null;

        if ($request->hasFile('surat_sakit') && $request->jenis_absen === 'sakit') {
            $file = $request->file('surat_sakit');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/surat', $fileName);
            $absensi->surat_sakit = $fileName;
        }

        $absensi->tanggal = Carbon::now()->format('Y-m-d');
        $absensi->jam = Carbon::now()->format('H:i:s');
        $absensi->save();

        return redirect()->route('guru.dashboard')->with('success', 'Absensi berhasil disimpan.');
    }

    public function exportPDF(Request $request)
    {
        $tanggal = $request->query('tanggal') ?? Carbon::now()->format('Y-m-d');

        $absensi = Absensi::with('user')
            ->whereHas('user', function ($q) {
                $q->where('role', 'guru');
            })
            ->whereDate('tanggal', $tanggal)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam', 'desc')
            ->get();

        return Pdf::loadView('kepsek.laporan_pdf', compact('absensi', 'tanggal'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-absensi-' . $tanggal . '.pdf');
    }

    public function dataGuru()
    {
        $guru = Auth::user();
        return view('guru.DataGuru', compact('guru'));
    }

    public function edit()
    {
        $guru = Auth::user();
        return view('guru.FormGuru', compact('guru'));
    }

    public function update(Request $request, $id)
    {
    $user = User::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
        'alamat' => 'nullable|string',
        'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
        'no_telp' => 'nullable|string|max:20',
        'jabatan' => 'nullable|string|max:100',
        'password' => 'nullable|string|min:6',
        'foto' => 'nullable|image|max:2048',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->alamat = $request->alamat;
    $user->jenis_kelamin = $request->jenis_kelamin;
    $user->no_telp = $request->no_telp;
    $user->jabatan = $request->jabatan;

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    if ($request->hasFile('foto')) {
        $user->foto = $request->file('foto')->store('guru', 'public');
    }

    $user->save();

    return redirect()->route('guru.data')->with('success', 'Profil berhasil diperbarui.');
    }
}