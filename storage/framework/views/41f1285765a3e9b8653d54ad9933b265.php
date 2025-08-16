<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Data Absensi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <style>
        @keyframes fadeSlideUp {
            0% { opacity: 0; transform: translateY(15px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes scaleIn {
            0% { opacity: 0; transform: scale(0.95); }
            100% { opacity: 1; transform: scale(1); }
        }
        .animate-fadeSlideUp { animation: fadeSlideUp 0.6s ease-out forwards; }
        .animate-scaleIn { animation: scaleIn 0.4s ease-out forwards; }
        [class*="fade-delay-"] { opacity: 0; }
        .fade-delay-1 { animation-delay: 0.1s; }
        .fade-delay-2 { animation-delay: 0.2s; }
        .fade-delay-3 { animation-delay: 0.3s; }
        .fade-delay-4 { animation-delay: 0.4s; }
        tr[data-animate] { opacity: 0; transform: translateY(10px); }
        tr[data-animate].show { animation: fadeSlideUp 0.5s ease forwards; }
    </style>
</head>
<body class="bg-red-50 min-h-screen flex flex-col font-sans">

    <!-- Overlay mobile -->
    <div id="overlay" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden z-40 md:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="w-64 bg-white border-r shadow flex flex-col items-center py-6 fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-50">
        <img src="<?php echo e(asset('images/tut-wuri-handayani.jpg')); ?>" alt="Logo"
            class="w-24 h-24 mb-6 rounded-full shadow object-cover animate-fadeSlideUp fade-delay-1">
        <nav class="w-full flex flex-col px-4 space-y-4 animate-fadeSlideUp fade-delay-2">
            <a href="<?php echo e(route('admin.kelola.guru')); ?>"
               class="py-2 text-center rounded-lg font-semibold text-blue-600 bg-white border border-blue-200 shadow hover:bg-blue-50 transition-all">
                Kelola Data Guru
            </a>
            <a href="<?php echo e(route('admin.kelola.absensi')); ?>"
               class="py-2 text-center rounded-lg font-semibold text-white bg-blue-600 shadow hover:shadow-lg transition-all <?php echo e(request()->routeIs('admin.kelola.absensi') ? 'ring-2 ring-offset-2 ring-blue-300' : ''); ?>">
                Kelola Data Absensi
            </a>
        </nav>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col md:ml-64">

        <!-- Header -->
        <header class="bg-blue-600 text-white flex justify-between items-center px-4 py-4 shadow animate-fadeSlideUp fade-delay-1">
            <div class="flex items-center space-x-3">
                <button id="menuBtn" class="md:hidden bg-white text-blue-600 px-3 py-2 rounded shadow">☰</button>
                <h1 class="text-lg md:text-2xl font-bold">Admin</h1>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" 
                        class="bg-red-600 hover:bg-red-700 text-white px-3 md:px-4 py-2 rounded-lg font-semibold transition-all">
                    Logout
                </button>
            </form>
        </header>
        
        <!-- Isi Konten -->
        <main class="p-4 md:p-6 flex-1 space-y-6">

            <!-- Filter -->
            <form method="GET" action="<?php echo e(route('admin.kelola.absensi')); ?>" 
                  class="w-full max-w-lg bg-white p-4 rounded shadow flex flex-col sm:flex-row sm:items-center sm:space-x-2 space-y-2 sm:space-y-0 animate-scaleIn fade-delay-2">
                <label class="text-sm text-gray-700 flex-shrink-0">Filter Tanggal:</label>
                <input type="date" name="tanggal" value="<?php echo e(request('tanggal', now()->toDateString())); ?>"
                       onchange="this.form.submit()" 
                       class="border px-3 py-1 rounded w-full">
                <?php if(request('tanggal') && request('tanggal') !== now()->toDateString()): ?>
                    <a href="<?php echo e(route('admin.kelola.absensi')); ?>" 
                       class="text-sm text-red-500 underline">Reset</a>
                <?php endif; ?>
            </form>

            <!-- Tombol Tambah -->
            <div class="flex justify-end animate-fadeSlideUp fade-delay-3">
                <a href="<?php echo e(route('admin.kelola.absensi.create')); ?>" 
                   class="bg-blue-600 text-white px-3 md:px-4 py-2 rounded-lg font-semibold shadow hover:bg-blue-700 hover:shadow-lg transition-all">
                    + Tambah Absensi
                </a>
            </div>

            <!-- Tabel -->
            <div class="overflow-x-auto bg-white rounded-lg shadow animate-fadeSlideUp fade-delay-4">
                <table class="min-w-full text-sm text-left border-collapse">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="py-3 px-4">Nama Guru</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Jam</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Keterangan</th>
                            <th class="py-3 px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $absensi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $absen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php $jenis = strtolower($absen->jenis_absen); ?>
                            <tr data-animate style="animation-delay: <?php echo e(0.1 * $i); ?>s">
                                <td class="py-3 px-4"><?php echo e($absen->user->name); ?></td>
                                <td class="py-3 px-4"><?php echo e(\Carbon\Carbon::parse($absen->tanggal)->format('d/m/Y')); ?></td>
                                <td class="py-3 px-4"><?php echo e(\Carbon\Carbon::parse($absen->jam)->format('H:i')); ?></td>
                                <td class="py-3 px-4">
                                    <?php if($jenis === 'hadir'): ?>
                                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Hadir (<?php echo e(ucfirst($absen->tipe_absen) ?? '-'); ?>)</span>
                                    <?php elseif($jenis === 'izin'): ?>
                                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Izin</span>
                                    <?php elseif($jenis === 'sakit'): ?>
                                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Sakit</span>
                                    <?php else: ?>
                                        <span class="text-gray-500">Tidak Diketahui</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4">
                                    <?php if($jenis === 'izin'): ?>
                                        <?php echo e($absen->alasan ?? '-'); ?>

                                    <?php elseif($jenis === 'sakit'): ?>
                                        <?php if($absen->surat_sakit): ?>
                                            <a href="<?php echo e(asset('storage/surat/' . $absen->surat_sakit)); ?>" target="_blank" class="text-blue-600 underline">
                                                Lihat Surat Sakit
                                            </a>
                                        <?php else: ?>
                                            Tidak Ada Surat
                                        <?php endif; ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4 flex space-x-2">
                                    <a href="<?php echo e(route('admin.kelola.absensi.edit', $absen->id)); ?>" class="text-yellow-500 hover:underline">✏️</a>
                                    <form action="<?php echo e(route('admin.kelola.absensi.delete', $absen->id)); ?>" method="POST" class="form-delete">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="text-red-500 hover:underline">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center py-6 text-gray-500">Tidak ada data absensi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Script -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const menuBtn = document.getElementById('menuBtn');
        const overlay = document.getElementById('overlay');

        menuBtn?.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });
        overlay?.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        // Animasi baris tabel
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('tr[data-animate]').forEach((row, i) => {
                setTimeout(() => row.classList.add('show'), i * 100);
            });
        });

        // Konfirmasi hapus
        document.querySelectorAll('.form-delete').forEach(form => {
            form.addEventListener('submit', e => {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data ini tidak bisa dikembalikan.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e3342f',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal',
                }).then(result => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });

        // Pop-up sukses
        <?php if(session('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?php echo e(session('success')); ?>',
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true,
                backdrop: `rgba(0,0,0,0.4)`,
                didOpen: () => {
                    confetti({ particleCount: 150, spread: 80, origin: { y: 0.6 } });
                }
            });
        <?php endif; ?>
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\absensi_guru_dnd - Copy\resources\views/admin/KelolaDataAbsensi.blade.php ENDPATH**/ ?>