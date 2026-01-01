<?php


require "Connection.php";

$update_cat = $_GET["faqid"];

if(isset($_POST["updateCAT"])){

   $catname =  $_POST["Question"];
    $catdesc = $_POST["Answer"];
    $category = $_POST["category"];
    
    $updateQuery = "UPDATE faq SET `question`='$catname',`answer`='$catdesc',`category`='$category'  WHERE id =$update_cat";
    
    $result = mysqli_query($connectionString,$updateQuery);
}



header('location:../faqlist.php');




?>