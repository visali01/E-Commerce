<?php 
// starting the session
session_start();
// requiring the component.php file
require_once('component.php');

// for connecting to the database
$host = "localhost";
$user = "root";
$password = "";
$dbname = "ecommerce";
$conn = new mysqli($host,$user,$password,$dbname)
;
// for finding connection error
if($conn->connect_error){
    die ("connection failed!" . $conn->connect_error);
}


// sql command on selecting all data from orders table
$sql = "Select * from orders";
$result = $conn->query($sql);



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
    <title>My cart</title>
    <!-- For styling this order panel -->
    <style>
        img{
            height: 170px;
            width: 130px;
        }
    </style>
</head>
<body style="background-color: whitesmoke;">
 <!-- For navigation bar  -->
<nav class="navbar fixed-top navbar-expand-sm navbar-dark bg-dark">
    <nav class="container">
        <a href="user.php" class="navbar brand h2 mb-0" style="color: coral; text-decoration:none; margin-right:5px;">O-Shop</a>

            <button type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" class="navbar-toggler" aria-expanded="false" aria-label="toggled navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

    <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
        <li class="nav-item ">
            <a href="user.php" class="nav-link">
                Home
            </a>
        </li>
        <li class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Categories
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li>
                    <a href="gadgets.php" class="dropdown-item">Gadgets</a>
                </li>
                <li>
                    <a href="clothes.php" class="dropdown-item">Clothes</a>
                </li>
                <li>
                    <a href="accessories.php" class="dropdown-item">Accessories</a>
                </li>
            </ul>
        </li>
        <li class="nav-item active">
            <a href="cart.php" class="nav-link">
                <i class="fas fa-shopping-cart"></i>
                Cart
                <?php
                echo '<span id="cart_count" class="text-warning">'.cartCount().'</span>';
                ?>
            </a>
            <span></span>
        </li>
        <li class="nav-item active">
            <a href="orders.php" class="nav-link active">
                My Orders
            </a>
        </li>
        <li class="nav-item active">
            <a href="logout.php" class="nav-link">
                Logout <?php echo $_SESSION['email']?>
            </a>
        </li>
    </ul>
    </div>
    </nav>
</nav>

<!-- The body of the user order panel -->
<div class="container-fluid" style="margin-top: 100px">
    <div class="row px-5">
        <div class="col-md-7">
            <div class="shopping-cart">
                <h3>My Orders</h3>
                <hr>
                <?php 
                // showing all user orders
                while($row = $result->fetch_assoc()){
                    if($row['email'] == $_SESSION['email']){
                    OrdersElement($row['order_image'], $row['product_name'],$row['email'],$row['full_name'],$row['customer_address'],$row['product_price'],$row['seller'],$row['order_id']); 
                }
                
                }
                ?>
            

            </div>
        </div>
    </div>
</div>

<!-- For bootrap script -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
</body>
</html>