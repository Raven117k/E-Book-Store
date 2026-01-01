<?php
require "connection.php";

session_start();

$user_id = $_SESSION["user_id"];
$query = "SELECT * FROM orders_items INNER JOIN bookdetails on orders_items.product_id = bookdetails.book_id WHERE orders_items.user_id = $user_id";
$delivery = mysqli_query($conn, $query);
?>



<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from bookland.dexignzone.com/xhtml/shop-cart.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 19 Aug 2023 09:39:59 GMT -->

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="keywords" content="" />
	<meta name="author" content="" />
	<meta name="robots" content="" />
	<meta name="description" content="Bookland-Book Store Ecommerce Website" />
	<meta property="og:title" content="Bookland-Book Store Ecommerce Website" />
	<meta property="og:description" content="Bookland-Book Store Ecommerce Website" />
	<meta property="og:image" content="../../makaanlelo.com/tf_products_007/bookland/xhtml/social-image.html" />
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
	<link rel="stylesheet" type="text/css" href="icons/themify/themify-icons.css">
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css">


	<!-- GOOGLE FONTS-->
	<link rel="preconnect" href="https://fonts.googleapis.com/">
	<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700;800&amp;family=Poppins:wght@100;200;300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">

</head>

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
						<h1>My Order</h1>
						<nav aria-label="breadcrumb" class="breadcrumb-row">
							<ul class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php"> Home</a>
								<li class="breadcrumb-item">My Order
							</ul>
						</nav>
					</div>
				</div>
			</div>
			<!-- inner page banner End-->

			<!-- contact area -->
			<section class="content-inner shop-account">
				<!-- Product -->
				<div class="container">
					<div class="row mb-5">
						<div class="col-lg-12">
							<div class="table-responsive">
								<table class="table check-tbl">
									<thead>
										<tr>
											<th>Order Id</th>
											<th>Product</th>
											<th>Product name</th>
											<th>Unit Price</th>
											<th>Quantity</th>
											<th>Total</th>
											<th>Cancel Order</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$grand_total = 0;
										while ($data = mysqli_fetch_assoc($delivery)) {
										?>
											<tr>


												<td><?php echo $data['order_id'] ?></td>
												<td class="product-item-img"><img src="AdminPanel/ActionFiles/<?php echo $data['book_image'] ?>" alt=""></td>
												<td class="product-item-name"><?php echo $data['book_name'] ?></td>
												<td class="product-item-price">$<?php echo $data['bookprice'] ?></td>
												<td class="product-item-quantity">
													<div class="quantity btn-quantity style-1 me-3">
														<input id="demo_vertical2" type="text" disabled value="<?php echo $data['quantity'] ?>" name="demo_vertical2" />
													</div>
												</td>
												<?php
												$quantity = $data['quantity'];
												$price_per_unit = $data['bookprice'];
												$total = $quantity * $price_per_unit;
												$grand_total += $total;

												?>
												<td class="product-item-totle">$<?php echo $total ?></td>
												<td class="product-item-close"><a href="orderremove.php?orderid=<?php echo $data['order_id'] ?>" class="ti-close"></a></td>
											<?php
										}
											?>
											</tr>
									</tbody>
								</table>
							</div>
						</div>
						<div class="col-lg-6 mt-3">
							<form class="shop-form widget">
								<h4 class="widget-title">Grand Total</h4>
								<?php

								$tax_rate = 0.08;
								$tax_amount = $grand_total * $tax_rate;
								$grand_total_with_tax = $grand_total + $tax_amount;
								echo "<table class='table-bordered check-tbl m-b25'>";
								echo "<tbody>";
								echo "<tr><td>Total + Tax</td><td>$" . number_format($grand_total_with_tax, 2) . "</td></tr>";
								echo "</tbody>";
								echo "</table>";
								$_SESSION['grandtotal'] = $grand_total_with_tax;
								?>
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

<!-- Mirrored from bookland.dexignzone.com/xhtml/shop-cart.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 19 Aug 2023 09:39:59 GMT -->

</html>