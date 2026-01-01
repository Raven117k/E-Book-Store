<?php
/**
 * Redirect to order success page after payment
 */
session_start();
// Configuration
$user_id = $_SESSION['user_id'];
$grandtotal = $_SESSION['grandtotal'];
require_once 'connection.php';

// Check if form is submitted
if (isset($_POST['placeorder'])) {
    // Validate input data
    $name_on_card = trim($_POST["name_on_card"]);
    $credit_card_type = trim($_POST["credit_card_type"]);
    $credit_card_number = trim($_POST["credit_card_number"]);
    $card_verification_number = trim($_POST["card_verification_number"]);
    $expiration_date = trim($_POST["expiration_date"]);

    // Check for empty fields
    if (empty($name_on_card) || empty($credit_card_type) || empty($credit_card_number) || empty($expiration_date)) {
        $error = "Please fill in all fields.";
    } else {
        try {
            // Insert data into database
            $sql = "INSERT INTO payments (payer_name, payer_cardtype, payer_cardnumber, payer_cardverifynum, user_id, expiration_date) VALUES ('$name_on_card', '$credit_card_type', '$credit_card_number', '$card_verification_number', '$user_id', '$expiration_date')";
            if ($conn->query($sql) === TRUE) {
                // Retrieve the last inserted ID
                $payment_id = mysqli_insert_id($conn);
                $success = "Payment information inserted successfully.";

                // Insert order details into orders table
                $sql = "SELECT * FROM add_to_cart WHERE user_id = '$user_id'";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $sql = "INSERT INTO orders_items (payment_id, user_id,order_status,order_date,total_cost,product_id,quantity) VALUES ('$payment_id','$user_id','paid',NOW(),$grandtotal,'$row[book_id]', '$row[quantity]')";
                        if ($conn->query($sql) === TRUE) {
                            $success .= " Order inserted successfully.";
                        } else {
                            $error = "Error inserting order: " . $conn->error;
                        }
                    }
                }

                // Delete cart items
                $sql = "DELETE FROM add_to_cart WHERE user_id = '$user_id'";
                if ($conn->query($sql) === TRUE) {
                    $success .= " Cart items deleted successfully.";
                } else {
                    $error = "Error deleting cart items: " . $conn->error;
                }
            } else {
                $error = "Error inserting payment information: " . $conn->error;
            }
        } catch (Exception $e) {
            $error = "An error occurred: " . $e->getMessage();
        }
    }
    $conn->close();

    // Redirect to order success page
    if (isset($success)) {
        header('Location:my-order.php');
        exit;
    }
}
?>