<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($baslik) ?> - AstroSpace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="assets/img/logo.png">
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/app.js" defer></script>
</head>
<body>
<!-- Logo ve çizimlerde kullanılan ortak renk geçişi -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
        <linearGradient id="grad-ana" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#8b5cf6"/>
            <stop offset="0.55" stop-color="#3b82f6"/>
            <stop offset="1" stop-color="#10d9a0"/>
        </linearGradient>
    </defs>
</svg>

<header class="ust-bar">
    <a href="index.php" class="logo">
        <?php if (file_exists("assets/img/logo.png")): ?>
            <img src="assets/img/logo.png" alt="" class="logo-isaret">
        <?php else: ?>
            <svg class="logo-isaret" viewBox="0 0 32 32" aria-hidden="true">
                <circle cx="16" cy="16" r="7.5" fill="url(#grad-ana)"/>
                <ellipse cx="16" cy="16" rx="14" ry="4.2" transform="rotate(-22 16 16)" fill="none" stroke="url(#grad-ana)" stroke-width="2"/>
                <circle cx="26.5" cy="7" r="1.4" fill="#10d9a0"/>
            </svg>
        <?php endif; ?>
        <span>Astro<b>Space</b></span>
    </a>
    <nav class="ust-menu">
        <?php if (isset($_SESSION["kullanici"])): ?>
            <span class="kullanici">
                <span class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr($_SESSION["kullanici"], 0, 1))) ?></span>
                <?= htmlspecialchars($_SESSION["kullanici"]) ?>
            </span>
            <a href="logout.php" class="ikon-buton" title="Çıkış yap" aria-label="Çıkış yap"><?= ikon("cikis") ?></a>
        <?php endif; ?>
    </nav>
</header>
<main class="kapsayici">
