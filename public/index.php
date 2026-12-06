<?php

$siteName = 'وبلاگ شخصی من';

?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($siteName) ?></title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container">
        <a class="logo" href="index.php">
            <?= htmlspecialchars($siteName) ?>
        </a>

        <button class="menu-button" id="menuButton" type="button">
            منو
        </button>

        <nav class="main-navigation" id="mainNavigation">
            <a href="index.php">خانه</a>
            <a href="about.php">درباره من</a>
            <a href="login.php">ورود</a>
            <a href="register.php">ثبت‌نام</a>
        </nav>
    </div>
</header>

<main class="container main-content">
    <section class="hero">
        <p class="eyebrow">اولین پروژه PHP من</p>
        <h1>به وبلاگ من خوش آمدید</h1>
        <p>
            این وبلاگ با HTML، CSS، JavaScript، PHP و MySQL ساخته می‌شود.
        </p>
    </section>
</main>

<script src="assets/js/main.js"></script>
</body>
</html>
