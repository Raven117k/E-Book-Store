<?php
require "connection.php";
$removeitem = $_GET['cartid'];
if(isset($_GET['cartid'])){

$query = "DELETE FROM `add_to_cart` WHERE cart_id= $removeitem ";

$delivery=mysqli_query($conn,$query);


header("location:shop-cart.php");
}

?>