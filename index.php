<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Home - Premium Custom Store</title>
 <style>
 /* Modern Google Inter Font Integration */
 @import url('https://googleapis.com');

 /* Global Clean Systems Resets */
 * { 
    margin: 0; 
    padding: 0; 
    box-sizing: border-box; 
    font-family: 'Inter', sans-serif; 
 }
 
 body { 
    background: radial-gradient(circle at 50% 0%, #1a1a24 0%, #0d0d11 100%);
    color: #f8fafc; 
    display: flex; 
    flex-direction: column; 
    min-height: 100vh; 
 }
 
 /* 🚀 New Luxury Dark Floating Navbar */
 .navbar { 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    background: rgba(13, 13, 17, 0.75);
    backdrop-filter: blur(20px) saturate(180%);
    -webkit-backdrop-filter: blur(20px) saturate(180%);
    color: #ffffff; 
    padding: 18px 8%; 
    position: sticky; 
    top: 0; 
    z-index: 100; 
    border-bottom: 1px solid rgba(255, 255, 255, 0.04);
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.4);
 }
 
 .navbar .logo { 
    font-size: 24px; 
    font-weight: 800; 
    letter-spacing: -0.8px;
    background: linear-gradient(135deg, #d4af37 0%, #f9e8a2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    cursor: pointer;
    text-shadow: 0 0 20px rgba(212, 175, 55, 0.2);
 }
 
 .navbar nav { display: flex; align-items: center; }
 .navbar nav ul { display: flex; list-style: none; align-items: center; }
 .navbar nav ul li { margin: 0 5px; }
 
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
    color: #d4af37; 
    background: rgba(212, 175, 55, 0.05); 
 }
 
 /* Modernized Floating Cart Button Bubble Link */
 .cart-icon { 
    font-size: 15px; 
    text-decoration: none; 
    color: #ffffff; 
    display: flex; 
    align-items: center; 
    background: rgba(255, 255, 255, 0.03); 
    padding: 10px 18px; 
    border-radius: 12px; 
    font-weight: 700; 
    margin-left: 10px; 
    transition: all 0.2s ease; 
    border: 1px solid rgba(255, 255, 255, 0.08); 
 }
 
 .cart-icon:hover { 
    background: rgba(212, 175, 55, 0.1); 
    border-color: #d4af37;
    transform: translateY(-1px); 
 }
 
 #cart-count { 
    background: linear-gradient(135deg, #d4af37 0%, #b8860b 100%);
    color: #0d0d11; 
    padding: 2px 8px; 
    border-radius: 20px; 
    font-size: 11px; 
    margin-left: 8px; 
    font-weight: 800; 
    box-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);
}
 
 /* High-End Modern Hero Section Box */
 .hero { 
    background: linear-gradient(rgba(13, 13, 17, 0.8), rgba(13, 13, 17, 0.9)), url('https://unsplash.com'); 
    background-size: cover; 
    background-position: center; 
    color: white; 
    text-align: center; 
    padding: 150px 20px; 
    border-bottom: 1px solid rgba(255, 255, 255, 0.03);
 }

 .dynamic-greeting-text {
    background: linear-gradient(135deg, #d4af37 0%, #f9e8a2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-size: 13px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 3px;
    margin-bottom: 16px;
    display: block;
 }
 
 .hero h1 { 
    font-size: 54px; 
    font-weight: 800;
    margin-bottom: 18px; 
    letter-spacing: -1.5px;
    line-height: 1.15;
    background: linear-gradient(to bottom, #ffffff, #94a3b8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
 }
 
 .hero p { 
    font-size: 18px; 
    margin-bottom: 40px; 
    color: #64748b; 
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
 }
 
 .shop-now-btn { 
    background: linear-gradient(135deg, #d4af37 0%, #b8860b 100%);
    color: #0d0d11; 
    border: none; 
    padding: 16px 44px; 
    border-radius: 14px; 
    font-size: 15px; 
    font-weight: 700; 
    cursor: pointer; 
    text-decoration: none; 
    display: inline-block;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); 
    box-shadow: 0 4px 20px rgba(212, 175, 55, 0.25);
 }
 
 .shop-now-btn:hover { 
    box-shadow: 0 8px 30px rgba(212, 175, 55, 0.4);
    transform: translateY(-3px);
 }
 
 /* Advanced UI Countdown Component Wrapper */
 .countdown-box {
    margin-top: 45px;
    background: rgba(255, 255, 255, 0.02);
    backdrop-filter: blur(10px);
    display: inline-flex;
    padding: 12px 26px;
    border-radius: 50px;
    border: 1px solid rgba(255,255,255,0.06);
    align-items: center;
    gap: 10px;
    font-size: 13px;
    font-weight: 600;
    color: #94a3b8;
 }
 #timer-clock { color: #d4af37; font-weight: 800; letter-spacing: 0.5px; }

 /* Grid Content Layout Rules */
 .featured-section { 
    max-width: 1200px;
    margin: 0 auto;
    padding: 90px 24px; 
    text-align: center; 
 }
 
 .featured-section h2 { 
    font-size: 36px; 
    font-weight: 800;
    margin-bottom: 12px; 
    color: #ffffff; 
    letter-spacing: -1px;
 }
 
 .featured-section p { 
    color: #64748b; 
    font-weight: 500;
    margin-bottom: 55px; 
 }
 
 .featured-grid { 
    display: grid; 
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
    gap: 30px; 
 }
 
 /* Luxury Dark Premium Grid Cards Layout */
 .featured-card { 
    background: rgba(255, 255, 255, 0.02); 
    padding: 26px; 
    border-radius: 24px; 
    border: 1px solid rgba(255, 255, 255, 0.04);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2); 
    text-align: center; 
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
 }
 
 .featured-card:hover { 
    transform: translateY(-6px); 
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
    border-color: rgba(212, 175, 55, 0.3);
 }
 
 .featured-card .img-frame {
    width: 100%;
    height: 220px;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 20px;
    border: 1px solid rgba(255, 255, 255, 0.04);
    background: #13131a;
 }

 .featured-card img { 
    width: 100%; 
    height: 100%; 
    object-fit: cover; 
    transition: transform 0.5s ease;
 }

 .featured-card:hover img {
    transform: scale(1.05);
 }
 
 .featured-card h3 { 
    font-size: 19px; 
    font-weight: 700;
    color: #f1f5f9;
    margin-bottom: 16px; 
 }
 
 .view-btn {
    color: #d4af37;
    text-decoration: none;
    font-weight: 700;
    font-size: 14px;
    display: inline-block;
    padding: 8px 0;
    transition: transform 0.2s ease;
 }
 .featured-card:hover .view-btn { transform: translateX(4px); }

 /* Dynamic Conversion Promotional Row */
 .promo-banner { 
    background: linear-gradient(135deg, #1e1e2f 0%, #111119 100%); 
    color: white; 
    text-align: center; 
    padding: 55px 24px; 
    margin-top: auto; 
    border-top: 1px solid rgba(255, 255, 255, 0.03);
 }
 
 .promo-banner h3 { 
    font-size: 24px; 
    font-weight: 800;
    margin-bottom: 12px; 
    letter-spacing: -0.5px;
    color: #d4af37;
 }

 .promo-banner p { font-size: 15px; font-weight: 500; color: #94a3b8; }
 
 footer { 
    background-color: #08080c; 
    color: #475569; 
    text-align: center; 
    padding: 26px; 
    font-size: 14px; 
    font-weight: 500;
    border-top: 1px solid rgba(255, 255, 255, 0.02);
 }
 
 /* 📱 MOBILE BREAKPOINTS MEDIA HANDLING */
 @media (max-width: 768px) {
    .navbar { padding: 18px 4%; flex-direction: column; gap: 14px; }
    .navbar nav { width: 100%; flex-direction: column; gap: 10px; }
    .navbar nav ul { width: 100%; justify-content: center; flex-wrap: wrap; gap: 6px; }
    .navbar nav ul li a { font-size: 13px; padding: 8px 12px; }
    .cart-icon { margin-left: 0; margin-top: 4px; }
    .hero { padding: 110px 16px; }
    .hero h1 { font-size: 36px; }
    .featured-section { padding: 60px 16px; }
 }
 </style>
</head>
<body>
 <!-- Header Navbar Structure -->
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
 
 <!-- Main Hero Section Fluid Box -->
 <section class="hero">
 <span class="dynamic-greeting-text" id="live-greeting-placeholder">Welcome Store</span>
 <h1>Welcome to My Custom Store</h1>
 <p>Discover Premium Quality Products Delivered to Your Doorstep.</p>
 <a href="Product.php" class="shop-now-btn">Shop Collection Now</a>
 
 <br>
 <!-- JS Advanced Live Micro-Interaction Ticker -->
 <div class="countdown-box">
     <span>✨ Midnight Flash Deal Ends In:</span>
     <span id="timer-clock">00h 00m 00s</span>
 </div>
 </section>
 
 <!-- Featured Grid Section Options Display -->
 <section class="featured-section">
 <h2>Our Top Categories</h2>
 <p>Explore our fast-selling custom crafted items</p>
 
 <div class="featured-grid">
 <div class="featured-card">
 <div class="img-frame"><img src="1.png" alt="Watches"></div>
 <h3>Smart Gadgets</h3>
 <a href="Product.php" class="view-btn">View All &rarr;</a>
 </div>
 <div class="featured-card">
 <div class="img-frame"><img src="2.png" alt="Shoes"></div>
 <h3>Footwear</h3>
 <a href="Product.php" class="view-btn">View All &rarr;</a>
 </div>
 <div class="featured-card">
 <div class="img-frame"><img src="3.png" alt="Wallets"></div>
 <h3>Accessories</h3>
 <a href="Product.php" class="view-btn">View All &rarr;</a>
 </div>
 </div>
 </section>
 
 <!-- Bottom Fluid Promotion Banner Layout -->
 <section class="promo-banner">
 <h3>⚡ Free Delivery Across Pakistan!</h3>
 <p>Order today and get free shipping with 7 days easy replacement warranty.</p>
 </section>
 
 <!-- Footer Layout -->
 <footer>
 <p>&copy; 2026 LuxeCart  Custom E-commerce Store. All Rights Reserved.</p>
 </footer>
 
 <script>
 // LocalStorage se cart items ki counting read karke nav-bar counter update karne ke liye
 function refreshCartCount() {
     let cart = JSON.parse(localStorage.getItem("cart")) || [];
     document.getElementById("cart-count").innerText = cart.length;
 }

 // ⚙️ JavaScript Advanced Feature 1: Real-time Dynamic Clock Greeting System
 function executeDynamicGreeting() {
     let currentHour = new Date().getHours();
     let greetingText = "";
     
     if (currentHour < 12) {
         greetingText = "👑 Good Morning! Welcome to MyStore Luxury";
     } else if (currentHour < 18) {
         greetingText = "👑 Good Afternoon! Explore Golden Drops";
     } else {
         greetingText = "👑 Good Evening! Premium Elite Deals Inside";
     }
     document.getElementById("live-greeting-placeholder").innerText = greetingText;
 }

 // ⚙️ JavaScript Advanced Feature 2: High-Performance Persistent Loop Sale Timer
 function executePromoCountdown() {
     let targetTime = new Date().getTime() + (4 * 60 * 60 * 1000);
     
     setInterval(() => {
         let now = new Date().getTime();
         let distance = targetTime - now;
         
         if (distance < 0) {
             targetTime = new Date().getTime() + (4 * 60 * 60 * 1000);
             return;
         }
         
         let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
         let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
         let seconds = Math.floor((distance % (1000 * 60)) / 1000);
         
         document.getElementById("timer-clock").innerText = 
             (hours < 10 ? "0" : "") + hours + "h " + 
             (minutes < 10 ? "0" : "") + minutes + "m " + 
             (seconds < 10 ? "0" : "") + seconds + "s";
     }, 1000);
 }
 
 // App Startup configurations
 refreshCartCount();
 executeDynamicGreeting();
 executePromoCountdown();
 </script>
</body>
</html>
