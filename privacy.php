<?php

session_start();
include 'dbh.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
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
				<li><a href="about.php">About</a></li>
				<li><a href="contact.php">Contact</a></li>
				<li><a href="account.php">Account</a></li>
				<?php if($user) { ?> <li><a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a></li> 
				<li><a href="tracking.html"><i class="fas fa-shipping-fast"></i></a></li><?php } ?>
			</ul>
		</div>
		
		</section>
		<section id="privacy-policy" class="container my-5">
    <div class="policy-content p-4">
		<center><h2>Privacy Policy</h2></center><br>
        <p><strong>Effective Date:</strong> 11/09/2024</p>
        <p>At <strong>ShoeMart</strong>, we value your privacy and are committed to protecting your personal information. This Privacy Policy outlines how we collect, use, and safeguard your data when you visit our website, interact with us, or make a purchase.</p>
        
        <h4>1. Information We Collect</h4>
        <ul>
            <li><strong>Personal Information:</strong> Name, email address, phone number, and shipping address when you register an account or make a purchase.</li>
            <li><strong>Payment Information:</strong> Payment details, such as credit/debit card information, processed securely via third-party payment gateways.</li>
            <li><strong>Usage Data:</strong> Information about how you use our website, including IP address, browser type, pages visited, and time spent on our site.</li>
            <li><strong>Cookies and Tracking Technologies:</strong> We use cookies to enhance your experience, remember your preferences, and provide personalized content.</li>
        </ul>

        <h4>2. How We Use Your Information</h4>
        <ul>
            <li>To process orders and deliver products.</li>
            <li>To communicate with you about your orders, promotions, and updates.</li>
            <li>To improve our website, products, and services based on your feedback and interactions.</li>
            <li>To prevent fraudulent activities and ensure the security of our services.</li>
        </ul>

        <h4>3. Sharing Your Information</h4>
        <p>We do not sell, trade, or rent your personal information to third parties. We may share your data with:</p>
        <ul>
            <li><strong>Service Providers:</strong> Trusted third-party companies that assist us in operating our website, processing payments, and delivering orders.</li>
            <li><strong>Legal Requirements:</strong> If required by law, we may disclose your information to comply with legal obligations, enforce our terms, or protect our rights.</li>
        </ul>

        <h4>4. Data Security</h4>
        <p>We implement appropriate security measures to protect your personal information from unauthorized access, alteration, and disclosure. However, no online platform can guarantee 100% security.</p>

        <h4>5. Your Rights and Choices</h4>
        <ul>
            <li>Access and review your personal information.</li>
            <li>Update or correct your personal data.</li>
            <li>Request the deletion of your account and personal information.</li>
            <li>Opt-out of receiving marketing emails by clicking the "unsubscribe" link at the bottom of our emails.</li>
        </ul>

        <h4>6. Changes to This Privacy Policy</h4>
        <p>We may update this Privacy Policy from time to time. Any changes will be posted on this page with the revised effective date. We encourage you to review this policy periodically.</p>

        <h4>7. Contact Us</h4>
        <p>If you have any questions or concerns about our Privacy Policy, please contact us at:</p>
        <ul>
            <li><strong>Email:</strong> shoemart@gmail.com</li>
            <li><strong>Phone:</strong> +01 2233 365/+01 3344 765</li>
            <li><strong>Address:</strong> 4558 Madison Avenue Suite 203, Greenfield, NY 10976,USA</li>
        </ul>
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
				<p>© 2024 ShoeMart. All rights reserved.</p>
			</div>
			</div>
		</footer>
	</body>
	

</html>