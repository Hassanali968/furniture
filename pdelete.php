<?php

include("connection.php");

$id=$_GET['id'];

$q="DELETE FROM `pro` where id=$id";

$result= mysqli_query($con,$q);

if($result){

    header("location: pshow.php");
}

?>