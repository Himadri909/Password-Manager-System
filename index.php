<?php
session_start();
include('conn.php');


if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM user WHERE email = '$email' AND password = '$password'";
    $run = mysqli_query($conn,$query);

     if(mysqli_num_rows($run)>0){
        $_SESSION['user'] = $email;
        header('Location:dashboard.php');
    }
    else{
        echo "<script>alert('Invalid Email or Password')</script>";
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Password Manager</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar navbar-custom">
<div class="container">
<span class="brand">🔐 Password Manager</span>
<a href="register.php" class="btn btn-outline-primary">Register</a>
</div>
</nav>

<div class="auth-card">

<h4 class="auth-title">Login</h4>

<form method="POST">

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button class="btn btn-primary w-100" name="login">Login</button>

</form>

<p class="text-center mt-3">
New user? <a href="register.php">Create account</a>
</p>

</div>

<div class="footer">
© 2026 Password Manager | Designed by Himadri
</div>

</body>
</html>