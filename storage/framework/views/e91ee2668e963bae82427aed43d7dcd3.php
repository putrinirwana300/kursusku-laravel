

<?php $__env->startSection('title', 'Beranda - KursusKu'); ?>

<?php $__env->startSection('content'); ?>
<!-- HERO -->
<section id="beranda" class="hero">
    <div class="container">
        <div class="hero-content">
            <div>
                <h2>Selamat Datang di <?php echo e($siteName); ?></h2>
                <p>Platform belajar teknologi untuk mahasiswa yang ingin meningkatkan kemampuan pemrograman web.</p>
                <a href="#kursus" class="button">Lihat Kursus</a>
                <a href="#" class="button">Lihat Estimasi Biaya</a>
                <a href="<?php echo e(route('admin.enrollments.create')); ?>" class="button">Pendaftaran Kursus</a>
            </div>
            <div>
                <img src="<?php echo e(asset('images/hero-kursus.jpg')); ?>" alt="Mahasiswa belajar" class="hero-image">
            </div>
        </div>
    </div>
</section>

<!-- KEUNGGULAN -->
<section id="keunggulan" class="section">
    <div class="container">
        <h2>Mengapa Memilih KursusKu?</h2>
        <div class="course-grid">
            <article class="course-card">
                <h3>Materi Terarah</h3>
                <p>Materi disusun bertahap dari dasar hingga praktik.</p>
            </article>
            <article class="course-card">
                <h3>Belajar dengan Proyek</h3>
                <p>Setiap tahap menghasilkan aplikasi nyata.</p>
            </article>
            <article class="course-card">
                <h3>Pendampingan Praktik</h3>
                <p>Belajar melalui demonstrasi, latihan, dan evaluasi.</p>
            </article>
        </div>
    </div>
</section>

<!-- KATALOG -->
<section id="kursus" class="section section-light">
    <div class="container">
        <h2>Katalog Kursus</h2>
        <table style="width:100%; border-collapse:collapse; margin-top:16px;">
            <thead>
                <tr style="background:#0f766e; color:white;">
                    <th style="padding:10px; border:1px solid #ddd;">Kode</th>
                    <th style="padding:10px; border:1px solid #ddd;">Nama</th>
                    <th style="padding:10px; border:1px solid #ddd;">Biaya</th>
                    <th style="padding:10px; border:1px solid #ddd;">Mulai</th>
                    <th style="padding:10px; border:1px solid #ddd;">Sisa</th>
                    <th style="padding:10px; border:1px solid #ddd;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td style="padding:10px; border:1px solid #ddd;"><?php echo e($course['code']); ?></td>
                    <td style="padding:10px; border:1px solid #ddd;"><?php echo e($course['name']); ?></td>
                    <td style="padding:10px; border:1px solid #ddd;">Rp <?php echo e(number_format($course['fee'], 0, ',', '.')); ?></td>
                    <td style="padding:10px; border:1px solid #ddd;"><?php echo e(date('d-m-Y', strtotime($course['start_date']))); ?></td>
                    <td style="padding:10px; border:1px solid #ddd;"><?php echo e(max(0, $course['quota'] - $course['registered'])); ?></td>
                    <td style="padding:10px; border:1px solid #ddd;">
                        <?php if($course['registered'] >= $course['quota']): ?>
                            <span style="background:#fdeaea; color:#a61b1b; padding:4px 8px; border-radius:99px; font-weight:bold;">Penuh</span>
                        <?php else: ?>
                            <span style="background:#e7f8ef; color:#146c43; padding:4px 8px; border-radius:99px; font-weight:bold;">Tersedia</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</section>

<!-- CARA DAFTAR -->
<section id="alur" class="section">
    <div class="container">
        <h2>Cara Mendaftar</h2>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>Pilih Kursus</h3>
                <p>Pilih kursus yang diminati.</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <h3>Isi Form</h3>
                <p>Lengkapi form pendaftaran.</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <h3>Periksa Data</h3>
                <p>Periksa kembali data Anda.</p>
            </div>
            <div class="step-card">
                <div class="step-number">4</div>
                <h3>Kirim</h3>
                <p>Tunggu konfirmasi.</p>
            </div>
        </div>
    </div>
</section>

<!-- VIDEO -->
<section id="media" class="section section-light">
    <div class="container">
        <h2>Video Pembelajaran</h2>
        <div style="text-align:center; margin-top:20px;">
            <iframe width="342" height="607" src="https://www.youtube.com/embed/nQinn48Bk2g" frameborder="0" allowfullscreen></iframe>
        </div>
    </div>
</section>

<!-- KONTAK -->
<section id="kontak" class="section">
    <div class="container">
        <h2>Kontak</h2>
        <p>Informasi lebih lanjut mengenai program KursusKu dapat diperoleh melalui halaman ini.</p>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kursusku\resources\views/home.blade.php ENDPATH**/ ?>