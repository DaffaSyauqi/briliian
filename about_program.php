<?php
session_start();

require_once "config/db_function.php";
require_once "include_function.php";

$conn = db_function();
$version = get_application_version($conn);
$app_name = get_application_name($conn);
$app_logo = get_application_logo($conn);
$app_desc = get_application_description($conn);
$company_name = get_company_name($conn);
$company_logo = get_company_logo($conn);
$app_logo = $app_logo !== "" ? $app_logo : "cropped-LPPM.png";
$company_logo = $company_logo !== "" ? $company_logo : "ypkp3.png";
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tentang Aplikasi</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/app.css?v=20261205-14">
</head>
<body class="module-page">
    <main class="module-wrap">
        <header class="page-heading">
            <div class="page-heading__copy">
                <div class="eyebrow"><i class="bi bi-info-circle"></i> Portal LPPM</div>
                <h1 class="page-title">Tentang Aplikasi</h1>
                <p class="page-subtitle">Informasi aplikasi dan akun pengguna.</p>
            </div>
            <div class="page-actions">
                <span class="status-badge status-neutral"><i class="bi bi-tag"></i> Versi <?= htmlspecialchars($version, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </header>

        <section class="surface-card about-card">
            <div class="about-brand">
                <img src="images/<?= htmlspecialchars($app_logo, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8') ?>">
                <div>
                    <div class="eyebrow">Aplikasi</div>
                    <h2><?= htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= htmlspecialchars($app_desc, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>

            <div class="about-copy">
                <p>
                    Aplikasi ini adalah bagian dari Sistem Informasi yang dikelola oleh Lembaga Penelitian dan
                    Pengabdian kepada Masyarakat Universitas Sangga Buana. Modul yang tersedia pada versi
                    <?= htmlspecialchars($version, ENT_QUOTES, 'UTF-8') ?> ini mencakup pengelolaan proposal penelitian
                    dan pengabdian kepada masyarakat.
                </p>
            </div>

            <div class="about-meta">
                <div class="about-meta__item">
                    <span class="about-meta__icon"><i class="bi bi-building"></i></span>
                    <div>
                        <small>Institusi</small>
                        <strong><?= htmlspecialchars($company_name, ENT_QUOTES, 'UTF-8') ?></strong>
                    </div>
                </div>
                <div class="about-meta__item">
                    <span class="about-meta__icon"><i class="bi bi-tag"></i></span>
                    <div>
                        <small>Versi Aplikasi</small>
                        <strong><?= htmlspecialchars($version, ENT_QUOTES, 'UTF-8') ?></strong>
                    </div>
                </div>
                <div class="about-meta__item">
                    <span class="about-meta__icon"><i class="bi bi-shield-check"></i></span>
                    <div>
                        <small>Akses</small>
                        <strong>Terautentikasi</strong>
                    </div>
                </div>
            </div>

            <div class="about-partners">
                <div class="about-partner">
                    <img src="images/<?= htmlspecialchars($company_logo, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($company_name, ENT_QUOTES, 'UTF-8') ?>">
                    <span>Dikembangkan untuk <?= htmlspecialchars($company_name, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="about-partner">
                    <img src="images/rgn_logo.png" alt="Reksa Gaya Numandri">
                    <span>Kolaborasi pengembangan bersama Reksa Gaya Numandri</span>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
