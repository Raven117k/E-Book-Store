<?php
session_start();
// Include the database connection file
require 'connection.php';

// Get the user ID (you'll need to implement user authentication)
$user_id = $_SESSION["user_id"]; // Replace with the actual user ID

// Display cart contents
$query = "SELECT * FROM add_to_cart INNER JOIN bookdetails on add_to_cart.book_id = bookdetails.book_id WHERE add_to_cart.user_id = $user_id;";
$result = $conn->query($query);





?>

<!DOCTYPE html>
<html lang="en">
<!-- Mirrored from bookland.dexignzone.cophp/shop-checkophp by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 19 Aug 2023 09:39:59 GMT -->

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="keywords" content="" />
	<meta name="author" content="" />
	<meta name="robots" content="" />
	<meta name="description" content="Bookland-Book Store Ecommerce Website" />
	<meta property="og:title" content="Bookland-Book Store Ecommerce Website" />
	<meta property="og:description" content="Bookland-Book Store Ecommerce Website" />
	<meta property="og:image" content="../../makaanlelo.com/tf_products_007/booklanphp/social-imaphp" />
	<meta name="format-detection" content="telephone=no">

	<!-- FAVICONS ICON -->
	<link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />

	<!-- PAGE TITLE HERE -->
	<title>Hey, Have You Tried E-Books?</title>

	<!-- MOBILE SPECIFIC -->
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- STYLESHEETS -->
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="icons/fontawesome/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">


	<!-- GOOGLE FONTS-->
	<link rel="preconnect" href="https://fonts.googleapis.com/">
	<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700;800&amp;family=Poppins:wght@100;200;300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">

</head>
<style>
	.message {
		margin: 10px 0;
		width: 100%;
		border-radius: 5px;
		padding: 10px;
		text-align: center;
		background-color: red;
		color: white;
		font-size: 20px;
	}
</style>

