<?php
session_start(); // Start the session

// Unset session variables
unset($_SESSION['user_id']);
unset($_SESSION['user_email']);

// Destroy the session
session_destroy();

// Redirect back to account.php
header("Location: account.php");
exit();
