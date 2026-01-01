<?php

require('Connection.php');

$delete_review = $_GET["reviewid"];

$delteQuery = "DELETE FROM `reviews` WHERE review_id = $delete_review";

$result = mysqli_query($connectionString,$delteQuery);

header('location:../Reviewlist.php');


?>