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
                    <li><a href="about.php">About</a></li>
                    <li><a class="active" href="contact.php">Contact</a></li>
                    <li><a href="account.php">Account</a></li>
                    <?php if($user) { ?> <li><a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a></li> 
                    <li><a href="tracking.html"><i class="fas fa-shipping-fast"></i></a></li>
                    <?php } ?>
                </ul>
            </div>
            
            </section>
            <section id="page-header" class="contact-header">
                <h2>Contact Us</h2>
                <p>Contact us anytime for questions, support, or product assistance.</p>
            </section>
           
            <section id="about-feature" class="section-p1">
                <div class="fe-box-about">
                    <i class="fa-solid fa-location-dot"></i>
                    <p>4558 Madison Avenue Suite 203, Greenfield, NY 10976,USA</P>
                </div>
                <div class="fe-box-about">
                    <i class="fa-solid fa-envelope"></i>
                    <p>shoemart@email.com</P>
                </div>
                <div class="fe-box-about">
                    <i class="fa-solid fa-phone"></i>
                    <p>+01 2233 365/+01 3344 765</P>
                </div>
                <div class="fe-box-about">
                    <i class="fa-solid fa-clock"></i>
                    <p>Monday - Saturday: 9.00am to 4.00pm</P>
                </div>
            </section>
                
            </section>
            <section id="form-details">
                <form action="">
                    <span>LEAVE A MESSAGE</span>
                    <h2>We Love to Hear From You</h2>
                    <input type="text" placeholder="Your Name" required>
                    <input type="email" placeholder="E-mail" required>
                    <input type="text" placeholder="subject" required>
                    <textarea name="" cols="30" rows="10" placeholder="Your Message"></textarea required>
                    <button class="normal">Submit</button>
                </form>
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