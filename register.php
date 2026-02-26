<?php include('conn.php');
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "INSERT INTO `user`(`name`, `email`, `password`)
     VALUES ('$name','$email','$password')";

    $run = mysqli_query($conn,$query);

    if($run){
        header("Location:index.php");
    }
    else{
        echo "<script>alert('Registration Failed')</script>";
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
<a href="index.php" class="btn btn-outline-primary">Login</a>
</div>
</nav>

<div class="auth-card">

<h4 class="auth-title">Create Account</h4>

<form method="POST">

<input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button class="btn btn-primary w-100" name="register">Register</button>

</form>

<p class="text-center mt-3">
Already have account? <a href="index.php">Login</a>
</p>

</div>

<div class="footer">
© 2026 Password Manager | Designed by Himadri
</div>

</body>
</html>
