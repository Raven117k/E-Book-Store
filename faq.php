<?php  

require "connection.php";

$query1 = "SELECT * FROM `faq` where category = '1'";

$delivery1 = mysqli_query($conn,$query1);


$query2 = "SELECT * FROM `faq` where category = '2'";

$delivery2 = mysqli_query($conn,$query2);

?>


<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from bookland.dexignzone.com/xhtml/faq.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 19 Aug 2023 09:40:04 GMT -->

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
						<h1>FAQ's</h1>
						<nav aria-label="breadcrumb" class="breadcrumb-row">
							<ul class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php"> Home</a></li>
								<li class="breadcrumb-item">FAQ's</li>
							</ul>
						</nav>
					</div>
				</div>
			</div>
			<!-- inner page banner End-->
			<!-- FAQ Content Start -->
			<section class="main-faq-content content-inner">
				<div class="container">
					<div class="row">
						<div class="col-lg-6 align-self-center mb-4">
							<div class="faq-content-box">
								<div class="section-head">
									<h2 class="title">What Is Bookland?</h2>
									<p><b>Bookland</b> is your ultimate destination for all things books. We are dedicated to providing book lovers with a rich and engaging platform that goes beyond just buying and selling books.At Bookland, we believe that every book has a story beyond its pages. Our mission is to create a haven for readers and book enthusiasts of all kinds. Whether you’re a voracious reader, a casual browser, or someone looking for the perfect gift, you’ll find a world of literary treasures here.</p>
								</div>
								<div class="faq-accordion">
							
									<div class="accordion" id="accordionExample">
									
									<?php while($data=mysqli_fetch_assoc($delivery1))
										{

											
											
											?>
										<div class="card">
											<div class="card-header" id="headingOne">
												<h3 class="title" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne"><span><?php echo $data['question']?></span> <span class="icon"><i class="fa fa-angle-left" aria-hidden="true"></i></span></h3>
											</div>
											<div id="collapseOne" class="collapse accordion-collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
												<div class="card-body">
													<p><?php echo $data['answer']?>.</p>
												</div>
											</div>
										</div>
										<?php
										}
										
										
										?>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-6 order-lg-2 order-1 mb-4">
							<div class="faq-img-box wow left-animation rounded-md" data-wow-delay="0.2s">
								<img src="images/about/pic2.jpg" alt="FAQ Image">
							</div>
						</div>
					</div>

				</div>
			</section>
			<section class="main-faq-content bg-light content-inner">
				<div class="container">
					<div class="row">
						<div class="col-lg-6 mb-4">
							<div class="faq-img-box rounded-md">
								<img src="images/about/pic1.jpg" alt="FAQ Image">
							</div>
						</div>
						<div class="col-lg-6 align-self-center mb-4">
							<div class="faq-content-box">
								<div class="section-head">
									<h2 class="title">Managing Books</h2>
									<p>Managing books refers to the systematic process of organizing, maintaining, and optimizing a collection of books to ensure their availability, accessibility, and effective utilization. This involves several key activities:</p>
								</div>
								<div class="faq-accordion">
									<div class="accordion" id="accordionExample2">
										<?php 
										while($data2=mysqli_fetch_assoc($delivery2))
										{
?>

										<div class="card">
											<div class="card-header" id="headingFour">
												<h3 class="title" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour"><span><?php echo $data2['question']?></span> <span class="icon"><i class="fa fa-angle-left" aria-hidden="true"></i></span></h3>
											</div>
											<div id="collapseFour" class="collapse accordion-collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample2">
												<div class="card-body">
													<p><?php echo $data2['answer']?></p>
												</div>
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
			<!-- FAQ Content End -->

			<!-- Feature Box -->
			<section class="content-inner bg-white">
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

<!-- Mirrored from bookland.dexignzone.com/xhtml/faq.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 19 Aug 2023 09:40:04 GMT -->

</html>