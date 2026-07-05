<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shopping Cart & Checkout</title>
<style>
/* Modern Space Grotesk / Inter Font System */
@import url('https://googleapis.com');
* { 
 margin: 0; 
 padding: 0; 
 box-sizing: border-box; 
 font-family: 'Inter', sans-serif; 
}
/* 🌌 New Futuristic Cyberpunk Neon Background */
body { 
 background: radial-gradient(circle at 50% 50%, #0f172a 0%, #020617 100%);
 background-attachment: fixed;
 color: #f8fafc; 
 padding-bottom: 60px; 
}
/* 🚀 Sleek Glassmorphic Electric Navbar */
.navbar { 
 display: flex; 
 justify-content: space-between; 
 align-items: center; 
 background: rgba(15, 23, 42, 0.6);
 backdrop-filter: blur(20px);
 -webkit-backdrop-filter: blur(20px);
 color: #ffffff; 
 padding: 16px 8%; 
 position: sticky; 
 top: 0; 
 z-index: 100; 
 border-bottom: 1px solid rgba(255, 255, 255, 0.05);
 box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
}
.navbar .logo { 
 font-size: 24px; 
 font-weight: 800; 
 letter-spacing: -0.5px;
 background: linear-gradient(90deg, #00f2fe 0%, #4facfe 100%);
 -webkit-background-clip: text;
 -webkit-text-fill-color: transparent;
 cursor: pointer;
 text-shadow: 0 0 20px rgba(0, 242, 254, 0.3);
}
.navbar nav ul { 
 display: flex; 
 list-style: none; 
}
.navbar nav ul li { 
 margin: 0 10px; 
}
/* 🔥 Neon Navbar Link Hovers */
.navbar nav ul li a { 
 color: #94a3b8; 
 text-decoration: none; 
 font-size: 14px;
 font-weight: 600;
 padding: 10px 18px;
 border-radius: 12px;
 transition: all 0.3s ease;
}
.navbar nav ul li a:hover { 
 color: #00f2fe; 
 background: rgba(0, 242, 254, 0.05);
 text-shadow: 0 0 10px rgba(0, 242, 254, 0.5);
}
/* Page Components Layout */
.cart-container { 
 display: flex; 
 max-width: 1200px; 
 margin: 40px auto; 
 gap: 30px; 
 padding: 0 24px; 
 flex-wrap: wrap; 
}
/* Dark Sci-Fi Containers */
.cart-items-section { 
 flex: 2; 
 background: rgba(30, 41, 59, 0.4); 
 padding: 30px; 
 border-radius: 24px; 
 box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
 border: 1px solid rgba(255, 255, 255, 0.05);
 backdrop-filter: blur(16px);
 min-width: 350px; 
}
.checkout-section { 
 flex: 1.1; 
 background: rgba(30, 41, 59, 0.5); 
 padding: 30px; 
 border-radius: 24px; 
 box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.4);
 border: 1px solid rgba(255, 255, 255, 0.08);
 backdrop-filter: blur(16px);
 min-width: 350px; 
 height: fit-content; 
}
h2 { 
 margin-bottom: 24px; 
 border-bottom: 1px solid rgba(255, 255, 255, 0.05); 
 padding-bottom: 14px; 
 font-size: 22px; 
 font-weight: 700;
 letter-spacing: -0.5px;
 color: #f1f5f9;
}
.cart-products-grid { 
 display: grid; 
 grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
 gap: 24px; 
}
/* Neon Item Cards */
.cart-item-card { 
 background: rgba(15, 23, 42, 0.6); 
 padding: 16px; 
 border-radius: 20px; 
 border: 1px solid rgba(255, 255, 255, 0.05); 
 text-align: center; 
 display: flex; 
 flex-direction: column; 
 justify-content: space-between; 
 position: relative; 
 transition: all 0.3s ease-in-out;
}
.cart-item-card:hover {
 transform: translateY(-5px);
 border-color: #00f2fe;
 box-shadow: 0 0 20px rgba(0, 242, 254, 0.15);
}
/* Image Frame Wrapper Box */
.cart-item-card .img-container { 
 width: 100%; 
 height: 140px; 
 border-radius: 14px; 
 margin-bottom: 14px; 
 background-color: #0f172a; 
 overflow: hidden; 
 display: flex; 
 align-items: center; 
 justify-content: center; 
 border: 1px solid rgba(255, 255, 255, 0.05);
}
.cart-item-card img { 
 width: 100%; 
 height: 100%; 
 object-fit: contain; 
 display: block; 
}
.cart-item-card h4 { 
 font-size: 14px; 
 font-weight: 600;
 margin-bottom: 8px; 
 color: #e2e8f0; 
 height: 40px; 
 overflow: hidden; 
 line-height: 1.4;
}
.cart-item-card .item-meta { 
 font-size: 14px; 
 font-weight: 700; 
 color: #00f2fe; 
 margin-bottom: 14px; 
 text-shadow: 0 0 10px rgba(0, 242, 254, 0.2);
}
/* Glowing Quantity Badges */
.cart-item-card .quantity-badge { 
 position: absolute; 
 top: 12px; 
 right: 12px; 
 background: #ff007f; 
 color: #ffffff; 
 padding: 4px 12px; 
 border-radius: 30px; 
 font-size: 11px; 
 font-weight: 700; 
 z-index: 5; 
 box-shadow: 0 0 10px rgba(255, 0, 127, 0.4);
}
/* Sharp Hot Pink Delete Button */
.remove-btn { 
 background: transparent; 
 color: #ff007f; 
 border: 1px solid rgba(255, 0, 127, 0.3); 
 padding: 11px; 
 border-radius: 12px; 
 cursor: pointer; 
 font-size: 13px; 
 font-weight: 600; 
 width: 100%; 
 transition: all 0.2s ease; 
}
.remove-btn:hover { 
 background: #ff007f; 
 color: #ffffff;
 border-color: #ff007f;
 box-shadow: 0 0 15px rgba(255, 0, 127, 0.4);
}
/* Neon Input Forms Architecture */
.form-group { 
 margin-bottom: 20px; 
}
.form-group label { 
 display: block; 
 margin-bottom: 6px; 
 font-size: 12px; 
 font-weight: 700; 
 color: #94a3b8;
 text-transform: uppercase;
 letter-spacing: 0.6px;
}
.form-group input, .form-group select { 
 width: 100%; 
 padding: 13px 16px; 
 border: 1px solid rgba(255, 255, 255, 0.1); 
 border-radius: 12px; 
 font-size: 14px; 
 background-color: #0f172a; 
 color: #ffffff;
 transition: all 0.2s ease;
}
.form-group input:focus, .form-group select:focus {
 outline: none;
 border-color: #00f2fe;
 box-shadow: 0 0 15px rgba(0, 242, 254, 0.25);
}
/* Cyber Dashed Separator */
.total-price-box { 
 display: flex; 
 justify-content: space-between; 
 font-size: 19px; 
 font-weight: 700; 
 margin: 24px 0; 
 padding-top: 18px; 
 border-top: 2px dashed rgba(255, 255, 255, 0.1); 
 color: #ffffff;
}
/* Electric Cyan Checkout Button */
.place-order-btn { 
 background: linear-gradient(90deg, #00f2fe 0%, #4facfe 100%);
 color: #020617; 
 border: none; 
 padding: 16px; 
 width: 100%; 
 border-radius: 12px; 
 font-size: 16px; 
 font-weight: 700; 
 cursor: pointer; 
 transition: all 0.25s ease; 
 box-shadow: 0 4px 20px rgba(0, 242, 254, 0.3);
}
.place-order-btn:hover { 
 box-shadow: 0 8px 30px rgba(0, 242, 254, 0.5);
 transform: translateY(-2px);
}
/* 📱 Responsive Adjustments */
@media (max-width: 768px) {
 .navbar {
 padding: 16px 4%;
 flex-direction: column;
 gap: 14px;
 }
 .navbar nav ul {
 width: 100%;
 justify-content: center;
 flex-wrap: wrap;
 gap: 8px;
 }
 .navbar nav ul li a {
 font-size: 13px;
 padding: 8px 12px;
 }
 .cart-container {
 margin: 20px auto;
 padding: 0 16px;
 }
 .cart-items-section, .checkout-section {
 min-width: 100%;
 }
}
</style>
</head>
<body>
<header class="navbar">
<div class="logo" onclick="window.location.href='index.html'">LuxeCart</div>
<nav>
<ul>
<li><a href="index.php">Home</a></li>
<li><a href="Product.php">Products</a></li>
<li><a href="Cart.php">Cart</a></li>
<li><a href="Contact.php">Contact</a></li>
</ul>
</nav>
</header>

<div class="cart-container">
<div class="cart-items-section">
<h2>Your Shopping Cart Items</h2>
<div id="cart-list-container" class="cart-products-grid"></div>
</div>

<div class="checkout-section">
<h2>Payment & Shipping</h2>
<form onsubmit="handleCheckout(event)">
<div class="form-group">
<label>Full Name</label>
<input type="text" required placeholder="Ali Khan">
</div>
<div class="form-group">
<label>Phone Number</label>
<input type="tel" required placeholder="03001234567">
</div>
<div class="form-group">
<label>Shipping Address</label>
<input type="text" required placeholder="House #, Street, City">
</div>
<div class="form-group">
<label>Payment Method</label>
<select id="payment-method" required>
<option value="COD">Cash on Delivery (COD)</option>
<option value="Credit Card">Credit Card</option>
<option value="Debit Card">Debit Card</option>
<option value="EasyPaisa">EasyPaisa</option>
<option value="JazzCash">JazzCash</option>
</select>
</div>
<div class="total-price-box">
<span>Total Bill:</span>
<span id="grand-total">Rs. 0</span>
</div>
<button type="submit" class="place-order-btn">Confirm Order</button>
</form>
</div>
</div>

<script>
function displayCart() {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    let container = document.getElementById("cart-list-container");
    let totalElement = document.getElementById("grand-total");
    container.innerHTML = "";
    let total = 0;
    
    if (cart.length === 0) {
        // Grid structural flex configuration fallback
        container.style.display = "block";
        container.innerHTML = "<p style='color:#94a3b8; text-align:center; padding: 40px; font-size: 15px; font-weight: 500;'>Aapka cart khali hai. Product.html par ja kar cheezein add karein!</p>";
        totalElement.innerText = "Rs. 0";
        return;
    } else {
        container.style.display = "grid";
    }
    
    // Dynamic integration loop parsing for item visual blocks
    cart.forEach((item, index) => {
        total += item.price * item.quantity;
        
        container.innerHTML += `
            <div class="cart-item-card">
                <span class="quantity-badge">Qty: ${item.quantity}</span>
                <div class="img-container">
                    <img src="${item.img}" alt="${item.name}">
                </div>
                <h4>${item.name}</h4>
                <div class="item-meta">Rs. ${(item.price * item.quantity).toLocaleString()}</div>
                <button class="remove-btn" onclick="removeFromCart(${index})">Remove Item</button>
            </div>
        `;
    });
    
    totalElement.innerText = "Rs. " + total.toLocaleString();
}

function removeFromCart(index) {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    cart.splice(index, 1); // Select kiya gaya product list se remove karein
    localStorage.setItem("cart", JSON.stringify(cart));
    displayCart(); // Display list refresh karein
}

function handleCheckout(event) {
    event.preventDefault(); 
    
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    
    if (cart.length === 0) {
        alert("Aapka cart bilkul khali hai! Order confirm karne ke liye pehle Product.php se items add karein.");
        window.location.href = "Product.php";
        return false;
    }
    
    // 💡 FIXED ARRAYS: Form ke matching input elements ko index numbers ke sath sahi kiya
    let formInputs = event.target.querySelectorAll('input');
    let fullName = formInputs[0].value;
    let phoneNumber = formInputs[1].value;
    let shippingAddress = formInputs[2].value;
    let paymentMethod = document.getElementById("payment-method").value;

    let orderPayload = {
        full_name: fullName,
        phone_number: phoneNumber,
        shipping_address: shippingAddress,
        payment_method: paymentMethod,
        cart: cart
    };

    // URL path structure verification bypass
    let currentURL = window.location.href;
    let targetUrl = currentURL.substring(0, currentURL.lastIndexOf('/')) + '/process_order.php';

    fetch(targetUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(orderPayload)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error("HTTP error! status: " + response.status);
        }
        return response.json();
    })
    .then(data => {
        if (data.status === 'success') {
            alert("Shukriya! Aapka Order Successfully Database me save ho chuka hai.");
            localStorage.removeItem("cart"); 
            window.location.href = "index.php"; 
        } else {
            alert("Database Error: " + data.message);
        }
    })
    .catch(error => {
        console.error('Fetch Error:', error);
        alert("Server communication failure error.");
    });
}


// Global invocation execution on startup initialization 
displayCart();
</script>
</body>
</html>
