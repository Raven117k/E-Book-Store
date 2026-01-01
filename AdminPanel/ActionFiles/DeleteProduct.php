<?php

require('Connection.php');

$delete_product = $_GET["productid"];

$delteQuery = "DELETE FROM `bookdetails` WHERE book_id = $delete_product";

$result = mysqli_query($connectionString, $delteQuery);

header('location:../ProductList.php');


?>