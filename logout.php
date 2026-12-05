<?php
session_start();

require_once "config/db_function.php";
require_once "include_function.php";

$conn = db_function();
$app_name = get_application_name($conn);
$app_logo = get_application_logo($conn);
$version = get_application_version($conn);
$app_logo = $app_logo !== "" ? $app_logo : "cropped-LPPM.png";

$userid = $_SESSION['str_user_id'] ?? "";
$type_user = $_SESSION['type_user'] ?? "";
$was_logged_in = $userid !== "";

if ($was_logged_in) {
    session_unset();
    session_destroy();
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Keluar - <?= htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/app.css?v=20261205-14">
</head>
<body class="login-page session-page">
    <main class="session-card">
        <div class="session-logos">
            <img src="images/ypkp3.png" alt="Universitas Sangga Buana">
            <span class="session-logo-divider"></span>
            <img src="images/<?= htmlspecialchars($app_logo, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <span class="session-icon <?= $was_logged_in ? "session-icon--success" : "session-icon--muted" ?>">
            <i class="bi <?= $was_logged_in ? "bi-check2-circle" : "bi-info-circle" ?>"></i>
        </span>

        <div class="session-eyebrow">Portal LPPM</div>
        <h1><?= $was_logged_in ? "Anda telah keluar" : "Belum ada sesi aktif" ?></h1>
        <p>
            <?php if ($was_logged_in): ?>
                Sesi Anda telah diakhiri dengan aman. Terima kasih telah menggunakan layanan LPPM.
            <?php else: ?>
                Anda belum masuk ke aplikasi, jadi tidak ada sesi yang perlu diakhiri.
            <?php endif; ?>
        </p>

        <?php if ($was_logged_in): ?>
            <div class="session-meta">
                <span><i class="bi bi-person"></i> <?= htmlspecialchars($userid, ENT_QUOTES, 'UTF-8') ?></span>
                <span><i class="bi bi-shield-check"></i> <?= htmlspecialchars($type_user, ENT_QUOTES, 'UTF-8') ?></span>
                <span><i class="bi bi-tag"></i> Versi <?= htmlspecialchars($version, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        <?php endif; ?>

        <div class="session-actions">
            <a class="btn btn-primary btn-icon" href="index.php">
                <i class="bi bi-box-arrow-in-right"></i> Kembali ke Login
            </a>
        </div>

        <p class="session-countdown">
            Mengalihkan ke halaman login dalam <span id="logoutCountdown">5</span> detik.
        </p>
    </main>

    <script>
    (function () {
        var remaining = 5;
        var label = document.getElementById("logoutCountdown");

        function tick() {
            remaining -= 1;

            if (label) {
                label.textContent = String(Math.max(remaining, 0));
            }

            if (remaining <= 0) {
                window.location.href = "index.php";
                return;
            }

            window.setTimeout(tick, 1000);
        }

        window.setTimeout(tick, 1000);
    })();
    </script>
</body>
</html>
