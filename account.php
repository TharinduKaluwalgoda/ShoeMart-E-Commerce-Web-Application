
<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate"); // Prevent caching
header("Pragma: no-cache");
header("Expires: 0");

include 'dbh.php';
include 'validate-register-login.php';

$user = null;
$admin = null;

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    
} elseif (isset($_SESSION['admin_id'])) {
    $admin_id = $_SESSION['admin_id'];
    $query = "SELECT * FROM admins WHERE admin_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $admin_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Shoemart</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
        <link rel="stylesheet" href="Style.css"/>
        <link rel="stylesheet" href="style2.css"/>
        <link rel="stylesheet" href="profile-style.css"/>
    </head>
    <body>
        <section id="header">
            <a href="index.php"><img src="Images\Logo.png" height="20px" width="160px" class="logo" alt=""></a>
            <div>
            <ul id="navbar">
            <?php if (!$admin): // Show these links only if an admin is NOT logged in ?>
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a class="active" href="account.php">Account</a></li>
            <?php endif; ?>

            <?php if ($user): ?> 
                <li><a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a></li>
                <li><a href="tracking.php"><i class="fas fa-shipping-fast"></i></a></li> 
            <?php endif; ?>

            <?php if ($admin): ?>
                <li><a class="active" href="account.php">Account</a></li>
                <li><a href="admin_users.php">Manage Users</a></li>
                <li><a href="admin_products.php">Manage Products</a></li>
            <?php endif; ?>
        </ul>
            </div>
        </section>

        <?php if ($user): ?>
			<div class="profile-container">
                <h1>User Profile</h1>
                <div class="profile-pic">
                <?php if (!empty($user['profile_photo']) && file_exists($user['profile_photo'])) { ?>
                    <img src="<?= htmlspecialchars($user['profile_photo']); ?>" alt="Profile Photo" width="150">
                <?php } else { ?>
                    <img src="images/default.png" alt="Default Profile Picture" width="150">
                <?php } ?>


                </div>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($user['fname'] . ' ' . $user['lname']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <a href="edit_profile.php" class="edit-profile-btn">Edit Profile</a>
                <a href="logout.inc.php" class="logout-btn">Logout</a>

            </div>

        <?php elseif ($admin): ?>
            <div class="profile-container">
            <h2>Welcome, Admin (<?php echo htmlspecialchars($admin['name']); ?>)</h2>

            <div>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($admin['name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($admin['email']); ?></p>
                <a href="edit_admin_profile.php" class="edit-profile-btn">Edit Profile</a>
                <a href="logout.inc.php" class="logout-btn">Logout</a>
            </div>
        </div>

        <?php else: ?>

        <section id="login1">
            <div class="container">
                <div class="curved-shape"></div>
                <div class="curved-shape2"></div>
                <div class="form-box Login">
                    <h2 class="animation" style="--D:0; --S:21">Login to Your Account</h2>
                    <form action="login.inc.php" method="post">
                        <div class="input-box animation" style="--D:1; --S:22">
                            <input type="email" name="email" required>
                            <label for="">email</label>
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div class="input-box animation" style="--D:2; --S:23">
                            <input type="password" name="pwd" required>
                            <label for="">Password</label>
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <div class="input-box animation" style="--D:3; --S:24">
                            <button class="btn" type="submit">Login</button>
                        </div>
                        <div class="regi-link animation" style="--D:4; --S:25">
                            <p>Don't have an Account ? <a href="#" class="SignUpLink">Sign Up</a></p>
                        </div>
                    </form>
                </div>
                <div class="info-content Login">
                    <h2 class="animation" style="--D:0; --S:20">WELCOME BACK!</h2>
                    <p class="animation" style="--D:1; --S:21">Welcome back to Shoemart! We’re excited to have you again. Explore our new arrivals and enjoy personalized deals made just for you! Happy shopping!</p>
                </div>

                <div class="form-box Register">
                    <h2 class="animation" style="--li:17; --S:0;">Register</h2>
                    <form action="register.inc.php" method="post">
                        <div class="grid-container">
                            <div class="input-box animation" style="--li:18; --S:1;">
                                <input type="text" name="fname" required>
                                <label for="">First Name</label>
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <div class="input-box animation" style="--li:19; --S:2;">
                                <input type="text" name="lname" required>
                                <label for="">Last Name</label>
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <div class="input-box animation" style="--li:20; --S:3;">
                                <input type="date" name="bday" required>
                                <label for="">BirthDay</label>
                                <i class="fa-solid fa-calendar"></i>
                            </div>
                            <div class="input-box animation" style="--li:21; --S:4;">
                                <input type="email" name="email" required>
                                <label for="">Email</label>
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div class="input-box animation" style="--li:22; --S:5;">
                                <input type="password" name="pwd" required>
                                <label for="">Password</label>
                                <i class="fa-solid fa-lock"></i>
                            </div>
                            <div class="input-box animation" style="--li:23; --S:6;">
                                <input type="password" name="cpwd" required>
                                <label for="">Confirm Password</label>
                                <i class="fa-solid fa-lock"></i>
                            </div>
                        </div>
                        <div class="input-box animation" style="--li:24; --S:7;">
                            <button class="btn" type="submit">Register</button>
                        </div>
                        <div class="regi-link animation" style="--li:25; --S:8;">
                            <p>Already have an Account? <a href="#" class="SignInLink">Login</a></p>
                        </div>
                    </form>
                </div>
                <div class="info-content Register">
                    <h2 class="animation" style="--li:17; --S:0;">WELCOME</h2>
                    <p class="animation" style="--li:18; --S:0">Join Shoemart today! Sign up to unlock exclusive deals, discover new styles, and enjoy shopping.</p>
                </div>
            </div>
        </section>

        <?php endif; ?>

        <footer class="section-p1">
            <div class="col">
                <img class="logo" src="Images\Logo.png" height="20px" width="160px" class="logo" alt="">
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

        <script src="sign.js"></script>
    </body>
</html>
