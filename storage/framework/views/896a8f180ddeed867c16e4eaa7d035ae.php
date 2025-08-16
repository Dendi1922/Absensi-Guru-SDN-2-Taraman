<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Kata Sandi - Sistem Absensi Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeUp { animation: fadeUp 0.6s ease-out; }
    </style>
</head>
<body class="bg-gradient-to-tr from-indigo-600 via-blue-500 to-purple-500 min-h-screen flex items-center justify-center px-4">

    <div class="bg-white/90 backdrop-blur-md rounded-3xl shadow-2xl p-8 w-full max-w-md animate-fadeUp">
        
        <!-- Logo -->
        <div class="flex justify-center mb-6">
            <img src="<?php echo e(asset('images/tut-wuri-handayani.jpg')); ?>" alt="Logo Sekolah"
                 class="w-20 h-20 rounded-full shadow-lg object-cover">
        </div>

        <!-- Title -->
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-2">Lupa Kata Sandi?</h1>
        <p class="text-center text-gray-600 text-sm mb-6">
            Masukkan alamat email Anda, dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
        </p>

        <!-- Status -->
        <?php if(session('status')): ?>
            <div class="mb-4 text-green-600 font-semibold text-sm text-center">
                <?php echo e(session('status')); ?>

            </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="POST" action="<?php echo e(route('password.email')); ?>" class="space-y-5">
            <?php echo csrf_field(); ?>

            <!-- Email -->
            <div>
                <label for="email" class="block text-gray-700 font-medium mb-1">Email</label>
                <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                       class="w-full px-4 py-2 rounded-xl border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-red-500 text-sm mt-1"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Button -->
            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-xl shadow-lg transition transform hover:scale-105 duration-300">
                Kirim Tautan Reset Kata Sandi
            </button>

            <!-- Back to login -->
            <div class="text-center mt-4">
                <a href="<?php echo e(route('login')); ?>" class="text-indigo-600 hover:underline text-sm">
                    ← Kembali ke halaman login
                </a>
            </div>
        </form>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\absensi_guru_dnd - Copy\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>