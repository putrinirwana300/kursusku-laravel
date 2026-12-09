

<?php $__env->startSection('title', 'Audit Log Aktivitas'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Audit Log Aktivitas Staff</h1>
            <p class="text-muted mb-0">Memantau siapa melakukan aktivitas, terhadap modul apa, dan kapan.</p>
        </div>
    </div>

    <!-- FORM FILTER -->
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('admin.activity-logs.index')); ?>" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Action</label>
                    <select name="action" class="form-select">
                        <option value="">Semua Action</option>
                        <option value="CREATE" <?php echo e(request('action') == 'CREATE' ? 'selected' : ''); ?>>CREATE</option>
                        <option value="UPDATE" <?php echo e(request('action') == 'UPDATE' ? 'selected' : ''); ?>>UPDATE</option>
                        <option value="DELETE" <?php echo e(request('action') == 'DELETE' ? 'selected' : ''); ?>>DELETE</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Module</label>
                    <select name="module" class="form-select">
                        <option value="">Semua Module</option>
                        <option value="Course" <?php echo e(request('module') == 'Course' ? 'selected' : ''); ?>>Course</option>
                        <option value="Participant" <?php echo e(request('module') == 'Participant' ? 'selected' : ''); ?>>Participant</option>
                        <option value="Enrollment" <?php echo e(request('module') == 'Enrollment' ? 'selected' : ''); ?>>Enrollment</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">User</label>
                    <input type="text" name="user" class="form-control" placeholder="Nama Staff..." value="<?php echo e(request('user')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="date" class="form-control" value="<?php echo e(request('date')); ?>">
                </div>
                
                <!-- TOMBOL FILTER & RESET (SEJAJAR) -->
                <div class="col-12 mt-4 d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-primary px-4 py-2">Filter Log</button>
                    <a href="<?php echo e(route('admin.activity-logs.index')); ?>" class="btn btn-secondary px-4 py-2">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL DATA -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th>Record ID</th>
                        <th>Deskripsi</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($log->created_at->format('d-m-Y H:i:s')); ?></td>
                            <td><?php echo e($log->user); ?></td>
                            <td>
                                <span class="badge bg-<?php echo e($log->action === 'CREATE' ? 'success' : ($log->action === 'UPDATE' ? 'warning' : 'danger')); ?>">
                                    <?php echo e($log->action); ?>

                                </span>
                            </td>
                            <td><?php echo e($log->module); ?></td>
                            <td><?php echo e($log->record_id); ?></td>
                            <td><?php echo e($log->description); ?></td>
                            <td><?php echo e($log->ip_address); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada aktivitas yang sesuai filter.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            <?php echo e($logs->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kursusku\resources\views/admin/audit-logs/index.blade.php ENDPATH**/ ?>