<?php

require('Connection.php');

$delete_user = $_GET["faqid"];

$delteQuery = "DELETE FROM `faq` WHERE id= $delete_user ";

$result = mysqli_query($connectionString, $delteQuery);

header('location:../faqlist.php');


?>