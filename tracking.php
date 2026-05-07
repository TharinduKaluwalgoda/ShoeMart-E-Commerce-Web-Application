<?php
session_start();
include 'dbh.php'; // Ensure database connection

$order_status = 0; // Default: No orders placed

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // Fetch latest order status for the logged-in user
    $query = "SELECT MAX(order_status) AS latest_status FROM orders WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $order_status = $row['latest_status'] ?? 0; // Get the latest order status
    }
    $stmt->close();
}

// Set progress width dynamically
$progress_width = "0%"; // Default: No orders

if ($order_status == 1) {
    $progress_width = "20%";
} elseif ($order_status == 2) {
    $progress_width = "50%";
} elseif ($order_status == 3) {
    $progress_width = "75%";
} elseif ($order_status == 4) {
    $progress_width = "100%";
}

$total_price = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shoemart - Order Tracking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
    <link rel="stylesheet" href="Style.css">
    <link rel="stylesheet" href="tracking-style2.css">
    <style>
        .progress-bar {
            position: absolute;
            top: 15px;
            left: 0;
            width: <?php echo $progress_width; ?>;
            height: 4px;
            background: #ee5e25;
            z-index: 1;
            transition: width 0.4s ease-in-out;
        }
    </style>
</head>
<body>

<section id="header">
    <a href="index.php"><img src="Images/Logo.png" height="20px" width="160px" class="logo" alt=""></a>
    <div>
        <ul id="navbar">
            <li><a href="index.php">Home</a></li>
            <li><a href="shop.php">Shop</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="account.php">Account</a></li>
            <li><a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a></li>
            <li><a class="active" href="tracking.php"><i class="fas fa-shipping-fast"></i></a></li>
        </ul>
    </div>
</section>

<div class="container">
    <br><h2>Order Tracking</h2><br>

    <div class="tracking-container">
        <div class="tracking-steps">
            <div class="progress-bar"></div>

            <div class="step <?php echo ($order_status >= 1) ? 'active' : ''; ?>">
                <span><?php echo ($order_status >= 1) ? '✔' : '1'; ?></span>
                <p>Order Placed</p>
            </div>
            <div class="step <?php echo ($order_status >= 2) ? 'active' : ''; ?>">
                <span><?php echo ($order_status >= 1) ? '✔' : '2'; ?></span>
                <p>Shipped</p>
            </div>
            <div class="step <?php echo ($order_status >= 3) ? 'active' : ''; ?>">
                <span><?php echo ($order_status >= 1) ? '✔' : '3'; ?></span>
                <p>Out for Delivery</p>
            </div>
            <div class="step <?php echo ($order_status >= 4) ? 'active' : ''; ?>">
                <span><?php echo ($order_status >= 1) ? '✔' : '4'; ?></span>
                <p>Delivered</p>
            </div>
        </div>
    </div>

    <div class="order-products">
        <h3><b>Ordered Products</b></h3><br>

        <?php
        if (isset($_SESSION['user_id'])) {
            $query = "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) :
                while ($row = $result->fetch_assoc()) :
                    $subtotal = floatval($row['total_price']);
                    $total_price += $subtotal;
        ?>
                    <div class="product">
                        <img src="<?php echo htmlspecialchars($row['main_image']); ?>" alt="Product Image">
                        <div class="product-info">
                            <p class="product-name"><?php echo htmlspecialchars($row['product_name']); ?></p>
                            <p class="product-quantity">Quantity: <?php echo $row['quantity']; ?></p>
                            <p class="product-total">Total: $<?php echo number_format($subtotal, 2); ?></p>
                        </div>
                    </div>
        <?php 
                endwhile;
        ?>
            <br>
            <div style="text-align: right; font-size: 18px; font-weight: bold;">
                Grand Total: $<?php echo number_format($total_price, 2); ?>
            </div>
        <?php
            else :
                echo "<p>No orders found.</p>";
            endif;

            $stmt->close();
        } else {
            echo "<p>Please log in to view your orders.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>
