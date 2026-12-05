<?php
session_start();

if (!isset($_SESSION['str_user_id'])) {
    ?>
    <!doctype html>
    <html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Akses ditolak</title>
        <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
        <link rel="stylesheet" href="assets/css/app.css?v=20261205-14">
    </head>
    <body class="module-page">
        <div class="auth-denied">
            <div class="surface-card auth-denied__card">
                <i class="bi bi-shield-lock"></i>
                <h1>Silakan masuk terlebih dahulu</h1>
                <p class="page-subtitle mb-4">Sesi Anda tidak ditemukan atau sudah berakhir.</p>
                <a class="btn btn-primary" href="index.php" target="_parent">Ke halaman login</a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

$userid = $_SESSION['str_user_id'];
$type_user = $_SESSION['type_user'];
$nama = $_SESSION['nama_agent'] ?? $userid;
$is_admin = $type_user == "Admin" || $type_user == "admin" || $type_user == "Superuser";
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/app.css?v=20261205-14">
</head>
<body class="module-page home-page">
    <main class="home-wrap">
        <section class="home-hero">
            <h1>Selamat datang, <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>.</h1>
            <p>Kelola kegiatan penelitian dan pengabdian mulai dari usulan, review, monitoring, hingga laporan akhir.</p>
            <div class="home-hero__meta">
                <span class="hero-pill"><i class="bi bi-person-badge"></i> <?= htmlspecialchars($userid, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="hero-pill"><i class="bi bi-shield-check"></i> <?= htmlspecialchars($type_user, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="hero-pill"><i class="bi bi-calendar3"></i> <?= date('d M Y') ?></span>
            </div>
        </section>

        <div class="home-section-title">
            <i class="bi bi-grid"></i>
            Menu kerja
        </div>

        <section class="quick-grid">
            <a class="quick-card" href="index.php?mnid=usulan" target="_parent">
                <span class="quick-card__icon"><i class="bi bi-file-earmark-plus"></i></span>
                <span class="quick-card__title">Usulan Proposal</span>
                <span class="quick-card__description">Buat, ubah, dan kirim usulan penelitian atau pengabdian.</span>
                <span class="quick-card__arrow"><i class="bi bi-arrow-right"></i></span>
            </a>
            <a class="quick-card" href="index.php?mnid=proposal" target="_parent">
                <span class="quick-card__icon"><i class="bi bi-clipboard2-check"></i></span>
                <span class="quick-card__title">Proposal Penelitian dan PKM</span>
                <span class="quick-card__description">Lihat daftar proposal yang masuk ke LPPM.</span>
                <span class="quick-card__arrow"><i class="bi bi-arrow-right"></i></span>
            </a>
            <a class="quick-card" href="index.php?mnid=monitor" target="_parent">
                <span class="quick-card__icon"><i class="bi bi-activity"></i></span>
                <span class="quick-card__title">Monitoring</span>
                <span class="quick-card__description">Pantau progres pelaksanaan kegiatan penelitian.</span>
                <span class="quick-card__arrow"><i class="bi bi-arrow-right"></i></span>
            </a>
            <a class="quick-card" href="index.php?mnid=review" target="_parent">
                <span class="quick-card__icon"><i class="bi bi-search"></i></span>
                <span class="quick-card__title">Review Proposal</span>
                <span class="quick-card__description">Kelola penugasan dan hasil review proposal.</span>
                <span class="quick-card__arrow"><i class="bi bi-arrow-right"></i></span>
            </a>
            <a class="quick-card" href="index.php?mnid=dosen" target="_parent">
                <span class="quick-card__icon"><i class="bi bi-person-vcard"></i></span>
                <span class="quick-card__title">Profil Data Dosen</span>
                <span class="quick-card__description">Akses data dosen dan informasi akademik terkait.</span>
                <span class="quick-card__arrow"><i class="bi bi-arrow-right"></i></span>
            </a>
            <a class="quick-card" href="index.php?mnid=report" target="_parent">
                <span class="quick-card__icon"><i class="bi bi-bar-chart"></i></span>
                <span class="quick-card__title">Laporan</span>
                <span class="quick-card__description">Buka laporan dan rekap kegiatan LPPM.</span>
                <span class="quick-card__arrow"><i class="bi bi-arrow-right"></i></span>
            </a>
            <?php if ($is_admin): ?>
                <a class="quick-card" href="index.php?mnid=admin" target="_parent">
                    <span class="quick-card__icon"><i class="bi bi-sliders"></i></span>
                    <span class="quick-card__title">Admin</span>
                    <span class="quick-card__description">Kelola data master dan pengaturan aplikasi.</span>
                    <span class="quick-card__arrow"><i class="bi bi-arrow-right"></i></span>
                </a>
            <?php else: ?>
                <div class="quick-card quick-card--muted">
                    <span class="quick-card__icon"><i class="bi bi-lock"></i></span>
                    <span class="quick-card__title">Admin</span>
                    <span class="quick-card__description">Menu pengaturan hanya tersedia untuk administrator.</span>
                </div>
            <?php endif; ?>
            <a class="quick-card quick-card--danger" href="logout.php" target="_parent">
                <span class="quick-card__icon"><i class="bi bi-box-arrow-right"></i></span>
                <span class="quick-card__title">Logout</span>
                <span class="quick-card__description">Keluar dari sesi aplikasi dengan aman.</span>
                <span class="quick-card__arrow"><i class="bi bi-arrow-right"></i></span>
            </a>
        </section>
    </main>
</body>
</html>
