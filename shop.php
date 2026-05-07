<?php 

session_start();
include 'dbh.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = '$user_id'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
} else {
    $user = null;
    echo "<script>alert('You are not logged in. Please log into your account to view our Products');window.location.href='account.php';</script>";
}

$sql = "SELECT * FROM products_1";
$product_1 = mysqli_query($conn, $sql);

$sql2 = "SELECT * FROM products_2";
$product_2 = mysqli_query($conn, $sql2);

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
                <li><a class="active" href="shop.php">Shop</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="account.php">Account</a></li>
                <?php if($user) { ?> <li><a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a></li> 
                <li><a href="tracking.php"><i class="fas fa-shipping-fast"></i></a></li>
                <?php } ?>
            </ul>
        </div>
    </section>
    <section id="page-header">
        <h2>Walk with Style</h2>
        <p>Save more with coupons up to 50% off!</p>
    </section>
    <section id="product1" class="section-p1">
        <div class="pro-container">
            <?php while($row = mysqli_fetch_assoc($product_1)) { ?>
                <div class="pro" onclick="window.location.href='sproduct.php?id=<?php echo $row['product_id']; ?>'">
                    <img src="Images/<?php echo $row['product_image']; ?>" alt="">
                    <div class="des">
                        <span><?php echo $row['product_brand']; ?></span>
                        <h5><?php echo $row['product_name']; ?></h5>
                        <div class="star">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <h4>$<?php echo $row['product_price']; ?></h4>
                    </div>
                    <a href="#"><i class="fa-solid fa-cart-shopping cart"></i></a>
                </div>
            <?php } ?>

            <?php while($row = mysqli_fetch_assoc($product_2)) { ?>
                <div class="pro" onclick="window.location.href='sproduct.php?id=<?php echo $row['product_id']; ?>'">
                    <img src="Images/<?php echo $row['product_image']; ?>" alt="">
                    <div class="des">
                        <span><?php echo $row['product_brand']; ?></span>
                        <h5><?php echo $row['product_name']; ?></h5>
                        <div class="star">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <h4>$<?php echo $row['product_price']; ?></h4>
                    </div>
                    <a href="#"><i class="fa-solid fa-cart-shopping cart"></i></a>
                </div>
            <?php } ?>
        </div>
    </section>
    <section id="pagination" class="section-p1">
        <a href="#">1</a>
        <a href="#">2</a>
        <a href="#"><i class="fa-solid fa-arrow-right"></i></a>
    </section>
    <footer class="section-p1">
        <div class="col">
            <img class="logo" src="Images/Logo.png" height="20px" width="160px" class="logo" alt="">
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
