
<?php if(request()->routeIs('kepala.export.pdf')): ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Absensi Guru - PDF</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; }
        th { background-color: #eee; }
        h2 { margin-bottom: 15px; }
    </style>
</head>
<body>
    <h2>Laporan Absensi Guru - Tanggal <?php echo e(\Carbon\Carbon::parse($tanggal)->format('Y-m-d')); ?></h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Guru</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Jenis</th>
                <th>Tipe</th>
                <th>Alasan / Surat</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $absensi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $absen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($i + 1); ?></td>
                    <td><?php echo e($absen->user->name); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($absen->tanggal)->format('Y-m-d')); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($absen->jam)->format('H:i')); ?></td>
                    <td><?php echo e(ucfirst($absen->jenis_absen)); ?></td>
                    <td><?php echo e(ucfirst($absen->tipe_absen ?? '-')); ?></td>
                    <td>
                        <?php if(strtolower($absen->jenis_absen) === 'izin'): ?>
                            <?php echo e($absen->alasan ?? '-'); ?>

                        <?php elseif(strtolower($absen->jenis_absen) === 'sakit'): ?>
                            <?php echo e($absen->surat_sakit ? 'Ada Surat' : 'Tidak ada surat'); ?>

                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html>
<?php exit; ?>
<?php endif; ?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Kepala Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Animasi Halus & Seragam */
        .fade-in {
            opacity: 0;
            transform: translateY(15px) scale(0.98);
            animation: fadeInZoom 0.5s ease-out forwards;
        }
        @keyframes fadeInZoom {
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        .slide-in-left {
            transform: translateX(-100%);
            opacity: 0;
            animation: slideInLeft 0.5s ease-out forwards;
        }
        @keyframes slideInLeft {
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        .fade-in-stagger > * {
            opacity: 0;
            transform: translateY(15px);
            animation: fadeInUp 0.5s cubic-bezier(0.25, 1, 0.5, 1) forwards;
        }
        .fade-in-stagger > *:nth-child(1) { animation-delay: 0.1s; }
        .fade-in-stagger > *:nth-child(2) { animation-delay: 0.2s; }
        .fade-in-stagger > *:nth-child(3) { animation-delay: 0.3s; }
        .fade-in-stagger > *:nth-child(4) { animation-delay: 0.4s; }
        .fade-in-stagger > *:nth-child(5) { animation-delay: 0.5s; }
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .btn-anim {
            transition: all 0.3s ease;
        }
        .btn-anim:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body class="bg-red-50 min-h-screen flex flex-col font-sans fade-in">

    <!-- Overlay untuk mobile -->
    <div id="overlay" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden z-40 md:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="w-64 bg-white border-r shadow flex flex-col items-center py-6 fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-50 ">
        <img src="<?php echo e(asset('images/tut-wuri-handayani.jpg')); ?>"
             alt="Logo Tut Wuri Handayani"
             class="w-24 h-24 mb-6 rounded-full shadow object-cover">
        <nav class="w-full flex flex-col px-4 space-y-4 fade-in-stagger">
            <a href="<?php echo e(route('kepsek.dashboard')); ?>"
               class="py-2 text-center rounded-lg font-semibold btn-anim <?php echo e(request()->routeIs('kepsek.dashboard') ? 'text-white bg-blue-600 ring-2 ring-offset-2 ring-blue-300' : 'text-blue-600 bg-white border border-blue-200 hover:bg-blue-50'); ?>">
                Laporan Absensi
            </a>
            <a href="<?php echo e(route('kepsek.data.guru')); ?>"
               class="py-2 text-center rounded-lg font-semibold btn-anim <?php echo e(request()->routeIs('kepsek.data.guru') ? 'text-white bg-blue-600 ring-2 ring-offset-2 ring-blue-300' : 'text-blue-600 bg-white border border-blue-200 hover:bg-blue-50'); ?>">
                Data Guru
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col md:ml-64">

        <!-- Header -->
        <header class="bg-blue-600 text-white flex justify-between items-center px-4 py-4 shadow fade-in">
            <div class="flex items-center space-x-3">
                <button id="menuBtn" class="md:hidden bg-white text-blue-600 px-3 py-2 rounded shadow btn-anim">☰</button>
                <h1 class="text-lg md:text-2xl font-bold">Kepala Sekolah</h1>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-3 md:px-4 py-2 rounded-lg font-semibold btn-anim">
                    Logout
                </button>
            </form>
        </header>

        <!-- Konten -->
        <main class="p-4 md:p-6 flex-1 space-y-6 fade-in">
            <!-- Form Filter -->
            <form method="GET" action="<?php echo e(route('kepsek.dashboard')); ?>" class="flex flex-col sm:flex-row sm:items-center gap-4 fade-in">
                <label class="text-gray-700 font-semibold flex items-center">
                    Filter Tanggal:
                    <input type="date" name="tanggal" value="<?php echo e(request('tanggal', $tanggal ?? '')); ?>"
                           class="ml-2 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring focus:border-blue-300 text-sm">
                </label>
                <div class="flex flex-wrap gap-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition duration-300 text-sm btn-anim">Filter</button>
                    <a href="<?php echo e(route('kepsek.dashboard')); ?>" class="text-sm text-gray-600 underline btn-anim">Reset</a>
                    <a href="<?php echo e(route('kepala.export.pdf', ['tanggal' => $tanggal])); ?>"
                       class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded shadow transition duration-300 text-sm btn-anim">
                        Export PDF
                    </a>
                </div>
            </form>

            <h2 class="text-lg md:text-xl font-bold text-gray-800 fade-in">
                Laporan Absensi Guru - Tanggal <?php echo e(\Carbon\Carbon::parse($tanggal)->format('Y-m-d')); ?>

            </h2>

            <div class="overflow-x-auto bg-white rounded-lg shadow fade-in">
                <table class="min-w-full text-sm text-left border-collapse">
                    <thead class="bg-indigo-600 text-white">
                        <tr>
                            <th class="py-3 px-4">Nama Guru</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Jam</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="fade-in-stagger">
                        <?php $__empty_1 = true; $__currentLoopData = $absensi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $absen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b hover:bg-gray-100">
                                <td class="py-3 px-4"><?php echo e($absen->user->name); ?></td>
                                <td class="py-3 px-4"><?php echo e(\Carbon\Carbon::parse($absen->tanggal)->format('Y-m-d')); ?></td>
                                <td class="py-3 px-4"><?php echo e(\Carbon\Carbon::parse($absen->jam)->format('H:i')); ?></td>
                                <td class="py-3 px-4">
                                    <?php
                                        $color = match(strtolower($absen->jenis_absen)) {
                                            'hadir' => 'bg-green-200 text-green-800',
                                            'izin' => 'bg-yellow-200 text-yellow-800',
                                            'sakit' => 'bg-red-200 text-red-800',
                                            default => 'bg-gray-200 text-gray-800'
                                        };
                                    ?>
                                    <span class="<?php echo e($color); ?> px-2 py-1 rounded-full text-xs md:text-sm">
                                        <?php echo e(ucfirst($absen->jenis_absen)); ?>

                                        <?php if(strtolower($absen->jenis_absen) === 'hadir'): ?>
                                            (<?php echo e(ucfirst($absen->tipe_absen)); ?>)
                                        <?php endif; ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <?php if(strtolower($absen->jenis_absen) === 'izin'): ?>
                                        <?php echo e($absen->alasan ?? '-'); ?>

                                    <?php elseif(strtolower($absen->jenis_absen) === 'sakit'): ?>
                                        <?php if($absen->surat_sakit): ?>
                                            <a href="<?php echo e(asset('storage/surat/' . $absen->surat_sakit)); ?>" target="_blank" class="text-blue-600 underline btn-anim">
                                                Lihat Surat Sakit
                                            </a>
                                        <?php else: ?>
                                            Tidak ada surat
                                        <?php endif; ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center py-6 text-gray-500">Belum ada data absensi untuk tanggal ini.</td>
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
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\absensi_guru_dnd - Copy\resources\views/kepsek/dashboard.blade.php ENDPATH**/ ?>