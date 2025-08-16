<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo e(isset($guru) ? 'Edit Guru' : 'Tambah Guru'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-2xl w-full mx-auto px-4 sm:px-6 py-8">
    <h1 class="text-xl sm:text-2xl font-bold mb-6 text-blue-700 text-center">
        <?php echo e(isset($guru) ? 'Edit Guru' : 'Tambah Guru'); ?>

    </h1>

    <form action="<?php echo e(isset($guru) ? route('admin.kelola.guru.update', $guru->id) : route('admin.kelola.guru.store')); ?>"
          method="POST" enctype="multipart/form-data" 
          class="bg-white shadow-md rounded px-4 sm:px-8 pt-6 pb-8 mb-4 space-y-4">
        <?php echo csrf_field(); ?>
        <?php if(isset($guru)): ?>
            <?php echo method_field('PUT'); ?>
        <?php endif; ?>

        <!-- Nama -->
        <div>
            <label class="block text-gray-700 font-bold mb-2">Nama</label>
            <input type="text" name="name" value="<?php echo e(old('name', $guru->name ?? '')); ?>"
                   class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400 outline-none"
                   required>
        </div>

        <!-- Email -->
        <div>
            <label class="block text-gray-700 font-bold mb-2">Email</label>
            <input type="email" name="email" value="<?php echo e(old('email', $guru->email ?? '')); ?>"
                   class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400 outline-none"
                   required>
        </div>

        <!-- Alamat -->
        <div>
            <label class="block text-gray-700 font-bold mb-2">Alamat</label>
            <textarea name="alamat"
                      class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400 outline-none min-h-[80px]"
                      required><?php echo e(old('alamat', $guru->alamat ?? '')); ?></textarea>
        </div>

        <!-- Jenis Kelamin -->
        <div>
            <label class="block text-gray-700 font-bold mb-2">Jenis Kelamin</label>
            <select name="jenis_kelamin"
                    class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400 outline-none"
                    required>
                <option value="Laki-laki" <?php echo e(old('jenis_kelamin', $guru->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : ''); ?>>Laki-laki</option>
                <option value="Perempuan" <?php echo e(old('jenis_kelamin', $guru->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : ''); ?>>Perempuan</option>
            </select>
        </div>

        <!-- No Telepon -->
        <div>
            <label class="block text-gray-700 font-bold mb-2">No Telepon</label>
            <input type="text" name="no_telp" value="<?php echo e(old('no_telp', $guru->no_telp ?? '')); ?>"
                   class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400 outline-none"
                   required>
        </div>

        <!-- Jabatan -->
        <div>
            <label class="block text-gray-700 font-bold mb-2">Jabatan</label>
            <input type="text" name="jabatan" value="<?php echo e(old('jabatan', $guru->jabatan ?? '')); ?>"
                   class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400 outline-none">
        </div>

        <!-- Password -->
        <div>
            <label class="block text-gray-700 font-bold mb-2">Password</label>
            <div class="relative">
                <input type="password" id="password" name="password"
                       class="w-full border rounded px-3 py-2 pr-10 focus:ring-2 focus:ring-blue-400 outline-none"
                       <?php echo e(isset($guru) ? '' : 'required'); ?>>
                <button type="button" class="absolute inset-y-0 right-3 flex items-center text-gray-500" onclick="togglePassword()">👁️</button>
            </div>
            <?php if(isset($guru)): ?>
                <small class="text-gray-500">Biarkan kosong jika tidak ingin mengubah password</small>
            <?php endif; ?>
        </div>

        <!-- Foto -->
        <div>
            <label class="block text-gray-700 font-bold mb-2">Foto Profil</label>
            <input type="file" name="foto" accept="image/*"
                   class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400 outline-none">
            <?php if(isset($guru) && $guru->foto): ?>
                <img src="<?php echo e(asset('storage/' . $guru->foto)); ?>" alt="Foto Guru"
                     class="mt-3 w-28 h-28 object-cover rounded border">
            <?php endif; ?>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <a href="<?php echo e(route('admin.kelola.guru')); ?>" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 text-center">Kembali</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full sm:w-auto">
                <?php echo e(isset($guru) ? 'Update' : 'Simpan'); ?>

            </button>
        </div>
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
<?php /**PATH C:\xampp\htdocs\absensi_guru_dnd - Copy\resources\views/admin/FormGuru.blade.php ENDPATH**/ ?>