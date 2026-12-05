<?php
session_start();

$masuk1 = $_POST['masuk1'] ?? '';
$userpass = $_POST['userpass'] ?? '';
$userid = $_POST['userid'] ?? '';
$eventid = $_POST['eventid'] ?? '';
$place2 = $_REQUEST['place2'] ?? '';
$mnatas = $_REQUEST['mnid'] ?? '';

$desc = "Main menu";

require_once "config/db_function.php";
require_once "include_function.php";

$conn = db_function();
$version = get_application_version($conn);
$judulprg = get_application_name($conn);
$logo = get_application_logo($conn);
$app_description = get_application_description($conn);

$is_logged_in = !empty($_SESSION['str_user_id']);
$login_error = false;
$just_logged_in = false;
$prog_kiri = "";
$prog_page = "home_menu.php";

if ($masuk1 == "Pilih") {
    $_SESSION['place2'] = $place2;
}

if (!$is_logged_in && $masuk1 == "Login") {
    if ($userid == "admin") {
        $cmd_sql = sprintf(
            "select * from user where userid='%s' AND user_password='%s' AND user_status='active'",
            mysqli_real_escape_string($conn, $userid),
            mysqli_real_escape_string($conn, $userpass)
        );
    } else {
        $encrypt_pass = md5($userpass);
        $cmd_sql = sprintf(
            "select * from user where userid='%s' AND user_password='%s' AND user_status='active'",
            mysqli_real_escape_string($conn, $userid),
            mysqli_real_escape_string($conn, $encrypt_pass)
        );
    }

    if ($hasil = $conn->query($cmd_sql)) {
        if ($data = $hasil->fetch_assoc()) {
            $_SESSION['str_user_id'] = $userid;
            $_SESSION['encrypt_pass'] = md5($userpass);
            $_SESSION['type_user'] = $data['user_type'];
            $_SESSION['user_source_id'] = $data['user_source_id'];
            $_SESSION['nama_agent'] = $data['user_name'];
            $is_logged_in = true;
            $just_logged_in = true;
        } else {
            $login_error = true;
        }
    } else {
        $login_error = true;
    }
}

if ($is_logged_in) {
    $userid2 = $_SESSION['str_user_id'];
    $type_user = $_SESSION['type_user'];
    $nama = $_SESSION['nama_agent'];
    $user_source_id = $_SESSION['user_source_id'];
    $place2 = $_SESSION['place2'] ?? '';

    switch ($mnatas) {
        case "home":
            $prog_page = "home_menu.php";
            break;
        case "project":
            $prog_page = "admin_project.php";
            break;
        case "usulan":
            $prog_page = "ppm.php";
            break;
        case "proposal":
            $prog_page = "ppm_assign_reviewer.php";
            break;
        case "report":
            $prog_page = "ppm_report.php";
            break;
        case "tugasakhir":
            $prog_page = "tugas_akhir.php";
            $prog_kiri = "menu_ta.php";
            break;
        case "request":
            $prog_page = "request_ta.php";
            break;
        case "jadwal":
            $prog_page = "sidang_sta.php";
            break;
        case "monitor":
            $prog_page = "monitoring.php";
            break;
        case "review":
            $prog_page = "ppm_review.php";
            break;
        case "history":
            $prog_page = "history_tugas_akhir.php";
            break;
        case "bimbingan":
            $prog_page = "bimbingan.php";
            break;
        case "surat-surat":
            $prog_page = "create_surat.php?filter=$_REQUEST[filter]&proc=$_REQUEST[proc]&asal=$_REQUEST[asal]";
            break;
        case "dosen":
            $prog_page = "dosen.php";
            break;
        case "kalender":
            $prog_page = $kalender;
            break;
        case "mahasiswa":
            $prog_page = "mhs_nim.php";
            break;
        case "help":
            $prog_page = $just_logged_in ? "document/help.pdf" : "document/pedoman_penelitian.pdf";
            $prog_kiri = $just_logged_in ? "" : "menu_help.php";
            break;
        case "news":
            $prog_page = "pengumuman.php?proc=publish";
            break;
        case "admin":
            $prog_page = "admin_menu.php";
            break;
        case "about":
            $prog_page = "about_program.php";
            break;
        case "kurikulum":
            $prog_page = "mata_kuliah.php";
            break;
        default:
            $prog_page = "home_menu.php";
    }
}

