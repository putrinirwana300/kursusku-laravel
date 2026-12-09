<!DOCTYPE html>
<html>
<head>
    <title>Laporan Enrollment</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Laporan Enrollment KursusKu</h2>
    <table>
        <thead>
            <tr>
                <th>Nama Peserta</th>
                <th>Email</th>
                <th>Course</th>
                <th>Tanggal Daftar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $enrollments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($row->participant->name ?? '-'); ?></td>
                <td><?php echo e($row->participant->email ?? '-'); ?></td>
                <td><?php echo e($row->course->name ?? '-'); ?></td>
                <td><?php echo e($row->created_at->format('d-m-Y H:i')); ?></td>
                <td><?php echo e($row->status); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html><?php /**PATH C:\xampp\htdocs\kursusku\resources\views/admin/enrollments/pdf.blade.php ENDPATH**/ ?>