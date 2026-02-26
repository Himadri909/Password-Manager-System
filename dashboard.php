<?php
session_start();
include('conn.php');

if(!isset($_SESSION['user'])){
    header("Location:index.php");
}

$email = $_SESSION['user'];

if(isset($_POST['add'])){
    $platform = $_POST['platform'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "INSERT INTO passwords(user_email,platform,username,password)
              VALUES('$email','$platform','$username','$password')";

    $run = mysqli_query($conn,$query);

    if($run){
        header("Location:dashboard.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Password Manager Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-custom">
<div class="container">

<span class="brand">🔐 Password Manager</span>

<div>
<a href="manage.php" class="btn btn-outline-primary me-2">Manage Password</a>

<a href="logout.php" class="btn btn-outline-danger">Logout</a>
</div>

</div>
</nav>

<div class="auth-card">

<h5 class="mb-3 text-center">Add New Password</h5>

<form method="POST">
<div class="input-group mb-2"> 
<input name="platform" class="form-control" placeholder="Enter platform name" required>
 <span class="input-group-text"> 
<i class="fa-brands fa-instagram me-2"></i> 
<i class="fa-brands fa-facebook me-2"></i>
<i class="fa-brands fa-linkedin me-2"></i>
<i class="fa-brands fa-github"></i> </span> </div>


<input name="username" class="form-control mb-2"
placeholder="Username" required>

<input name="password" class="form-control mb-2"
placeholder="Password" required>

<button name="add" class="btn btn-primary w-100">
<i class="fa-solid fa-plus"></i> Add Password
</button>

</form>

</div>

<div class="footer">
© 2026 Password Manager | Designed by Himadri
</div>

</body>
</html>