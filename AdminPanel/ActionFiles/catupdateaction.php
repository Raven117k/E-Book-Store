<?php


require "Connection.php";

$update_cat = $_GET["catid"];

if(isset($_POST["updateCAT"])){

   $catname =  $_POST["CATNAME"];
    $catdesc = $_POST["CATDES"];
    
    
    $updateQuery = "UPDATE book_category SET `book_cat_name`='$catname',`book_cat_description`='$catdesc' WHERE book_cat_id=$update_cat";
    
    $result = mysqli_query($connectionString,$updateQuery);
}



header('location:../CategoryList.php');




?>