$module_meta = [
    "home" => ["Beranda", "Ringkasan aktivitas dan akses cepat ke modul LPPM.", "bi-house-door"],
    "dosen" => ["Dosen", "Kelola profil, jabatan, dan data dosen.", "bi-person-badge"],
    "project" => ["Skema", "Kelola skema penelitian dan pengabdian.", "bi-diagram-3"],
    "usulan" => ["Usulan", "Pantau dan kelola usulan penelitian.", "bi-file-earmark-text"],
    "proposal" => ["Proposal", "Penetapan reviewer dan status proposal.", "bi-clipboard-check"],
    "review" => ["Review", "Kelola penugasan dan hasil review.", "bi-search"],
    "report" => ["Laporan", "Lihat dan unduh laporan kegiatan.", "bi-bar-chart"],
    "tugasakhir" => ["Tugas Akhir", "Kelola data tugas akhir mahasiswa.", "bi-mortarboard"],
    "request" => ["Permohonan TA", "Kelola permohonan tugas akhir.", "bi-envelope-paper"],
    "jadwal" => ["Jadwal Sidang", "Pantau jadwal sidang tugas akhir.", "bi-calendar-event"],
    "monitor" => ["Monitoring", "Pantau progres kegiatan penelitian.", "bi-activity"],
    "history" => ["Riwayat TA", "Lihat riwayat tugas akhir.", "bi-clock-history"],
    "bimbingan" => ["Bimbingan", "Kelola bimbingan tugas akhir.", "bi-people"],
    "surat-surat" => ["Surat", "Kelola surat dan dokumen pendukung.", "bi-envelope"],
    "kalender" => ["Kalender", "Lihat agenda dan jadwal kegiatan.", "bi-calendar3"],
    "mahasiswa" => ["Mahasiswa", "Kelola data mahasiswa.", "bi-person-vcard"],
    "help" => ["Bantuan", "Panduan penggunaan sistem LPPM.", "bi-question-circle"],
    "news" => ["Pengumuman", "Informasi dan pengumuman terbaru.", "bi-megaphone"],
    "admin" => ["Administrasi", "Kelola data referensi dan pengguna sistem.", "bi-sliders"],
    "about" => ["Tentang Aplikasi", "Informasi aplikasi dan akun pengguna.", "bi-info-circle"],
    "kurikulum" => ["Kurikulum", "Kelola data kurikulum program studi.", "bi-journal-bookmark"],
];
$current_module = $mnatas !== "" ? $mnatas : "home";
$current_meta = $module_meta[$current_module] ?? ["Portal LPPM", "Ruang kerja penelitian dan pengabdian kampus.", "bi-grid"];
$page_title = $current_meta[0];
$page_subtitle = $current_meta[1];
$page_icon = $current_meta[2];

