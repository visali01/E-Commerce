<?php
// for connecting to the databasse
$host = "localhost"; 
$user = "root";
$password = "";
$dbname = "ecommerce";
$conn = new mysqli($host,$user,$password,$dbname);
// starting the session
session_start();
$error = "";

// finding connection error
if($conn->connect_error){
    die ("connection failed!" . $conn->connect_error);
}

// for filtering the user account
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT email, password, access FROM user WHERE email = ? LIMIT 1");
    $row = null;
    if($stmt){
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
    }

    if($row && hash_equals((string)$row['password'], (string)$password)){
        $_SESSION['email'] = $row['email'];

        if($row['access'] === "admin"){
            header("Location: admin.php");
            exit;
        }

        if($row['access'] === "user" || empty($row['access'])){
            header("Location: user.php");
            exit;
        }
    }

    $error = "Invalid email or password.";
}
?> 
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <!-- Styling for this login panel -->
    <style>
        body { background-image: url("img/peach.jpg");
                background-size: cover;
             }
        form{
            background-color: whitesmoke;
            padding: 20px;
            box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.2);
            border-radius: 14px;
        };
        input [type = "email"]{
            display: block;
            margin : 0 auto;
        }
    </style>
    <title>Login</title>
  </head>
  <body>
    <!-- Body of Login Panel -->
    <div class="text-center mt-5">
        <form method="post" style="max-width:480px; margin:auto">
            <h1 class="mt-4 mb-4" style="color:coral;">O-Shop</h1>
            <h2 class="h3 mb-3 font-weight-normal">Please Log in</h2>
            <?php if($error !== ""): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <label class="sr-only">Email:</label>
            <input type="email" name="email" class="form-control" style="max-width: 270px;  margin : 0 auto;" placeholder="Email" required autofocus>
            <label class="sr-only mt-3">Password:</label>
            <input type="password" name="password" class="form-control" placeholder="Password" style="max-width: 270px;  margin : 0 auto;" required >
            <div class="checkbox mt-3">
                <label>
                    <input type="checkbox" value="remember-me" >
                    Remember me
                </label>
            </div>
            <div class="mt-3">
                <button class="btn btn-lg btn-primary btn-block" type="submit">Login</button>
                <h4 class="mt-3">Or</h4>
                <a href="signup.php">Signup</a>
            </div>
        </form>
    </div>

    <!-- For bootsrap script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
  </body>
</html>