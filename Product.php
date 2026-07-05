<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products - Premium Custom Store</title>
<style>
/* Modern Google Inter Font Architecture */
@import url('https://googleapis.com');
* { 
 margin: 0; 
 padding: 0; 
 box-sizing: border-box; 
 font-family: 'Inter', sans-serif; 
}
/* Luxury Soft Background */
body { 
 background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
 background-attachment: fixed;
 color: #0f172a; 
 padding-bottom: 100px; /* Extra padding added so items don't hide behind sticky button */
}
/* Premium Floating Glassmorphic Navbar */
.navbar { 
 display: flex; 
 justify-content: space-between; 
 align-items: center; 
 background: rgba(255, 255, 255, 0.8);
 backdrop-filter: blur(20px);
 -webkit-backdrop-filter: blur(20px);
 padding: 16px 8%; 
 position: sticky; 
 top: 0; 
 z-index: 100; 
 border-bottom: 1px solid rgba(226, 232, 240, 0.8);
 box-shadow: 0 4px 30px rgba(15, 23, 42, 0.02);
}
.navbar .logo { 
 font-size: 24px; 
 font-weight: 800; 
 letter-spacing: -0.8px;
 background: linear-gradient(135deg, #ff4757 0%, #ff6b81 100%);
 -webkit-background-clip: text;
 -webkit-text-fill-color: transparent;
}
.navbar nav { display: flex; align-items: center; }
.navbar nav ul { display: flex; list-style: none; align-items: center; }
.navbar nav ul li { margin: 0 5px; }
.navbar nav ul li a { 
 color: #475569; 
 text-decoration: none; 
 font-size: 14px; 
 font-weight: 600; 
 padding: 10px 16px; 
 border-radius: 12px; 
 transition: all 0.3s ease; 
}
.navbar nav ul li a:hover { color: #ff4757; background: rgba(255, 71, 87, 0.05); }
/* Advanced Cart Badge Button */
.cart-icon { 
 font-size: 15px; 
 text-decoration: none; 
 color: #0f172a; 
 display: flex; 
 align-items: center; 
 background: #ffffff; 
 padding: 10px 18px; 
 border-radius: 12px; 
 font-weight: 700; 
 margin-left: 10px; 
 transition: all 0.2s ease; 
 border: 1px solid #e2e8f0; 
}
.cart-icon:hover { background: #f1f5f9; transform: translateY(-1px); }
#cart-count { 
 background-color: #ff4757; 
 color: white; 
 padding: 2px 8px; 
 border-radius: 20px; 
 font-size: 11px; 
 margin-left: 8px; 
 font-weight: 800; 
}
/* Advanced Search and Sorting Utility Controls Dashboard */
.utility-bar {
 max-width: 1200px;
 margin: 40px auto 0 auto;
 padding: 0 24px;
 display: flex;
 justify-content: space-between;
 align-items: center;
 gap: 20px;
 flex-wrap: wrap;
}
.search-box-wrapper { flex: 1; min-width: 280px; position: relative; }
.search-box-wrapper input {
 width: 100%;
 padding: 14px 20px;
 border-radius: 16px;
 border: 1px solid #cbd5e1;
 background: #ffffff;
 font-size: 14px;
 font-weight: 500;
 outline: none;
 box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
 transition: all 0.3s ease;
}
.search-box-wrapper input:focus {
 border-color: #ff4757;
 box-shadow: 0 0 0 4px rgba(255, 71, 87, 0.1);
}
.sort-dropdown-wrapper select {
 padding: 14px 24px;
 border-radius: 16px;
 border: 1px solid #cbd5e1;
 background: #ffffff;
 font-size: 14px;
 font-weight: 600;
 color: #475569;
 outline: none;
 cursor: pointer;
 box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
}
/* Products Main Section Grid Layout */
.products-container { max-width: 1200px; margin: 0 auto; padding: 40px 24px; }
.products-container h2 { font-size: 28px; font-weight: 800; margin-bottom: 30px; letter-spacing: -0.6px; }
.products-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 30px; }
/* Advanced Interactive Product Cards layout */
.product-card { 
 background: #ffffff; 
 padding: 20px; 
 border-radius: 24px; 
 border: 1px solid #e2e8f0; 
 display: flex; 
 flex-direction: column; 
 justify-content: space-between; 
 transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
}
.product-card:hover { 
 transform: translateY(-6px); 
 box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05), 0 10px 10px -5px rgba(0,0,0,0.03); 
 border-color: #cbd5e1; 
}
/* Image Box Framework with inner zoom logic */
.product-card .img-box { 
 width: 100%; 
 height: 220px; 
 border-radius: 16px; 
 margin-bottom: 18px; 
 background-color: #f8fafc; 
 display: flex; 
 align-items: center; 
 justify-content: center; 
 overflow: hidden; 
 border: 1px solid #f1f5f9; 
}
/* FIXED IMAGE PROPERTY: 'contain' lagaya hai taake search karne par images katay nahi */
.product-card img { 
 width: 100%; 
 height: 100%; 
 object-fit: contain; 
 transition: transform 0.4s ease; 
}
.product-card:hover img { transform: scale(1.04); }
.product-card h3 { font-size: 16px; font-weight: 600; margin-bottom: 8px; height: 45px; overflow: hidden; color: #1e293b; line-height: 1.4; text-align: left; }
.product-card .price { font-size: 17px; color: #10b981; font-weight: 700; margin-bottom: 18px; text-align: left; }
.add-to-cart-btn { 
 background: linear-gradient(135deg, #ff4757 0%, #ff6b81 100%); 
 color: white; 
 border: none; 
 padding: 14px; 
 border-radius: 14px; 
 cursor: pointer; 
 font-size: 14px; 
 font-weight: 700; 
 width: 100%; 
 transition: all 0.2s ease; 
 box-shadow: 0 4px 12px rgba(255, 71, 87, 0.15); 
}
.add-to-cart-btn:hover { box-shadow: 0 6px 20px rgba(255, 71, 87, 0.3); transform: translateY(-1px); }

/* Sticky Premium Place Order Floating Dashboard Button */
.order-action-bar {
 position: fixed;
 bottom: 0;
 left: 0;
 width: 100%;
 background: rgba(255, 255, 255, 0.85);
 backdrop-filter: blur(20px);
 -webkit-backdrop-filter: blur(20px);
 border-top: 1px solid rgba(226, 232, 240, 0.8);
 padding: 16px 24px;
 box-shadow: 0 -10px 30px rgba(15, 23, 42, 0.05);
 display: flex;
 justify-content: center;
 align-items: center;
 z-index: 999;
}
.place-order-nav-btn {
 max-width: 400px;
 width: 100%;
 background: linear-gradient(135deg, #10b981 0%, #059669 100%);
 color: white;
 border: none;
 padding: 16px;
 border-radius: 16px;
 font-size: 16px;
 font-weight: 700;
 cursor: pointer;
 text-align: center;
 text-decoration: none;
 box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
 transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.place-order-nav-btn:hover {
 box-shadow: 0 6px 25px rgba(16, 185, 129, 0.5);
 transform: translateY(-2px);
 background: linear-gradient(135deg, #059669 0%, #047857 100%);
}

/* Premium Toast Notification Alert Box System */
.toast-notification {
 position: fixed;
 bottom: 90px; /* Adjusted to stack nicely above the sticky bottom bar */
 right: -400px;
 background: #0f172a;
 color: white;
 padding: 16px 24px;
 border-radius: 16px;
 box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);
 display: flex;
 align-items: center;
 gap: 12px;
 font-size: 14px;
 font-weight: 600;
 z-index: 1000;
 transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
 border: 1px solid rgba(255,255,255,0.1);
}
.toast-notification.show { right: 30px; }
.toast-icon { background: #10b981; color: white; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; }
@media (max-width: 768px) {
 .navbar { padding: 16px 4%; flex-direction: column; gap: 14px; }
 .navbar nav ul { width: 100%; justify-content: center; flex-wrap: wrap; gap: 6px; }
 .cart-icon { margin-left: 0; margin-top: 4px; }
 .utility-bar { flex-direction: column; align-items: stretch; margin-top: 20px; }
 .place-order-nav-btn { max-width: 100%; }
}
</style>
</head>
<body>
<header class="navbar">
<div class="logo">LuxeCart</div>
<nav>
<ul>
<li><a href="index.php">Home</a></li>
<li><a href="Product.php">Products</a></li>
<li><a href="Cart.php">Cart</a></li>
<li><a href="Contact.php">Contact</a></li>
</ul>
<a href="Cart.php" class="cart-icon">🛒 <span id="cart-count">0</span></a>
</nav>
</header>
<!-- Advanced Control Dashboard System Grid -->
<div class="utility-bar">
 <div class="search-box-wrapper">
 <input type="text" id="product-search" placeholder="Search premium items instantly..." oninput="filterStoreProducts()">
 </div>
 <div class="sort-dropdown-wrapper">
 <select id="price-sort" onchange="sortStoreProducts()">
 <option value="default">Default Sorting</option>
 <option value="low">Price: Low to High</option>
 <option value="high">Price: High to Low</option>
 </select>
 </div>
</div>
<main class="products-container">
<h2>Our Premium Collection</h2>
<div class="products-grid" id="main-products-grid-wrapper">
<!-- Item 1 -->
<div class="product-card" data-title="Minimalist White Watch" data-price="2500">
<div class="img-box"><img src="1.png" alt="Watch"></div>
<h3>Minimalist White Watch</h3>
<p class="price">Rs. 2,500</p>
<button class="add-to-cart-btn" onclick="addToCart(1, 'Minimalist White Watch', 2500, '1.png')">Add to Cart</button>
</div>
<!-- Item 2 -->
<div class="product-card" data-title="Wireless Headphones" data-price="4500">
<div class="img-box"><img src="4.png" alt="Headphones"></div>
<h3>Wireless Headphones</h3>
<p class="price">Rs. 4,500</p>
<button class="add-to-cart-btn" onclick="addToCart(2, 'Wireless Headphones', 4500, '4.png')">Add to Cart</button>
</div>
<!-- Item 3 -->
<div class="product-card" data-title="Classic Leather Wallet" data-price="1800">
<div class="img-box"><img src="3.png" alt="Wallet"></div>
<h3>Classic Leather Wallet</h3>
<p class="price">Rs. 1,800</p>
<button class="add-to-cart-btn" onclick="addToCart(3, 'Classic Leather Wallet', 1800, '3.png')">Add to Cart</button>
</div>
<!-- Item 4 -->
<div class="product-card" data-title="Red Sports Sneakers" data-price="5200">
<div class="img-box"><img src="5.png" alt="Sneakers"></div>
<h3>Red Sports Sneakers</h3>
<p class="price">Rs. 5,200</p>
<button class="add-to-cart-btn" onclick="addToCart(4, 'Red Sports Sneakers', 5200, '5.png')">Add to Cart</button>
</div>
<!-- Item 5 -->
<div class="product-card" data-title="Gaming Wired Headphones" data-price="3800">
<div class="img-box"><img src="6.png" alt="Gaming"></div>
<h3>Gaming Wired Headphones</h3>
<p class="price">Rs. 3,800</p>
<button class="add-to-cart-btn" onclick="addToCart(5, 'Gaming Wired Headphones', 3800, '6.png')">Add to Cart</button>
3800, '6.png')">Add to Cart</button>
</div> <!-- Fixed Closing Tag for Item 5 -->

<!-- Item 6 -->
<div class="product-card" data-title="Premium Sunglasses" data-price="1500">
<div class="img-box"><img src="7.png" alt="Sunglasses"></div>
<h3>Premium Sunglasses</h3>
<p class="price">Rs. 1,500</p>
<button class="add-to-cart-btn" onclick="addToCart(6, 'Premium Sunglasses', 1500, '7.png')">Add to Cart</button>
</div>

<!-- Item 7 -->
<div class="product-card" data-title="Casual Leather Shoes" data-price="6000">
<div class="img-box"><img src="2.png" alt="Shoes"></div>
<h3>Casual Leather Shoes</h3>
<p class="price">Rs. 6,000</p>
<button class="add-to-cart-btn" onclick="addToCart(7, 'Casual Leather Shoes', 6000, '2.png')">Add to Cart</button>
</div>

<!-- Item 8 -->
<div class="product-card" data-title="Hydration Water Bottle" data-price="1200">
<div class="img-box"><img src="8.png" alt="Bottle"></div>
<h3>Hydration Water Bottle</h3>
<p class="price">Rs. 1,200</p>
<button class="add-to-cart-btn" onclick="addToCart(8, 'Hydration Water Bottle', 1200, '8.png')">Add to Cart</button>
</div>

<!-- Item 9 -->
<div class="product-card" data-title="Luxury Quartz Watch" data-price="8500">
<div class="img-box"><img src="9.png" alt="Luxury"></div>
<h3>Luxury Quartz Watch</h3>
<p class="price">Rs. 8,500</p>
<button class="add-to-cart-btn" onclick="addToCart(9, 'Luxury Quartz Watch', 8500, '9.png')">Add to Cart</button>
</div>

<!-- Item 10 -->
<div class="product-card" data-title="Premium Laptop Stand" data-price="2900">
<div class="img-box"><img src="10.png" alt="Stand"></div>
<h3>Premium Laptop Stand</h3>
<p class="price">Rs. 2,900</p>
<button class="add-to-cart-btn" onclick="addToCart(10, 'Premium Laptop Stand', 2900, '10.png')">Add to Cart</button>
</div>

<!-- Item 11 -->
<div class="product-card" data-title="Smartphone Silicone Case" data-price="850">
<div class="img-box"><img src="11.png" alt="Case"></div>
<h3>Smartphone Silicone Case</h3>
<p class="price">Rs. 850</p>
<button class="add-to-cart-btn" onclick="addToCart(11, 'Smartphone Silicone Case', 850, '11.png')">Add to Cart</button>
</div>

<!-- Item 12 -->
<div class="product-card" data-title="Wireless Ergonomic Mouse" data-price="2200">
<div class="img-box"><img src="12.png" alt="Mouse"></div>
<h3>Wireless Ergonomic Mouse</h3>
<p class="price">Rs. 2,200</p>
<button class="add-to-cart-btn" onclick="addToCart(12, 'Wireless Ergonomic Mouse', 2200, '12.png')">Add to Cart</button>
</div>

<!-- Item 13 -->
<div class="product-card" data-title="Smart Fitness Band" data-price="3500">
<div class="img-box"><img src="13.png" alt="Fitness"></div>
<h3>Smart Fitness Band</h3>
<p class="price">Rs. 3,500</p>
<button class="add-to-cart-btn" onclick="addToCart(13, 'Smart Fitness Band', 3500, '13.png')">Add to Cart</button>
</div>

<!-- Item 14 -->
<div class="product-card" data-title="Desk Organizer Stand" data-price="1950">
<div class="img-box"><img src="14.png" alt="Organizer"></div>
<h3>Desk Organizer Stand</h3>
<p class="price">Rs. 1,950</p>
<button class="add-to-cart-btn" onclick="addToCart(14, 'Desk Organizer Stand', 1950, '14.png')">Add to Cart</button>
</div>

<!-- Item 15 -->
<div class="product-card" data-title="True Wireless Earbuds" data-price="3100">
<div class="img-box"><img src="15.png" alt="Earbuds"></div>
<h3>True Wireless Earbuds</h3>
<p class="price">Rs. 3,100</p>
<button class="add-to-cart-btn" onclick="addToCart(15, 'True Wireless Earbuds', 3100, '15.png')">Add to Cart</button>
</div>

</div>
</main>

<!-- Sticky Place Order Floating Dashboard Button -->
<div class="order-action-bar">
 <a href="Cart.php" class="place-order-nav-btn">Place Order (Go to Cart)</a>
</div>

<!-- Premium Toast Notification Alert Box System -->
<div class="toast-notification" id="toast-wrapper">
 <div class="toast-icon">✓</div>
 <span id="toast-message-text">Product added successfully!</span>
</div>

<script>
function updateCartCount() {
 let cart = JSON.parse(localStorage.getItem("cart")) || [];
 document.getElementById("cart-count").innerText = cart.length;
}

function showPremiumNotification(message) {
 let toast = document.getElementById("toast-wrapper");
 document.getElementById("toast-message-text").innerText = message;
 toast.classList.add("show");
 setTimeout(() => { toast.classList.remove("show"); }, 3000);
}

function addToCart(id, name, price, img) {
 let cart = JSON.parse(localStorage.getItem("cart")) || [];
 let existingProduct = cart.find(item => item.id === id);
 if (existingProduct) {
 existingProduct.quantity += 1;
 } else {
 cart.push({ id: id, name: name, price: price, img: img, quantity: 1 });
 }
 localStorage.setItem("cart", JSON.stringify(cart));
 updateCartCount();
 showPremiumNotification(name + " added to your cart!");
}

function filterStoreProducts() {
 let input = document.getElementById("product-search").value.toLowerCase();
 let cards = document.getElementsByClassName("product-card");
 
 for (let i = 0; i < cards.length; i++) {
 let title = cards[i].getAttribute("data-title").toLowerCase();
 if (title.includes(input)) {
 cards[i].style.setProperty('display', 'flex', 'important');
 } else {
 cards[i].style.setProperty('display', 'none', 'important');
 }
 }
}

function sortStoreProducts() {
 let criteria = document.getElementById("price-sort").value;
 let grid = document.getElementById("main-products-grid-wrapper");
 let cards = Array.from(grid.getElementsByClassName("product-card"));
 if (criteria === "default") return;
 
 cards.sort((a, b) => {
 let priceA = parseInt(a.getAttribute("data-price"));
 let priceB = parseInt(b.getAttribute("data-price"));
 return criteria === "low" ? priceA - priceB : priceB - priceA;
 });
 
 grid.innerHTML = "";
 cards.forEach(card => grid.appendChild(card));
}

updateCartCount();
</script>
</body>
</html>
