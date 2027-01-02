<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
require_once __DIR__ . "/../Model/User.php";
require_once __DIR__ . "/../Model/Product.php";
require_once __DIR__ . "/../Model/Order.php";
require_once __DIR__ . "/../Model/Message.php";

$isAdmin = ($_SESSION["Role"] ?? "") === "admin";
$message = $_SESSION["DashboardMessage"] ?? "";
unset($_SESSION["DashboardMessage"]);

if ($isAdmin) {
    $search = textInput($_GET, "search");
    $productsResult = getProducts($search, 0);
    $ordersResult = getAllOrders();
    $feedbackResult = getAllFeedback();
    $messagesResult = getAllContactMessages();
    $customersResult = getAllCustomers();
} else {
    $user = getUserById($_SESSION["LoggedInId"]);
    if (!$user) {
        die("Account no longer exists. Log out and register again.");
    }
    $myOrdersResult = getOrdersByUser($_SESSION["LoggedInId"]);
}

$pageTitle = "Dashboard - KenaKata BD";
require __DIR__ . "/header.php";
?>
<h2>Welcome, <?= e($_SESSION["LoggedInUsername"]) ?></h2>
<?php if ($message !== "") { ?>
    <p class="success"><?= e($message) ?></p>
<?php } ?>

<?php if ($isAdmin) { ?>
    <div class="kk-section">
        <h3>Manage Products</h3>
        <p><a class="kk-btn" href="<?= e(appUrl("View/product_form.php")) ?>">+ Add New Product</a></p>
        <form action="<?= e(appUrl("View/dashboard.php")) ?>" method="get">
            <label>Search products by name or category:
                <input type="text" id="LiveProductSearch" name="search" maxlength="100" value="<?= e($search) ?>">
            </label>
            <button type="submit" class="kk-btn kk-btn-small">Search</button>
            <a class="kk-btn kk-btn-small" href="<?= e(appUrl("View/dashboard.php")) ?>">Show all</a>
        </form>
        <div id="liveResults" aria-live="polite"></div>

        <div class="kk-table-wrap">
            <table class="kk-table">
                <tr>
                    <th>ID</th><th>Image</th><th>Name</th><th>Category</th>
                    <th>Price (BDT)</th><th>Stock</th><th>Bestseller</th><th>Actions</th>
                </tr>
                <?php while ($row = $productsResult->fetch_assoc()) {
                    $imgUrl = productImageUrl($row["image"]);
                ?>
                    <tr>
                        <td><?= e($row["id"]) ?></td>
                        <td>
                            <?php if ($imgUrl !== "") { ?>
                                <img class="kk-thumb" src="<?= e($imgUrl) ?>" alt="<?= e($row["name"]) ?>">
                            <?php } else { ?>
                                —
                            <?php } ?>
                        </td>
                        <td><?= e($row["name"]) ?></td>
                        <td><?= e($row["category_name"]) ?></td>
                        <td><?= e(number_format((float) $row["price"], 2)) ?></td>
                        <td><?= e($row["stock"]) ?></td>
                        <td><?= $row["is_bestseller"] ? "Yes" : "No" ?></td>
                        <td>
                            <a href="<?= e(appUrl("View/product_form.php?id=" . $row["id"])) ?>">Edit</a>
                            <form class="inline" action="<?= e(appUrl("Controller/product_delete.php")) ?>"
                                method="post" onsubmit="return confirm('Delete this product?')">
                                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="id" value="<?= e($row["id"]) ?>">
                                <button type="submit" class="kk-btn kk-btn-danger kk-btn-small">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>

    <div class="kk-section">
        <h3>Customer Orders</h3>
        <div class="kk-table-wrap">
            <table class="kk-table">
                <tr>
                    <th>Order #</th><th>Customer</th><th>Phone / Division</th>
                    <th>Payment</th><th>Total (BDT)</th><th>Status</th><th>Update</th>
                </tr>
                <?php while ($ord = $ordersResult->fetch_assoc()) { ?>
                    <tr>
                        <td>#<?= e($ord["id"]) ?></td>
                        <td><?= e($ord["full_name"]) ?><br><small>(<?= e($ord["username"]) ?>)</small></td>
                        <td><?= e($ord["phone"]) ?><br><small><?= e($ord["division"]) ?></small></td>
                        <td>
                            <?= e(strtoupper($ord["payment_method"])) ?>
                            <?php if ($ord["trx_id"] !== "") { ?>
                                <br><small>Trx: <?= e($ord["trx_id"]) ?></small>
                            <?php } elseif ($ord["card_last4"] !== "") { ?>
                                <br><small>Card ****<?= e($ord["card_last4"]) ?></small>
                            <?php } ?>
                        </td>
                        <td><?= e(number_format((float) $ord["total"], 2)) ?></td>
                        <td><span class="kk-status"><?= e($ord["status"]) ?></span></td>
                        <td>
                            <form class="inline" action="<?= e(appUrl("Controller/order_status.php")) ?>" method="post">
                                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="id" value="<?= e($ord["id"]) ?>">
                                <select name="status">
                                    <?php foreach (["pending", "confirmed", "delivered", "cancelled"] as $st) { ?>
                                        <option value="<?= e($st) ?>" <?php if ($ord["status"] === $st) echo "selected"; ?>>
                                            <?= e(ucfirst($st)) ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <button type="submit" class="kk-btn kk-btn-small">Save</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>

    <div class="kk-section">
        <h3>Registered Customers</h3>
        <div class="kk-table-wrap">
            <table class="kk-table">
                <tr><th>ID</th><th>Name</th><th>Username</th><th>Email</th><th>Phone</th><th>Joined</th></tr>
                <?php while ($cust = $customersResult->fetch_assoc()) { ?>
                    <tr>
                        <td><?= e($cust["id"]) ?></td>
                        <td><?= e($cust["name"]) ?></td>
                        <td><?= e($cust["username"]) ?></td>
                        <td><?= e($cust["email"]) ?></td>
                        <td><?= e($cust["phone"] ?: "—") ?></td>
                        <td><?= e($cust["created_at"]) ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>

    <div class="kk-section">
        <h3>Contact Messages</h3>
        <div class="kk-table-wrap">
            <table class="kk-table">
                <tr><th>ID</th><th>Name</th><th>Email</th><th>Topic</th><th>Message</th><th>Date</th></tr>
                <?php while ($msg = $messagesResult->fetch_assoc()) { ?>
                    <tr>
                        <td><?= e($msg["id"]) ?></td>
                        <td><?= e($msg["name"]) ?></td>
                        <td><?= e($msg["email"]) ?></td>
                        <td><?= e($msg["topic"]) ?></td>
                        <td><?= e($msg["message"]) ?></td>
                        <td><?= e($msg["created_at"]) ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>

    <div class="kk-section">
        <h3>Customer Feedback</h3>
        <div class="kk-table-wrap">
            <table class="kk-table">
                <tr><th>ID</th><th>User</th><th>Location</th><th>Feedback</th><th>Date</th></tr>
                <?php while ($fb = $feedbackResult->fetch_assoc()) { ?>
                    <tr>
                        <td><?= e($fb["id"]) ?></td>
                        <td><?= e($fb["username"] ?: "Guest") ?></td>
                        <td><?= e($fb["location"]) ?></td>
                        <td><?= e($fb["message"]) ?></td>
                        <td><?= e($fb["created_at"]) ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
<?php } else { ?>
    <div class="kk-section">
        <h3>My Profile</h3>
        <?php if ($user["avatar"] !== "") { ?>
            <p><img class="kk-thumb" src="<?= e(productImageUrl($user["avatar"])) ?>" alt="Profile photo"></p>
        <?php } ?>
        <p><strong>Name:</strong> <?= e($user["name"]) ?></p>
        <p><strong>Username:</strong> <?= e($user["username"]) ?></p>
        <p><strong>Email:</strong> <?= e($user["email"]) ?></p>
        <p><strong>Mobile:</strong> <?= e($user["phone"] ?: "Not provided") ?></p>
        <p>
            <a class="kk-btn kk-btn-small" href="<?= e(appUrl("View/profile.php")) ?>">Edit Profile / Change Password</a>
            <a class="kk-btn kk-btn-small" href="<?= e(appUrl("View/wishlist.php")) ?>">My Wishlist</a>
        </p>
    </div>

    <div class="kk-section">
        <h3>My Orders</h3>
        <div class="kk-table-wrap">
            <table class="kk-table">
                <tr><th>Order #</th><th>Items</th><th>Payment</th><th>Total (BDT)</th><th>Status</th><th>Date</th></tr>
                <?php
                $hasOrders = false;
                while ($ord = $myOrdersResult->fetch_assoc()) {
                    $hasOrders = true;
                    $items = getOrderItems((int) $ord["id"]);
                ?>
                    <tr>
                        <td>#<?= e($ord["id"]) ?></td>
                        <td>
                            <?php foreach ($items as $it) { ?>
                                <div><?= e($it["product_name"]) ?> x <?= e($it["quantity"]) ?> (<?= e(number_format((float) $it["unit_price"], 0)) ?> Tk)</div>
                            <?php } ?>
                        </td>
                        <td><?= e(strtoupper($ord["payment_method"])) ?></td>
                        <td><?= e(number_format((float) $ord["total"], 2)) ?></td>
                        <td><span class="kk-status"><?= e($ord["status"]) ?></span></td>
                        <td><?= e($ord["created_at"]) ?></td>
                    </tr>
                <?php } ?>
                <?php if (!$hasOrders) { ?>
                    <tr><td colspan="6">You have not placed any orders yet. <a href="<?= e(appUrl("Abir/Products.php")) ?>">Browse products</a>.</td></tr>
                <?php } ?>
            </table>
        </div>
    </div>
<?php } ?>
<?php require __DIR__ . "/footer.php"; ?>
