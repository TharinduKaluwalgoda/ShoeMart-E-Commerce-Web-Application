<?php
session_start();
include 'dbh.php';

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Retrieve form data
    $product_brand = mysqli_real_escape_string($conn, $_POST['product_brand']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
    $table = mysqli_real_escape_string($conn, $_POST['table']);
    

    // Handle file upload
    $image = $_FILES['product_image'];
    $image_name = $image['name'];
    $image_tmp_name = $image['tmp_name'];
    $image_error = $image['error'];
    $image_size = $image['size'];

    // Check if the file was uploaded without errors
    if ($image_error === 0) {
        // Set image upload directory
        $upload_dir = 'images/';
        
        // Ensure the uploads directory exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Define the destination file path with the original image name
        $image_dest = $upload_dir . basename($image_name);

        // Move the uploaded file to the uploads directory
        if (move_uploaded_file($image_tmp_name, $image_dest)) {

            // Prepare the SQL query to insert product data into the selected table
            $query = "INSERT INTO $table (product_brand, product_name, product_price, product_image) 
                      VALUES ('$product_brand', '$product_name', '$product_price', '$image_dest')";
            
            if (mysqli_query($conn, $query)) {
                // Success message
                echo "<script>
                    alert('Product added successfully!');
                    window.location.href = 'admin_products.php'; // Redirect to the product management page
                </script>";
            } else {
                // Database error message
                echo "<script>
                    alert('Error: " . mysqli_error($conn) . "');
                </script>";
            }
        } else {
            // Image upload error message
            echo "<script>
                alert('Error uploading the image.');
            </script>";
        }
    } else {
        // File upload error message
        echo "<script>
            alert('Error: There was an issue with the file upload.');
        </script>";
    }
}
?>
