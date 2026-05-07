<?php
session_start(); 


if (isset($_SESSION['admin_id'])) {
    
    $admin_id = $_SESSION['admin_id'];
    $admin_email = $_SESSION['admin_email'];
    
    include 'dbh.php'; 

    $query = "SELECT * FROM admins WHERE admin_id = '$admin_id'";
    $result = mysqli_query($conn, $query);
    $admin = mysqli_fetch_assoc($result);
} else {
    
    $admin = null;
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
    
    <link rel="stylesheet" href="editProfilestyle.css"/>
</head>
<body>
    <section id="header">
        <a href="#"><img src="Images/Logo.png" height="20px" width="160px" class="logo" alt="Logo"></a>
        <div>
            <ul id="navbar">
                <li><a class="active" href="account.php">Account</a></li>
                <li><a href="admin_users.php">Manage Users</a></l>
                <li><a href="admin_products.php">Manage Products</a></li>
            </ul>
        </div>
    </section>

    <?php if ($admin): ?>
    <section class="profile-container">
        <h1>User Profile</h1>
        <br>

        <!-- User Info Form -->
        <form action="update_admin_profile.php" method="POST">
             
            <div class="user-info-container">
                <!-- First Name and Last Name -->
                <div class="input-group">
                    <label for="fname">First Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($admin['name']); ?>" required>
                </div>

                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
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
                <a href="privacy.html"><p>© 2024 ShoeMart. All rights reserved.</p></a>
            </div>
        </div>
    </footer>

    
</body>
</html>
