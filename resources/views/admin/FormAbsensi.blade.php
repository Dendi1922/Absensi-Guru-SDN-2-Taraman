<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($absen) ? 'Edit Absensi' : 'Tambah Absensi' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="max-w-2xl w-full mx-auto px-4 sm:px-6 py-8">
        <h1 class="text-xl sm:text-2xl font-bold mb-6 text-blue-700">
            {{ isset($absen) ? 'Edit Absensi Guru' : 'Tambah Absensi Guru' }}
        </h1>

        @php
            $formAction = isset($absen)
                ? route('admin.kelola.absensi.update', $absen->id)
                : route('admin.kelola.absensi.store');
        @endphp

        <form action="{{ $formAction }}"
              method="POST" enctype="multipart/form-data" 
              class="bg-white shadow-md rounded px-4 sm:px-8 pt-6 pb-8 mb-4 space-y-4">
            @csrf
            @if(isset($absen))
                @method('PUT')
            @endif

            <!-- Nama Guru -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">Nama Guru</label>
                @if(isset($absen))
                    <input type="text" value="{{ $absen->user->name }}" class="w-full border rounded px-3 py-2 bg-gray-100" disabled>
                    <input type="hidden" name="user_id" value="{{ $absen->user_id }}">
                @else
                    <select name="user_id" class="w-full border rounded px-3 py-2" required>
                        <option value="">-- Pilih Guru --</option>
                        @foreach ($guru as $g)
                            <option value="{{ $g->id }}" {{ old('user_id') == $g->id ? 'selected' : '' }}>
                                {{ $g->name }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>

            <!-- Tanggal -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $absen->tanggal ?? '') }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <!-- Jam -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">Jam</label>
                <input type="time" name="jam" value="{{ old('jam', $absen->jam ?? '') }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <!-- Jenis Absensi -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">Jenis Kehadiran</label>
                <select name="jenis_absen" id="jenis_absen" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="Hadir" {{ old('jenis_absen', $absen->jenis_absen ?? '') === 'Hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="Izin" {{ old('jenis_absen', $absen->jenis_absen ?? '') === 'Izin' ? 'selected' : '' }}>Izin</option>
                    <option value="Sakit" {{ old('jenis_absen', $absen->jenis_absen ?? '') === 'Sakit' ? 'selected' : '' }}>Sakit</option>
                </select>
            </div>

            <!-- Tipe Absensi (Hadir) -->
            <div id="tipeAbsensiSection" class="hidden">
                <label class="block text-gray-700 font-bold mb-2">Waktu</label>
                <select name="tipe_absen" class="w-full border rounded px-3 py-2">
                    <option value="">-</option>
                    <option value="Masuk" {{ old('tipe_absen', $absen->tipe_absen ?? '') === 'Masuk' ? 'selected' : '' }}>Masuk</option>
                    <option value="Pulang" {{ old('tipe_absen', $absen->tipe_absen ?? '') === 'Pulang' ? 'selected' : '' }}>Pulang</option>
                </select>
            </div>

            <!-- Alasan (Izin) -->
            <div id="alasanSection" class="hidden">
                <label class="block text-gray-700 font-bold mb-2">Alasan (jika Izin)</label>
                <input type="text" name="alasan" value="{{ old('alasan', $absen->alasan ?? '') }}" class="w-full border rounded px-3 py-2">
            </div>

            <!-- Surat Sakit -->
            <div id="suratSakitSection" class="hidden">
                <label class="block text-gray-700 font-bold mb-2">Surat Sakit (jika ada)</label>
                @if(isset($absen) && $absen->surat_sakit)
                    <p class="mb-2 text-sm text-green-600">
                        <a href="{{ asset('storage/surat/' . $absen->surat_sakit) }}" target="_blank" class="underline">Lihat File Lama</a>
                    </p>
                @endif
                <input type="file" name="surat_sakit" class="w-full border rounded px-3 py-2">
                <p class="text-gray-500 text-sm mt-1">UKURAN MAKSIMAL: 2MB</p>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                <a href="{{ route('admin.kelola.absensi') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 text-center">Kembali</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full sm:w-auto">
                    {{ isset($absen) ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>

    <script>
        function toggleSections() {
            const jenis = document.getElementById('jenis_absen').value;
            const tipeAbsen = document.getElementById('tipeAbsensiSection');
            const alasan = document.getElementById('alasanSection');
            const surat = document.getElementById('suratSakitSection');

            tipeAbsen.classList.add('hidden');
            alasan.classList.add('hidden');
            surat.classList.add('hidden');

            if (jenis === 'Hadir') {
                tipeAbsen.classList.remove('hidden');
            } else if (jenis === 'Izin') {
                alasan.classList.remove('hidden');
            } else if (jenis === 'Sakit') {
                surat.classList.remove('hidden');
            }
        }

        document.getElementById('jenis_absen').addEventListener('change', toggleSections);
        window.addEventListener('DOMContentLoaded', toggleSections);
    </script>

</body>
</html>
