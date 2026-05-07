<?php
include 'dbh.php'; // Include the database connection
include 'validate-register-login.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get user input
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $bday = trim($_POST['bday']);
    $email = trim($_POST['email']);
    $pwd = $_POST['pwd'];
    $cpwd = $_POST['cpwd'];

    // Validate registration (alerts included in function)
    validateRegistration($fname, $lname, $bday, $email, $pwd, $cpwd);

    // Check if the email already exists
    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Email already exists! Please use a different email.'); window.location.href='account.php';</script>";
        exit();
    }

    // Hash the password
    $hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);

    // Set default profile picture
    $defaultProfilePic = 'default.png';

    // Insert user into database
    $sql = "INSERT INTO users (fname, lname, birthday, email, password, profile_photo) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssss", $fname, $lname, $bday, $email, $hashedPwd, $defaultProfilePic);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Registration successful! Redirecting to your account...'); window.location.href='account.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.location.href='account.php';</script>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
