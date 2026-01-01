<?php
require "connection.php";
$removeitem = $_GET['orderid'];
if(isset($_GET['orderid'])){

$query = "DELETE FROM `orders_items` WHERE order_id= $removeitem ";

$delivery=mysqli_query($conn,$query);


header("location:my-order.php");
}

?>