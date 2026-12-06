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
<?php

require __DIR__ . '/../app/bootstrap.php';

?>
<!DOCTYPE html>
<html lang="<?= e(current_lang()) ?>" dir="<?= e(text_dir()) ?>">
<head>
    <meta charset="UTF-8">
    <title><?= e(t('site_name')) ?></title>
</head>
<body>
    <h1><?= e(t('welcome_title')) ?></h1>
    <p><?= e(t('welcome_text')) ?></p>

    <p>
        زبان فعلی:
        <?= e(current_lang()) ?>
    </p>

    <a href="<?= e(lang_url(opposite_lang())) ?>">
        <?= e(t('switch_lang')) ?>
    </a>
</body>
</html>
