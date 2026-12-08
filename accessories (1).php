<?php 
// for starting the session
session_start();

//For requiring this component.php file
require_once('component.php');

// For connecting to the database
$host = "localhost";
$user = "root";
$password = "";
$dbname = "ecommerce";
$conn = new mysqli($host,$user,$password,$dbname)
;
// For finding the connection error
if($conn->connect_error){
    die ("connection failed!" . $conn->connect_error);
}

// sq; command on selecting all the products where the product id is greater than 8 and lessthan 13
$sql = "Select * from products where product_id > 8 and product_id < 13;";
$result = $conn->query($sql);


// For adding the product to the cart
if(isset($_POST['add'])){
    addToCart($_POST['product_id']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
    <title>O-shop Gadgets</title>
    <style>
    img{
       max-width: 100%;
       height: auto;
    }
    </style>
</head>
<body>
    <!-- For navigation menu -->
<nav class="navbar fixed-top navbar-expand-sm navbar-dark bg-dark">
    <nav class="container">
        <a href="user.php" class="navbar brand h2 mb-0" style="color: coral; text-decoration:none; margin-right:5px;">O-Shop</a>

            <button type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" class="navbar-toggler" aria-expanded="false" aria-label="toggled navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

    <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
        <li class="nav-item active ">
            <a href="user.php" class="nav-link">
                Home
            </a>
        </li>
        <li class="nav-item active dropdown">              
            <a href="#" class="nav-link active dropdown-toggle" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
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
            <a href="orders.php" class="nav-link">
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

<!-- For showing all the accessories product -->
<div class="container">
    <div class="row text-center py-5">
        <?php 
        while($row = $result->fetch_assoc()){
            component($row['product_name'], $row['old_product_price'],$row['product_price'],$row['product_image'],$row['product_info'],$row['product_id']); 
        }
        ?>
    </div>
</div>

<!-- For bootsrap script -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
</body>
</html>