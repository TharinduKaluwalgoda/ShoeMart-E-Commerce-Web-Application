<?php
session_start();
include 'dbh.php'; // Ensure you have database connection

// Handle Remove Item
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    unset($_SESSION['cart'][$remove_id]);
    header("Location: cart.php");
    exit();
}

// Handle Update Quantity
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $product_id => $quantity) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] = max(1, intval($quantity));
        }
    }
    header("Location: cart.php");
    exit();
}

// Calculate Total Price
$total_price = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shoemart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
    <link rel="stylesheet" href="Style.css">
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
                <li><a class="active" href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a></li>
                <li><a href="tracking.php"><i class="fas fa-shipping-fast"></i></a></li>
            </ul>
        </div>
    </section>

    <section id="page-header" class="cart-header"></section>

    <section id="cart">
        <div class="small-container cart-page">
            <?php if (!empty($_SESSION['cart'])) : ?>
                <form method="POST" action="cart.php">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['cart'] as $product_id => $item) :
                                $subtotal = floatval($item['product_price']) * intval($item['quantity']);

                                $total_price += $subtotal;
                            ?>
                                <tr>
                                    <td>
                                        <div class="cart-info">
                                             <img src="<?php echo htmlspecialchars($item['main_image']); ?>" alt="">
                                            <div>
                                            <p><?php echo htmlspecialchars($item['product_name']); ?></p>
                                            <small>Price: $<?php echo number_format($item['product_price'], 2); ?></small>

                                                <a href="cart.php?remove=<?php echo $product_id; ?>">Remove</a>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="number" name="quantities[<?php echo $product_id; ?>]" value="<?php echo $item['quantity']; ?>" min="1">
                                    </td>
                                    <td>$<?php echo number_format($subtotal, 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <button type="submit" name="update_cart" class="normal">Update Cart</button>
                </form>

                <div class="subtotal">
                    <h3>Cart Totals</h3>
                    <table>
                        <tr>
                            <td>Cart subtotal</td>
                            <td>$<?php echo number_format($total_price, 2); ?></td>
                        </tr>
                        <tr>
                            <td>Shipping</td>
                            <td>Free</td>
                        </tr>
                        <tr>
                            <td><strong>Total</strong></td>
                            <td><strong>$<?php echo number_format($total_price, 2); ?></strong></td>
                        </tr>
                    </table>
                    <a href="pay.php"><button class="normal">Proceed to Payment</button></a>
                </div>
            <?php else : ?>
                <h2>Your cart is empty.</h2>
            <?php endif; ?>
        </div>
    </section>

    <footer class="section-p1">
        <div class="col">
            <img class="logo" src="Images/Logo.png" height="20px" width="160px" alt="">
            <h4 id="contact">Contact</h4>
            <p><strong>Address: </strong>4558 Madison Avenue Suite 203, Greenfield, NY 10976, USA</p>
            <p><strong>Phone: </strong>+01 2233 365 / +01 3344 765</p>
            <p><strong>Hours: </strong>9:00 - 18:00, Monday - Saturday</p>
            <div class="follow">
                <h4>Follow Us</h4>
                <div class="icon">
                    <i class="fab fa-facebook-f"></i>
                    <i class="fab fa-twitter"></i>
                    <i class="fab fa-instagram"></i>
                    <i class="fab fa-pinterest-p"></i>
                </div>
            </div>
            <br>
            <div class="copyright">
                <a href="privacy.php"><p>© 2024 ShoeMart. All rights reserved.</p></a>
            </div>
        </div>
    </footer>
</body>
</html>
