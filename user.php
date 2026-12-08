<?php 
session_start(); // starting a session
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <title>User Panel</title>
</head>

<!-- Styling for this user panel -->
<style>   
   
    .bg1{
        background-image: url(./img/bg1.jpg);
        padding-top: 80px;
    }
    .bg1 h1{
        font-size: 70px;
    }
    .bg2{
        background-image: url(./img/bg2.jpg);
        padding-top: 100px;
    }
    .bg2 h1{
        font-size: 70px;
    }
    .bg3{
        background-image: url(./img/bg3.jpg);
        padding-top: 100px;
    }
    .bg3 h1{
        font-size: 70px;
    }
    .footer{
        padding-top: 10px;
    }
</style>
<body>

<!-- For nav bar -->
<nav class="navbar fixed-top navbar-expand-sm navbar-dark bg-dark">
    <nav class="container">
        <a href="user.php" class="navbar brand h2 mb-0" style="color: coral; text-decoration:none; margin-right:5px;">O-Shop</a>

        <button type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" class="navbar-toggler" aria-expanded="false" aria-label="toggled navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item active ">
                    <a href="user.php" class="nav-link active ">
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
                    <a href="cart.php" class="nav-link">
                        Cart
                    </a>
                </li>
                <li class="nav-item active">
                    <a href="orders.php" class="nav-link">
                        My Orders
                    </a>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                        Logout <?php echo $_SESSION['email']?>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</nav>
    
<!-- For home panel -->
<div class="container bg1 text-center" style="margin-top:100px; background-color:gray; height:500px; color:whitesmoke">
    <h1>Gadgets</h1>
    <p>For somebody like me, the evolution of gadgets has been blessings.</p>
    <a href="gadgets.php" class="btn btn-lg btn-primary">Buy now!</a>
</div>
<div class="container bg2 text-center" style="margin-top:100px; background-color:gray; height:500px; color:whitesmoke">
    <h1>Clothes</h1>
    <p>Fasion is the armor to survive the reality of every day life.</p>
    <a href="clothes.php" class="btn btn-lg btn-primary">Buy now!</a>
</div>
<div class="container bg3 text-center" style="margin-top:100px; background-color:gray; height:500px; color:black">
    <h1>Accessories</h1>
    <p>Accessories are like vitamins of fasion.</p>
    <a href="accessories.php" class="btn btn-lg btn-primary">Buy now!</a>
</div>

<!-- For Footer -->
<div class="container footer bg-dark text-center" style="margin-top:100px; background-color:gray; height:50px; color:white">
        <p>&copy; 2021</p>
</div>


<!-- For bootstrap script -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
</body>
</html>