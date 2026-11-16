<?php
require_once "config.php";
$admin = new Admin();

$i_id = (int)($_SESSION['i_id'] ?? 0);

$profile = [];
$pendingPaymentCount = 0;

if ($i_id > 0) {

	// Fetch investor profile
	$stmt = $admin->ret("
        SELECT *
        FROM investor
        WHERE i_id = '$i_id'
    ");

	$profile = $stmt->fetch(PDO::FETCH_ASSOC);

	// Count investments where Make Payment is available
	$paymentStmt = $admin->ret("
        SELECT COUNT(*) AS total
        FROM investments
        WHERE i_id = '$i_id'
          AND LOWER(TRIM(inv_status)) = 'approved'
          AND LOWER(TRIM(payment)) = 'pending'
    ");

	$paymentData = $paymentStmt->fetch(PDO::FETCH_ASSOC);

	$pendingPaymentCount = (int)($paymentData['total'] ?? 0);
}
?>

<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from https://Fracto-html.vercel.app/index.php by HTTrack Website Copier/3.x [XR&CO], Sat, 07 Nov 2026 06:06:15 GMT -->
<!-- Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->

<head>

	<!-- Title -->
	<title>Fracto Investor</title>

	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="author" content="DexignZone">
	<meta name="robots" content="index, follow">

	<meta name="keywords" content="admin, dashboard, admin dashboard, admin template, template, admin panel, administration, analytics, bootstrap, hospital admin, modern, property, real estate, responsive, creative, retina ready, modern Dashboard">
	<meta name="description" content="Your Ultimate Real Estate Admin Dashboard Template. Streamline property management, analyze market trends, and boost productivity with our intuitive and feature-rich solution. Elevate your real estate business today!">

	<meta property="og:title" content="Fracto Investor">
	<meta property="og:description" content="Your Ultimate Real Estate Admin Dashboard Template. Streamline property management, analyze market trends, and boost productivity with our intuitive and feature-rich solution. Elevate your real estate business today!">
	<meta property="og:image" content="https://Fracto.dexignzone.com/xhtml/social-image.avif">
	<meta name="format-detection" content="telephone=no">

	<meta name="twitter:title" content="Fracto Investor">
	<meta name="twitter:description" content="Your Ultimate Real Estate Admin Dashboard Template. Streamline property management, analyze market trends, and boost productivity with our intuitive and feature-rich solution. Elevate your real estate business today!">
	<meta name="twitter:image" content="https://Fracto.dexignzone.com/xhtml/social-image.avif">
	<meta name="twitter:card" content="summary_large_image">

	<!-- MOBILE SPECIFIC -->
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- Favicon icon -->
	<!-- <link rel="icon" type="image/png" sizes="25x25" href="assets/images/logo.png"> -->

	<!-- All Required CSS -->
	<link href="assets/vendor/jqvmap/dist/jqvmap.min.css" rel="stylesheet">
	<link href="assets/vendor/owl-carousel/owl.carousel.css" rel="stylesheet">

	<!-- Start - Basic CSS -->
	<link href="assets/vendor/metismenu/dist/metisMenu.min.css" rel="stylesheet">
	<link href="assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
	<!-- End - Basic CSS -->

	<!-- Start - Switcher CSS -->
	<link class="main-switcher" href="assets/css/switcher.css" rel="stylesheet">
	<!-- End - Switcher CSS -->

	<!-- Start - Style Css -->
	<link class="main-plugins" href="assets/css/plugins.css" rel="stylesheet">
	<link class="main-css" href="assets/css/style.css" rel="stylesheet">
	<!-- End - Style Css -->

</head>

<style>
	/* Fracto Sidebar Logo */
	.nav-header .fracto-brand {
		display: flex !important;
		align-items: center;
		justify-content: center;
		width: 100%;
		height: 100%;
		font-family: Arial, Helvetica, sans-serif;
		font-size: 27px !important;
		font-weight: 900 !important;
		letter-spacing: -1.5px;
		color: #111827 !important;
		text-decoration: none;
		background: transparent;
	}

	.nav-header .fracto-brand span {
		color: #438ef5;
	}

	.nav-header .fracto-brand:hover {
		color: #111827 !important;
	}
</style>

<body>


	<!-- Start - Main wrapper -->
	<div id="main-wrapper">

		<!-- End - Nav Header -->
		<div class="nav-header">
			<a href="index.php" class="brand-logo fracto-brand">
				FRACTO<span>.</span>
			</a>

			<div class="nav-control">
				<div class="hamburger">
					<span class="line"></span><span class="line"></span><span class="line"></span>
				</div>
			</div>
		</div>
		<!-- End - Nav Header -->


		<!-- Start - Header -->
		<div class="header">
			<div class="header-content">

				<?php
				// Get investor details
				if (isset($_SESSION['i_id'])) {
					$i_id = $_SESSION['i_id'];
					$stmt = $admin->ret("SELECT * FROM investor WHERE i_id='$i_id'");
					$profile = $stmt->fetch(PDO::FETCH_ASSOC);
				}
				?>


				<nav class="navbar navbar-expand-lg bg-white shadow-sm">
					<div class="container-fluid px-lg-5">

						<!-- Brand
						<a class="navbar-brand fw-bold fs-3 text-primary" href="index.php">
							FRACTO<span class="text-dark">.</span>
						</a> -->

						<!-- Mobile Toggle -->
						<button class="navbar-toggler" type="button"
							data-bs-toggle="collapse"
							data-bs-target="#mainNavbar"
							aria-controls="mainNavbar"
							aria-expanded="false"
							aria-label="Toggle navigation">

							<span class="navbar-toggler-icon"></span>
						</button>

						<div class="collapse navbar-collapse" id="mainNavbar">

							<!-- Main Navigation -->
							<ul class="navbar-nav mx-auto gap-lg-4">
								<?php
								if ($i_id) {
								?>
									<li class="nav-item">
										<a class="nav-link" href="dashboard.php">Dashboard</a>
									</li>
								<?php } ?>

								<li class="nav-item">
									<a class="nav-link" href="index.php">Home</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="property-list.php">View Properties</a>
								</li>

								<li class="nav-item">
									<a class="nav-link" href="about.php">About Us</a>
								</li>

								<li class="nav-item">
									<a class="nav-link" href="contact.php">Contact Us</a>
								</li>
								<?php
								if ($i_id) {
								?>
									<li class="nav-item">
										<a class="nav-link" href="my-investments.php">My Investments</a>
									</li>

									<li class="nav-item">
										<a class="nav-link d-flex align-items-center gap-2"
											href="pending-investments.php">

											<?php if ($pendingPaymentCount > 0) { ?>
												<?php if ($pendingPaymentCount > 0) { ?>
													<span class="rounded-circle bg-danger"
														style="width: 7px; height: 7px; display: inline-block;"></span>
												<?php } ?>

											<?php } ?>

											Track Investments

										</a>
									</li>

								<?php } ?>

							</ul>


							<!-- Right Side -->
							<ul class="navbar-nav align-items-lg-center gap-2">

								<?php if (isset($_SESSION['i_id'])) { ?>

									<!-- Logged-in Investor -->

									<li class="nav-item dropdown">

										<a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
											href="javascript:void(0);"
											role="button"
											data-bs-toggle="dropdown"
											aria-expanded="false">

											<div class="text-end d-none d-md-block">
												<span class="fw-semibold d-block">
													<?php echo htmlspecialchars($profile['i_name'] ?? 'Investor'); ?>
												</span>
												<small class="text-muted">Investor</small>
											</div>

											<div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
												style="width:40px; height:40px; background:#438ef5; font-size:18px;">
												<?php echo strtoupper(substr($profile['i_name'] ?? 'I', 0, 1)); ?>
											</div>

										</a>

										<ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">

											<li>
												<a class="dropdown-item py-2" href="manage-profile.php">
													<i class="fas fa-user me-2 text-primary"></i> My Profile
												</a>
											</li>

											<li>
												<hr class="dropdown-divider">
											</li>

											<li>
												<hr class="dropdown-divider">
											</li>

											<li>
												<a class="dropdown-item py-2 text-danger" href="controller/logout.php">
													<i class="fas fa-sign-out-alt me-2"></i> Logout
												</a>
											</li>

										</ul>
									</li>

								<?php } else { ?>

									<!-- Guest User: Login and Register Buttons -->

									<li class="nav-item">
										<a href="login.php" class="btn btn-outline-primary px-4">
											<i class="fas fa-sign-in-alt me-1"></i> Login
										</a>
									</li>

									<li class="nav-item">
										<a href="register.php" class="btn btn-primary px-4">
											<i class="fas fa-user-plus me-1"></i> Register
										</a>
									</li>

								<?php } ?>

							</ul>


						</div>
					</div>
				</nav>


			</div>
		</div>
		<!-- End - Header -->