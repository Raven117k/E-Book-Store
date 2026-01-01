<?php

require('Connection.php');

$delete_user = $_GET["userId"];


$delteQuery = "DELETE FROM user_account WHERE user_id = $delete_user ";

$result = mysqli_query($connectionString, $delteQuery);



header('location:../UserList.php');



?>