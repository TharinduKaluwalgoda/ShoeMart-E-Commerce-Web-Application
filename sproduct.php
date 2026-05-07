<?php
session_start();
include 'dbh.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('No product selected!'); window.location.href='shop.php';</script>";
    exit();
}

$product_id = $_GET['id'];

// Check which table the product exists in
$sql1 = "SELECT * FROM products_1 WHERE product_id = '$product_id'";
$result1 = mysqli_query($conn, $sql1);
$product = mysqli_fetch_assoc($result1);

if (!$product) {
    $sql2 = "SELECT * FROM products_2 WHERE product_id = '$product_id'";
    $result2 = mysqli_query($conn, $sql2);
    $product = mysqli_fetch_assoc($result2);
}

// If no product found, redirect to shop page
if (!$product) {
    echo "<script>alert('Product not found!'); window.location.href='shop.php';</script>";
    exit();
}

// Fetch related color images from product_colors table
$color_images = [];
$sql_colors = "SELECT product_image FROM product_colors WHERE product_id = '$product_id' LIMIT 4";
$result_colors = mysqli_query($conn, $sql_colors);

// Store images in an array
while ($row = mysqli_fetch_assoc($result_colors)) {
    $color_images[] = $row['product_image'];
}

// Ensure the array always has exactly 4 images (fallback to default)
while (count($color_images) < 4) {
    $color_images[] = "default.jpg"; // You can change this to a placeholder image
}

// Handle Add to Cart Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $size = $_POST['size'];
    $quantity = $_POST['quantity'];
    $main_image = $_POST['main_image'];

    if (!$size) {
        echo "<script>alert('Please select a size!');</script>";
    } else {
        $cart_item = [
            'product_id' => $product_id,
            'product_name' => $product['product_name'],
            'product_price' => $product['product_price'],
            'size' => $size,
            'quantity' => $quantity,
            'main_image' => $main_image
        ];

        $_SESSION['cart'][] = $cart_item;

        echo "<script>alert('Product added to cart!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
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
            <li><a href="about.pho">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="account.php">Account</a></li>
            <li><a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a></li>
            <li><a href="tracking.php"><i class="fas fa-shipping-fast"></i></a></li>
        </ul>
    </div>
</section>

<section id="prodetails" class="section-p1">
    <div class="single-pro-image">
        <img src="Images/<?php echo $product['product_image']; ?>" width="100%" id="mainImg" alt="">

        <div class="small-img-group">
            <?php foreach ($color_images as $image) : ?>
                <div class="small-img-col">
                    <img src="Images/<?php echo $image; ?>" width="100%" class="small-img" alt="">
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="single-pro-details">
        <h6><?php echo $product['product_brand']; ?></h6>
        <h4><?php echo $product['product_name']; ?></h4>
        <h2>$<?php echo $product['product_price']; ?></h2>

        <form method="POST">
            <input type="hidden" name="main_image" value="Images/<?php echo $product['product_image']; ?>">

            <select name="size" required>
                <option value="">Select size (US mens)</option>
                <option value="6">6</option>
                <option value="6.5">6.5</option>
                <option value="7">7</option>
                <option value="7.5">7.5</option>
                <option value="8">8</option>
                <option value="8.5">8.5</option>
                <option value="9">9</option>
                <option value="9.5">9.5</option>
                <option value="10">10</option>
            </select>

            <input type="number" name="quantity" value="1" min="1" required>

            <button type="submit" name="add_to_cart" class="normal">Add To Cart</button>
        </form>

        <h4>Product Details</h4>
        <span></span>
    </div>
</section>

		
		<footer class="section-p1">
			<div class="col">
				<img class="logo" src="Images\Logo.png" height="20px" width="160px" class="logo" alt="">
				<h4 id="contact">Contact</h4>
				<p><strong>Address: </strong>4558 Madison Avenue Suite 203, Greenfield, NY 10976,USA</p>
				<p><strong>Phone: </strong>+01 2233 365/+01 3344 765</p>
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
				<a href="privacy.html"><p>© 2024 ShoeMart. All rights reserved.</p></a>
			</div>
			</div>
		</footer>
		
		
		<script>
    var mainImg = document.getElementById("mainImg");
    var smallImg = document.getElementsByClassName("small-img");

    for (let i = 0; i < smallImg.length; i++) {
        smallImg[i].onclick = function () {
            let tempSrc = mainImg.src;
            mainImg.src = smallImg[i].src;
            smallImg[i].src = tempSrc;
        };
    }
</script>



	</body>
</html>