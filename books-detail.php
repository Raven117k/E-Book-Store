<?php
session_start();
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['username'];
$user_email = $_SESSION['useremail'];
require "connection.php";
$productid = $_GET['detailid'];

$query = "SELECT * FROM `bookdetails` WHERE book_id = $productid";

$bookid = $_GET['detailid'];
$delivery = mysqli_query($conn, $query);


$fetching = mysqli_fetch_assoc($delivery);

if (isset($_POST['submit'])) {
	$name = $_POST['name'];
	$email = $_POST['email'];
	$review = $_POST['comment'];

	$query = "INSERT INTO `reviews`(`book_id`,`reviewer_email`, `review_description`, `reviewer_name`) VALUES ('$bookid','$email','$review','$name')";

	$delivry = mysqli_query($conn, $query);
}
?>


<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from bookland.dexignzone.com/xhtml/books-detail.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 19 Aug 2023 09:39:59 GMT -->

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
	<link rel="stylesheet" type="text/css" href="vendor/swiper/swiper-bundle.min.css">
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
		<div class="page-content bg-grey">
			<section class="content-inner-1">
				<div class="container">
					<div class="row book-grid-row style-4 m-b60">
						<div class="col">
							<div class="dz-box">
								<div class="dz-media">
									<img src="AdminPanel/ActionFiles/<?php echo $fetching['book_image'] ?>" alt="book">
								</div>
								<div class="dz-content">
									<div class="dz-header">
										<h3 class="title"><?php echo $fetching['book_name'] ?></h3>
										<div class="shop-item-rating">
											<div class="d-lg-flex d-sm-inline-flex d-flex align-items-center">
												<ul class="dz-rating">
													<li><i class="flaticon-star text-yellow"></i></li>
													<li><i class="flaticon-star text-yellow"></i></li>
													<li><i class="flaticon-star text-yellow"></i></li>
													<li><i class="flaticon-star text-yellow"></i></li>
													<li><i class="flaticon-star text-muted"></i></li>
												</ul>
												<h6 class="m-b0">4.0</h6>
											</div>
											<div class="social-area">
												<ul class="dz-social-icon style-3">
													<li><a href="https://www.facebook.com/dexignzone" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
													<li><a href="https://twitter.com/dexignzones" target="_blank"><i class="fa-brands fa-twitter"></i></a></li>
													<li><a href="https://www.whatsapp.com/" target="_blank"><i class="fa-brands fa-whatsapp"></i></a></li>
													<li><a href="https://www.google.com/intl/en-GB/gmail/about/" target="_blank"><i class="fa-solid fa-envelope"></i></a></li>
												</ul>
											</div>
										</div>
									</div>
									<div class="dz-body">
										<div class="book-detail">
											<ul class="book-info">
												<li>
													<div class="writer-info">
														<div>
															<span>Writen by</span><?php echo $fetching['bookauthor'] ?>
														</div>
													</div>
												</li>
												<li><span>Publisher</span><?php echo $fetching['bookpublisher'] ?></li>
											</ul>
										</div>
										<p class="text-1"><?php echo $fetching['bookdesc'] ?></p>
										<div class="book-footer">
											<div class="price">
												<h5>$<?php echo $fetching['bookprice'] ?></h5>

											</div>
											<div class="product-num">
												<a href="cartaction.php?bookid= <?php echo $fetching['book_id']; ?>" class="btn btn-secondary box-btn btnhover btnhover2"><i class="flaticon-shopping-cart-1 m-r10"></i> Add to cart</a>
												<div class="bookmark-btn style-1 d-none d-sm-block">
													<input class="form-check-input" type="checkbox" id="flexCheckDefault1">
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-xl-6">
							<div class="product-description tabs-site-button">
								<ul class="nav nav-tabs">
									<li><a data-bs-toggle="tab" href="#graphic-design-1" class="active">Details Product</a></li>
									<li><a data-bs-toggle="tab" href="#developement-1">Customer Reviews</a></li>
								</ul>
								<div class="tab-content">
									<div id="graphic-design-1" class="tab-pane show active">
										<table class="table border book-overview">
											<tr>
												<th>Book Title</th>
												<td><?php echo $fetching['book_name']; ?></td>
											</tr>
											<tr>
												<th>Author</th>
												<td><?php echo $fetching['bookauthor']; ?></td>
											</tr>
											<tr>
												<th>Ediiton Language</th>
												<td>English</td>
											</tr>
											<tr>
												<th>Publisher</th>
												<td><?php echo $fetching['bookpublisher']; ?></td>
											</tr>
										</table>
									</div>
									<div id="developement-1" class="tab-pane">
										<div class="clear" id="comment-list">
											<div class="post-comments comments-area style-1 clearfix">
												<div id="comment">
													<?php 
													
													$reviewquery = "SELECT * FROM `reviews` WHERE book_id= $bookid";

													$del = mysqli_query($conn,$reviewquery);
													?>
													<ol class="comment-list">
														<li class="comment even thread-even depth-1 comment" id="comment-2">
															<div class="comment-body">
																<?php 
																while($fetchreview = mysqli_fetch_assoc($del))

																{
                                                                ?>
															
																<div class="comment-author vcard">
																	<cite class="fn"></cite> <?php echo $fetchreview['reviewer_name'] ?><span class="says">says:</span>
																	
																</div>
																<div class="comment-content dlab-page-text">
																	<p><?php echo $fetchreview['review_description'] ?></p>
																</div>
																<div class="reply">
																	<a rel="nofollow" class="comment-reply-link" href="javascript:void(0);"><i class="fa fa-reply"></i> Reply</a>
																</div>
																<?php 
																}
																?>
															</div>

														</li>

													</ol>
												</div>
												<div class="default-form comment-respond style-1" id="respond">
													<h4 class="comment-reply-title" id="reply-title">LEAVE A REPLY <small> <a rel="nofollow" id="cancel-comment-reply-link" href="javascript:void(0)" style="display:none;">Cancel reply</a> </small></h4>
													<div class="clearfix">
														<form method="post" id="comments_form" class="comment-form" action="">
															<p class="comment-form-author"><input id="name" placeholder="Please Write your name here" name="name" disabled type="text" value="<?php echo $user_name?>"></p>
															<p class="comment-form-email"><input id="email" required="required" placeholder="Email" name="email" disabled type="email" value="<?php echo $user_email?>"></p>
															<p class="comment-form-comment"><textarea id="comments" placeholder="Type Comment Here" class="form-control4" name="comment" cols="45" rows="3" required="required"></textarea></p>
															<p class="col-md-12 col-sm-12 col-xs-12 form-submit">
																<button id="submit" type="submit" name="submit" class="submit btn btn-primary filled">Submit<i class="fa fa-angle-right m-l10"></i>
																</button>
															</p>
														</form>
													</div>
												</div>
											</div>
										</div>

									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-6 mt-5 mt-xl-0">
							<div class="widget">
								<h4 class="widget-title">Related Books</h4>

								<?php
								$category = $fetching['book_category'];
								$query = "SELECT * FROM `bookdetails` WHERE book_category= $category";
								$deliver = mysqli_query($conn,$query);
								?>
								<div class="row">
								
									<div class="col-xl-12 col-lg-6">
									<?php while( $data = mysqli_fetch_assoc($deliver)){
										?>
										
										<div class="dz-shop-card style-5">
											<div class="dz-media">
											<img src="AdminPanel/ActionFiles/<?php echo $data['book_image'] ?>" alt="book">
											</div>
											<div class="dz-content">
												<h5 class="subtitle"><a href="books-detail.php?detailid=<?php echo $data['book_id'];?>"><?php echo $data['book_name']?></a></h5>
												<div class="price">
													<span class="price-num">$<?php echo $data['bookprice']?></span>
												</div>
												<a href="cartaction.php?bookid= <?php echo $data['book_id'];?>" class="btn btn-secondary box-btn btnhover btnhover2"><i class="flaticon-shopping-cart-1 m-r10"></i> Add to cart</a>
											</div>
										</div>
										<?php
										}
										?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- Client Start-->
			<div class="bg-white py-5">
				<div class="container">
					<!--Client Swiper -->
					<div class="swiper client-swiper">
						<div class="swiper-wrapper">
							<div class="swiper-slide"><img src="images/client/client1.svg" alt="client"></div>
							<div class="swiper-slide"><img src="images/client/client2.svg" alt="client"></div>
							<div class="swiper-slide"><img src="images/client/client3.svg" alt="client"></div>
							<div class="swiper-slide"><img src="images/client/client4.svg" alt="client"></div>
							<div class="swiper-slide"><img src="images/client/client5.svg" alt="client"></div>
						</div>
					</div>
				</div>
			</div>
			<!-- Client End-->

			<!-- Feature Box -->
			<section class="content-inner">
				<div class="container">
					<div class="row sp15">
						<div class="col-lg-3 col-md-6 col-sm-6 col-6">
							<div class="icon-bx-wraper style-2 m-b30 text-center">
								<div class="icon-bx-lg">
									<i class="fa-solid fa-users icon-cell"></i>
								</div>
								<div class="icon-content">
									<h2 class="dz-title counter m-b0">125,663</h2>
									<p class="font-20">Happy Customers</p>
								</div>
							</div>
						</div>
						<div class=" col-lg-3 col-md-6 col-sm-6 col-6">
							<div class="icon-bx-wraper style-2 m-b30 text-center">
								<div class="icon-bx-lg">
									<i class="fa-solid fa-book icon-cell"></i>
								</div>
								<div class="icon-content">
									<h2 class="dz-title counter m-b0">50,672</h2>
									<p class="font-20">Book Collections</p>
								</div>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-6">
							<div class="icon-bx-wraper style-2 m-b30 text-center">
								<div class="icon-bx-lg">
									<i class="fa-solid fa-store icon-cell"></i>
								</div>
								<div class="icon-content">
									<h2 class="dz-title counter m-b0">1,562</h2>
									<p class="font-20">Our Stores</p>
								</div>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-6">
							<div class="icon-bx-wraper style-2 m-b30 text-center">
								<div class="icon-bx-lg">
									<i class="fa-solid fa-leaf icon-cell"></i>
								</div>
								<div class="icon-content">
									<h2 class="dz-title counter m-b0">457</h2>
									<p class="font-20">Famous Writers</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			<!-- Feature Box End -->

			<!-- Newsletter -->
			<section class="py-5 newsletter-wrapper" style="background-image: url('images/background/bg1.jpg'); background-size: cover;">
				<div class="container">
					<div class="subscride-inner">
						<div class="row style-1 justify-content-xl-between justify-content-lg-center align-items-center text-xl-start text-center">
							<div class="col-xl-7 col-lg-12">
								<div class="section-head mb-0">
									<h2 class="title text-white my-lg-3 mt-0">Subscribe our newsletter for newest books updates</h2>
								</div>
							</div>
							<div class="col-xl-5 col-lg-6">
								<form class="dzSubscribe style-1" action="https://bookland.dexignzone.com/xhtml/script/mailchamp.php" method="post">
									<div class="dzSubscribeMsg"></div>
									<div class="form-group">
										<div class="input-group mb-0">
											<input name="dzEmail" required="required" type="email" class="form-control bg-transparent text-white" placeholder="Your Email Address">
											<div class="input-group-addon">
												<button name="submit" value="Submit" type="submit" class="btn btn-primary btnhover">
													<span>SUBSCRIBE</span>
													<i class="fa-solid fa-paper-plane"></i>
												</button>
											</div>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</section>
			<!-- Newsletter End -->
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
	<script src="vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script><!-- BOOTSTRAP MIN JS -->
	<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script><!-- BOOTSTRAP SELECT MIN JS -->
	<script src="vendor/bootstrap-touchspin/bootstrap-touchspin.js"></script><!-- BOOTSTRAP TOUCHSPIN JS -->
	<script src="vendor/swiper/swiper-bundle.min.js"></script><!-- SWIPER JS -->
	<script src="js/dz.carousel.js"></script><!-- DZ CAROUSEL JS -->
	<script src="vendor/counter/waypoints-min.js"></script><!-- WAYPOINTS JS -->
	<script src="vendor/counter/counterup.min.js"></script><!-- COUNTERUP JS -->
	<script src="js/dz.ajax.js"></script><!-- AJAX -->
	<script src="js/custom.js"></script><!-- CUSTOM JS -->

</body>

<!-- Mirrored from bookland.dexignzone.com/xhtml/books-detail.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 19 Aug 2023 09:39:59 GMT -->

</html>