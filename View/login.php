<?php
require_once __DIR__ . "/../auth.php";
if (isset($_SESSION["LoggedInId"])) {
    header("Location: " . appUrl("View/dashboard.php"));
    exit;
}
$loginError = $_SESSION["LoginError"] ?? "";
$loginMessage = $_SESSION["LoginMessage"] ?? "";
$loginUsername = $_SESSION["LoginUsername"] ?? textInput($_COOKIE, "RememberedUsername");
unset($_SESSION["LoginError"], $_SESSION["LoginMessage"], $_SESSION["LoginUsername"]);
$pageTitle = "Login - KenaKata BD";
require __DIR__ . "/header.php";
?>
<h2>Login</h2>
<?php if ($loginError !== "") { ?>
    <p class="error"><?= e($loginError) ?></p>
<?php } ?>
<?php if ($loginMessage !== "") { ?>
    <p class="success"><?= e($loginMessage) ?></p>
<?php } ?>
<form class="kk-form" action="<?= e(appUrl("Controller/loginValidation.php")) ?>" method="post">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <label>Username
        <input type="text" name="UserUsername" maxlength="50" value="<?= e($loginUsername) ?>" required>
    </label>

    <label>Password
        <input type="password" name="UserPassword" maxlength="72" required>
    </label>

    <label class="inline">
        <input type="checkbox" name="RememberUsername" value="yes"
            <?php if ($loginUsername !== "" && isset($_COOKIE["RememberedUsername"])) echo "checked"; ?>>
        Remember my username
    </label>
    <br>
    <button type="submit" class="kk-btn">Login</button>
    <p>New to KenaKata BD? <a href="<?= e(appUrl("View/register.php")) ?>">Create an account</a>.</p>
</form>
<?php require __DIR__ . "/footer.php"; ?>
