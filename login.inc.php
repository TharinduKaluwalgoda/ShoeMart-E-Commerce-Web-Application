<?php
session_start(); // Start session
include 'dbh.php'; // Database connection



if (isset($_POST['email'], $_POST['pwd'])) {
    // Get user input
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pwd = mysqli_real_escape_string($conn, $_POST['pwd']);

    // Check if the email exists in the users table (for normal users)
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Verify the password (hashed for users)
        if (password_verify($pwd, $row['password'])) {
            // Set session for user
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['role'] = 'user';

            // Redirect user
            echo "<script>alert('Login successful! Redirecting to your account...'); window.location.href='account.php';</script>";
            exit();
        } else {
            echo "<script>alert('Invalid password!');window.location.href='account.php';</script>";
            exit();
        }
    }

    // Check if the email exists in the admins table (for admins)
    $query_admin = "SELECT * FROM admins WHERE email = '$email'";
    $result_admin = mysqli_query($conn, $query_admin);

    if (mysqli_num_rows($result_admin) > 0) {
        $admin = mysqli_fetch_assoc($result_admin);

        // Directly compare passwords (plain text for admins)
        if ($pwd === $admin['password']) {
            // Set session for admin
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['role'] = 'admin';

            // Redirect admin
            echo "<script>alert('Admin login successful! Redirecting to admin panel...'); window.location.href='account.php';</script>";
            exit();
        } else {
            echo "<script>alert('Invalid password!');window.location.href='account.php';</script>";
            exit();
        }
    }

    // If no user or admin is found
    echo "<script>alert('User does not exist!');window.location.href='account.php';</script>";
}
?>
