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

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    showAlert("Unauthorized access!", "account.php");
}

// Retrieve user ID to update
if (!isset($_POST['id'])) {
    showAlert("Invalid request!", "admin_users.php");
}

$user_id = $_POST['id']; // User being edited
$fname = mysqli_real_escape_string($conn, $_POST['fname']);
$lname = mysqli_real_escape_string($conn, $_POST['lname']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$birthday = !empty($_POST['birthday']) ? $_POST['birthday'] : NULL;

// Check if the new email exists for another user
$email_check_query = "SELECT id FROM users WHERE email = ? AND id != ?";
$email_stmt = mysqli_prepare($conn, $email_check_query);
mysqli_stmt_bind_param($email_stmt, "si", $email, $user_id);
mysqli_stmt_execute($email_stmt);
mysqli_stmt_store_result($email_stmt);

if (mysqli_stmt_num_rows($email_stmt) > 0) {
    showAlert("Email already exists for another user!", "admin_users.php");
}
mysqli_stmt_close($email_stmt);

// File Upload Handling
$profile_pic = $_FILES['profile_photo']['name'];
$profile_tmp_name = $_FILES['profile_photo']['tmp_name'];
$allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
$profile_folder = null;

if (!empty($profile_pic)) {
    $profile_type = mime_content_type($profile_tmp_name);
    if (!in_array($profile_type, $allowed_types)) {
        showAlert("Invalid image format! Only JPG, JPEG, and PNG are allowed.", "admin_users.php");
    }

    if ($_FILES['profile_photo']['size'] > 2000000) {
        showAlert("Image size is too large! Maximum 2MB allowed.", "admin_users.php");
    }

    $profile_folder = 'uploads/' . time() . '_' . basename($profile_pic);
    if (!move_uploaded_file($profile_tmp_name, $profile_folder)) {
        showAlert("Error uploading file.", "admin_users.php");
    }
}

// Construct Update Query
$update_query = "UPDATE users SET fname = ?, lname = ?, email = ?, birthday = ?";
$params = [$fname, $lname, $email, $birthday];
$types = "ssss";

// Update profile picture if uploaded
if ($profile_folder) {
    $update_query .= ", profile_photo = ?";
    $params[] = $profile_folder;
    $types .= "s";
}

$update_query .= " WHERE id = ?";
$params[] = $user_id;
$types .= "i";

// Execute Update Query
$stmt = mysqli_prepare($conn, $update_query);
mysqli_stmt_bind_param($stmt, $types, ...$params);

if (mysqli_stmt_execute($stmt)) {
    showAlert("User updated successfully!", "admin_users.php");
} else {
    showAlert("Error updating user: " . mysqli_error($conn), "admin_users.php");
}

mysqli_stmt_close($stmt);
?>
