

<?php $__env->startSection('title', 'Edit Data Peserta'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4" style="max-width: 600px;">
    <h1 class="h3 mb-4">Edit Data Peserta</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            
            <form action="<?php echo e(route('admin.participants.update', $participant)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div class="mb-3 text-center">
                    <?php if($participant->photo): ?>
                        <img src="<?php echo e(asset('storage/' . $participant->photo)); ?>" alt="Foto Peserta" width="120" height="120" style="object-fit: cover; border-radius: 10px; margin-bottom: 10px;">
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border-radius: 10px; margin: 0 auto 10px;">
                            <span class="text-muted small">Tanpa Foto</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Foto (Opsional)</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                    <div class="form-text">Biarkan kosong jika tidak ingin mengubah foto. Format: JPG, PNG, WEBP. Maks 2MB.</div>
                    <?php $__errorArgs = ['photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <hr>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="<?php echo e(old('name', $participant->name)); ?>" required>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo e(old('email', $participant->email)); ?>" required>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">No. HP (Opsional)</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo e(old('phone', $participant->phone)); ?>">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Data</button>
                    <a href="<?php echo e(route('admin.participants.index')); ?>" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kursusku\resources\views/admin/participants/edit.blade.php ENDPATH**/ ?>