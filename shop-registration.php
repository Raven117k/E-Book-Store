<?php
session_start();

include 'connection.php';

if (isset($_POST['regbtn'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $cpass = password_hash($_POST['cpassword'], PASSWORD_DEFAULT);
    $phone = mysqli_real_escape_string($conn,$_POST['number']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $image = $_FILES['image']['name'];
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = 'uploaded_img/' . $image;

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message[] = 'Invalid email address';
    }

    // Validate password
    if (strlen($_POST['password']) < 8) {
        $message[] = 'Password must be at least 8 characters long';
    }

    $select = mysqli_query($conn, "SELECT * FROM `user_account` WHERE user_email = '$email'") or die('query failed');

    if (mysqli_num_rows($select) > 0) {
        $message[] = 'User already exists';
    } else {
		if (!password_verify($_POST['cpassword'], $pass)) {
			$message[] = 'Confirm password not matched!';
		
        } elseif ($image_size > 2000000) {
            $message[] = 'Image size is too large!';
        } else {
            $query = "INSERT INTO `user_account`(`user_name`, `user_email`, `user_phone`, `user_password`, `user_account_status`, `user_image`, `useraddress`, `user_role`) VALUES ('$name','$email','$phone','$pass','active','$image','$address','Customer')";
            $insert = mysqli_query($conn, $query);

            if ($insert) {
                move_uploaded_file($image_tmp_name, $image_folder);
                $message[] = 'Registered successfully!';
                header('location:shop-login.php');
            } elseif ($query == FALSE) {
                $message[] = 'Credential wrong';
            } else {
                $message[] = 'Registration failed!';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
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

<!-- Mirrored from bookland.dexignzone.com/xhtml/shop-registration.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 19 Aug 2023 09:40:07 GMT -->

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
						<h1>Registration</h1>
						<nav aria-label="breadcrumb" class="breadcrumb-row">
							<ul class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php"> Home</a></li>
								<li class="breadcrumb-item">Registration</li>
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
					<div class="row justify-content-center">
						<div class="col-lg-6 col-md-6 mb-4">
							<div class="login-area">
								<form action="" method="post" enctype="multipart/form-data">
									<h4 class="text-secondary">Registration</h4>
									<p class="font-weight-600">If you don't have an account with us, please Registration.</p>
									<?php
									if (isset($message)) {
										foreach ($message as $message) {
											echo '<div class="message">' . $message . '</div>';
										}
									}
									?>
									<div class="mb-4">
										<label class="label-title">Username *</label>
										<input name="name" required="" class="form-control" placeholder="Your Username" type="text">
									</div>
									<div class="mb-4">
										<label class="label-title">Email address *</label>
										<input name="email" required="" class="form-control" placeholder="Your Email address" type="email">
									</div>
									<div class="mb-4">
										<label class="label-title">Phone no *</label>
										<input name="number" required="" class="form-control" placeholder="Your phone number" type="text">
									</div>
									<div class="mb-4">
										<label class="label-title">Address</label>
										<input name="address" required="" class="form-control" placeholder="Your address" type="text">
									</div>
									<div class="mb-4">
										<label class="label-title">Password *</label>
										<input name="password" required="" class="form-control " placeholder="Type Password" type="password">
									</div>
									<div class="mb-4">
										<label class="label-title">Confirm Password *</label>
										<input name="cpassword" required="" class="form-control " placeholder="Confirm Password" type="password">
									</div>


							<div class="mb-4">
								<label class="label-title">Upload Image</label>
								<input type="file" name="image" class="form-control " accept="image/jpg, image/jpeg, image/png">
							</div>
							<div class="mb-5">
								<small>Your personal data will be used to support your experience throughout this website, to manage access to your account, and for other purposes described in our <a href="#">privacy policy</a>.</small>
							</div>
							<div class="text-left">
								<button type="submit" name="regbtn" class="btn btn-primary btnhover w-100 me-2">Register</button>
							</div>
							</form>
						</div>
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

<!-- Mirrored from bookland.dexignzone.com/xhtml/shop-registration.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 19 Aug 2023 09:40:07 GMT -->

</html>