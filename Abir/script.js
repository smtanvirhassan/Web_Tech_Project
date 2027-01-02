let cartCount = 0;
const cartCountEl = document.getElementById("cart_count");
const buttons = document.querySelectorAll(".productr1 button, .productr2 button");
 
buttons.forEach(function (button) {
  button.addEventListener("click", function () {
   
    const productName = button.parentElement.querySelector("h4").textContent;
 
    cartCount++;
    cartCountEl.textContent = cartCount;
 
    alert(productName + " added to cart");
  });
});