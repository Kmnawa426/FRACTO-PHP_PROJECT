<?php
// Include your database/admin connection here
// include "admin-class.php";

$message = "";
$error = "";

if (isset($_POST['sign_up'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']); // Remember to hash passwords in production e.g., password_hash($password, PASSWORD_BCRYPT)

    // Example registration query check
    // $check = $admin->ret("SELECT * FROM users WHERE email='$email' OR username='$username'");
    // if($check->rowCount() > 0) {
    //     $error = "Username or Email already exists!";
    // } else {
    //     $stmt = $admin->cud("INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')", "saved");
    //     if($stmt) {
    //         echo "<script>alert('Registration successful! Please sign in.'); window.location.href='login.php';</script>";
    //     } else {
    //         $error = "Registration failed. Please try again.";
    //     }
    // }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <base href="">

    <!-- Title -->
    <title>Fracto - Real Estate Admin Dashboard Template</title>
 
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="author" content="DexignZone">
    <meta name="robots" content="index, follow">
   
    <meta name="keywords" content="admin, dashboard, admin dashboard, admin template, template, admin panel, administration, analytics, bootstrap, hospital admin, modern, property, real estate, responsive, creative, retina ready, modern Dashboard">
    <meta name="description" content="Your Ultimate Real Estate Admin Dashboard Template. Streamline property management, analyze market trends, and boost productivity with our intuitive and feature-rich solution. Elevate your real estate business today!">
   
    <!-- MOBILE SPECIFIC -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon.avif">
    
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
<body>
    
    <!-- Start - Authentication Wrapper -->
    <div class="auth-wrapper">
        <div class="container">
            <div class="row justify-content-center vh-100">
                <div class="col-lg-5 col-md-6 mx-auto align-self-center">
                    <div class="card auth-form">
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <a href="index.php"><img class="logo-auth" src="assets/images/logo-full.avif" alt=""></a>
                            </div>
                            <h4 class="text-center mb-4">Register your account</h4>

                            <?php if (!empty($error)) { ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?php echo $error; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php } ?>

                            <form action="Controller/login.php" method="POST">
                                <div class="form-group mb-4">
                                    <label class="form-label" for="username">Username</label>
                                    <input type="text" class="form-control form-control-sm" name="username" placeholder="Enter username" id="username" required>
                                </div>
                                <div class="form-group mb-4">
                                    <label class="form-label" for="email">Email</label>
                                    <input type="email" class="form-control form-control-sm" name="email" placeholder="hello@example.com" id="email" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <div class="position-relative">
                                        <input type="password" name="password" autocomplete="new-password" class="form-control form-control-sm dz-password" placeholder="Enter your password" required>
                                        <span class="show-pass position-absolute top-50 end-0 me-2 translate-middle cursor-pointer">
                                            <span class="show"><i class="fa fa-eye-slash"></i></span>
                                            <span class="hide"><i class="fa fa-eye"></i></span>
                                        </span>
                                    </div>
                                </div>    
                                <div class="form-group mb-4">
                                    <label class="form-label" for="email">Address</label>
                                    <textarea type="text" class="form-control form-control-sm" name="address" placeholder="Address" id="email" required></textarea>
                                </div>
                                <div class="form-group mb-4">
                                    <label class="form-label" for="email">Phone No</label>
                                    <input type="text" class="form-control form-control-sm" name="phone" placeholder="9900990099" id="email" required>
                                </div>
                                <div class="text-center">
                                    <button type="submit" name="register" class="btn btn-primary btn-block w-100 fs-16">Sign up</button>
                                </div>
                            </form>
                            <div class="new-account mt-3">
                                <p class="m-0">Already have an account? <a class="text-primary" href="login.php">Sign in</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End - Authentication Wrapper -->

    <!-- Start - Script -->
    <script src="assets/vendor/jquery/dist/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="assets/vendor/%40yaireo/tagify/dist/tagify.js"></script>
    <script src="assets/vendor/metismenu/dist/metisMenu.min.js"></script>
    
    <!-- Script For Custom JS -->
    <script src="assets/js/deznav-init.js"></script>
    <script src="assets/js/custom.js"></script>
    
    <!-- Script For Multiple Languages -->
    <script src="assets/vendor/i18n/i18n.js"></script>
    <script src="assets/js/translator.js"></script>
    
</body>
</html>