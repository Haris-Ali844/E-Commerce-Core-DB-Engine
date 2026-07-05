<?php
$host = "localhost";      
$username = "root";       
$password = "";           
$dbname = "luxe_cart";    

// Server se link jorne ka code
$conn = mysqli_connect($host, $username, $password, $dbname);

// Agar connection fail ho jaye to error show karega
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
