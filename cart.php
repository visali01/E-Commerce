<?php 
// For starting the session
session_start();

// Requiring the component.php file
require_once('component.php');

if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])){
    foreach($_SESSION['cart'] as &$cartItem){
        if(!isset($cartItem['quantity'])){
            $cartItem['quantity'] = 1;
        }
    }
    unset($cartItem);
}

// For connecting to the database
$host = "localhost";
$user = "root";
$password = "";
$dbname = "ecommerce";
$conn = new mysqli($host,$user,$password,$dbname)
;
//Finding connection error
if($conn->connect_error){
    die ("connection failed!" . $conn->connect_error);
}

//For buying some product and adding some information to the orders table from the database.
if(isset($_POST['buy'])){
    $sql1 = "Select * from user;";
    $result1 = $conn->query($sql1);
    while($row1 = $result1->fetch_assoc()){
        if($row1['email'] == $_SESSION['email']){
            $email = $row1['email'];
            $fullname = $row1['fullname'];
            $address = $row1['address'];
            $email = $row1['email'];

            $sql2 = "Select * from products;";
            $result2 = $conn->query($sql2);
            while($row2 = $result2->fetch_assoc()){
                foreach($_SESSION['cart'] as $key => $value){
                    if($value['product_id'] == $row2['product_id']){
                        $productname = $row2['product_name'];
                        $productprice = $row2['product_price'];
                        $productimg = $row2['product_image'];
                        $seller = "Craig Ben Cadag";

                        $sql3 = "INSERT INTO orders(email, full_name, customer_address, product_name, product_price, seller, order_image) VALUES ('$email','$fullname','$address','$productname','$productprice','Craig Ben Cadag','$productimg');";
                        $result3 = $conn->query($sql3);
                        if($result3 == true){
                            unset($_SESSION['cart'][$key]);
                            $_SESSION['cart'] = array_values($_SESSION['cart']);
                        echo "<script>alert('The Product has been buyed..!')</script>";
                        echo "<script>window.location='cart.php'</script>";
                        }
                        else {
                            echo "<script>alert('Not sucessful')</script>";
                        }
                    }
                }
                
            }
        }
    }
}

// sql commadn on selecting all the products from the products table
$sql = "Select * from products;";
$result = $conn->query($sql);

// For removing products from the cart
if(isset($_POST['update_cart'])){
    $productId = $_POST['product_id'];
    $quantity = max(0, (int)$_POST['quantity']);

    foreach($_SESSION['cart'] as $key => &$value){
        if((string)$value['product_id'] === (string)$productId){
            if($quantity === 0){
                unset($_SESSION['cart'][$key]);
            }else{
                $value['quantity'] = $quantity;
            }
            break;
        }
    }
    unset($value);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header('Location: cart.php');
    exit;
}

if(isset($_POST['remove'])){
    if($_GET['action'] == 'remove'){
        foreach($_SESSION['cart'] as $key => $value){
            if($value['product_id'] == $_GET['id']){
                unset($_SESSION['cart'][$key]);
                $_SESSION['cart'] = array_values($_SESSION['cart']);
                echo "<script>alert('Product has been removed..!')</script>";
                echo "<script>window.location='cart.php'</script>";
            }
        }
    }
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
    <title>My cart</title>
    <style>
        img{
            height: 150px;
            width: 130px;
        }
    </style>
</head>
<body style="background-color: whitesmoke;">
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
            <a href="user.php" class="nav-link ">
                Home
            </a>
        </li>
        <li class="nav-item active dropdown">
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
            <a href="cart.php" class="nav-link active">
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

<!-- The body of the cart -->
<div class="container-fluid" style="margin-top: 100px" >
    <div class="row px-5">
        <div class="col-md-7">
            <div class="shopping-cart">
                <h3>My Cart</h3>
                <hr>
                <?php 
                // for showing all the product in the cart
                if(isset($_SESSION['cart'])){
                    $total = 0;
                while($row = $result->fetch_assoc()){
                    foreach($_SESSION['cart'] as $cartItem){
                        if($row['product_id'] == $cartItem['product_id']){
                            $quantity = isset($cartItem['quantity']) ? (int)$cartItem['quantity'] : 1;
                            cartElement($row['product_image'],$row['product_name'],$row['product_price'], $row['product_id'], $quantity);
                            $total = $total + ($row['product_price'] * $quantity);
                        }
                    }
                }
                }else{
                    echo "<h1>The cart is empty.</h1>";
                }
                ?>


            </div>
        </div>
        <!-- For showing an information about the total of the products in the cart-->
        <div class="col-md-4 offset-md-1 border rounded mt-5 bg-white h-25%">
            <div class="pt-4">
                <h6>Price Details</h6>
                <hr>
                <div class="col-md-6">
                    <?php 
                    if(isset($_SESSION['cart'])){
                        echo "<h6>Price(".cartCount()." Items)</h6>";
                    }else{
                        echo "<h6>Price(0 Items)</h6>";
                    }
                    ?>
                    <h6>Delivery Charges</h6>
                    <h6 class="text-success">FREE</h6>
                    <hr>
                    <h6>Amount Payable</h6>
                </div>
                <div class="col-md-6">
                    <h6>₱ <?php 
                    if(isset($_SESSION['cart'])){
                    echo $total;}
                    else{
                        echo 0;
                    } ?></h6>
                    <hr>
                    <h6 class="text-danger">₱
                    <?php if(isset($_SESSION['cart'])){
                    echo $total;}
                    else{
                        echo 0;
                    } ?></h6>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- for bootsrap script -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
</body>
</html>