<body>
	<div class="page-wraper">
		<div id="loading-area" class="preloader-wrapper-1">
			<div class="preloader-inner">
				<div class="preloader-shade"></div>
				<div class="preloader-wrap"></div>
				<div class="preloader-wrap wrap2"></div>
				<div class="preloader-wrap wrap3"></div>
				<div class="preloader-wrap wrap4"></div>
				<div class="preloader-wrap wrap5"></div>
			</div>
		</div>
		<!-- Header -->
		<?php
		require "header.php";

		?>
		<!-- Header End -->

		<div class="page-content">
			<!-- inner page banner -->
			<div class="dz-bnr-inr overlay-secondary-dark dz-bnr-inr-sm" style="background-image:url(images/background/bg3.jpg);">
				<div class="container">
					<div class="dz-bnr-inr-entry">
						<h1>Checkout</h1>
						<nav aria-label="breadcrumb" class="breadcrumb-row">
							<ul class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php"> Home</a></li>
								<li class="breadcrumb-item">Checkout</li>
							</ul>
						</nav>
					</div>
				</div>
			</div>
			<!-- inner page banner End-->

			<!-- contact area -->
			<section class="content-inner-1">
				<!-- Product -->
				<div class="container">
					<div class="dz-divider bg-gray-dark text-gray-dark icon-center  my-5"><i class="fa fa-circle bg-white text-gray-dark"></i></div>
					<div class="row">
						<div class="col-lg-6">
							<div class="widget">
								<h4 class="widget-title">Your Order</h4>
								<table class="table-bordered check-tbl">
									<thead class="text-center">
										<tr>
											<th>IMAGE</th>
											<th>PRODUCT NAME</th>
											<th>TOTAL</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$grand_total = 0;
										while ($data = mysqli_fetch_assoc($result)) {




										?>
											<tr>
												<td class="product-item-img"><img src="AdminPanel/ActionFiles/<?php echo $data['book_image'] ?>" alt=""></td>
												<td class="product-item-name"><?php echo $data['book_name'] ?></td>
												<?php
												$quantity = $data['quantity'];
												$price_per_unit = $data['bookprice'];
												$total = $quantity * $price_per_unit;
												$grand_total += $total;
												?>
												<td class="product-price">$<?php echo $total ?></td>

											</tr><?php

												} ?>

									</tbody>
								</table>
							</div>
						</div>
						<div class="col-lg-6">
							<form class="shop-form widget">
								<h4 class="widget-title">Order Total</h4>
								<?php

								$tax_rate = 0.08;
								$tax_amount = $grand_total * $tax_rate;
								$grand_total_with_tax = $grand_total + $tax_amount;
								echo "<table class='table-bordered check-tbl m-b25'>";
								echo "<tbody>";
								echo "<tr><td>Order Subtotal</td><td>$" . number_format($grand_total, 2) . "</td></tr>";
								echo "<tr><td>Shipping</td><td>Free Shipping</td></tr>";
								echo "<tr><td>Tax (8%)</td><td>$" . number_format($tax_amount, 2) . "</td></tr>";
								echo "<tr><td>Total</td><td>$" . number_format($grand_total_with_tax, 2) . "</td></tr>";
								echo "</tbody>";
								echo "</table>";
								$_SESSION['grandtotal']=$grand_total_with_tax;
								?>
							</form>
							<form class="shop-form widget" method="post" action="payment.php">
								<h4 class="widget-title">Payment Method</h4>
								<?php if (isset($error)) {
									echo '<div class="message">' . $error . '</div>';
								} ?>
								<?php if (isset($success)) {
									echo '<p style="color: green;">' . $success . '</p>';
								} ?>
								<div class="form-group">
									<input type="text" class="form-control" name="name_on_card" placeholder="Name on Card">
								</div>
								<div class="form-group">
									<select class="default-select" name="credit_card_type">
										<option value="">Credit Card Type</option>
										<option value="Visa">Visa</option>
										<option value="Mastercard">Mastercard</option>
										<option value="American Express">American Express</option>
									</select>
								</div>
								<div class="form-group">
									<input type="text" class="form-control" name="credit_card_number" placeholder="Credit Card Number">
								</div>
								<div class="form-group">
									<input type="text" class="form-control" name="card_verification_number" placeholder="Card Verification Number">
								</div>
								<label for="expiration_date">Expiration Date:</label>
								<input type="date" id="expiration_date" name="expiration_date"><br><br>
								<div class="form-group">
									<button class="btn btn-primary btnhover" name="placeorder" type="submit">Place Order Now </button>
								</div>

							</form>


						</div>
					</div>
				</div>
				<!-- Product END -->
			</section>
			<!-- contact area End-->
		</div>
		<!-- Footer -->
		<?php
		require "footer.php";


		?>
		<!-- Footer End -->

		<button class="scroltop" type="button"><i class="fas fa-arrow-up"></i></button>
	</div>

	<!-- JAVASCRIPT FILES ========================================= -->
	<script src="js/jquery.min.js"></script><!-- JQUERY MIN JS -->
	<script src="vendor/wow/wow.min.js"></script><!-- WOW JS -->
	<script src="vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script><!-- BOOTSTRAP MIN JS -->
	<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script><!-- BOOTSTRAP SELECT MIN JS -->
	<script src="vendor/counter/waypoints-min.js"></script><!-- WAYPOINTS JS -->
	<script src="vendor/counter/counterup.min.js"></script><!-- COUNTERUP JS -->
	<script src="vendor/swiper/swiper-bundle.min.js"></script><!-- SWIPER JS -->
	<script src="js/dz.carousel.js"></script><!-- DZ CAROUSEL JS -->
	<script src="js/dz.ajax.js"></script><!-- AJAX -->
	<script src="js/custom.js"></script><!-- CUSTOM JS -->


</body>

<!-- Mirrored from bookland.dexignzone.cophp/shop-checkophp by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 19 Aug 2023 09:39:59 GMT -->php>