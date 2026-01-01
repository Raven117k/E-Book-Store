<?php
session_start();

if(!$_SESSION['user_id'])
{
    header("location:shop-login.php");
}

// Include the database connection file
require 'connection.php';


// Get the product ID
$product_id =$_GET['bookid'];

$_SESSION["bookid"] = $product_id;

$user_id = $_SESSION['user_id']; // Replace with the actual user ID
// ... 
// Check if the product is already in the cart
$query = "SELECT * FROM add_to_cart WHERE user_id = $user_id AND book_id = $product_id";
$result = mysqli_query($conn,$query);

if ($result->num_rows > 0) {
    // Product is already in the cart, update the quantity
    $query = "UPDATE add_to_cart SET quantity = quantity + 1 WHERE user_id = $user_id AND book_id = $product_id";
    $delivery1=mysqli_query($conn,$query);
} else {
    // Add the product to the cart
    $query = "INSERT INTO add_to_cart (user_id,book_id, quantity) VALUES ($user_id, $product_id,1)";
    $delivery2=mysqli_query($conn,$query);
}

$conn->close();
header('Location:shop-cart.php'); // Redirect to the cart page
exit;
?>