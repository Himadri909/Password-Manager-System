<?php
session_start();
include('conn.php');


if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit;
}


if(!isset($_GET['id'])){
    header("Location:manage.php");
    exit;
}

$id = $_GET['id'];


$query = "SELECT * FROM passwords WHERE id='$id'";
$run = mysqli_query($conn,$query);
$row = mysqli_fetch_assoc($run);


if(isset($_POST['update'])){
    $platform=$_POST['platform'];
    $username=$_POST['username'];
    $password=$_POST['password'];

    $mquery = "UPDATE passwords SET
    platform='$platform',
    username='$username',
    password='$password'
    WHERE id='$id'";

    $uqrun = mysqli_query($conn,$mquery);

    if($uqrun){
        header("Location:manage.php"); // FIXED redirect
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- FONT AWESOME -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar navbar-custom">
<div class="container">
<span class="brand">🔐 Password Manager</span>

<div>
<a href="manage.php" class="btn btn-outline-primary me-2">
<i class="fa-regular fa-circle-left"></i>
</a>

<a href="logout.php" class="btn btn-outline-danger">Logout</a>
</div>
</div>
</nav>


<div class="auth-card">

<h5 class="text-center mb-3">Edit Password</h5>

<form method="POST">

<div class="input-group mb-2">
<input name="platform"
value="<?= $row['platform']?>"
class="form-control"
placeholder="Platform"
required>

<span class="input-group-text">
<i class="fa-brands fa-instagram me-2"></i>
<i class="fa-brands fa-facebook me-2"></i>
<i class="fa-brands fa-linkedin me-2"></i>
<i class="fa-brands fa-github"></i>
</span>
</div>

<input name="username"
value="<?= $row['username']?>"
class="form-control mb-2"
placeholder="Username"
required>

<input name="password"
value="<?= $row['password']?>"
class="form-control mb-2"
placeholder="Password"
required>

<button name="update" class="btn btn-primary w-100">
<i class="fa-solid fa-floppy-disk"></i> Update
</button>

</form>
</div>

<div class="footer">
© 2026 Password Manager | Designed by Himadri
</div>

</body>
</html>