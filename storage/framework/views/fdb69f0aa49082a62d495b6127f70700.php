<div id="course-results">
    <div class="table-responsive">
        <table class="table table-hover table-striped mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Biaya</th>
                    <th>Kuota</th>
                    <th>Mulai</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="align-middle"><?php echo e($course->code); ?></td>
                        <td class="align-middle"><?php echo e($course->name); ?></td>
                        <td class="align-middle">Rp <?php echo e(number_format($course->fee, 0, ',', '.')); ?></td>
                        <td class="align-middle"><?php echo e($course->quota); ?></td>
                        <td class="align-middle"><?php echo e($course->start_date->format('d/m/Y')); ?></td>
                        <td class="align-middle">
                            <span class="badge bg-<?php echo e($course->status == 'open' ? 'success' : ($course->status == 'closed' ? 'danger' : 'secondary')); ?>">
                                <?php echo e(ucfirst($course->status)); ?>

                            </span>
                        </td>
                        <td class="align-middle">
                            <div class="d-flex justify-content-center gap-1">
                                <!-- Detail: Semua bisa lihat -->
                                <a href="<?php echo e(route('courses.show', $course)); ?>" class="btn btn-sm btn-outline-info">Detail</a>

                                <!-- Edit: Hanya Admin & Operator -->
                                <?php if(auth()->guard()->check()): ?>
                                    <?php if(in_array(Auth::user()->role, ['admin', 'operator'])): ?>
                                        <a href="<?php echo e(route('courses.edit', $course)); ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <!-- Hapus: HANYA Admin -->
                                <?php if(auth()->guard()->check()): ?>
                                    <?php if(Auth::user()->role === 'admin'): ?>
                                        <form method="POST" action="<?php echo e(route('courses.destroy', $course)); ?>" onsubmit="return confirm('Hapus kursus ini?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            Tidak ada kursus yang sesuai pencarian/filter.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="text-muted small">
            Menampilkan <?php echo e($courses->firstItem() ?? 0); ?> - <?php echo e($courses->lastItem() ?? 0); ?> dari <?php echo e($courses->total()); ?> data
        </div>
        <div>
            <?php echo e($courses->links('pagination::bootstrap-5')); ?>

        </div>
    </div>
</div><?php /**PATH C:\xampp\htdocs\kursusku\resources\views/courses/_results.blade.php ENDPATH**/ ?>