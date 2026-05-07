<?php
session_start(); // Start the session

// Check if the user is logged in
if (isset($_SESSION['user_id'])) {
    // User is logged in, fetch user data
    $user_id = $_SESSION['user_id'];
    $user_email = $_SESSION['user_email'];
    
    include 'dbh.php'; // Include the database connection

    $query = "SELECT * FROM users WHERE id = '$user_id'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
} else {
    // User is not logged in
    $user = null;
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
    <link rel="stylesheet" href="editProfilestyle.css"/>
</head>
<body>
    <section id="header">
        <a href="#"><img src="Images/Logo.png" height="20px" width="160px" class="logo" alt="Logo"></a>
        <div>
            <ul id="navbar">
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a class="active" href="account.html">Account</a></li>
                <li><a href="cart.html"><i class="fa-solid fa-cart-shopping"></i></a></li>
                <li><a href="tracking.html"><i class="fas fa-shipping-fast"></i></a></li>
            </ul>
        </div>
    </section>

    <?php if ($user): ?>
    <section class="profile-container">
        <h1>User Profile</h1>
        <br>

        <!-- User Info Form -->
        <form action="update_profile.php" method="POST" enctype="multipart/form-data">
             <!-- Profile Photo Section -->
        <div class="profile-pic-container">
            <?php if (!empty($user['profile_photo']) && file_exists($user['profile_photo'])) { ?>
                <img src="<?= htmlspecialchars($user['profile_photo']); ?>" alt="Profile Photo" width="150">
            <?php } else { ?>
                <img src="images/default.png" alt="Default Profile Picture" width="150">
            <?php } ?>
            
            <!-- Profile Image Input -->
            <input type="file" id="profile-pic" name="profile_pic" class="profile-pic-upload" accept="image/jpg, image/png, image/jpeg">
        </div>
            <div class="user-info-container">
                <!-- First Name and Last Name -->
                <div class="input-group">
                    <label for="fname">First Name</label>
                    <input type="text" id="fname" name="fname" value="<?php echo htmlspecialchars($user['fname']); ?>" required>
                </div>
                <div class="input-group">
                    <label for="lname">Last Name</label>
                    <input type="text" id="lname" name="lname" value="<?php echo htmlspecialchars($user['lname']); ?>" required>
                </div>

                <!-- Birthday and Email -->
                <div class="input-group">
                    <label for="birthday">Birthday</label>
                    <input type="date" id="birthday" name="bday" value="<?php echo isset($user['birthday']) ? htmlspecialchars($user['birthday']) : ''; ?>">
                </div>
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
            </div>

            <br>
            <!-- Password Section (Old Password, New Password, Confirm New Password) -->
            <h3><b>Change Password Section</b></h3>
            <div class="password-container">
                <div class="input-group">
                    <label for="old_password">Old Password</label>
                    <input type="password" id="old_password" name="old_password">
                </div>
                <div class="input-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password">
                </div>
                <div class="input-group">
                    <label for="confirm_new_password">Confirm New Password</label>
                    <input type="password" id="confirm_new_password" name="confirm_new_password">
                </div>
            </div>

            <!-- Buttons -->
            <button type="submit" class="submit-btn">Save Changes</button>
        </form>
    </section>
    <?php endif; ?>

    <footer class="section-p1">
        <div class="col">
            <img class="logo" src="Images/Logo.png" height="20px" width="160px" alt="Logo">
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
