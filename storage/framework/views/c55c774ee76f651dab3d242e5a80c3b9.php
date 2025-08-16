<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-8 px-4">

<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-lg p-6 sm:p-8">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Edit Data Diri</h2>

    <form action="<?php echo e(route('guru.update.profil', $guru->id)); ?>" method="POST" enctype="multipart/form-data" class="space-y-5">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <!-- Nama -->
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Nama:</label>
            <input type="text" name="name" value="<?php echo e(old('name', $guru->name ?? '')); ?>" required
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Email -->
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Email:</label>
            <input type="email" name="email" value="<?php echo e(old('email', $guru->email ?? '')); ?>" required
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Alamat -->
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Alamat:</label>
            <textarea name="alamat" required
                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 min-h-[80px] resize-y"><?php echo e(old('alamat', $guru->alamat ?? '')); ?></textarea>
        </div>

        <!-- Jenis Kelamin -->
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Jenis Kelamin:</label>
            <select name="jenis_kelamin" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="Laki-laki" <?php echo e(old('jenis_kelamin', $guru->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : ''); ?>>Laki-laki</option>
                <option value="Perempuan" <?php echo e(old('jenis_kelamin', $guru->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : ''); ?>>Perempuan</option>
            </select>
        </div>

        <!-- No Telepon -->
        <div>
            <label class="block font-semibold text-gray-700 mb-1">No Telepon:</label>
            <input type="text" name="no_telp" value="<?php echo e(old('no_telp', $guru->no_telp ?? '')); ?>" required
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Jabatan -->
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Jabatan:</label>
            <input type="text" name="jabatan" value="<?php echo e(old('jabatan', $guru->jabatan ?? '')); ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Password -->
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Password:</label>
            <div class="relative">
                <input type="password" id="password" name="password"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 pr-12 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-3 flex items-center text-gray-500 hover:text-gray-700">
                    👁️
                </button>
            </div>
            <small class="text-gray-500 text-sm">Biarkan kosong jika tidak ingin mengubah password</small>
        </div>

        <!-- Foto Profil -->
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Foto Profil:</label>
            <input type="file" name="foto" accept="image/*"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <?php if($guru->foto): ?>
            <div class="flex justify-center">
                <img src="<?php echo e(asset('storage/' . $guru->foto)); ?>" alt="Foto Guru"
                     class="w-28 h-28 object-cover rounded-lg border border-gray-300 shadow-sm">
            </div>
        <?php endif; ?>

        <!-- Submit -->
        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition duration-200">
            Simpan
        </button>
    </form>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\absensi_guru_dnd - Copy\resources\views/guru/FormGuru.blade.php ENDPATH**/ ?>