<?php

include 'connection.php';
session_start();
$user_id = $_SESSION['user_id'];
if(empty($_SESSION['user_id']))
{
    header("location:shop-login.php");
}

         $select = mysqli_query($conn,"SELECT * FROM `user_account` WHERE user_id = '$user_id'") or die('query failed');

         if(mysqli_num_rows($select) > 0){
            $fetch = mysqli_fetch_assoc($select);
         }
		 
      ?>

<?php

require "connection.php";

if(isset($_POST['savebtn']))
{
$username = $_POST['name'];
$useremail = $_POST['email'];
$userphone = $_POST['phone'];
$useraddress = $_POST['address'];

$query = "UPDATE `user_account` SET `user_name`='$username',`user_email`='$useremail',`user_phone`='$userphone',`useraddress`='$useraddress' WHERE user_id = '$user_id'";

$deliver = mysqli_query($conn,$query);

}

?>
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from bookland.dexignzone.com/xhtml/my-profile.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 19 Aug 2023 09:39:59 GMT -->
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="keywords" content="" />
	<meta name="author" content="" />
	<meta name="robots" content="" />
	<meta name="description" content="Bookland-Book Store Ecommerce Website"/>
	<meta property="og:title" content="Bookland-Book Store Ecommerce Website"/>
	<meta property="og:description" content="Bookland-Book Store Ecommerce Website"/>
	<meta property="og:image" content="../../makaanlelo.com/tf_products_007/bookland/xhtml/social-image.html"/>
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
<body id="bg">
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
    <!-- Content -->
    <div class="page-content bg-white">
		<!-- contact area -->
        <div class="content-block">
			<!-- Browse Jobs -->
			<section class="content-inner bg-white">
				<div class="container">
					<div class="row">
						<div class="col-xl-3 col-lg-4 m-b30">
							<div class="sticky-top">
								<div class="shop-account">
									<div class="account-detail text-center">
										<div class="my-image">
											<a href="#">
											 <?php if($fetch['user_image'] == ''){
            echo '<img src="images/default-avatar.png">';
         }else{
            echo '<img src="uploaded_img/'.$fetch['user_image'].'"';
         }?>
											</a>
										</div>
										<div class="account-title">
											<div class="">
												<h4 class="m-b5"><a href="#"><?php echo $fetch['user_name']?></a></h4>
											</div>
										</div>
									</div>
									<ul class="account-list">
										<li>
											<a href="my-profile.php" class="active"><i class="far fa-user" aria-hidden="true"></i> 
											<span>Profile</span></a>
										</li>
										<li>
											<a href="shop-cart.php"><i class="flaticon-shopping-cart-1"></i>
											<span>My Cart</span></a>
										</li>
										<li>
											<a href="my-order.php"><i class="fas fa-shopping-basket"></i>
											<span>My Order</span></a>
										</li>
										<li>
											<a href="products.php"><i class="fa fa-briefcase" aria-hidden="true"></i> 
											<span>Products</span></a>
										</li>
										<li>
											<a href="services.php"><i class="far fa-bell" aria-hidden="true"></i> 
											<span>Services</span></a>
										</li>
										<li>
											<a href="logout.php?logout=<?php echo $user_id;?>"><i class="fas fa-sign-out-alt" aria-hidden="true"></i> 
											<span>Log Out</span></a>
										</li>
									</ul>
								</div>
							</div>
						</div>
						<div class="col-xl-9 col-lg-8 m-b30">
							<div class="shop-bx shop-profile">
								<div class="shop-bx-title clearfix">
									<h5 class="text-uppercase">Account Information</h5>
								</div>
								<form method="post" action="">
									<div class="row m-b30">
										<div class="col-lg-6 col-md-6">
											<div class="mb-3">
												<label for="formcontrolinput1" class="form-label">Your Name:</label>
												<input type="text" class="form-control" id="formcontrolinput1" name="name" value="<?php echo $fetch['user_name']?>" placeholder="your name here">
											</div>
										</div>
										<div class="col-lg-6 col-md-6">
											<div class="mb-3">
												<label for="formcontrolinput2" class="form-label">Your Email</label>
												<input type="email" class="form-control" id="formcontrolinput2" name="email" value="<?php echo $fetch['user_email']?>" placeholder="Your Email here">
											</div>
										</div>
										<div class="col-lg-6 col-md-6">
											<div class="mb-3">
												<label for="formcontrolinput3" class="form-label">Languages:</label>
												<input type="text" class="form-control" id="formcontrolinput3" disabled value= "English" placeholder="Language">
											</div>
										</div>
										<div class="col-lg-6 col-md-6">
											<div class="mb-3">
												<label for="formcontrolinput3" class="form-label">Your Account Status</label>
												<input type="text" class="form-control" id="formcontrolinput3" disabled value= "<?php echo $fetch['user_account_status']?>" placeholder="Language">
											</div>
										</div>

									</div>
									<div class="shop-bx-title clearfix">
										<h5 class="text-uppercase">Contact Information</h5>
									</div>
									<div class="row">
										<div class="col-lg-6 col-md-6">
											<div class="mb-3">
												<label for="formcontrolinput5" class="form-label">Contact Number:</label>
												<input type="text" class="form-control" id="formcontrolinput5" name="phone" value="<?php echo $fetch['user_phone']?>">
											</div>
										</div>
										<div class="col-lg-6 col-md-6">
											<div class="mb-4">
												<label for="formcontrolinput10" class="form-label">Full Address:</label>
												<input type="text" class="form-control" id="formcontrolinput10" name="address" value ="<?php echo $fetch['useraddress']?>" placeholder="Enter Full Adress">
											</div>
										</div>
										
										
										<div class="col-lg-6 col-md-6">
											<div class="mb-3">
												<label for="formcontrolinput9" class="form-label">City:</label>
												<input type="text" class="form-control" id="formcontrolinput9" value="Karachi" disabled placeholder="City Name">
											</div>
										</div>
										<div class="col-lg-6 col-md-6">
											<div class="mb-3">
												<label for="formcontrolinput7" class="form-label">Country:</label>
												<input type="text" class="form-control" id="formcontrolinput7" value="Pakistan" disabled placeholder="Country Name">
											</div>
										</div>
									</div>
									<button class="btn btn-primary btnhover" name="savebtn" type="submit">Save Setting</button>
								</form>
							</div>    
						</div>
					</div>
				</div>
			</section>
            <!-- Browse Jobs END -->
		</div>
    </div>
    <!-- Content END-->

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

<!-- Mirrored from bookland.dexignzone.com/xhtml/my-profile.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 19 Aug 2023 09:39:59 GMT -->
</html>
