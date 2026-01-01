<?php
require "connection.php";
$deleteid = $_GET['contactid'];
$deletequery = "DELETE FROM `contactus` WHERE contactid =$deleteid" ; 
$deletedelivery = mysqli_query($connectionString,$deletequery);
 
header("location:mails.php")


?>