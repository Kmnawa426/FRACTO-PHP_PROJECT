<?php
// Include your database configuration/admin class connection here
// include "admin-class.php"; 

$error = "";

if (isset($_POST['sign_in'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Example query authentication logic (adjust table name/columns to match your database schema)
    // $stmt = $admin->ret("SELECT * FROM users WHERE username='$username' AND password='$password'");
    // if ($user = $stmt->fetch(PDO::FETCH_ASSOC)) {
    //     $_SESSION['user_id'] = $user['user_id'];
    //     echo "<script>window.location.href='index.php';</script>";
    // } else {
    //     $error = "Invalid username or password!";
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
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.avif">
    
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
                            <h4 class="text-center mb-4">Login to your account</h4>

                            <?php if (!empty($error)) { ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?php echo $error; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php } ?>

                            <form action="Controller/login.php" method="POST">
                                <div class="form-group mb-4">
                                    <label class="form-label" for="Email">Email</label>
                                    <input type="email" class="form-control" name="email" placeholder="Enter Email" id="username" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <div class="position-relative">
                                        <input type="password" name="password" autocomplete="current-password" class="form-control form-control-sm dz-password" placeholder="Enter your password" required>
                                        <span class="show-pass position-absolute top-50 end-0 me-2 translate-middle cursor-pointer">
                                            <span class="show"><i class="fa fa-eye-slash"></i></span>
                                            <span class="hide"><i class="fa fa-eye"></i></span>
                                        </span>
                                    </div>
                                </div>  
                                <div class="form-row d-flex flex-wrap justify-content-between align-items-baseline mb-2">
                                    <div class="form-group mb-sm-4 mb-1">
                                        <div class="form-check custom-checkbox ms-1">
                                            <input type="checkbox" class="form-check-input" id="basic_checkbox_1">
                                            <label class="form-check-label" for="basic_checkbox_1">Remember my preference</label>
                                        </div>
                                    </div>
                                    <div class="form-group ms-2" >
                                        <a href="forgot-password.php" data-bs-toggle="modal" data-bs-target="#myModal">Forgot Password?</a>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="submit" name="login" class="btn btn-primary btn-block w-100 fs-16">Sign In</button>
                                </div>
                            </form>
                            </div>
                            <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- MODAL HEADER -->
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- MODAL BODY -->
            <div class="modal-body">
                <form action="controller/enteremail.php" method="POST">
                    <div class="mb-3">
                        <label for="resetEmail" class="form-label">Enter Your Email</label>
                        <input type="email" id="resetEmail" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>
                    <button type="submit" name="enteremail" class="btn btn-primary w-100">Continue</button>
                </form>
            </div>

            <!-- MODAL FOOTER -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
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