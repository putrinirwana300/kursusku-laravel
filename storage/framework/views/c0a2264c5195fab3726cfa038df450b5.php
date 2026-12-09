

<?php $__env->startSection('title', 'Laporan Enrollment'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <!-- HEADER & TOMBOL AKSI -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Laporan Enrollment KursusKu</h1>
            <p class="text-muted mb-0">Data pendaftaran peserta ke kursus.</p>
        </div>
        
        <!-- TOMBOL AKSI (TINGGI DIPAKSA SAMA) -->
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('admin.enrollments.create')); ?>" class="btn btn-primary" style="height: 42px; display: flex; align-items: center;">+ Tambah Enrollment</a>
            <a href="<?php echo e(route('admin.enrollments.export-csv', request()->query())); ?>" class="btn btn-success" style="height: 42px; display: flex; align-items: center;">Export CSV</a>
            <a href="<?php echo e(route('admin.enrollments.export-pdf', request()->query())); ?>" class="btn btn-danger" style="height: 42px; display: flex; align-items: center;">Export PDF</a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <!-- FORM FILTER -->
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('admin.enrollments.index')); ?>" class="row g-3 align-items-end">
                
                <!-- Nama Peserta -->
                <div class="col-md-3">
                    <label class="form-label">Nama Peserta</label>
                    <input type="text" name="participant_name" class="form-control" placeholder="Cari nama..." value="<?php echo e(request('participant_name')); ?>">
                </div>

                <!-- Course (Dibuat lebih lebar) -->
                <div class="col-md-4">
                    <label class="form-label">Course</label>
                    <select name="course_id" class="form-select">
                        <option value="">Semua Course</option>
                        <?php $__currentLoopData = \App\Models\Course::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->id); ?>" <?php echo e(request('course_id') == $c->id ? 'selected' : ''); ?>><?php echo e($c->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Status -->
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Pending</option>
                        <option value="registered" <?php echo e(request('status') == 'registered' ? 'selected' : ''); ?>>Registered</option>
                    </select>
                </div>

                <!-- Dari Tanggal -->
                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="<?php echo e(request('start_date')); ?>">
                </div>

                <!-- Sampai Tanggal -->
                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="<?php echo e(request('end_date')); ?>">
                </div>

                <!-- TOMBOL FILTER & RESET (TINGGI DIPAKSA SAMA) -->
                <div class="col-12 mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary" style="height: 42px; padding: 0 20px;">Filter Data</button>
                    <a href="<?php echo e(route('admin.enrollments.index')); ?>" class="btn btn-secondary" style="height: 42px; padding: 0 20px; display: flex; align-items: center;">Reset Filter</a>
                </div>

            </form>
        </div>
    </div>

    <!-- TABEL DATA -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peserta</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $enrollments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $enrollment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><?php echo e($enrollment->participant?->name ?? 'Data Peserta Terhapus'); ?></td>
                            <td><?php echo e($enrollment->participant?->email ?? '-'); ?></td>
                            <td><?php echo e($enrollment->course?->name ?? 'Data Course Terhapus'); ?></td>
                            <td><?php echo e($enrollment->created_at->format('d-m-Y H:i')); ?></td>
                            <td>
                                <span class="badge bg-<?php echo e($enrollment->status === 'registered' ? 'success' : 'warning'); ?>">
                                    <?php echo e(ucfirst($enrollment->status)); ?>

                                </span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada enrollment yang sesuai filter.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kursusku\resources\views/admin/enrollments/index.blade.php ENDPATH**/ ?>