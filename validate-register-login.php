<?php

function validateRegistration($fname, $lname, $bday, $email, $password, $confirmPassword) {
    if (empty($fname)) {
        echo "<script>alert('First name is required.'); window.location.href='account.php';</script>";
        exit();
    }

    if (empty($lname)) {
        echo "<script>alert('Last name is required.'); window.location.href='account.php';</script>";
        exit();
    }

    if (empty($bday)) {
        echo "<script>alert('Birthdate is required.'); window.location.href='account.php';</script>";
        exit();
    }

    if (empty($email)) {
        echo "<script>alert('Email is required.'); window.location.href='account.php';</script>";
        exit();
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format.'); window.location.href='account.php';</script>";
        exit();
    }

    if (empty($password)) {
        echo "<script>alert('Password is required.'); window.location.href='account.php';</script>";
        exit();
    } elseif (strlen($password) < 6) {
        echo "<script>alert('Password must be at least 6 characters.'); window.location.href='account.php';</script>";
        exit();
    }

    if ($password !== $confirmPassword) {
        echo "<script>alert('Passwords do not match.'); window.location.href='account.php';</script>";
        exit();
    }
}
?>
