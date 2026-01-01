<?php


require('Connection.php');

$update_user = $_GET["userId"];

if(isset($_POST["updatebtn"])){


    $userStatus = $_POST["val-status"];
    
    
    $updateQuery = "UPDATE user_account SET `user_account_status`='$userStatus' WHERE user_id=$update_user";
    
    $result = mysqli_query($connectionString, $updateQuery);
    
}



header('location:../UserList.php');




?>