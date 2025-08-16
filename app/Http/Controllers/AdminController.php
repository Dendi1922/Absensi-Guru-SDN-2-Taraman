<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Absensi;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AdminController extends Controller
{
    // Dashboard admin
    public function index()
    {
        $today = Carbon::now()->timezone('Asia/Jakarta')->toDateString();

        $absensi = Absensi::with('user')
        ->whereDate('tanggal', $today) 
        ->get();

        return view('admin.dashboard');
    }

    // === DATA GURU ===

    public function kelolaGuru()
    {
        $guru = User::where('role', 'guru')->get();
        return view('admin.KelolaDataGuru', compact('guru'));
    }

    public function createGuru()
    {
        return view('admin.FormGuru');
    }

    public function storeGuru(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'alamat' => 'nullable|string',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'no_telp' => 'nullable|string|max:20',
            'jabatan' => 'nullable|string|max:100',
            'password' => 'required|string|min:6',
            'foto' => 'nullable|image|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_telp' => $request->no_telp,
            'jabatan' => $request->jabatan,
            'role' => 'guru',
            'password' => Hash::make($request->password),
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('guru', 'public');
        }

        User::create($data);

        return redirect()->route('admin.kelola.guru')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function editGuru($id)
    {
        $guru = User::findOrFail($id);
        return view('admin.FormGuru', compact('guru'));
    }

    public function updateGuru(Request $request, $id)
    {
        $guru = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $guru->id,
            'alamat' => 'nullable|string',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'no_telp' => 'nullable|string|max:20',
            'jabatan' => 'nullable|string|max:100',
            'password' => 'nullable|string|min:6',
            'foto' => 'nullable|image|max:2048',
        ]);

        $guru->name = $request->name;
        $guru->email = $request->email;
        $guru->alamat = $request->alamat;
        $guru->jenis_kelamin = $request->jenis_kelamin;
        $guru->no_telp = $request->no_telp;
        $guru->jabatan = $request->jabatan;

        if ($request->filled('password')) {
            $guru->password = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {
            $guru->foto = $request->file('foto')->store('guru', 'public');
        }

        $guru->save();

        return redirect()->route('admin.kelola.guru')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function deleteGuru($id)
    {
        $guru = User::findOrFail($id);
        $guru->delete();

        return redirect()->route('admin.kelola.guru')->with('success', 'Data guru berhasil dihapus.');
    }

    // === DATA ABSENSI ===

    public function kelolaAbsensi(Request $request)
    {
        $tanggal = $request->input('tanggal', Carbon::now()->timezone('Asia/Jakarta')->toDateString());

        $absensi = Absensi::with('user')
        ->whereDate('tanggal', $tanggal)
        ->orderBy('jam', 'asc')
        ->get();

        
        return view('admin.KelolaDataAbsensi', compact('absensi','tanggal'));
    }

    public function createAbsensi()
    {
        $guru = User::where('role', 'guru')->get();
        return view('admin.FormAbsensi', compact('guru'));
    }

    public function storeAbsensi(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'jenis_absen' => 'required|in:Hadir,Izin,Sakit',
            'tipe_absen' => 'nullable|in:Masuk,Pulang',
            'alasan' => 'nullable|string|max:255',
            'surat_sakit' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $absen = new Absensi();
        $absen->user_id = $request->user_id;
        $absen->tanggal = $request->tanggal;
        $absen->jam = $request->jam;
        $absen->jenis_absen = $request->jenis_absen;

        if ($request->jenis_absen === 'Hadir') {
            $absen->tipe_absen = $request->tipe_absen;
        } elseif ($request->jenis_absen === 'Izin') {
            $absen->alasan = $request->alasan;
        } elseif ($request->jenis_absen === 'Sakit' && $request->hasFile('surat_sakit')) {
            $file = $request->file('surat_sakit');
            $path = $file->storeAs('public/surat', $fileName);
            $absen->surat_sakit = $path;
        }

        $absen->save();

        return redirect()->route('admin.kelola.absensi')->with('success', 'Absensi berhasil ditambahkan.');
    }

    public function editAbsensi($id)
    {
        $absen = Absensi::findOrFail($id);
        $guru = User::where('role', 'guru')->get();
        return view('admin.FormAbsensi', compact('absen', 'guru'));
    }

    public function updateAbsensi(Request $request, $id)
    {
        $absen = Absensi::findOrFail($id);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'jenis_absen' => 'required|in:Hadir,Izin,Sakit',
            'tipe_absen' => 'nullable|in:Masuk,Pulang',
            'alasan' => 'nullable|string|max:255',
            'surat_sakit' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $absen->user_id = $request->user_id;
        $absen->tanggal = $request->tanggal;
        $absen->jam = $request->jam;
        $absen->jenis_absen = $request->jenis_absen;

        $absen->tipe_absen = null;
        $absen->alasan = null;

        if ($request->jenis_absen === 'Hadir') {
            $absen->tipe_absen = $request->tipe_absen;
        } elseif ($request->jenis_absen === 'Izin') {
            $absen->alasan = $request->alasan;
        } elseif ($request->jenis_absen === 'Sakit' && $request->hasFile('surat_sakit')) {
            $file = $request->file('surat_sakit');
            $path = $file->store('surat_sakit', 'public');
            $absen->surat_sakit = $path;
        }

        $absen->save();

        return redirect()->route('admin.kelola.absensi')->with('success', 'Absensi berhasil diperbarui.');
    }

    // ✅ Tambahan: Hapus absensi
    public function deleteAbsensi($id)
    {
        $absen = Absensi::findOrFail($id);

        if ($absen->surat_sakit && Storage::disk('public')->exists($absen->surat_sakit)) {
            Storage::disk('public')->delete($absen->surat_sakit);
        }

        $absen->delete();

        return redirect()->route('admin.kelola.absensi')->with('success', 'Absensi berhasil dihapus.');
    }
}
