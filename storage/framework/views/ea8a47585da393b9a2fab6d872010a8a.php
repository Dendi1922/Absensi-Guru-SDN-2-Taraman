<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Guru - Kepala Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(15px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }
        .fade-in-delayed {
            animation: fadeIn 0.8s ease-out forwards;
        }
    </style>
</head>
<body class="bg-red-50 min-h-screen flex flex-col font-sans">

    <!-- Overlay untuk mobile -->
    <div id="overlay" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden z-40 md:hidden fade-in"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="w-64 bg-white border-r shadow flex flex-col items-center py-6 fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-50 ">
        <img src="<?php echo e(asset('images/tut-wuri-handayani.jpg')); ?>"
             alt="Logo Tut Wuri Handayani"
             class="w-24 h-24 mb-6 rounded-full shadow object-cover transition-transform duration-500 hover:scale-105">
        <nav class="w-full flex flex-col px-4 space-y-4">
            <a href="<?php echo e(route('kepsek.dashboard')); ?>"
               class="py-2 text-center rounded-lg font-semibold text-blue-600 bg-white border border-blue-200 shadow hover:bg-blue-50 hover:scale-105 transition duration-300 <?php echo e(request()->routeIs('kepsek.dashboard') ? 'ring-2 ring-offset-2 ring-blue-300' : ''); ?>">
                Laporan Absensi
            </a>
            <a href="<?php echo e(route('kepsek.data.guru')); ?>"
               class="py-2 text-center rounded-lg font-semibold text-white bg-blue-600 shadow hover:bg-blue-700 hover:scale-105 transition duration-300 <?php echo e(request()->routeIs('kepsek.data.guru') ? 'ring-2 ring-offset-2 ring-blue-300' : ''); ?>">
                Data Guru
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col md:ml-64">

        <!-- Header -->
        <header class="bg-blue-600 text-white flex justify-between items-center px-4 py-4 shadow fade-in-delayed">
            <div class="flex items-center space-x-3">
                <button id="menuBtn" class="md:hidden bg-white text-blue-600 px-3 py-2 rounded shadow hover:bg-gray-100 transition">☰</button>
                <h1 class="text-lg md:text-2xl font-bold">Kepala Sekolah</h1>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-3 md:px-4 py-2 rounded-lg font-semibold transition duration-300 hover:scale-105">
                    Logout
                </button>
            </form>
        </header>
        
        <!-- Content -->
        <main class="p-4 md:p-6 flex-1 space-y-6 fade-in-delayed">

            <!-- Tabel Data Guru -->
            <div class="overflow-x-auto bg-white rounded-lg shadow transform transition-all duration-500 hover:shadow-lg hover:scale-[1.01]">
                <table class="min-w-full text-sm text-left border-collapse">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="py-3 px-4">Nama</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4">Alamat</th>
                            <th class="py-3 px-4">Jabatan</th>
                            <th class="py-3 px-4">Jenis Kelamin</th>
                            <th class="py-3 px-4">No Telp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $guru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b hover:bg-gray-100 transition duration-300">
                                <td class="py-3 px-4"><?php echo e($g->name); ?></td>
                                <td class="py-3 px-4"><?php echo e($g->email); ?></td>
                                <td class="py-3 px-4"><?php echo e($g->alamat); ?></td>
                                <td class="py-3 px-4"><?php echo e($g->jabatan ?? '-'); ?></td>
                                <td class="py-3 px-4"><?php echo e($g->jenis_kelamin); ?></td>
                                <td class="py-3 px-4"><?php echo e($g->no_telp); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center py-6 text-gray-500">Tidak ada data guru.</td>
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
<?php /**PATH C:\xampp\htdocs\absensi_guru_dnd - Copy\resources\views/kepsek/DataGuru.blade.php ENDPATH**/ ?>