function validateRegisterForm() {
    let name = document.getElementById("UserName").value.trim();
    let username = document.getElementById("UserUsername").value.trim();
    let email = document.getElementById("UserEmail").value.trim();
    let phone = document.getElementById("UserPhone").value.trim();
    let password = document.getElementById("UserPassword").value;
    let errors = [];

    if (name === "") errors.push("Name is required.");
    if (!/^[A-Za-z0-9_]{3,50}$/.test(username)) errors.push("Username must be 3-50 letters, numbers or underscores.");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push("Enter a valid email address.");
    if (phone !== "" && !/^01[0-9]{9}$/.test(phone)) errors.push("Mobile must be 11 digits starting with 01.");
    if (password.length < 6) errors.push("Use at least 6 password characters.");

    document.getElementById("jsErrors").textContent = errors.join(" ");
    return errors.length === 0;
}

function requestJSON(url, onSuccess, onError) {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", url, true);
    xhr.onload = function () {
        if (xhr.status !== 200) { onError(); return; }
        let data;
        try { data = JSON.parse(xhr.responseText); }
        catch (err) { onError(); return; }
        onSuccess(data);
    };
    xhr.onerror = onError;
    xhr.send();
}

let regUsername = document.getElementById("UserUsername");
if (regUsername) {
    let msg = document.getElementById("usernameMessage");
    let requestNumber = 0;
    regUsername.addEventListener("input", function () {
        requestNumber++;
        msg.textContent = "";
        msg.style.color = "";
    });
    regUsername.addEventListener("blur", function () {
        let value = regUsername.value.trim();
        let current = ++requestNumber;
        if (value === "" || value.length < 3) return;
        requestJSON("../Controller/check_username.php?value=" + encodeURIComponent(value),
            function (data) {
                if (current !== requestNumber) return;
                msg.textContent = data.exists ? "Already taken." : "Available.";
                msg.style.color = data.exists ? "#b00020" : "#0a6e31";
            },
            function () {
                if (current === requestNumber) {
                    msg.textContent = "Could not check username.";
                    msg.style.color = "#b00020";
                }
            }
        );
    });
}

let adminSearch = document.getElementById("LiveProductSearch");
if (adminSearch) {
    let results = document.getElementById("liveResults");
    let timer;
    let requestNumber = 0;
    adminSearch.addEventListener("input", function () {
        let value = adminSearch.value.trim();
        let current = ++requestNumber;
        clearTimeout(timer);
        results.textContent = "";
        if (value === "") return;
        timer = setTimeout(function () {
            requestJSON("../Controller/search_products.php?search=" + encodeURIComponent(value),
                function (products) {
                    if (current !== requestNumber) return;
                    results.textContent = products.length ? "Live matches:" : "No matches.";
                    for (let p of products) {
                        let item = document.createElement("p");
                        let link = document.createElement("a");
                        link.href = "../View/product_form.php?id=" + encodeURIComponent(p.id);
                        link.textContent = p.name + " (BDT " + Number(p.price).toLocaleString() + ")";
                        item.appendChild(link);
                        results.appendChild(item);
                    }
                },
                function () {
                    if (current === requestNumber) results.textContent = "Search failed.";
                }
            );
        }, 250);
    });
}
