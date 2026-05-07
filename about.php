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
}
?>


<DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8">
		<meta http-equive="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Shoemart</title>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
		<link rel="stylesheet" href="Style.css">
		
	</head>
	<body>
		<section id="header">
			<a href="index.php"><img src="Images\Logo.png" height="20px" width="160px" class="logo" alt=""></a>
		<div>
			<ul id="navbar">
				<li><a href="index.php">Home</a></li>
				<li><a href="shop.php">Shop</a></li>
				<li><a class="active" href="about.php">About</a></li>
				<li><a href="contact.php">Contact</a></li>
				<li><a href="account.php">Account</a></li>
				<?php if($user) { ?> <li><a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a></li>
				<li><a href="tracking.php"><i class="fas fa-shipping-fast"></i></a></li> 
				<?php } ?>
			</ul>
		</div>
		
		</section>
		<section id="page-header" class="about-header">
			<h2>#AboutUs</h2>
			<p>Shoemart: Your go-to destination for stylish, quality footwear online.</p>
		</section>
		<section id="about-head" class="section-p1">
		<img src="Images/aboutus.png" alt="">
			<div>
				<h2>Who We Are?</h2>
				<p>Shoemart is your ultimate destination for quality footwear that combines style, comfort, and affordability. We pride ourselves on providing a wide range of options, from everyday essentials to the latest trends in athletic and casual shoes. Our mission is to deliver an easy and enjoyable online shopping experience, with dedicated customer service and fast, reliable shipping. Whether you're looking for a bold statement piece or the perfect everyday shoe, Shoemart is here to meet all your footwear needs. Step up your style with Shoemart!</p>
				<br><br>
				
				<marquee bgcolor="#ccc" loop="-1" scrollamount="5" width="100%">Join the Shoemart Family – Subscribe for Updates!</marquee>
			</div>
		</section>
		<section id="feature" class="section-p1">
			<div class="fe-box">
				<img src="Images/feature2.png">
				<h6>Online Order</h6>
			</div>
			<div class="fe-box">
				<img src="Images/feature1.png">
				<h6>Free Shipping</h6>
			</div>
			<div class="fe-box">
				<img src="Images/feature5.png">
				<h6>Fast Delivery</h6>
			</div>
			<div class="fe-box">
				<img src="Images/feature3.png">
				<h6>Save Money</h6>
			</div>
			<div class="fe-box">
				<img src="Images/feature4.png">
				<h6>Promotions</h6>
			</div>
			<div class="fe-box">
				<img src="Images/feature7.png">
				<h6>Support</h6>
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
				<a href="privacy.php"><p>© 2024 ShoeMart. All rights reserved.</p></a>
			</div>
			</div>
		</footer>
	</body>
	

</html>