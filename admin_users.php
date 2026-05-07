<?php
session_start();
include 'dbh.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: account.php");
    exit();
}

// Fetch all users
$query = "SELECT id, fname, lname, email, birthday, profile_photo FROM users";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shoemart - Manage Users</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
    <link rel="stylesheet" href="Style.css"/>
    <link rel="stylesheet" href="editProfilestyle.css"/>
    <link rel="stylesheet" href="admin_users-style.css" />

</head>
<body>

    <section id="header">
        <a href="#"><img src="Images/Logo.png" height="20px" width="160px" class="logo" alt="Logo"></a>
        <div>
            <ul id="navbar">
                <li><a href="account.php">Account</a></li>
                <li><a class="active" href="admin_users.php">Manage Users</a></li>
                <li><a href="admin_products.php">Manage Products</a></li>
            </ul>
        </div>
    </section>

    <section>
        <center><h2>Manage Users</h2></center>
        <table>
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Birthday</th>
                    <th>Profile Photo</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <form action="admin_update_user.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <td><?= $row['id'] ?></td>
                        <td><input type="text" name="fname" value="<?= htmlspecialchars($row['fname']) ?>"></td>
                        <td><input type="text" name="lname" value="<?= htmlspecialchars($row['lname']) ?>"></td>
                        <td><input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>"></td>
                        <td><input type="date" name="birthday" value="<?= $row['birthday'] ?>"></td>
                        <td>
                            <?php if ($row['profile_photo']): ?>
                                <img src="<?= $row['profile_photo'] ?>" width="50" height="50" alt="Profile">
                            <?php else: ?>
                                No Image
                            <?php endif; ?>
                            <input type="file" name="profile_photo">
                        </td>
                        <td>
                            <button type="submit" class="update-btn">Save</button>
                            <a href="delete_user.php?id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </form>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </section>
        
</body>
</html>
