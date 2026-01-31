<?php
include("connection.php");
//print_r($_REQUEST);
$id=$_REQUEST['hdnId'];
$name=$_REQUEST['txtName'];
//echo $name;
$query="Update registration set user_name='$name' where user_id=$id";

//echo $query;
$len=mysqli_query($con,$query);
if($len > 0){
   header("Location:form.php?updated=yes");
}else{
   header("Location:form.php?updated=no");
}

?>