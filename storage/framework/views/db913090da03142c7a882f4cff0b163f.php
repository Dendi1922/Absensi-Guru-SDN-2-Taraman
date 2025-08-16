<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Guru Data Diri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <style>
        .fade-slide-up { animation: fadeSlideUp 0.8s ease-out both; }
        @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.4s; }
        .delay-3 { animation-delay: 0.6s; }
        .delay-4 { animation-delay: 0.8s; }
    </style>
</head>
<body class="bg-[#faf3f1] min-h-screen flex flex-col md:flex-row overflow-x-hidden">

    <!-- Overlay mobile -->
    <div class="fixed inset-0 z-40 md:hidden" id="overlay" style="display:none;" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="bg-white border-r shadow flex flex-col items-center py-6 animate-fadeSlideUp w-64 fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-50">
        <img src="<?php echo e(asset('images/tut-wuri-handayani.jpg')); ?>" alt="Logo Tut Wuri Handayani" class="w-24 h-24 mb-6 rounded-full shadow object-cover transition-transform duration-300 hover:scale-105" />

        <nav class="w-full flex flex-col px-4 space-y-4">
            <a href="<?php echo e(route('guru.dashboard')); ?>" class="py-2 text-center rounded-lg font-semibold shadow transition-transform duration-300 hover:scale-105
                <?php echo e(request()->is('guru/dashboard') 
                    ? 'text-white bg-blue-600 ring-2 ring-offset-2 ring-blue-300' 
                    : 'text-blue-600 bg-white hover:bg-blue-50 border border-blue-200'); ?>">
                Laporan Absensi
            </a>

            <a href="<?php echo e(route('guru.data')); ?>" class="py-2 text-center rounded-lg font-semibold shadow transition-transform duration-300 hover:scale-105
                <?php echo e(request()->is('guru/data') 
                    ? 'text-white bg-blue-600 ring-2 ring-offset-2 ring-blue-300' 
                    : 'text-blue-600 bg-white hover:bg-blue-50 border border-blue-200'); ?>">
                Data Guru
            </a>
        </nav>
    </aside>

    <!-- Main content -->
    <div class="flex-1 flex flex-col min-h-screen md:ml-64">
        <!-- Header -->
        <header class="bg-[#1e6ef7] flex justify-between items-center px-6 py-4 fade-slide-up delay-2 sticky top-0 z-30">
            <div class="flex items-center space-x-4">
                <button id="menuBtn" class="md:hidden text-white text-2xl focus:outline-none" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="text-white font-extrabold text-xl">Guru</h1>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-white font-semibold text-base"><?php echo e(Auth::user()->name); ?></span>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="bg-[#e31b1b] text-white font-extrabold rounded-lg px-4 py-2 hover:bg-red-700 transition-all duration-300 transform hover:scale-105">Logout</button>
                </form>
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 p-4 sm:p-6 overflow-auto">
            <section class="mb-10 max-w-5xl mx-auto fade-slide-up delay-3">
                <h2 class="text-blue-900 font-extrabold text-2xl mb-6">Data Diri</h2>

                <div class="bg-white rounded-xl p-4 sm:p-6 shadow-sm w-full transition-all duration-500 hover:shadow-lg hover:scale-[1.01]">
                    <div class="flex justify-center mb-6">
                        <img alt="Foto Guru" class="w-[100px] sm:w-[120px] h-[130px] sm:h-[160px] object-cover rounded shadow-md transition-transform duration-500 hover:scale-105" src="<?php echo e(asset('storage/' . $guru->foto)); ?>" />
                    </div>

                    <!-- Table Data Diri -->
                    <div class="bg-white rounded-xl shadow-md w-full p-4 sm:p-6 overflow-x-auto">
                        <table class="min-w-full text-left text-gray-800 text-sm sm:text-base leading-7 border-collapse">
                            <tbody>
                                <tr class="border-b">
                                    <td class="font-semibold w-40 py-2">Nama</td>
                                    <td class="w-4 py-2">:</td>
                                    <td class="py-2"><?php echo e($guru->name); ?></td>
                                </tr>
                                <tr class="border-b">
                                    <td class="font-semibold py-2">Email</td>
                                    <td class="py-2">:</td>
                                    <td class="py-2"><?php echo e($guru->email); ?></td>
                                </tr>
                                <tr class="border-b">
                                    <td class="font-semibold py-2">Alamat</td>
                                    <td class="py-2">:</td>
                                    <td class="py-2"><?php echo e($guru->alamat ?? '-'); ?></td>
                                </tr>
                                <tr class="border-b">
                                    <td class="font-semibold py-2">Jenis Kelamin</td>
                                    <td class="py-2">:</td>
                                    <td class="py-2"><?php echo e($guru->jenis_kelamin ?? '-'); ?></td>
                                </tr>
                                <tr class="border-b">
                                    <td class="font-semibold py-2">No Telpon</td>
                                    <td class="py-2">:</td>
                                    <td class="py-2"><?php echo e($guru->no_telp ?? '-'); ?></td>
                                </tr>
                                <tr>
                                    <td class="font-semibold py-2">Jabatan</td>
                                    <td class="py-2">:</td>
                                    <td class="py-2"><?php echo e($guru->jabatan ?? '-'); ?></td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="flex justify-end mt-4">
                            <a href="<?php echo e(route('guru.edit.profil')); ?>" class="text-blue-500 hover:text-blue-700 transition-all duration-300 transform hover:scale-110">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuBtn = document.getElementById('menuBtn');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            overlay.style.display = sidebar.classList.contains('-translate-x-full') ? 'none' : 'block';
        }

        menuBtn.addEventListener('click', toggleSidebar);

        <?php if(session('success')): ?>
        document.addEventListener("DOMContentLoaded", function () {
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
        });
        <?php endif; ?>
    </script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\absensi_guru_dnd - Copy\resources\views/guru/DataGuru.blade.php ENDPATH**/ ?>