<?php
session_start();
include 'dbh.php';

function showAlert($message, $redirect = '') {
    echo "<script>
        alert('$message');
        " . (!empty($redirect) ? "window.location.href='$redirect';" : "") . "
    </script>";
    exit();
}

if (!isset($_SESSION['admin_id'])) {
    showAlert("Please log in to update your profile.", "account.php");
}

$admin_id = $_SESSION['admin_id'];

// Check if form values exist before using them
if (!isset($_POST['name']) || !isset($_POST['email'])) {
    showAlert("Invalid request!", "edit_admin_profile.php");
}

$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$old_password = isset($_POST['old_password']) ? trim($_POST['old_password']) : "";
$new_password = isset($_POST['new_password']) ? trim($_POST['new_password']) : "";
$confirm_password = isset($_POST['confirm_new_password']) ? trim($_POST['confirm_new_password']) : "";

// Check if the new email already exists for another user
$email_check_query = "SELECT admin_id FROM admins WHERE email = ? AND admin_id != ?";
$email_stmt = mysqli_prepare($conn, $email_check_query);
mysqli_stmt_bind_param($email_stmt, "si", $email, $admin_id);
mysqli_stmt_execute($email_stmt);
mysqli_stmt_store_result($email_stmt);

if (mysqli_stmt_num_rows($email_stmt) > 0) {
    showAlert("Email is already in use by another account. Please use a different email.", "edit_admin_profile.php");
}
mysqli_stmt_close($email_stmt);

// Get current admin data to verify old password
$query = "SELECT password FROM admins WHERE admin_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $admin_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$admin = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// If updating password, validate old password
if (!empty($new_password)) {
    if (empty($old_password)) {
        showAlert("Please enter your old password to change it.", "edit_admin_profile.php");
    }
    
    // Verify old password
    if ($old_password !== $admin['password']) {
        showAlert("Incorrect old password!", "edit_admin_profile.php");
    }

    // Check if new password and confirmation match
    if ($new_password !== $confirm_password) {
        showAlert("New password and confirmation do not match!", "edit_admin_profile.php");
    }

    // Update with new password
    $update_query = "UPDATE admins SET name = ?, email = ?, password = ? WHERE admin_id = ?";
    $stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $new_password, $admin_id);
} else {
    // Update without changing password
    $update_query = "UPDATE admins SET name = ?, email = ? WHERE admin_id = ?";
    $stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $admin_id);
}

// Execute update
if (mysqli_stmt_execute($stmt)) {
    $_SESSION['admin_email'] = $email;
    $_SESSION['admin_name'] = $name; 

    showAlert("Profile updated successfully!", "account.php"); 
} else {
    showAlert("Error updating profile: " . mysqli_error($conn), "edit_admin_profile.php");
}

mysqli_stmt_close($stmt);
?>
