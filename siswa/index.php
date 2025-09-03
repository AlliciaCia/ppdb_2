<?php require 'template_header.php'; ?>

<h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['siswa_nama']); ?>!</h1>

<div class="content-box">
    <h3>Progress Pendaftaran Anda</h3>
    <p>Lengkapi semua misi di bawah ini untuk menyelesaikan pendaftaran.</p>
    <div class="progress-container">
        <div class="progress-steps">
            <div class="progress-line" style="width: <?php echo ($total_progress / 100) * 100; ?>%;"></div>
            <div class="step <?php echo $progress['biodata'] ? 'completed' : ''; ?>">
                <div class="step-circle">1</div>
                <p>Biodata Diri</p>
            </div>
            <div class="step <?php echo $progress['orangtua'] ? 'completed' : ''; ?>">
                <div class="step-circle">2</div>
                <p>Data Orang Tua</p>
            </div>
            <div class="step <?php echo $progress['jurusan'] ? 'completed' : ''; ?>">
                <div class="step-circle">3</div>
                <p>Pilih Jurusan</p>
            </div>
            <div class="step <?php echo $progress['dokumen'] ? 'completed' : ''; ?>">
                <div class="step-circle">4</div>
                <p>Upload Dokumen</p>
            </div>
        </div>
    </div>
</div>

<div class="content-box">
    <h3>Status Verifikasi</h3>
    <p>Status pendaftaran Anda saat ini: <strong><?php echo ucwords(str_replace('_', ' ', $siswa['status_verifikasi'])); ?></strong></p>
    <?php if ($siswa['status_verifikasi'] == 'revisi'): ?>
        <div style="background-color: #fff3cd; color: #856404; padding: 15px; border-radius: 5px;">
            <strong>Catatan dari Admin:</strong><br>
            <?php echo htmlspecialchars($siswa['catatan_revisi']); ?>
        </div>
    <?php endif; ?>
</div>

<?php require 'template_footer.php'; ?>
