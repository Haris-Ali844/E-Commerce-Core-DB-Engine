<?php
// 1. Aapki silent connection file db.php ko link kiya gaya hai
require_once 'db.php'; 

$messageStatus = "";

// 2. Form submit hone par chalne wala dynamic check
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_contact'])) {
    
    // Inputs se raw data nikal kar inject karna safely
    $name    = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email   = mysqli_real_escape_string($conn, trim($_POST['email']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));

    if (!empty($name) && !empty($email) && !empty($message)) {
        
        // CLEAN INSERT QUERY: Phone column ke bagair exact matching database fields
        $sql = "INSERT INTO contact_queries (name, email, message) VALUES ('$name', '$email', '$message')";
        
        if (mysqli_query($conn, $sql)) {
            // Success alert browser validation state trigger loop
            echo "<script>alert('✨ Shukriya! Aapka message database me successfully store ho chuka hai.'); window.location.href='Contact.php';</script>";
            exit;
        } else {
            echo "<script>alert('Failure: Database error: " . mysqli_real_escape_string($conn, mysqli_error($conn)) . "');</script>";
        }
    } else {
        echo "<script>alert('Khabardar! Sabhi mandatory fields ko fill karein.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Contact Us - Premium Custom Store</title>
 <style>
 /* Modern Inter Typography System */
 @import url('https://googleapis.com');
 
 * { 
 margin: 0; 
 padding: 0; 
 box-sizing: border-box; 
 font-family: 'Inter', sans-serif; 
 }
 /* 🎨 Dynamic Deep Liquid Cyber Gradient Background */
 body { 
 background: linear-gradient(145deg, #020617 0%, #0b0f19 35%, #1e1136 75%, #030712 100%);
 background-attachment: fixed;
 color: #f8fafc; 
 min-height: 100vh;
 display: flex;
 flex-direction: column;
 }
 /* 🚀 Liquid Glassmorphic Floating Navbar */
 .navbar { 
 display: flex; 
 justify-content: space-between; 
 align-items: center; 
 background: rgba(15, 23, 42, 0.45);
 backdrop-filter: blur(25px) saturate(200%);
 -webkit-backdrop-filter: blur(25px) saturate(200%);
 color: #ffffff; 
 padding: 16px 8%; 
 position: sticky; 
 top: 0; 
 z-index: 100; 
 border-bottom: 1px solid rgba(255, 255, 255, 0.05);
 box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
 width: 100%;
 }
 .navbar .logo { 
 font-size: 22px; 
 font-weight: 800; 
 letter-spacing: -0.6px;
 background: linear-gradient(90deg, #00f2fe 0%, #9d4edd 100%);
 -webkit-background-clip: text;
 -webkit-text-fill-color: transparent;
 cursor: pointer;
 text-shadow: 0 0 25px rgba(0, 242, 254, 0.2);
 }
 .navbar nav {
 display: flex;
 align-items: center;
 }
 .navbar nav ul { 
 display: flex; 
 list-style: none; 
 }
 .navbar nav ul li { 
 margin: 0 4px; 
 }
 /* Fluid Link Structure & Neon Hover States */
 .navbar nav ul li a { 
 color: #94a3b8; 
 text-decoration: none; 
 font-size: 14px;
 font-weight: 600;
 padding: 10px 166x;
 padding: 10px 16px;
 border-radius: 12px;
 transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
 }
 .navbar nav ul li a:hover { 
 color: #00f2fe; 
 background: rgba(0, 242, 254, 0.04);
 text-shadow: 0 0 10px rgba(0, 242, 254, 0.4);
 }
 /* Modern Cart Badge Button Link */
 .cart-icon { 
 font-size: 15px; 
 text-decoration: none; 
 color: #ffffff; 
 display: flex; 
 align-items: center; 
 background: rgba(255, 255, 255, 0.02); 
 padding: 10px 18px; 
 border-radius: 12px; 
 font-weight: 700; 
 margin-left: 12px; 
 transition: all 0.2s ease; 
 border: 1px solid rgba(255, 255, 255, 0.05); 
 }
 .cart-icon:hover {
 background: rgba(0, 242, 254, 0.08);
 border-color: #00f2fe;
 transform: translateY(-1px);
 box-shadow: 0 0 15px rgba(0, 242, 254, 0.2);
 }
 #cart-count { 
 background-color: #9d4edd; 
 color: white; 
 padding: 2px 8px; 
 border-radius: 20px; 
 font-size: 11px; 
 margin-left: 8px; 
 font-weight: 800; 
 box-shadow: 0 0 10px rgba(157, 78, 221, 0.5);
 }
 /* 🔒 Translucent Translucent Liquid Glass Box Container */
 .contact-container { 
 max-width: 540px; 
 width: 90%;
 margin: 60px auto; 
 background: rgba(255, 255, 255, 0.02); 
 padding: 40px; 
 border-radius: 28px; 
 box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5);
 border: 1px solid rgba(255, 255, 255, 0.06);
 backdrop-filter: blur(20px);
 -webkit-backdrop-filter: blur(20px);
 }
 .contact-container h2 { 
 margin-bottom: 28px; 
 border-bottom: 1px solid rgba(255, 255, 255, 0.05); 
 padding-bottom: 14px; 
 font-size: 24px; 
 font-weight: 800;
 letter-spacing: -0.5px;
 color: #ffffff;
 text-align: center;
 text-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
 }
 /* Neon Input Forms Architecture */
 .form-group { 
 margin-bottom: 22px; 
 position: relative;
 }
 .form-group label { 
 display: block; 
 margin-bottom: 8px; 
 font-size: 12px; 
 font-weight: 700; 
 color: #64748b;
 text-transform: uppercase;
 letter-spacing: 0.6px;
 }
 .form-group input, .form-group textarea { 
 width: 100%; 
 padding: 14px 16px; 
 border: 1px solid rgba(255, 255, 255, 0.05); 
 border-radius: 14px; 
 font-size: 14px; 
 background-color: rgba(15, 23, 42, 0.6); 
 color: #ffffff;
 transition: all 0.25s ease;
 outline: none;
 }
 .form-group textarea { 
 resize: vertical; 
 height: 120px; 
 }
 .form-group input:focus, .form-group textarea:focus {
 border-color: #00f2fe;
 box-shadow: 0 0 15px rgba(0, 242, 254, 0.25);
 }
 /* Form Submission Live Validation CSS Hook */
 .form-group.input-error input {
 border-color: #ff007f !important;
 box-shadow: 0 0 15px rgba(255, 0, 127, 0.25) !important;
 }
 .error-hint-text {
 color: #ff007f;
 font-size: 11px;
 font-weight: 600;
 margin-top: 5px;
 display: none;
 text-shadow: 0 0 8px rgba(255, 0, 127, 0.3);
 }
 .form-group.input-error .error-hint-text { display: block; }
 /* Liquid Neon Gradient Submit Action Button */
 .submit-btn { 
 background: linear-gradient(90deg, #00f2fe 0%, #9d4edd 100%);
 color: #020617; 
 border: none; 
 padding: 16px; 
 width: 100%; 
 border-radius: 14px; 
 font-size: 15px; 
 font-weight: 700; 
 cursor: pointer;
 transition: all 0.3s ease; 
 box-shadow: 0 4px 20px rgba(0, 242, 254, 0.3);
 display: flex;
 justify-content: center;
 align-items: center;
 }
 .submit-btn:hover { 
 box-shadow: 0 8px 30px rgba(0, 242, 254, 0.5);
 transform: translateY(-2px);
 color: #ffffff;
 }
 /* Mobile Layout Configuration Rules */
 @media (max-width: 768px) {
 .navbar { padding: 16px 4%; flex-direction: column; gap: 14px; }
 .navbar nav { width: 100%; flex-direction: column; gap: 10px; }
 .navbar nav ul { width: 100%; justify-content: center; flex-wrap: wrap; gap: 6px; }
 .navbar nav ul li a { font-size: 13px; padding: 8px 12px; }
 .cart-icon { margin-left: 0; margin-top: 4px; }
 .contact-container { padding: 25px 20px; margin: 30px auto; }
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
 <main class="contact-container">
 <h2>Contact Us</h2>
 
 <!-- 💡 FIXED FORM ACTION: place-order.php se hata kar ise self-file Contact.php par map kiya -->
 <form action="Contact.php" method="POST" onsubmit="handleAdvancedMessageSubmit(event)">
 <div class="form-group" id="name-group">
 <label for="name">Your Name</label>
 <!-- 💡 FIXED ATTRIBUTE: name="name" parameter inject kiya backend communication ke liye -->
 <input type="text" id="name" name="name" required placeholder="Enter your name">
 </div>
 <div class="form-group" id="email-group">
 <label for="email">Email Address</label>
 <!-- 💡 FIXED ATTRIBUTE: name="email" parameter inject kiya -->
 <input type="email" id="email" name="email" required placeholder="Enter your email" oninput="validateLiveEmail()">
 <span class="error-hint-text">Please enter a valid email format.</span>
 </div>
 <div class="form-group">
 <label for="message">Message</label>
 <!-- 💡 FIXED ATTRIBUTE: name="message" parameter inject kiya -->
 <textarea id="message" name="message" required placeholder="Write your message here..."></textarea>
 </div>
 <button type="submit" name="submit_contact" class="submit-btn" id="submit-action-btn">
 <span id="btn-text-label">Send Message</span>
 </button>
 </form>
 </main>
 <script>
 document.getElementById("cart-count").innerText = localStorage.getItem("cart") ? JSON.parse(localStorage.getItem("cart")).length : 0;
 function validateLiveEmail() {
 let emailInput = document.getElementById("email").value;
 let emailGroup = document.getElementById("email-group");
 let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
 if (emailInput.length > 0 && !emailRegex.test(emailInput)) {
 emailGroup.classList.add("input-error");
 return false;
 } else {
 emailGroup.classList.remove("input-error");
 return true;
 }
 }
 function handleAdvancedMessageSubmit(e) {
 if(!validateLiveEmail()) {
 e.preventDefault();
 alert("Please fix the validation errors before sending.");
 return false;
 }
 let btn = document.getElementById("submit-action-btn");
 let label = document.getElementById("btn-text-label");
 
 // Set Loading state interaction
 btn.style.pointerEvents = "none";
 btn.style.opacity = "0.7";
 label.innerText = "Sending Message...";
 
 // Note: e.preventDefault() hata diya hai taake standard PHP post form request refresh ho kar backend SQL inject kar sake
 }
</script>
</body>
</html>
