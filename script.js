function showSuggestions() {
    let keyword = document.getElementById("search").value.trim().toLowerCase();
    let box = document.getElementById("suggestions");
    let html = "";

    if (keyword === "") {
        hideSuggestions();
        return;
    }

    for (let i = 0; i < products.length; i++) {
        let name = products[i].name.toLowerCase();
        let category = products[i].category.toLowerCase();

        if (name.includes(keyword) || category.includes(keyword)) {
            html += '<div class="suggestion" onclick="openProduct(\'' + products[i].id + '\')">' +
                '<img src="' + products[i].image + '" alt="">' +
                '<div>' +
                '<p>' + products[i].name + '</p>' +
                '<small>BDT  ' + products[i].price.toLocaleString() + '</small>' +
                '</div>' +
                '</div>';
        }
    }

    if (html === "") {
        html = '<div class="no-result">No product found</div>';
    }

    box.innerHTML = html;
    box.style.display = "block";
}

function hideSuggestions() {
    document.getElementById("suggestions").style.display = "none";
}

function openProduct(id) {
    window.location.href = "product.html?id=" + id;
}

document.addEventListener("click", function (event) {
    if (!event.target.closest(".search")) {
        hideSuggestions();
    }
});
function searchProducts() {
    let keyword = document.getElementById("search").value.trim().toLowerCase();
    let message = document.getElementById("search-message");

    if (keyword === "") {
        message.innerHTML = "Please type a product name.";
        return;
    }

    for (let i = 0; i < products.length; i++) {
        let name = products[i].name.toLowerCase();
        let category = products[i].category.toLowerCase();

        if (name.includes(keyword) || category.includes(keyword)) {
            window.location.href = "product.html?id=" + products[i].id;
            return;
        }
    }

    message.innerHTML = "No product found.";
}
function submitFeedback() {
    let feedback = document.getElementById("feedback").value.trim();
    let location = document.getElementById("location").value.trim();
    let output = document.getElementById("feedback-message");

    if (feedback === "") {
        output.innerHTML = "Please write your feedback.";
        output.style.color = "red";
        return;
    }

    if (location === "") {
        output.innerHTML = "Please enter your location.";
        output.style.color = "red";
        return;
    }

    output.innerHTML = "Thank you for your feedback from " + location + "!";
    output.style.color = "green";

    document.getElementById("feedback").value = "";
    document.getElementById("location").value = "";
}
function sendMessage() {
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let topicBox = document.getElementById("topic");
    let topic = topicBox.value;
    let text = document.getElementById("message").value.trim();
    let output = document.getElementById("massege");


    if (name === "" || text === "") {
        output.innerHTML = "Please enter your name and message.";
        output.style.color = "red";
        return;
    }

    if (!email.includes("@")) {
        output.innerHTML = "Please enter a valid email address.";
        output.style.color = "red";
        return;
    }
    if (topic === "select") {
        output.innerHTML = "Please select a topic.";
        output.style.color = "red";
        return;
    }


    output.innerHTML = "Thank you, " + name + ", for contacting us about \"" + topic + "\". We will connect soon.";
    output.style.color = "green";

    alert("Thank you, " + name + "! Your message has been sent.");
    document.getElementById("name").value = "";
    document.getElementById("email").value = "";
    topicBox.innerHTML = "select";
    document.getElementById("message").value = "";
}