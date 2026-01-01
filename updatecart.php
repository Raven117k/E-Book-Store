
<?php
session_start();
require "connection.php";
if (isset($_POST['update'])) {
	$cart_id = $_POST['cart_id'];
	$quantity = $_POST['quantity'];
  
	// Validate the quantity
	
	  // Update the quantity in the database
	  $query = "UPDATE add_to_cart SET quantity = '$quantity' WHERE cart_id = '$cart_id'";
	  $result = $conn->query($query);
  
      header("location:shop-cart.php");
	
	}
    ?>