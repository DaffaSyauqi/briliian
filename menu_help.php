<?php
$help_links = [
    [
        "label" => "Panduan Penelitian",
        "href" => "document/pedoman_penelitian.pdf",
        "icon" => "bi-journal-text",
    ],
    [
        "label" => "Panduan PKM",
        "href" => "document/pedoman_pkm.pdf",
        "icon" => "bi-people",
    ],
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bantuan</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/app.css?v=20261205-14">
</head>
<body class="sidebar-page">
    <div class="sidebar-heading">Panduan</div>
    <nav class="sidebar-nav" aria-label="Menu bantuan">
        <?php foreach ($help_links as $link): ?>
            <a href="<?= htmlspecialchars($link['href'], ENT_QUOTES, 'UTF-8') ?>" target="mainContent">
                <i class="bi <?= htmlspecialchars($link['icon'], ENT_QUOTES, 'UTF-8') ?>"></i>
                <span><?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8') ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
</body>
</html>
