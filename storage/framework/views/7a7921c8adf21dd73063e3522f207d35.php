

<?php $__env->startSection('title', 'Detail Peserta'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h1 class="h3 mb-4">Detail Peserta</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <p><strong>Nama:</strong> <?php echo e($participant->name); ?></p>
            <p><strong>Email:</strong> <?php echo e($participant->email); ?></p>
            <p><strong>No. HP:</strong> <?php echo e($participant->phone ?? '-'); ?></p>
            <p><strong>Tanggal Daftar:</strong> <?php echo e($participant->created_at->format('d/m/Y H:i')); ?></p>
            
            <?php if($participant->photo): ?>
                <p><strong>Foto:</strong></p>
                <img src="<?php echo e(asset('storage/' . $participant->photo)); ?>" alt="Foto Peserta" width="150" class="img-thumbnail">
            <?php endif; ?>

            <div class="mt-4">
                <a href="<?php echo e(route('admin.participants.index')); ?>" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kursusku\resources\views/admin/participants/show.blade.php ENDPATH**/ ?>