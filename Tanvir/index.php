<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Product.php";

$categoriesResult = getAllCategories();
$bestsellersResult = getBestsellers(6);

$feedbackError = $_SESSION["FeedbackError"] ?? "";
$feedbackSuccess = $_SESSION["FeedbackSuccess"] ?? "";
$contactError = $_SESSION["ContactError"] ?? "";
$contactSuccess = $_SESSION["ContactSuccess"] ?? "";
unset($_SESSION["FeedbackError"], $_SESSION["FeedbackSuccess"],
      $_SESSION["ContactError"], $_SESSION["ContactSuccess"]);

$pageTitle = "KenaKata BD - Home";
$extraCss = [appUrl("Tanvir/styles.css")];
$mainClass = "kk-main-full";
require __DIR__ . "/../View/header.php";
?>

<div class="static">
    <marquee behavior="scroll" direction="left" scrollamount="5" onmouseover="this.stop()"
        onmouseout="this.start()">
        Free delivery in Dhaka over BDT 3,000 &nbsp;|&nbsp; Cash on delivery available &nbsp;|&nbsp; Order before 2
        PM for next-day delivery in Dhaka &nbsp;|&nbsp; 7-day easy returns &nbsp;|&nbsp; Pay with bKash, Nagad or
        card &nbsp;|&nbsp; New arrivals every week
    </marquee>
</div>

<div class="sticky" style="padding: 10px 20px; align-items: center; flex-wrap: wrap;">
    <div class="shopname">
        <div>
            <img src="https://cdn-icons-png.flaticon.com/512/9942/9942147.png" height="25" width="25" alt="Logo">
        </div>
        <h2>KenaKata BD</h2>
    </div>

    <div class="navlinks">
        <ul>
            <li><a href="#Categories">Categories</a></li>
            <li><a href="<?= e(appUrl("Abir/Products.php")) ?>">Shop</a></li>
            <li><a href="<?= e(appUrl("Siam/index.php")) ?>">Payment</a></li>
            <li><a href="<?= e(appUrl("Sajid/index.php")) ?>">Cart (<?= e(cartCount()) ?>)</a></li>
        </ul>
    </div>

    <form class="search" action="<?= e(appUrl("Abir/Products.php")) ?>" method="get">
        <input type="text" id="homeSearch" name="search" placeholder="Search Products" autocomplete="off">
        <button type="submit">Go</button>
        <div id="suggestions"></div>
    </form>
</div>

<div class="hero">
    <div class="herotext">
        <p>New arrivals every week</p>
        <h1>Shop smart. Pay on delivery</h1>
        <p>Electronics, shoes and everyday gadgets from trusted brands.
            Order before 2 PM for next-day delivery in Dhaka.</p>
        <a href="<?= e(appUrl("Abir/Products.php")) ?>"><button type="button">Shop Now</button></a>
        <a href="#Categories"><button type="button">Browse categories</button></a>
    </div>
    <div class="heroimage">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS5rvS5ZXz0_tq6XmUEfIyQSN3Q8OwW-XYhcOmOMcsI1cUNEZQRWhEbjP1p&s=10"
            height="300" width="350" alt="KenaKata BD Featured">
    </div>
</div>

<div class="catagoty" id="Categories">
    <h2>Shop by category</h2>
    <p>Pick a category to see what is fresh today.</p>

    <div class="products">
        <?php while ($cat = $categoriesResult->fetch_assoc()) { ?>
            <a class="single_product" style="text-decoration:none;color:inherit;"
               href="<?= e(appUrl("Abir/Products.php?category=" . $cat["id"])) ?>">
                <img src="<?= e($cat["image_url"]) ?>" height="250" width="350" alt="<?= e($cat["name"]) ?>">
                <p class="catagorytext"><?= e($cat["name"]) ?></p>
            </a>
        <?php } ?>
    </div>
</div>

<div class="bestseller" id="popular">
    <h2>Best sellers this week</h2>
    <p>Prices in BDT. Limited stock on new items.</p>
    <div class="bestseller_product">
        <?php while ($p = $bestsellersResult->fetch_assoc()) { ?>
            <a class="single_product" style="text-decoration:none;color:inherit;"
               href="<?= e(appUrl("Tanvir/product.php?id=" . rawurlencode($p["slug"]))) ?>">
                <img src="<?= e(productImageUrl($p["image"])) ?>" height="250" width="350" alt="<?= e($p["name"]) ?>">
                <p><?= e($p["category_name"]) ?></p>
                <h3><?= e($p["name"]) ?></h3>
                <p><?= e($p["rating_text"]) ?></p>
                <p>BDT <?= e(number_format((float) $p["price"], 0)) ?>
                    <?php if ($p["old_price"] !== null && (float) $p["old_price"] > (float) $p["price"]) { ?>
                        &nbsp; <del>BDT <?= e(number_format((float) $p["old_price"], 0)) ?></del>
                    <?php } ?>
                </p>
            </a>
        <?php } ?>
    </div>
</div>

