<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru</title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <!-- SweetAlert2 (jika kamu pakai di halaman ini) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r shadow-md">
            <div class="flex flex-col h-full p-4">
                <div class="flex items-center justify-center mb-6">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" class="h-20">
                </div>

                <nav class="flex flex-col space-y-2">
                    <a href="<?php echo e(route('guru.dashboard')); ?>"
                       class="block px-4 py-2 rounded-lg text-white font-semibold bg-blue-600 hover:bg-blue-700 transition">
                        Laporan Absensi
                    </a>
                    <a href="<?php echo e(route('guru.data')); ?>"
                       class="block px-4 py-2 rounded-lg bg-gray-100 text-gray-800 hover:bg-gray-200 transition">
                        Data Guru
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main content area -->
        <div class="flex-1 flex flex-col">

            <!-- Header -->
            <header class="bg-blue-600 text-white px-6 py-4 flex justify-between items-center shadow">
                <h1 class="text-xl font-semibold">Guru</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-medium"><?php echo e(Auth::user()->name); ?></span>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit"
                                class="px-4 py-1.5 bg-red-600 text-white font-semibold rounded-md hover:bg-red-700 transition">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <!-- Main Content -->
            <main class="p-6 overflow-y-auto">
                <?php echo $__env->yieldContent('content'); ?>
            </main>

        </div>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\absensi_guru_dnd - Copy\resources\views/layouts/app.blade.php ENDPATH**/ ?>