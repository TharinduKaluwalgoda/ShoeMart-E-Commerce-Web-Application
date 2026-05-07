<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "Error: User not logged in.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shoemart - Payment</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
    <link rel="stylesheet" href="Style.css">
    <link rel="stylesheet" href="PayStyle.css">
</head>
<body>
<section id="header">
    <a href="index.php"><img src="Images/Logo.png" height="20px" width="160px" class="logo" alt=""></a>        
</section>

<section>
    <div class="container2">
        <form action="process_payment.php" method="POST">
            <div class="row">
                <div class="column">
                    <h3 class="title">Billing Address</h3>
                    <div class="input-box">
                        <span>Full Name :</span>
                        <input type="text" name="fullname" placeholder="Enter your name" required>
                    </div>
                    <div class="input-box">
                        <span>Email :</span>
                        <input type="email" name="email" placeholder="example@gmail.com" required>
                    </div>
                    <div class="input-box">
                        <span>Address :</span>
                        <input type="text" name="address" placeholder="Apartment, Street address" required>
                    </div>
                    <div class="input-box">
                        <span>City :</span>
                        <input type="text" name="city" placeholder="Berlin" required>
                    </div>
                    <div class="flex">
                        <div class="input-box">
                            <span>State :</span>
                            <input type="text" name="state" placeholder="Germany" required>
                        </div>
                        <div class="input-box">
                            <span>Zip Code :</span>
                            <input type="number" name="zip" placeholder="123456" required>
                        </div>
                    </div>
                </div>
                <div class="column">
                    <h3 class="title">Payment</h3>
                    <div class="input-box">
                        <span>Cards Accepted :</span>
                        <img src="Images/card1.png" alt="">
                    </div>
                    <div class="input-box">
                        <span>Name on Card :</span>
                        <input type="text" name="card_name" placeholder="Thomas Shelby" required>
                    </div>
                    <div class="input-box">
                        <span>Credit Card Number :</span>
                        <input type="text" name="card_number" placeholder="1111-2222-3333-4444" required>
                    </div>
                    <div class="input-box">
                        <span>Expire Month :</span>
                        <input type="number" name="exp_month" value="1" min="1" max="12" required>
                    </div>
                    <div class="flex">
                        <div class="input-box">
                            <span>Expire Year :</span>
                            <input type="number" name="exp_year" placeholder="2027" min="2024" max="2050" required>
                        </div>
                        <div class="input-box">
                            <span>CVV :</span>
                            <input type="number" name="cvv" placeholder="123" required>
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn">Proceed</button>
        </form>
    </div>
</section>

<footer class="section-p1">
    <div class="col">
        <img class="logo" src="Images/Logo.png" height="20px" width="160px" alt="">
        <h4 id
