<?php
$pageTitle = $pageTitle ?? "KenaKata BD";
$extraCss = $extraCss ?? [];
$extraJs = $extraJs ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= e(appUrl("assets/style.css")) ?>">
    <?php foreach ($extraCss as $cssFile) { ?>
        <link rel="stylesheet" href="<?= e($cssFile) ?>">
    <?php } ?>
    <script src="<?= e(appUrl("assets/validation.js")) ?>" defer></script>
    <?php foreach ($extraJs as $jsFile) { ?>
        <script src="<?= e($jsFile) ?>" defer></script>
    <?php } ?>
</head>
<body>
<nav class="kk-nav">
    <div class="kk-nav-left">
        <a class="kk-brand" href="<?= e(appUrl("Tanvir/index.php")) ?>">KenaKata BD</a>
        <a href="<?= e(appUrl("Tanvir/index.php")) ?>">Home</a>
        <a href="<?= e(appUrl("Abir/Products.php")) ?>">Shop</a>
        <a href="<?= e(appUrl("Sajid/index.php")) ?>">Cart (<?= e(cartCount()) ?>)</a>
        <a href="<?= e(appUrl("Siam/index.php")) ?>">Payment</a>
    </div>
    <div class="kk-nav-right">
        <?php if (isset($_SESSION["LoggedInId"])) { ?>
            <a href="<?= e(appUrl("View/wishlist.php")) ?>">Wishlist</a>
            <a href="<?= e(appUrl("View/profile.php")) ?>">Profile</a>
            <a href="<?= e(appUrl("View/dashboard.php")) ?>">
                <?= e($_SESSION["LoggedInUsername"]) ?> (Dashboard)
            </a>
            <form class="kk-inline" action="<?= e(appUrl("Controller/logout.php")) ?>" method="post">
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <button type="submit" class="kk-logout-btn">Logout</button>
            </form>
        <?php } else { ?>
            <a href="<?= e(appUrl("View/login.php")) ?>">Login</a>
            <a href="<?= e(appUrl("View/register.php")) ?>">Register</a>
        <?php } ?>
    </div>
</nav>
<main class="<?= e($mainClass ?? "kk-main") ?>">
