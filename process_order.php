<?php
header('Content-Type: application/json');

// 💡 MATCHED FILE NAME: Aapki page 1 ke mutabiq db.php ko call kiya gaya hai
require_once 'db.php'; 

$inputData = file_get_contents('php://input');
$request = json_decode($inputData, true);

if (!$request) {
    echo json_encode(['status' => 'error', 'message' => 'Empty data received.']);
    exit;
}

// Data sanitize mapping
$fullName        = mysqli_real_escape_string($conn, $request['full_name']);
$phoneNumber     = mysqli_real_escape_string($conn, $request['phone_number']);
$shippingAddress = mysqli_real_escape_string($conn, $request['shipping_address']);
$paymentMethod   = mysqli_real_escape_string($conn, $request['payment_method']);

// Total bill loops verification
$cartItems       = $request['cart'] ?? [];
$totalBill       = 0;

if (!empty($cartItems)) {
    foreach ($cartItems as $item) {
        $totalBill += (int)$item['price'] * (int)$item['quantity'];
    }
}

// 💡 MATCHED DRIVER: mysqli query engine structure format for your database fields
$sql = "INSERT INTO orders (full_name, phone_number, shipping_address, payment_method, total_bill) 
        VALUES ('$fullName', '$phoneNumber', '$shippingAddress', '$paymentMethod', '$totalBill')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['status' => 'success', 'message' => 'Saved successfully!']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Query Failed: ' . mysqli_error($conn)]);
}
?>
