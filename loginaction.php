<?php

include 'connection.php';
session_start();

if(isset($_POST['adminbtn'])){

   $email = mysqli_real_escape_string($conn, $_POST['adminemail']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['adminpassword']));

   $select= mysqli_query($conn,"SELECT * FROM `admin` WHERE adminemail = '$email' AND adminpass = '$pass'") or die('query failed');
if(mysqli_num_rows($select) > 0){
   
   header('location:./Adminpanel/index.php');
}
}



?>