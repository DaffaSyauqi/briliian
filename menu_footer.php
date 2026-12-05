<?php
include "config/db_function.php";
include "include_function.php";

$conn = db_function();
$nama_app = get_application_name($conn);
$version = get_application_version($conn);
$desc_app = get_application_description($conn);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Footer</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/app.css?v=20261205-14">
</head>
<body class="footer-page">
    <div class="footer-page__brand">
        <i class="bi bi-buildings"></i>
        <span>Lembaga Penelitian dan Pengabdian kepada Masyarakat</span>
    </div>
    <div class="footer-page__version">
        <?= htmlspecialchars($nama_app, ENT_QUOTES, 'UTF-8') ?> · v<?= htmlspecialchars($version, ENT_QUOTES, 'UTF-8') ?>
    </div>
</body>
</html>
