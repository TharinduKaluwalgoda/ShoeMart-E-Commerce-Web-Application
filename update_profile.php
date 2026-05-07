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

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    showAlert("Please log in to update your profile.", "account.php");
}

$user_id = $_SESSION['user_id'];

// Retrieve form data
$fname = mysqli_real_escape_string($conn, $_POST['fname']);
$lname = mysqli_real_escape_string($conn, $_POST['lname']);
$birthday = isset($_POST['bday']) ? mysqli_real_escape_string($conn, $_POST['bday']) : NULL;
$email = mysqli_real_escape_string($conn, $_POST['email']);
$old_password = $_POST['old_password'];
$new_password = $_POST['new_password'];
$confirm_new_password = $_POST['confirm_new_password'];

// Check if the new email already exists for another user
$email_check_query = "SELECT id FROM users WHERE email = ? AND id != ?";
$email_stmt = mysqli_prepare($conn, $email_check_query);
mysqli_stmt_bind_param($email_stmt, "si", $email, $user_id);
mysqli_stmt_execute($email_stmt);
mysqli_stmt_store_result($email_stmt);

if (mysqli_stmt_num_rows($email_stmt) > 0) {
    showAlert("Email is already in use by another account. Please use a different email.", "edit_profile.php");
}
mysqli_stmt_close($email_stmt);

// Fetch the current password from the database
$query = "SELECT password FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    showAlert("User not found.", "account.php");
}

// Verify the old password using password_verify()
if (!empty($old_password) && !password_verify($old_password, $user['password'])) {
    showAlert("Incorrect old password!", "edit_profile.php");
}

// Check if new passwords match before updating
if (!empty($new_password) && !empty($confirm_new_password)) {
    if ($new_password !== $confirm_new_password) {
        showAlert("New passwords do not match!", "edit_profile.php");
    }
}

// File Upload Handling
$profile_pic = $_FILES['profile_pic']['name'];
$profile_tmp_name = $_FILES['profile_pic']['tmp_name'];
$allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];

if (!empty($profile_pic)) {
    $profile_type = mime_content_type($profile_tmp_name);
    if (!in_array($profile_type, $allowed_types)) {
        showAlert("Invalid image format! Only JPG, JPEG, and PNG are allowed.", "edit_profile.php");
    }

    if ($_FILES['profile_pic']['size'] > 2000000) {
        showAlert("Image size is too large! Maximum 2MB allowed.", "edit_profile.php");
    }

    $profile_folder = 'uploads/' . time() . '_' . basename($profile_pic); // Unique filename
    if (!move_uploaded_file($profile_tmp_name, $profile_folder)) {
        showAlert("Error uploading file.", "edit_profile.php");
    }
}

// Construct Update Query
$update_query = "UPDATE users SET fname = ?, lname = ?, email = ?, birthday = ?";
$params = [$fname, $lname, $email, $birthday];
$types = "ssss";

// Update profile picture if uploaded
if (!empty($profile_pic)) {
    $update_query .= ", profile_photo = ?";
    $params[] = $profile_folder;
    $types .= "s";
}

// Update password if a new one is set (Hashing the new password)
if (!empty($new_password)) {
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT); // Hash password
    $update_query .= ", password = ?";
    $params[] = $hashed_password;
    $types .= "s";
}

$update_query .= " WHERE id = ?";
$params[] = $user_id;
$types .= "i";

// Execute Update Query
$stmt = mysqli_prepare($conn, $update_query);
mysqli_stmt_bind_param($stmt, $types, ...$params);

if (mysqli_stmt_execute($stmt)) {
    showAlert("Profile updated successfully!", "account.php");
} else {
    showAlert("Error updating profile: " . mysqli_error($conn), "edit_profile.php");
}

mysqli_stmt_close($stmt);
?>
