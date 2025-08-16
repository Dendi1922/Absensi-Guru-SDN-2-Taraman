<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Absensi Guru Bulanan</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { margin-bottom: 15px; }
    </style>
</head>
<body>
    <h2>Laporan Absensi Guru - Bulan <?php echo e(\Carbon\Carbon::parse($tanggal)->translatedFormat('F Y')); ?></h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Guru</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Jenis</th>
                <th>Tipe</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $absensi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $absen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($i + 1); ?></td>
                    <td><?php echo e($absen->user->name); ?></td>
                    <td><?php echo e($absen->tanggal->format('d-m-Y')); ?></td>
                    <td><?php echo e(substr($absen->jam, 0, 5)); ?></td>
                    <td><?php echo e(ucfirst($absen->jenis_absen)); ?></td>
                    <td><?php echo e($absen->tipe_absen ?? '-'); ?></td>
                    <td>
                        <?php if($absen->jenis_absen === 'izin'): ?>
                            <?php echo e($absen->alasan ?? '-'); ?>

                        <?php elseif($absen->jenis_absen === 'sakit'): ?>
                            <?php echo e($absen->surat_sakit ? 'Ada Surat' : 'Tidak Ada Surat'); ?>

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
<?php /**PATH C:\xampp\htdocs\absensi_guru_dnd - Copy\resources\views/kepsek/laporan_pdf.blade.php ENDPATH**/ ?>