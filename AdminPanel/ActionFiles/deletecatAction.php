<?php

require('Connection.php');

$delete_user = $_GET["catid"];

$delteQuery = "DELETE FROM `book_category` WHERE book_cat_id= $delete_user ";

$result = mysqli_query($connectionString, $delteQuery);

header('location:../CategoryList.php');


?>