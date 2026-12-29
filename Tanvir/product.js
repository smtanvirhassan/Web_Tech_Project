let params = new URLSearchParams(window.location.search);
let id = params.get("id");
let product = null;

for (let i = 0; i < products.length; i++) {
    if (products[i].id === id) {
        product = products[i];
    }
}

if (product === null) {
    document.getElementById("product-card").style.display = "none";
    document.getElementById("product-message").innerHTML = "Product not found.";
} else {
    document.title = product.name + " - KenaKata BD";
    document.getElementById("product-image").src = product.image;
    document.getElementById("product-image").alt = product.name;
    document.getElementById("product-category").innerHTML = product.category;
    document.getElementById("product-name").innerHTML = product.name;
    document.getElementById("product-rating").innerHTML = product.rating;
    document.getElementById("product-price").innerHTML =
        "BDT " + product.price.toLocaleString() + " <del>BDT " + product.oldPrice.toLocaleString() + "</del>";
    document.getElementById("product-description").innerHTML = product.description;
}