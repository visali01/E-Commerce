<?php
// for connecting to the database
$host = "localhost";
$user = "root";
$password = "";
$dbname = "ecommerce";
$conn = new mysqli($host,$user,$password,$dbname)
;
$warning ="";
$error = "";
// starting the session
session_start();

// for finding the connection error
if($conn->connect_error){
    die ("connection failed!" . $conn->connect_error);
}

// For signing a new user account
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $fullname = $_POST['fullname'];
    $cellnum = $_POST['cellnumber'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("INSERT INTO user (email, password, fullname, address, cellnumber, access) VALUES (?, ?, ?, ?, ?, 'user')");
    if($stmt){
        $stmt->bind_param("sssss", $email, $password, $fullname, $address, $cellnum);
        if($stmt->execute()){
            header("Location: index.php");
            exit;
        }
        $error = "Unable to create the account. The email may already be registered.";
        $stmt->close();
    }else{
        $error = "Unable to create the account.";
    }
}
?> 

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <!-- for styling this signup panel -->
    <style>
        body { background-image: url("img/peach.jpg");
        background-size: cover;
        height: 680px;
         }
        form{
            background-color: whitesmoke;
            padding: 20px;
            box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.2);
            border-radius: 15px;
        };
        input [type = "email"]{
            display: block;
            margin : 0 auto;
        }
    </style>
    <title>Login</title>
  </head>
  <body>
    <!-- The body of the Signup panel -->
    <div class="text-center mt-5">
        <form method="post" style="max-width:480px; margin:auto">
            <h1 class="mt-4 mb-4" style="color:coral;">O-Shop</h1>
            <h2 class="h3 mb-3 font-weight-normal">Please Sign in</h2>
            <?php if($error !== ""): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <label class="sr-only">Email:</label>
            <input type="email" name="email" class="form-control" style="max-width: 270px;  margin : 0 auto;" placeholder="Email" required autofocus>
            <label class="sr-only mt-3">Password:</label>
            <input type="password" name="password" class="form-control" placeholder="Password" style="max-width: 270px;  margin : 0 auto;" required >
            <label class="sr-only mt-3">Full name:</label>
            <input type="text" name="fullname" class="form-control" placeholder="Full name" style="max-width: 270px;  margin : 0 auto;" required >
            <label class="sr-only mt-3">Mobile Number:</label>
            <input type="number" name="cellnumber" class="form-control" placeholder="Cellphone number" style="max-width: 270px;  margin : 0 auto;" required >
            <label class="sr-only mt-3">Address:</label>
            <input type="text" name="address" class="form-control" placeholder="Address" style="max-width: 270px;  margin : 0 auto;" required >
            <div class="mt-3">
                <button class="btn btn-lg btn-primary btn-block" type="submit">Sign In</button>
            </div>
        </form>
    </div>


     <!-- For bootsrap script  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
  </body>