<div class="whyus">
    <h2>Why shop with us</h2>
    <div>
        <p><b>Original products</b></p>
        <p>Every item is checked before it ships, with a warranty on electronics.</p>
    </div>
    <div>
        <p><b>7-day returns</b></p>
        <p>Wrong size or faulty item? Return it within 7 days.</p>
        <p>Refunds are paid to your bKash or card.</p>
    </div>
    <div>
        <p><b>Pay your way</b></p>
        <p>Pay with bKash, Nagad, card or cash on delivery.</p>
    </div>
</div>

<div class="time" id="delivery">
    <table border="1">
        <tr><th>Area</th><th>Time</th><th>Cost</th></tr>
        <tr><td>Dhaka city</td><td>1 to 2 days</td><td>BDT 60</td></tr>
        <tr><td>Chattogram</td><td>2 to 3 days</td><td>BDT 100</td></tr>
        <tr><td>Rest of Bangladesh</td><td>3 to 5 days</td><td>BDT 130</td></tr>
    </table>
</div>

<div class="feedback" id="feedback-section">
    <h3>Enter your feedback</h3>
    <?php if ($feedbackError !== "") { ?>
        <p style="color:#ffd2d2;font-weight:bold;"><?= e($feedbackError) ?></p>
    <?php } ?>
    <?php if ($feedbackSuccess !== "") { ?>
        <p style="color:#b9ffcf;font-weight:bold;"><?= e($feedbackSuccess) ?></p>
    <?php } ?>
    <form action="<?= e(appUrl("Controller/submit_feedback.php")) ?>" method="post">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <textarea id="feedback" name="feedback" rows="4" cols="50" maxlength="500"
            placeholder="Share your experience with us" required></textarea>
        <textarea id="location" name="location" rows="2" cols="50" maxlength="100"
            placeholder="Enter your location" required></textarea>
        <button type="submit">Submit Feedback</button>
    </form>
</div>

<div class="massege" id="contact">
    <div class="msgtext">
        <h2>Send us a message</h2>
        <p>We reply within one working day.</p>
        <?php if ($contactError !== "") { ?>
            <p class="error"><?= e($contactError) ?></p>
        <?php } ?>
        <?php if ($contactSuccess !== "") { ?>
            <p class="success"><?= e($contactSuccess) ?></p>
        <?php } ?>
    </div>

    <form class="textbox" action="<?= e(appUrl("Controller/submit_message.php")) ?>" method="post">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <label for="c_name">Enter Name</label>
        <input type="text" id="c_name" name="name" maxlength="100" placeholder="Enter your Name" required>
        <label for="c_email">Enter Email</label>
        <input type="email" id="c_email" name="email" maxlength="254" placeholder="Enter email address" required>
        <label for="c_topic">Topic</label>
        <select id="c_topic" name="topic" required>
            <option value="">Select a topic</option>
            <option value="myorder">My order</option>
            <option value="delivery">Delivery</option>
            <option value="issue">Issue</option>
            <option value="other">Something else</option>
        </select>
        <label for="c_message">Message</label>
        <textarea id="c_message" name="message" rows="4" cols="50" maxlength="1000"
            placeholder="Type your message here" required></textarea>
        <button type="submit">Send</button>
    </form>
</div>

<script>
(function () {
    let input = document.getElementById("homeSearch");
    let box = document.getElementById("suggestions");
    if (!input || !box) return;
    let timer;
    let requestNumber = 0;

    input.addEventListener("input", function () {
        let keyword = input.value.trim();
        let current = ++requestNumber;
        clearTimeout(timer);
        box.textContent = "";
        if (keyword === "") {
            box.style.display = "none";
            return;
        }
        timer = setTimeout(function () {
            let xhr = new XMLHttpRequest();
            xhr.open("GET", <?= json_encode(appUrl("Controller/search_products.php?search=")) ?> + encodeURIComponent(keyword), true);
            xhr.onload = function () {
                if (current !== requestNumber || xhr.status !== 200) return;
                let items;
                try { items = JSON.parse(xhr.responseText); } catch (e) { return; }
                box.textContent = "";
                if (!items.length) {
                    let none = document.createElement("div");
                    none.className = "no-result";
                    none.textContent = "No product found";
                    box.appendChild(none);
                } else {
                    for (let p of items) {
                        let row = document.createElement("a");
                        row.className = "suggestion";
                        row.style.textDecoration = "none";
                        row.href = <?= json_encode(appUrl("Tanvir/product.php?id=")) ?> + encodeURIComponent(p.slug);
                        if (p.image) {
                            let img = document.createElement("img");
                            img.src = p.image;
                            img.alt = p.name;
                            row.appendChild(img);
                        }
                        let info = document.createElement("div");
                        let title = document.createElement("p");
                        title.textContent = p.name;
                        let price = document.createElement("small");
                        price.textContent = "BDT " + Number(p.price).toLocaleString();
                        info.appendChild(title);
                        info.appendChild(price);
                        row.appendChild(info);
                        box.appendChild(row);
                    }
                }
                box.style.display = "block";
            };
            xhr.send();
        }, 200);
    });

    document.addEventListener("click", function (event) {
        if (!event.target.closest(".search")) {
            box.style.display = "none";
        }
    });
})();
</script>

<?php require __DIR__ . "/../View/footer.php"; ?>
