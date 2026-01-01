<?php
require('Connection.php');

if(isset($_POST["ADDCAT"])){

    
    $categoryName = $_POST["CATNAME"];
    $categoryDes = $_POST["CATDES"];


    $query = "INSERT INTO `book_category`(`book_cat_name`,`book_cat_description`) VALUES ('$categoryName','$categoryDes')";


$dlvryboy = mysqli_query($connectionString,$query);

      header('location:../CategoryList.php');
}

      ?>
