<?php
require('Connection.php');

if(isset($_POST["addfaq"])){

    
    $faqquest = $_POST["faqques"];
    $faqans = $_POST["faqans"];
    $faqcat = $_POST["category"];


    $query = "INSERT INTO `faq`(`question`,`answer`,`category`) VALUES ('$faqquest','$faqans','$faqcat')";


$dlvryboy = mysqli_query($connectionString,$query);

      header('location:../faqlist.php');
}

      ?>
