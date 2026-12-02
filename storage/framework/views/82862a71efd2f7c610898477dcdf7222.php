

<?php $__env->startSection('title', 'Data Peserta'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Data Peserta Kursus</h1>
        <a href="<?php echo e(route('admin.participants.create')); ?>" class="btn btn-primary">+ Tambah Peserta</a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Tanggal Daftar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $participants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        
                        <td class="align-middle">
                            <?php if($p->photo): ?>
                                <img src="<?php echo e(asset('storage/' . $p->photo)); ?>" alt="Foto <?php echo e($p->name); ?>" width="50" height="50" style="object-fit: cover; border-radius: 50%;">
                            <?php else: ?>
                                <span class="text-muted small">Tidak ada</span>
                            <?php endif; ?>
                        </td>

                        <td class="align-middle"><?php echo e($p->name); ?></td>
                        <td class="align-middle"><?php echo e($p->email); ?></td>
                        <td class="align-middle"><?php echo e($p->phone ?? '-'); ?></td>
                        <td class="align-middle"><?php echo e($p->created_at->format('d/m/Y')); ?></td>
                        <td class="align-middle text-center">
                            
                            <a href="<?php echo e(route('admin.participants.show', $p)); ?>" class="btn btn-sm btn-outline-info">Detail</a>

                            
                            <a href="<?php echo e(route('admin.participants.edit', $p)); ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                            
                            
                            <?php if(auth()->user()->role === 'admin'): ?>
                            <form action="<?php echo e(route('admin.participants.destroy', $p)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus peserta ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kursusku\resources\views/admin/participants/index.blade.php ENDPATH**/ ?>