$campus_logo = "images/ypkp3.png";
$app_logo = "images/cropped-LPPM.png";
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= htmlspecialchars($judulprg, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/app.css?v=20261205-14">
    <link rel="stylesheet" href="assets/css/legacy-module.css?v=20261205-14">
</head>
<body class="<?= $is_logged_in ? 'app-body' : 'login-page' ?>">
<?php if (!$is_logged_in): ?>
    <main class="login-shell">
        <section class="login-intro">
            <div class="login-intro__inner">
                <div class="login-logo-row">
                    <img src="<?= $campus_logo ?>" alt="Universitas Sangga Buana">
                    <span class="login-logo-divider"></span>
                    <img src="<?= $app_logo ?>" alt="LPPM Universitas Sangga Buana">
                </div>
                <h1>Ruang kerja penelitian dan pengabdian kampus.</h1>
                <p><?= htmlspecialchars($app_description, ENT_QUOTES, 'UTF-8') ?>. Kelola usulan, review, monitoring, dan laporan dalam satu sistem terpadu.</p>
                <div class="login-intro__meta">
                    <span><i class="bi bi-shield-check"></i> Akses terautentikasi</span>
                    <span><i class="bi bi-journal-text"></i> Data penelitian terpadu</span>
                    <span><i class="bi bi-patch-check"></i> Versi <?= htmlspecialchars($version, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </div>
        </section>
        <section class="login-card-wrap">
            <div class="login-card">
                <div class="login-card__eyebrow">Portal LPPM</div>
                <h2>Masuk ke akun Anda</h2>
                <p class="login-card__subtitle">Gunakan User ID dan password yang terdaftar.</p>
                <?php if ($login_error): ?>
                    <div class="alert alert-danger py-2 px-3 small" role="alert">
                        User ID atau password tidak sesuai. Silakan coba lagi.
                    </div>
                <?php endif; ?>
                <form action="<?= htmlspecialchars($_SERVER['PHP_SELF'] ?? '', ENT_QUOTES, 'UTF-8') ?>" method="post" name="log">
                    <div class="mb-3">
                        <label class="form-label" for="userid">User ID</label>
                        <div class="login-input-group">
                            <i class="bi bi-person"></i>
                            <input class="form-control" type="text" id="userid" name="userid" value="<?= htmlspecialchars($userid, ENT_QUOTES, 'UTF-8') ?>" autocomplete="username" required autofocus>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="userpass">Password</label>
                        <div class="login-input-group">
                            <i class="bi bi-lock"></i>
                            <input class="form-control" type="password" id="userpass" name="userpass" autocomplete="current-password" required>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100 btn-icon" type="submit" name="masuk1" value="Login">
                        Masuk <i class="bi bi-arrow-right"></i>
                    </button>
                </form>
                <div class="login-footer">
                    &copy; <?= date('Y') ?> <?= htmlspecialchars($judulprg, ENT_QUOTES, 'UTF-8') ?>
                </div>
            </div>
        </section>
    </main>
<?php else: ?>
    <div class="app-shell">
        <iframe class="app-header-frame" id="appHeader" src="menu_atas.php?mnatas=<?= urlencode($mnatas) ?>" title="Header aplikasi"></iframe>
        <div class="app-content">
            <?php if ($prog_kiri !== ""): ?>
                <iframe class="app-sidebar-frame" src="<?= htmlspecialchars($prog_kiri, ENT_QUOTES, 'UTF-8') ?>" title="Menu modul"></iframe>
            <?php endif; ?>
            <iframe class="app-main-frame" data-app-main data-page-title="<?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?>" data-page-subtitle="<?= htmlspecialchars($page_subtitle, ENT_QUOTES, 'UTF-8') ?>" data-page-icon="<?= htmlspecialchars($page_icon, ENT_QUOTES, 'UTF-8') ?>" name="mainContent" src="<?= htmlspecialchars($prog_page, ENT_QUOTES, 'UTF-8') ?>" title="Konten aplikasi"></iframe>
        </div>
        <iframe class="app-footer-frame" src="menu_footer.php" title="Footer aplikasi"></iframe>
    </div>

    <div class="modal fade app-modal" id="appFormModal" tabindex="-1" aria-labelledby="appFormModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable modal-fullscreen-lg-down">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title" id="appFormModalTitle">Form</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <iframe class="app-modal-frame" id="appFormFrame" name="appFormFrame" src="about:blank" title="Form aplikasi"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js?v=20261205-14"></script>
<?php endif; ?>
</body>
</html>
