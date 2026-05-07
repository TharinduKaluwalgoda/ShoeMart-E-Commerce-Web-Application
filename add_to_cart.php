<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $size = $_POST['size'];
    $quantity = $_POST['quantity'];
    $main_image = $_POST['main_image'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $cart_item = [
        'product_id' => $product_id,
        'product_name' => $product['product_name'], // Add product name
        'product_price' => $product['product_price'], // Add product price
        'size' => $size,
        'quantity' => $quantity,
        'main_image' => $main_image 
    ];
    

    $_SESSION['cart'][] = $cart_item;

    echo "success";
}
?>
