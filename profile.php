<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
require_once __DIR__ . "/../Model/User.php";

$user = getUserById((int) $_SESSION["LoggedInId"]);
if (!$user) {
    die("Account no longer exists. Log out and register again.");
}

$errors = $errors ?? [];
$pwErrors = $pwErrors ?? [];
$name = $name ?? $user["name"];
$email = $email ?? $user["email"];
$phone = $phone ?? $user["phone"];
$profileMessage = $_SESSION["ProfileMessage"] ?? "";
unset($_SESSION["ProfileMessage"]);

$pageTitle = "Edit Profile - KenaKata BD";
require __DIR__ . "/header.php";
?>
<h2>Edit My Profile</h2>
<?php if ($profileMessage !== "") { ?>
    <p class="success"><?= e($profileMessage) ?></p>
<?php } ?>
<?php if (!empty($errors["Form"])) { ?>
    <p class="error"><?= e($errors["Form"]) ?></p>
<?php } ?>

<form class="kk-form" action="<?= e(appUrl("Controller/profile_update.php")) ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="form_type" value="profile">

    <?php if ($user["avatar"] !== "") { ?>
        <p><img class="kk-thumb" src="<?= e(productImageUrl($user["avatar"])) ?>" alt="Profile photo"></p>
    <?php } ?>

    <label>Full Name *
        <input type="text" name="UserName" maxlength="100" value="<?= e($name) ?>" required>
    </label>
    <span class="error"><?= e($errors["UserName"] ?? "") ?></span>

    <label>Email *
        <input type="email" name="UserEmail" maxlength="254" value="<?= e($email) ?>" required>
    </label>
    <span class="error"><?= e($errors["UserEmail"] ?? "") ?></span>

    <label>Mobile (optional, 11 digits starting with 01)
        <input type="text" name="UserPhone" maxlength="11" value="<?= e($phone) ?>" placeholder="01XXXXXXXXX">
    </label>
    <span class="error"><?= e($errors["UserPhone"] ?? "") ?></span>

    <label>New Profile Photo (optional, JPG/PNG, max 2 MB)
        <input type="file" name="UserPhoto" accept="image/jpeg,image/png">
    </label>
    <span class="error"><?= e($errors["UserPhoto"] ?? "") ?></span>

    <button type="submit" class="kk-btn">Save Profile</button>
    <a class="kk-btn" href="<?= e(appUrl("View/dashboard.php")) ?>">Back to Dashboard</a>
</form>

<div class="kk-section">
    <h3>Change Password</h3>
    <?php if (!empty($pwErrors["Form"])) { ?>
        <p class="error"><?= e($pwErrors["Form"]) ?></p>
    <?php } ?>

    <form class="kk-form" action="<?= e(appUrl("Controller/profile_update.php")) ?>" method="post">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="form_type" value="password">

        <label>Current Password *
            <input type="password" name="CurrentPassword" maxlength="72" required>
        </label>
        <span class="error"><?= e($pwErrors["CurrentPassword"] ?? "") ?></span>

        <label>New Password * (at least 6 characters)
            <input type="password" name="NewPassword" maxlength="72" required>
        </label>
        <span class="error"><?= e($pwErrors["NewPassword"] ?? "") ?></span>

        <label>Confirm New Password *
            <input type="password" name="ConfirmPassword" maxlength="72" required>
        </label>
        <span class="error"><?= e($pwErrors["ConfirmPassword"] ?? "") ?></span>

        <button type="submit" class="kk-btn">Update Password</button>
    </form>
</div>
<?php require __DIR__ . "/footer.php"; ?>
