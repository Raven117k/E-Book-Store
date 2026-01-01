<?php
require "connection.php";

if(isset($_POST['submit']))
{

     $name = $_POST['name'];
     $email = $_POST['email'];
     $phone = $_POST['phone'];
     $message = $_POST['message'];

$query = "INSERT INTO `contactus`(`contactname`,`contactemail`,`contactphone`,`contactmessage`) VALUES ('$name','$email','$phone','$message')";
$delivery = mysqli_query($conn,$query);

if($delivery)
{
    echo '<script>alert("Message send Succesfully")</script>';
}
else
{
    echo '<script>alert("Credintial Wrong")</script>';
}
header("location:contact-us.php");
}
?>