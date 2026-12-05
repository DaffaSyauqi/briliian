<?php
session_start();

if (!isset($_SESSION['str_user_id'])) {
    print "<center><br><hr width=\"80%\"><br> <img src=\"images/Icon_fail.png\">";
    print "<br><hr width=\"80%\"><br>You are not authorized, Please login first<br>\n";
    print "<a href=\"index.php\" target=\"_parent\">Back Login</a><hr width=\"80%\"></center>\n";
    exit;
}

$userid = $_SESSION['str_user_id'];
$type_user = $_SESSION['type_user'];
$is_admin = $type_user == "admin";

$sections = [];

if ($is_admin) {
    $sections[] = [
        "title" => "Sistem",
        "icon" => "bi-gear",
        "links" => [
            ["label" => "Admin Application", "href" => "admin_application.php", "icon" => "bi-window-stack"],
            ["label" => "Admin Company", "href" => "admin_company.php", "icon" => "bi-building"],
        ],
    ];
}

$sections[] = [
    "title" => "Referensi Akademik",
    "icon" => "bi-bank",
    "links" => [
        ["label" => "Jenjang Studi", "href" => "jenjang_studi.php", "icon" => "bi-layers"],
        ["label" => "Program Studi", "href" => "prodi.php", "icon" => "bi-mortarboard"],
        ["label" => "Fakultas", "href" => "fakultas.php", "icon" => "bi-buildings"],
        ["label" => "Universitas", "href" => "uni_admin.php", "icon" => "bi-bank2"],
        ["label" => "Pangkat Akademis", "href" => "admin_pangkat.php", "icon" => "bi-award"],
    ],
];

$userLinks = [
    ["label" => "Admin User", "href" => "admin_user.php", "icon" => "bi-person-gear"],
    ["label" => "Admin User Group", "href" => "admin_user_group.php", "icon" => "bi-people"],
    ["label" => "User Role", "href" => "user_role.php", "icon" => "bi-person-badge"],
];

if ($is_admin) {
    $userLinks[] = ["label" => "Admin Module", "href" => "admin_module.php", "icon" => "bi-boxes"];
    $userLinks[] = ["label" => "Admin Access Module", "href" => "admin_module_access.php", "icon" => "bi-shield-lock"];
}

$sections[] = [
    "title" => "Pengguna & Akses",
    "icon" => "bi-people",
    "links" => $userLinks,
];

if ($is_admin) {
    $sections[] = [
        "title" => "Data PPM",
        "icon" => "bi-folder2-open",
        "links" => [
            ["label" => "PPM", "href" => "ppm.php", "icon" => "bi-file-earmark-text"],
            ["label" => "PPM Anggota", "href" => "ppm_member.php", "icon" => "bi-person-plus"],
            ["label" => "PPM Mitra", "href" => "ppm_mitra.php", "icon" => "bi-handshake"],
            ["label" => "Assign Reviewer", "href" => "ppm_assign_reviewer.php", "icon" => "bi-clipboard-check"],
            ["label" => "PPM Review", "href" => "ppm_review.php", "icon" => "bi-search"],
            ["label" => "Luaran PPM", "href" => "luaran.php", "icon" => "bi-file-earmark-bar-graph"],
            ["label" => "Document PPM", "href" => "ppm_doc.php?asal=admin_menu.php", "icon" => "bi-folder-symlink"],
        ],
    ];
}

$referenceLinks = [
    ["label" => "Category", "href" => "admin_category.php", "icon" => "bi-tags"],
    ["label" => "Project", "href" => "admin_project.php", "icon" => "bi-diagram-3"],
    ["label" => "Pra-syarat", "href" => "prasyarat.php", "icon" => "bi-list-check"],
];

if ($is_admin) {
    $referenceLinks[] = ["label" => "Client Project", "href" => "admin_client.php", "icon" => "bi-briefcase"];
}

$sections[] = [
    "title" => "Skema & Persyaratan",
    "icon" => "bi-diagram-3",
    "links" => $referenceLinks,
];

if ($is_admin) {
    $sections[] = [
        "title" => "Data Pendukung",
        "icon" => "bi-database",
        "links" => [
            ["label" => "Religion", "href" => "admin_religion.php", "icon" => "bi-book"],
            ["label" => "Sex", "href" => "admin_sex.php", "icon" => "bi-gender-ambiguous"],
            ["label" => "Upload Mahasiswa", "href" => "file_upload_mahasiswa.php", "icon" => "bi-upload"],
            ["label" => "Upload Kalender Akademik", "href" => "file_upload_kalender.php", "icon" => "bi-calendar2-week"],
        ],
    ];
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrasi</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/app.css?v=20261205-14">
</head>
<body class="module-page">
    <main class="module-wrap">
        <header class="page-heading">
            <div class="page-heading__copy">
                <div class="eyebrow"><i class="bi bi-sliders"></i> Portal LPPM</div>
                <h1 class="page-title">Administrasi</h1>
                <p class="page-subtitle">Kelola data referensi, pengguna, dan konfigurasi sistem LPPM.</p>
            </div>
            <div class="page-actions">
                <span class="status-badge status-neutral"><i class="bi bi-person-check"></i> <?= htmlspecialchars($userid, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </header>

        <div class="admin-grid">
            <?php foreach ($sections as $section): ?>
                <section class="admin-card">
                    <div class="admin-card__header">
                        <span class="admin-card__icon"><i class="bi <?= htmlspecialchars($section['icon'], ENT_QUOTES, 'UTF-8') ?>"></i></span>
                        <h2 class="admin-card__title"><?= htmlspecialchars($section['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                    </div>
                    <div class="admin-card__list">
                        <?php foreach ($section['links'] as $link): ?>
                            <a class="admin-link" href="<?= htmlspecialchars($link['href'], ENT_QUOTES, 'UTF-8') ?>">
                                <span class="admin-link__icon"><i class="bi <?= htmlspecialchars($link['icon'], ENT_QUOTES, 'UTF-8') ?>"></i></span>
                                <span class="admin-link__label"><?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8') ?></span>
                                <i class="bi bi-arrow-right admin-link__arrow"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
