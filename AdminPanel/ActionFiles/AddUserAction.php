<?php


require('Connection.php');

if(isset($_POST["adduser"])){

$userName = $_POST["val-username"];
$userEmail = $_POST["val-email"];
$userPassword = $_POST["val-password"];
$userCpassword = $_POST["val-password"];
$userAccountStatus = $_POST["val-status"];
 
 // Hashing the passwords
 $pass = password_hash($userPassword, PASSWORD_BCRYPT);
 $cpass = password_hash($userCpassword, PASSWORD_BCRYPT);
//  $token = bin2hex(random_bytes(15));



 $insertquery = "INSERT INTO `user_account`(`user_name`, `user_email`, `user_password`, `user_role`, `user_account_status`) VALUES ('$userName', '$userEmail', '$pass', 'Customer', '$userAccountStatus')";

 $result = mysqli_query($connectionString, $insertquery);

header('location:../UserList.php');



}

?>


