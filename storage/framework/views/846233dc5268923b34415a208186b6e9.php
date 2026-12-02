

<?php $__env->startSection('title', 'Daftar Kursus'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <!-- Header: Judul dan Tombol Tambah -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Kelola Data Kursus</h1>
            <p class="text-muted mb-0">Data diambil dari MySQL melalui Eloquent.</p>
        </div>
        
        <!-- TOMBOL TAMBAH: Hanya muncul jika role adalah admin atau operator -->
        <?php if(auth()->guard()->check()): ?>
            <?php if(in_array(Auth::user()->role, ['admin', 'operator'])): ?>
                <a href="<?php echo e(route('courses.create')); ?>" class="btn btn-primary">+ Tambah Kursus</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- Dashboard Count: Dibuat sejajar dan rapi -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body py-2">
                    <h6 class="mb-0">Total Kursus: <?php echo e($totalCourses ?? 0); ?></h6>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body py-2">
                    <h6 class="mb-0">Kursus Open: <?php echo e($openCourses ?? 0); ?></h6>
                </div>
            </div>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- Form Search & Filter -->
    <div class="card shadow-sm mb-3">
        <div class="card-body py-3">
            <form method="GET" action="<?php echo e(route('courses.index')); ?>" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <input type="search" id="live-search" name="q" value="<?php echo e($search ?? ''); ?>" class="form-control" placeholder="Cari kode atau nama kursus...">
                </div>
                <div class="col-md-3">
                    <select name="status" id="status-filter" class="form-select">
                        <option value="">Semua status</option>
                        <option value="open" <?php if(($status ?? '') === 'open'): echo 'selected'; endif; ?>>Open</option>
                        <option value="closed" <?php if(($status ?? '') === 'closed'): echo 'selected'; endif; ?>>Closed</option>
                        <option value="draft" <?php if(($status ?? '') === 'draft'): echo 'selected'; endif; ?>>Draft</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Cari</button>
                    <a href="<?php echo e(route('courses.index')); ?>" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <?php echo $__env->make('courses._results', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

</div>

<!-- Script jQuery untuk Ajax Live Search -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let searchTimer;

    function loadCourses(url = '<?php echo e(route('courses.index')); ?>') {
        const q = $('#live-search').val();
        const status = $('#status-filter').val();
        
        $.get(url, { q: q, status: status, partial: 1 })
        .done(function (html) {
            $('#course-results').replaceWith(html);
        })
        .fail(function () {
            console.error('Gagal memuat hasil course.');
        });
    }

    $(document).on('input', '#live-search', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            loadCourses();
        }, 300);
    });

    $(document).on('change', '#status-filter', function () {
        loadCourses();
    });

    $(document).on('click', '#course-results .pagination a', function (e) {
        e.preventDefault();
        const url = $(this).attr('href');
        loadCourses(url);
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kursusku\resources\views/courses/index.blade.php ENDPATH**/ ?>