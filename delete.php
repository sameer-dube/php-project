<?php
include("connection.php");
    $id=$_REQUEST['delete'];
    $query="delete from registration where user_id=".$id;

  
    $len=mysqli_query($con,$query);
    if($len > 0){
   header("Location:form.php?deleted=yes");
}else{
   header("Location:form.php?deleted=no");
}

?>