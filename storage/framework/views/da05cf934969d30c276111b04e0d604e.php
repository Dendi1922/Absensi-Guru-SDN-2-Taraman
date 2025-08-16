<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Guru Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <style>
        .fade-in { animation: fadeIn 0.6s ease-in-out; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #1e6ef7;
            border-radius: 50%;
            width: 16px; height: 16px;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body class="bg-[#faf3f1] min-h-screen flex fade-in">

    <!-- Sidebar (hidden on mobile) -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-white border-r shadow flex flex-col items-center py-6 z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300">
        <img src="<?php echo e(asset('images/tut-wuri-handayani.jpg')); ?>" alt="Logo Tut Wuri Handayani"
             class="w-24 h-24 mb-6 rounded-full shadow object-cover transition-transform duration-300 hover:scale-105">

        <nav class="w-full flex flex-col px-4 space-y-4">
            <a href="<?php echo e(route('guru.dashboard')); ?>"
               class="py-2 text-center rounded-lg font-semibold shadow transition-transform duration-300 hover:scale-105
                      <?php echo e(request()->is('guru/dashboard') 
                            ? 'text-white bg-blue-600 ring-2 ring-offset-2 ring-blue-300' 
                            : 'text-blue-600 bg-white hover:bg-blue-50 border border-blue-200'); ?>">
                Laporan Absensi
            </a>
            <a href="<?php echo e(route('guru.data')); ?>"
               class="py-2 text-center rounded-lg font-semibold shadow transition-transform duration-300 hover:scale-105
                      <?php echo e(request()->is('guru/data') 
                            ? 'text-white bg-blue-600 ring-2 ring-offset-2 ring-blue-300' 
                            : 'text-blue-600 bg-white hover:bg-blue-50 border border-blue-200'); ?>">
                Data Guru
            </a>
        </nav>
    </aside>

    <!-- Overlay untuk mobile -->
    <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden md:hidden z-40" onclick="toggleSidebar()"></div>

    <!-- Main content -->
    <div class="flex-1 flex flex-col min-h-screen md:ml-64">
        <!-- Header -->
        <header class="bg-[#1e6ef7] flex justify-between items-center px-6 py-4">
            <div class="flex items-center space-x-4">
                <!-- Hamburger menu di mobile -->
                <button class="text-white md:hidden" onclick="toggleSidebar()">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
                <h1 class="text-white font-extrabold text-xl">Guru</h1>
            </div>
            <div class="flex items-center space-x-6">
                <span class="text-white font-semibold text-base"><?php echo e(Auth::user()->name); ?></span>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="bg-[#e31b1b] text-white font-extrabold rounded-lg px-6 py-2 transition-all duration-300 transform hover:scale-105 hover:bg-red-700">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 p-4 sm:p-6 fade-in">
            <!-- Form Absensi -->
            <section class="mb-10 max-w-4xl">
                <h2 class="text-gray-800 font-extrabold text-2xl mb-4">Form Absensi</h2>
                <form action="<?php echo e(route('guru.absensi.store')); ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md p-4 sm:p-6 space-y-2" onsubmit="return validateForm(this)">
                    <?php echo csrf_field(); ?>
                    <label for="jenis_absen" class="block text-gray-900 text-base font-normal mb-1">Jenis Kehadiran</label>
                    <select name="jenis_absen" id="jenis_absen" onchange="toggleFields()" class="w-full border border-gray-200 rounded-md px-4 py-3 text-base text-gray-900 focus:outline-none focus:ring-1 focus:ring-[#1e6ef7]">
                        <option value="">--Pilih Jenis--</option>
                        <option value="hadir">Hadir</option>
                        <option value="sakit">Sakit</option>
                        <option value="izin">Izin</option>
                    </select>

                    <div id="tipeAbsenField" class="hidden">
                        <label for="tipe_absen" class="block text-gray-900 text-base font-normal mt-4 mb-1">Tipe Absen</label>
                        <select name="tipe_absen" id="tipe_absen" class="w-full border border-gray-200 rounded-md px-4 py-3">
                            <option value="">--Pilih Tipe--</option>
                            <option value="masuk">Masuk</option>
                            <option value="pulang">Pulang</option>
                        </select>
                    </div>

                    <div id="alasanField" class="hidden">
                        <label for="alasan" class="block text-gray-900 text-base font-normal mt-4 mb-1">Alasan</label>
                        <input type="text" id="alasan" name="alasan" class="w-full border border-gray-200 rounded-md px-4 py-3 text-base text-gray-900">
                    </div>

                    <div id="suratField" class="hidden">
                        <label for="surat_sakit" class="block text-gray-900 text-base font-normal mt-4 mb-1">Upload Surat Sakit</label>
                        <input type="file" name="surat_sakit" id="surat_sakit" class="w-full border border-gray-200 rounded-md px-4 py-3 text-base text-gray-900" accept="image/*,application/pdf">
                        <p class="text-gray-500 text-sm mt-1">UKURAN MAKSIMAL: 2MB</p>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                        <input type="text" value="<?php echo e(\Carbon\Carbon::now()->format('d-m-Y')); ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2 bg-gray-100 text-gray-700 cursor-not-allowed" readonly>

                        <label class="block text-sm font-medium text-gray-700 mt-4">Jam</label>
                        <input type="text" value="<?php echo e(\Carbon\Carbon::now()->format('H:i')); ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2 bg-gray-100 text-gray-700 cursor-not-allowed" readonly>
                    </div>

                    <div class="flex justify-end mt-6">
                        <button type="submit" id="submitBtn" class="bg-[#1e6ef7] text-white font-extrabold rounded-lg px-6 py-3 flex items-center gap-2 transition-all duration-300 transform hover:scale-105 hover:bg-[#155edc]">
                            <span>Simpan Absensi</span>
                            <span id="spinner" class="spinner hidden"></span>
                        </button>
                    </div>
                </form>
            </section>

            <!-- Riwayat Absensi -->
            <section class="max-w-4xl fade-in overflow-x-auto">
                <h2 class="text-gray-800 font-extrabold text-2xl mb-4">Riwayat Absensi</h2>
                <table class="w-full bg-white rounded-lg shadow-md text-gray-900 text-sm sm:text-base">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left px-4 py-2 font-normal">Tanggal</th>
                            <th class="text-left px-4 py-2 font-normal">Jam</th>
                            <th class="text-left px-4 py-2 font-normal">Jenis</th>
                            <th class="text-left px-4 py-2 font-normal">Tipe</th>
                            <th class="text-left px-4 py-2 font-normal">Alasan</th>
                            <th class="text-left px-4 py-2 font-normal">Surat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $absensi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $absen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                            <td class="px-4 py-3"><?php echo e($absen->tanggal); ?></td>
                            <td class="px-4 py-3"><?php echo e($absen->jam); ?></td>
                            <td class="px-4 py-3 capitalize"><?php echo e($absen->jenis_absen); ?></td>
                            <td class="px-4 py-3"><?php echo e($absen->tipe_absen ?? '-'); ?></td>
                            <td class="px-4 py-3"><?php echo e($absen->alasan ?? '-'); ?></td>
                            <td class="px-4 py-3">
                                <?php if($absen->surat_sakit): ?>
                                    <a href="<?php echo e(asset('storage/surat/' . $absen->surat_sakit)); ?>" target="_blank" class="text-blue-600 underline">Lihat</a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">Belum ada data absensi</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

    <script>
        function toggleFields() {
            const jenis = document.getElementById('jenis_absen').value;
            document.getElementById('tipeAbsenField').classList.add('hidden');
            document.getElementById('alasanField').classList.add('hidden');
            document.getElementById('suratField').classList.add('hidden');

            if (jenis === 'hadir') {
                document.getElementById('tipeAbsenField').classList.remove('hidden');
            } else if (jenis === 'izin') {
                document.getElementById('alasanField').classList.remove('hidden');
            } else if (jenis === 'sakit') {
                document.getElementById('suratField').classList.remove('hidden');
            }
        }

        function validateForm(form) {
            const jenis = form.jenis_absen.value;
            const alasan = form.alasan.value.trim();
            const surat = form.surat_sakit.files.length;

            if (jenis === 'izin' && alasan === '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Maaf...',
                    text: 'Alasan harus diisi jika memilih Izin!',
                });
                return false; // batalkan submit
            }

            if (jenis === 'sakit' && surat === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Maaf...',
                    text: 'Wajib mengupload surat sakit jika memilih Sakit!',
                });
                return false; // batalkan submit
            }

            // Jika valid, tampilkan spinner loading
            document.getElementById('spinner').classList.remove('hidden');
            return true; // lanjut submit
        }

        function showLoading(form) {
            document.getElementById('spinner').classList.remove('hidden');
        }

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('overlay').classList.toggle('hidden');
        }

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
<?php /**PATH C:\xampp\htdocs\absensi_guru_dnd - Copy\resources\views/guru/dashboard.blade.php ENDPATH**/ ?>