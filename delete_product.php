<?php
session_start();
include 'dbh.php';

// Check if the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: account.php");
    exit();
}

// Check if the product ID and table name are passed through the URL
if (isset($_GET['id']) && isset($_GET['table'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['id']);
    $table = mysqli_real_escape_string($conn, $_GET['table']);

    // Make sure the table is valid (to prevent SQL injection)
    $valid_tables = ['products_1', 'products_2'];
    if (in_array($table, $valid_tables)) {
        // Prepare the SQL query to delete the product
        $query = "DELETE FROM $table WHERE product_id = '$product_id'";

        // Execute the query
        if (mysqli_query($conn, $query)) {
            // Redirect with success message
            header("Location: admin_products.php?success=Product deleted successfully.");
            exit();
        } else {
            // If there's an error deleting the product, show an error message
            echo "Error deleting product: " . mysqli_error($conn);
        }
    } else {
        echo "Invalid table.";
    }
} else {
    // If product ID or table is not provided, redirect to the admin products page
    header("Location: admin_products.php");
    exit();
}
