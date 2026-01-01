<?php

require "Connection.php";

// Get the product ID from the form submission
$product_id = $_GET['productid'];

// Get the updated product data from the form submission
$product_name = $_POST['productname'];
$product_image = $_FILES['productimage'];
$product_description = $_POST['productdesc'];
$product_price = $_POST['productprice'];
$product_category = $_POST['procat'];

// Update the product image if a new image is uploaded
if($product_image['size'] > 0) {
    $image_path = "ActionFiles/images/ProImages".$product_image['name'];
    move_uploaded_file($product_image['tmp_name'], $image_path);
    $product_image_url = $image_path;
} 
else { 
    if(isset($_POST['old_image'])) {
        $product_image_url = $_POST['old_image'];
    } else {
        $product_image_url = ''; // or set a default value
    }
}

// Update the product data in the database
$update_query = "UPDATE `bookdetails` SET `book_name`='$product_name',`book_image`='$product_image_url',`bookdesc`='$product_description',`bookprice`='$product_price' WHERE book_id = $product_id";
$update_result = mysqli_query($connectionString,$update_query);

if($update_result) {
    echo "Product updated successfully!";
    header("Location:ProductList.php");
    exit;
} else {
    echo "Error updating product: " . mysqli_error($connectionString);
}

?>