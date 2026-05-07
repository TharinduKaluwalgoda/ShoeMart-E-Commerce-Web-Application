<?php
session_start();
include 'dbh.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: account.php");
    exit();
}

// Fetch all products from both tables
$query1 = "SELECT * FROM products_1";
$query2 = "SELECT * FROM products_2";
$result1 = mysqli_query($conn, $query1);
$result2 = mysqli_query($conn, $query2);

// Fetch all product colors
$query_colors = "SELECT * FROM product_colors";
$result_colors = mysqli_query($conn, $query_colors);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shoemart - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
    <link rel="stylesheet" href="Style.css"/>
    <link rel="stylesheet" href="editProfilestyle.css"/>
    <link rel="stylesheet" href="admin_products-style.css"/>

</head>
<body>

    <section id="header">
        <a href="#"><img src="Images/Logo.png" height="20px" width="160px" class="logo" alt="Logo"></a>
        <div>
            <ul id="navbar">
                <li><a href="account.php">Account</a></li>
                <li><a href="admin_users.php">Manage Users</a></li>
                <li><a class="active" href="admin_products.php">Manage Products</a></li>
            </ul>
        </div>
    </section>

    <section>

    <h2>Add New Product</h2>
    <form class="form-container" action="add_product.php" method="POST" enctype="multipart/form-data">
        <label for="product_brand">Brand</label>
        <input type="text" class="form-input" id="product_brand" name="product_brand" required>

        <label for="product_name">Product Name</label>
        <input type="text" class="form-input" id="product_name" name="product_name" required>

        <label for="product_price">Price</label>
        <input type="text" class="form-input" id="product_price" name="product_price" required>


        <label for="product_image">Product Image</label>
        <input type="file" class="form-file" id="product_image" name="product_image" required>

        <label for="table">Select Table</label>
        <select class="form-select" id="table" name="table" required>
            <option value="products_1">Table 1</option>
            <option value="products_2">Table 2</option>
        </select>

       <center> <button type="submit" class="form-button">Add Product</button></center>
    </form>




        <h2>Manage Products</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Brand</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result1)): ?>
                <tr>
                    <form action="update_product.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                        <input type="hidden" name="table" value="products_1">
                        <td><?= $row['product_id'] ?></td>
                        <td><input type="text" name="product_brand" value="<?= htmlspecialchars($row['product_brand']) ?>"></td>
                        <td><input type="text" name="product_name" value="<?= htmlspecialchars($row['product_name']) ?>"></td>
                        <td><input type="text" name="product_price" value="<?= htmlspecialchars($row['product_price']) ?>"></td>
                        <td>
                            <img src="images/<?= $row['product_image'] ?>" width="50" height="50">
                            <input type="file" name="product_image">
                        </td>
                        <td>
                            <button type="submit" class="update-btn">Save</button>
                            <a href="delete_product.php?id=<?= $row['product_id'] ?>&table=products_1" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </form>
                </tr>
                <?php endwhile; ?>
                
                <?php while ($row = mysqli_fetch_assoc($result2)): ?>
                <tr>
                    <form action="update_product.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                        <input type="hidden" name="table" value="products_2">
                        <td><?= $row['product_id'] ?></td>
                        <td><input type="text" name="product_brand" value="<?= htmlspecialchars($row['product_brand']) ?>"></td>
                        <td><input type="text" name="product_name" value="<?= htmlspecialchars($row['product_name']) ?>"></td>
                        <td><input type="text" name="product_price" value="<?= htmlspecialchars($row['product_price']) ?>"></td>
                        <td>
                            <img src="images/<?= $row['product_image'] ?>" width="50" height="50">
                            <input type="file" name="product_image">
                        </td>
                        <td>
                            <button type="submit" class="update-btn">Save</button>
                            <a href="delete_product.php?id=<?= $row['product_id'] ?>&table=products_2" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </form>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h2>Manage Product Colors</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product ID</th>
                    <th>Color Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result_colors)): ?>
                <tr>
                    <form action="update_product_color.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <td><?= $row['id'] ?></td>
                        <td><input type="text" name="product_id" value="<?= $row['product_id'] ?>"></td>
                        <td>
                            <img src="images/<?= $row['product_image'] ?>" width="50" height="50">
                            <input type="file" name="product_image">
                        </td>
                        <td>
                            <button type="submit" class="update-btn">Save</button>
                            <a href="delete_product_color.php?id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </form>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </section>
</body>
</html>
