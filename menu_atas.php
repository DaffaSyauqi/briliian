<?php
session_start();

$userid = $_SESSION['str_user_id'] ?? '';
$type_user = $_SESSION['type_user'] ?? '';
$nama = $_SESSION['nama_agent'] ?? '';

include "config/db_function.php";
include "include_function.php";

$conn = db_function();
$nama_app = get_application_name($conn);
$desc_app = get_application_description($conn);
$mnatas = $_REQUEST['mnatas'] ?? '';
$optrule = opt_user_roles($conn, $userid, $type_user);
$is_admin = $type_user == "Admin" || $type_user == "admin" || $type_user == "Superuser";
$campus_logo = "images/ypkp3.png";
$app_logo = "images/cropped-LPPM.png";

$nav_items = [];

if (isset($_SESSION['str_user_id'])) {
    $nav_items[] = ['id' => 'home', 'label' => 'Home', 'icon' => 'bi-house-door'];
    $nav_items[] = ['id' => 'dosen', 'label' => 'Dosen', 'icon' => 'bi-person-badge'];
    $nav_items[] = ['id' => 'project', 'label' => 'Skema', 'icon' => 'bi-diagram-3'];
    $nav_items[] = ['id' => 'usulan', 'label' => 'Usulan', 'icon' => 'bi-file-earmark-text'];
    if ($is_admin) {
        $nav_items[] = ['id' => 'proposal', 'label' => 'Proposal', 'icon' => 'bi-clipboard-check'];
    }
    $nav_items[] = ['id' => 'review', 'label' => 'Review', 'icon' => 'bi-search'];
    $nav_items[] = ['id' => 'report', 'label' => 'Laporan', 'icon' => 'bi-bar-chart'];
    if ($is_admin) {
        $nav_items[] = ['id' => 'admin', 'label' => 'Admin', 'icon' => 'bi-sliders'];
    }
    $nav_items[] = ['id' => 'help', 'label' => 'Help', 'icon' => 'bi-question-circle'];
    $nav_items[] = ['id' => 'about', 'label' => $userid . ' · ' . $type_user, 'icon' => 'bi-person-circle'];
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= htmlspecialchars($nama_app, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/app.css?v=20261205-14">
    <script>
    function showUser(str) {
        if (str === "") {
            return;
        }

        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function () {
            if (this.readyState === 4 && this.status === 200) {
                if (window.parent && window.parent !== window) {
                    window.parent.location.reload();
                } else {
                    window.location.reload();
                }
            }
        };
        xmlhttp.open("GET", "rolechange.php?q=" + encodeURIComponent(str), true);
        xmlhttp.send();
    }
    </script>
</head>
<body class="header-page">
    <header class="app-header">
        <div class="app-header__top">
            <a class="brand" href="index.php?mnid=home" target="_parent" aria-label="Beranda">
                <img class="brand-logo" src="<?= $campus_logo ?>" alt="Universitas Sangga Buana">
                <span class="brand-divider"></span>
                <img class="brand-logo brand-logo--app" src="<?= $app_logo ?>" alt="LPPM">
                <span class="brand-copy">
                    <strong><?= htmlspecialchars($nama_app, ENT_QUOTES, 'UTF-8') ?></strong>
                    <small><?= htmlspecialchars($desc_app, ENT_QUOTES, 'UTF-8') ?></small>
                </span>
            </a>
            <?php if (isset($_SESSION['str_user_id'])): ?>
                <div class="app-header__actions">
                    <div class="user-chip">
                        <span class="user-chip__icon"><i class="bi bi-person"></i></span>
                        <span class="user-chip__copy">
                            <strong><?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?></strong>
                            <small><?= htmlspecialchars($type_user, ENT_QUOTES, 'UTF-8') ?></small>
                        </span>
                    </div>
                    <form class="role-form" onsubmit="return false;">
                        <label for="role">Peran</label>
                        <select class="form-select form-select-sm" id="role" name="role" onchange="showUser(this.value)">
                            <?= $optrule ?>
                        </select>
                    </form>
                    <a class="btn-logout" href="logout.php" target="_parent" title="Keluar">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </a>
                </div>
            <?php endif; ?>
        </div>
        <nav class="app-nav" aria-label="Menu utama">
            <div class="nav-scroll">
                <?php foreach ($nav_items as $item): ?>
                    <?php
                    $is_active = $mnatas == $item['id'] || ($item['id'] == 'home' && $mnatas == '');
                    ?>
                    <a class="<?= $is_active ? 'active' : '' ?>" href="index.php?mnid=<?= urlencode($item['id']) ?>" target="_parent">
                        <i class="bi <?= $item['icon'] ?>"></i>
                        <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </nav>
    </header>
    <script>
    (function () {
        function syncHeight() {
            if (!window.parent || window.parent === window) {
                return;
            }

            window.parent.postMessage({
                type: "app-header-height",
                height: document.documentElement.scrollHeight
            }, window.location.origin);
        }

        window.addEventListener("load", syncHeight);

        if (typeof ResizeObserver !== "undefined") {
            new ResizeObserver(syncHeight).observe(document.body);
        }
    })();
    </script>
</body>
</html>
