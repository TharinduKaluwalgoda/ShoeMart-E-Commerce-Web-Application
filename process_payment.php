<?php
session_start();
include 'dbh.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    echo "Error: No items in cart or user not logged in.";
    exit();
}

$user_id = $_SESSION['user_id'];
$order_date = date("Y-m-d H:i:s");

// Fake payment verification logic
if (!isset($_POST['card_number']) || empty($_POST['card_number'])) {
    echo "Payment failed: Invalid card details.";
    exit();
}

// Process order
$stmt = $conn->prepare("INSERT INTO orders (user_id, product_id, product_name, quantity, total_price, main_image, order_date) VALUES (?, ?, ?, ?, ?, ?, ?)");

foreach ($_SESSION['cart'] as $product_id => $item) {
    $product_name = $item['product_name'];
    $quantity = intval($item['quantity']);
    $total_price = floatval($item['product_price']) * $quantity;
    $main_image = $item['main_image'];

    $stmt->bind_param("iissdss", $user_id, $product_id, $product_name, $quantity, $total_price, $main_image, $order_date);
    $stmt->execute();
}

$stmt->close();

// Clear the cart after successful payment
unset($_SESSION['cart']);

// Redirect to tracking page
header("Location: tracking.php");
exit();
?>
