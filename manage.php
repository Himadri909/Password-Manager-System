<?php
session_start();
include('conn.php');

if(!isset($_SESSION['user'])){
    header("Location:index.php");
}

$email = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" href="style.css">
</head>

<body>


<nav class="navbar navbar-custom">
<div class="container">

<span class="brand">🔐 Password Manager</span>

<div>
<a href="dashboard.php" class="btn btn-outline-primary me-2"> <i class="fa-regular fa-circle-left"></i>
</a>

<a href="logout.php" class="btn btn-outline-danger">
Logout
</a>
</div>

</div>
</nav>


<div class="container mt-5">

<h4 class="mb-3 text-center">Manage Your Passwords</h4>

<table class="table table-bordered table-hover bg-white">

<thead>
<tr>
<th>Platform</th>
<th>Username</th>
<th>Password</th>
<th width="140">Action</th>
</tr>
</thead>

<tbody>

<?php
$data = mysqli_query($conn,"SELECT * FROM passwords WHERE user_email='$email'");

while($row = mysqli_fetch_assoc($data)){
?>

<tr>

<td><?php echo $row['platform']; ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['password']; ?></td>
<td>
<a href="edit.php?id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-warning">
<i class="fa-solid fa-pen"></i>
</a>

<a href="delete.php?id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete password?')">
<i class="fa-solid fa-trash"></i>
</a>

</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>

<div class="footer">
© 2026 Password Manager | Designed by Himadri
</div>

<script src="script.js"></script>
</body>
</html>