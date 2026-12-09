

<?php $__env->startSection('title', 'Dashboard - KursusKu'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4 px-4">
    <!-- Header Sambutan -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 class="text-uppercase text-muted fw-bold mb-1">Staff Dashboard</h6>
            <h2 class="fw-bold mb-0">Halo, <?php echo e(Auth::user()->name); ?> 👋</h2>
            <p class="text-muted mb-0">Ringkasan data operasional KursusKu berdasarkan database.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('courses.create')); ?>" class="btn btn-success btn-sm">Tambah Course</a>
            <a href="<?php echo e(route('admin.participants.create')); ?>" class="btn btn-outline-success btn-sm">Tambah Participant</a>
            <a href="<?php echo e(route('admin.enrollments.create')); ?>" class="btn btn-outline-success btn-sm">Tambah Enrollment</a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-white"><div class="card-body"><h6 class="text-muted">Total Course</h6><h2 class="fw-bold mb-0"><?php echo e($totalCourses); ?></h2></div></div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-white"><div class="card-body"><h6 class="text-muted">Course Open</h6><h2 class="fw-bold mb-0"><?php echo e($openCourses); ?></h2></div></div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-white"><div class="card-body"><h6 class="text-muted">Participant</h6><h2 class="fw-bold mb-0"><?php echo e($totalParticipants); ?></h2></div></div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-white"><div class="card-body"><h6 class="text-muted">Enrollment</h6><h2 class="fw-bold mb-0"><?php echo e($totalEnrollments); ?></h2></div></div>
        </div>
    </div>

    <!-- Ringkasan Analitik -->
    <h5 class="fw-bold mb-3">Ringkasan Analitik</h5>
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-white"><div class="card-body"><h6 class="text-muted">Enrollment Bulan Ini</h6><h3 class="fw-bold"><?php echo e($enrollmentsThisMonth); ?></h3></div></div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-white"><div class="card-body"><h6 class="text-muted">Course Paling Diminati</h6><h5 class="fw-bold"><?php echo e($mostPopularCourse->name ?? '-'); ?></h5><small class="text-success"><?php echo e($mostPopularCourse->enrollments_count ?? 0); ?> pendaftar</small></div></div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-white"><div class="card-body"><h6 class="text-muted">Rata-rata Enrollment / Course</h6><h3 class="fw-bold"><?php echo e($avgEnrollment); ?></h3></div></div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-white"><div class="card-body"><h6 class="text-muted">Pemakaian Total Kuota</h6><h3 class="fw-bold"><?php echo e($quotaUsage); ?>%</h3></div></div>
        </div>
    </div>

    <!-- Area Grafik -->
    <div class="row">
        <!-- Grafik Kiri: Horizontal Bar Chart -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-1">Enrollment per Course</h5>
                    <p class="text-muted small mb-3">Membandingkan jumlah enrollment pada setiap course (maksimal 8 teratas).</p>
                    <div style="position: relative; height: 300px; width: 100%;">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik Kanan: Line Chart -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-1">Trend Enrollment 6 Bulan</h5>
                    <p class="text-muted small mb-3">Perkembangan jumlah pendaftaran berdasarkan waktu.</p>
                    <div style="position: relative; height: 300px; width: 100%;">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // --- KONFIGURASI BAR CHART (Horizontal & Warna Biru) ---
    const ctxBar = document.getElementById('barChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($chart1Data->pluck('name'), 15, 512) ?>,
            datasets: [{
                label: 'Jumlah Pendaftar',
                data: <?php echo json_encode($chart1Data->pluck('enrollments_count'), 15, 512) ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.8)', // Warna Biru
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            indexAxis: 'y', // Membuat grafik menjadi horizontal
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });

    // --- KONFIGURASI LINE CHART (Trend 6 Bulan) ---
    const ctxLine = document.getElementById('lineChart').getContext('2d');
    new Chart(ctxLine, {
        type: 'line',
        data: {
            // PERBAIKAN: Menggunakan format array untuk labels dan data
            labels: <?php echo json_encode($chart2Data['labels'], 15, 512) ?>,
            datasets: [{
                label: 'Jumlah Enrollment',
                data: <?php echo json_encode($chart2Data['data'], 15, 512) ?>,
                backgroundColor: 'rgba(15, 118, 110, 0.2)',
                borderColor: 'rgba(15, 118, 110, 1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kursusku\resources\views/dashboard.blade.php ENDPATH**/ ?>