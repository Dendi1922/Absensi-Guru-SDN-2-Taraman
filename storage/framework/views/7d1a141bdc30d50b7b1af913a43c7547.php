<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Data Guru</title>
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
        class="w-64 bg-white border-r shadow-lg flex flex-col items-center py-6 fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-50 ">
        <img src="<?php echo e(asset('images/tut-wuri-handayani.jpg')); ?>" alt="Logo"
            class="w-24 h-24 mb-6 rounded-full shadow-lg object-cover hover:scale-105 transition-transform duration-300">
        <nav class="w-full flex flex-col px-4 space-y-4">
            <a href="<?php echo e(route('admin.kelola.guru')); ?>"
               class="py-2 text-center rounded-lg font-semibold text-white bg-blue-600 shadow hover:scale-105 transition transform duration-200 <?php echo e(request()->routeIs('admin.kelola.guru') ? 'ring-2 ring-offset-2 ring-blue-300' : ''); ?>">
                Kelola Data Guru
            </a>
            <a href="<?php echo e(route('admin.kelola.absensi')); ?>"
               class="py-2 text-center rounded-lg font-semibold text-blue-600 bg-white border border-blue-200 shadow hover:bg-blue-50 hover:scale-105 transition transform duration-200">
                Kelola Data Absensi
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col md:ml-64">

        <!-- Header -->
        <header class="bg-blue-600 text-white flex justify-between items-center px-4 py-4 shadow-md animate-scaleIn">
            <div class="flex items-center space-x-3">
                <button id="menuBtn" class="md:hidden bg-white text-blue-600 px-3 py-2 rounded shadow hover:bg-gray-100">☰</button>
                <h1 class="text-lg md:text-2xl font-bold">Admin</h1>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" 
                        class="bg-red-600 hover:bg-red-700 text-white px-3 md:px-4 py-2 rounded-lg font-semibold transition duration-200">
                    Logout
                </button>
            </form>
        </header>
        
        <!-- Content -->
        <main class="p-4 md:p-6 flex-1 space-y-6">

            <!-- Tombol Tambah -->
            <div class="flex justify-end animate-fadeSlideUp">
                <a href="<?php echo e(route('admin.kelola.guru.create')); ?>" 
                   class="bg-blue-600 text-white px-3 md:px-4 py-2 rounded-lg font-semibold shadow hover:bg-blue-700 hover:scale-105 transition transform duration-200">
                    + Tambah Guru
                </a>
            </div>

            <!-- Tabel Data Guru -->
            <div class="overflow-x-auto bg-white rounded-lg shadow-lg animate-fadeSlideUp">
                <table class="min-w-full text-sm text-left border-collapse">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="py-3 px-4">Nama</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4">Alamat</th>
                            <th class="py-3 px-4">Jabatan</th>
                            <th class="py-3 px-4">Jenis Kelamin</th>
                            <th class="py-3 px-4">No Telp</th>
                            <th class="py-3 px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $guru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b hover:bg-blue-50 transition duration-200" data-animate>
                                <td class="py-3 px-4"><?php echo e($guru->name); ?></td>
                                <td class="py-3 px-4"><?php echo e($guru->email); ?></td>
                                <td class="py-3 px-4"><?php echo e($guru->alamat); ?></td>
                                <td class="py-3 px-4"><?php echo e($guru->jabatan ?? '-'); ?></td>
                                <td class="py-3 px-4"><?php echo e($guru->jenis_kelamin); ?></td>
                                <td class="py-3 px-4"><?php echo e($guru->no_telp); ?></td>
                                <td class="py-3 px-4 flex space-x-2">
                                    <a href="<?php echo e(route('admin.kelola.guru.edit', $guru->id)); ?>" class="text-yellow-500 hover:underline hover:scale-125 transition">✏️</a>
                                    <form action="<?php echo e(route('admin.kelola.guru.delete', $guru->id)); ?>" method="POST" class="form-delete">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="text-red-500 hover:underline hover:scale-125 transition">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center py-6 text-gray-500">Tidak ada data guru.</td>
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

        // Animasi tabel saat scroll
        const rows = document.querySelectorAll('tr[data-animate]');
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if(entry.isIntersecting) {
                    entry.target.classList.add('show');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        rows.forEach(row => observer.observe(row));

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
                    if (result.isConfirmed) {
                        form.submit();
                    }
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
                    confetti({
                        particleCount: 150,
                        spread: 80,
                        origin: { y: 0.6 }
                    });
                }
            });
        <?php endif; ?>
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\absensi_guru_dnd - Copy\resources\views/admin/KelolaDataGuru.blade.php ENDPATH**/ ?>