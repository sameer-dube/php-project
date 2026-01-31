<?php
include("connection.php");
$fname=$_REQUEST['fullname'];
$email=$_REQUEST['email'];
$uname=$_REQUEST['name'];
$pwd=$_REQUEST['password'];
$role=$_REQUEST['role'];

$query="insert into registration(name,email,u_name,password,role) values('$fname','$email','$uname','$pwd','$role')";
$len=mysqli_query($con,$query);
if($len > 0){
   header("Location:login.php?inserted=yes");
}else{
   header("Location:register.php?inserted=no");
}
?>