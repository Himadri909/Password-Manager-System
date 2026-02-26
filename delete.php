<?php
include('conn.php');

$id=$_GET['id'];
$query = "DELETE FROM passwords WHERE id = '$id'";
$run = mysqli_query($conn,$query);
if($run){
header("Location:dashboard.php");
}
?>