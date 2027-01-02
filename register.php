<?php
require_once __DIR__ . "/../auth.php";
$errors = $errors ?? [];
$userName = $userName ?? "";
$userUsername = $userUsername ?? "";
$userEmail = $userEmail ?? "";
$userPhone = $userPhone ?? "";
$pageTitle = "Register - KenaKata BD";
require __DIR__ . "/header.php";
?>
<h2>Create Account</h2>
<p>Fields marked * are required.</p>
<p class="error" id="jsErrors"></p>
<?php if (!empty($errors["Form"])) { ?>
    <p class="error"><?= e($errors["Form"]) ?></p>
<?php } ?>
<form class="kk-form" action="<?= e(appUrl("Controller/validate.php")) ?>" method="post"
    enctype="multipart/form-data" onsubmit="return validateRegisterForm()" novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <label>Full Name *
        <input type="text" id="UserName" name="UserName" maxlength="100" value="<?= e($userName) ?>">
    </label>
    <span class="error"><?= e($errors["UserName"] ?? "") ?></span>

    <label>Username *
        <input type="text" id="UserUsername" name="UserUsername" maxlength="50" value="<?= e($userUsername) ?>">
    </label>
    <span id="usernameMessage"></span>
    <span class="error"><?= e($errors["UserUsername"] ?? "") ?></span>

    <label>Email *
        <input type="email" id="UserEmail" name="UserEmail" maxlength="254" value="<?= e($userEmail) ?>">
    </label>
    <span class="error"><?= e($errors["UserEmail"] ?? "") ?></span>

    <label>Mobile (optional, 11 digits starting with 01)
        <input type="text" id="UserPhone" name="UserPhone" maxlength="11" value="<?= e($userPhone) ?>" placeholder="01XXXXXXXXX">
    </label>
    <span class="error"><?= e($errors["UserPhone"] ?? "") ?></span>

    <label>Password *
        <input type="password" id="UserPassword" name="UserPassword" maxlength="72">
    </label>
    <span class="error"><?= e($errors["UserPassword"] ?? "") ?></span>

    <label>Profile Photo (optional, JPG/PNG, max 2 MB)
        <input type="file" name="UserPhoto" accept="image/jpeg,image/png">
    </label>
    <span class="error"><?= e($errors["UserPhoto"] ?? "") ?></span>

    <button type="submit" class="kk-btn">Register</button>
    <p>Already have an account? <a href="<?= e(appUrl("View/login.php")) ?>">Login here</a>.</p>
</form>
<?php require __DIR__ . "/footer.php"; ?>
