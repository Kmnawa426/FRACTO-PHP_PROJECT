<?php
require_once "config.php";

$admin = new Admin();

$i_id = $_SESSION['i_id'] ?? 0;
$profile = null;

if ($i_id) {
    $stmt = $admin->ret("SELECT * FROM investor WHERE i_id='$i_id'");
    $profile = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Fracto | Invest Beyond Boundaries</title>

    <meta name="description" content="Discover fractional real estate investment opportunities with Fracto.">

    <!-- Existing Template CSS -->
    <link href="assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
    <link class="main-switcher" href="assets/css/switcher.css" rel="stylesheet">
    <link class="main-plugins" href="assets/css/plugins.css" rel="stylesheet">
    <link class="main-css" href="assets/css/style.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --primary: #4055c7;
            --primary-dark: #293d9c;
            --navy: #101d39;
            --text: #202a40;
            --muted: #758096;
            --light: #f5f7fc;
        }

        body {
            background: #ffffff;
            color: var(--text);
            font-family: inherit;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        /* Navbar */

        .navbar {
            background: #fff;
            padding: 15px 0;
            border-bottom: 1px solid #edf0f5;
        }

        .navbar .nav-link {
            color: #4d566a;
            font-weight: 500;
            transition: .3s;
        }

        .navbar .nav-link:hover {
            color: var(--primary);
        }

        /* Buttons */

        .btn-fracto {
            background: var(--primary);
            color: white;
            padding: 13px 25px;
            border-radius: 8px;
            font-weight: 600;
            border: 1px solid var(--primary);
            transition: .3s;
        }

        .btn-fracto:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-fracto {
            color: var(--primary);
            border: 1px solid var(--primary);
            padding: 13px 25px;
            border-radius: 8px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-outline-fracto:hover {
            background: var(--primary);
            color: white;
        }


        /* Modern Fracto Hero */

        .hero-wrapper {
            padding: 45px 0 65px;
            background: #f7f9ff;
        }

        .hero {
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            min-height: 530px;
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid #edf0f7;
            box-shadow: 0 18px 55px rgba(30, 50, 100, 0.07);
        }

        .hero-content {
            padding: 65px 55px;
            position: relative;
            z-index: 2;
            animation: heroTextIn .9s ease both;
        }

        .hero-image {
            height: 100%;
            min-height: 530px;
            position: relative;
            overflow: hidden;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            min-height: 530px;
            object-fit: cover;
            object-position: center;
            display: block;
            transition: transform 1s ease;
        }

        .hero:hover .hero-image img {
            transform: scale(1.045);
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 16px;
            background: #edf1ff;
            border-radius: 30px;
            color: #4055c7;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .hero h1 {
            font-size: clamp(38px, 4vw, 57px);
            line-height: 1.15;
            font-weight: 800;
            color: #172443 !important;
            margin: 25px 0 20px;
        }

        .hero h1 span {
            color: #4055c7 !important;
        }

        .hero p {
            color: #68748b;
            font-size: 16px;
            line-height: 1.9;
            max-width: 520px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
            margin-top: 30px;
        }

        .hero-actions .btn {
            padding: 14px 23px;
            border-radius: 9px;
            font-weight: 600;
            transition: all .3s ease;
        }

        .btn-fracto {
            background: #4055c7;
            color: #fff;
            border: 1px solid #4055c7;
        }

        .btn-fracto:hover {
            background: #293d9c;
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 9px 22px rgba(64, 85, 199, .22);
        }

        .btn-outline-fracto {
            color: #4055c7;
            background: #fff;
            border: 1px solid #4055c7;
        }

        .btn-outline-fracto:hover {
            color: #fff;
            background: #4055c7;
            transform: translateY(-3px);
        }

        @keyframes heroTextIn {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media(max-width: 991px) {
            .hero {
                grid-template-columns: 1fr;
            }

            .hero-content {
                padding: 50px 35px;
            }

            .hero-image,
            .hero-image img {
                min-height: 350px;
                height: 350px;
            }
        }

        @media(max-width: 576px) {
            .hero-content {
                padding: 38px 23px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero-image,
            .hero-image img {
                min-height: 260px;
                height: 260px;
            }
        }

        /* Stats */

        .stats-section {
            position: relative;
            margin-top: -1px;
            padding: 0 0 50px;
        }

        .stats-box {
            background: white;
            border-radius: 15px;
            padding: 30px 20px;
            box-shadow: 0 12px 40px rgba(20, 35, 70, .07);
            border: 1px solid #edf0f5;
        }

        .stat-item {
            text-align: center;
            padding: 10px;
        }

        .stat-item h3 {
            font-size: 30px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-item p {
            color: var(--muted);
            margin: 0;
            font-size: 14px;
        }

        /* Common Sections */

        .section-padding {
            padding: 85px 0;
        }

        .section-heading {
            max-width: 650px;
            margin: 0 auto 50px;
            text-align: center;
        }

        .section-tag {
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            font-size: clamp(28px, 4vw, 40px);
            font-weight: 800;
            color: var(--navy);
            margin-top: 12px;
        }

        .section-heading p {
            color: var(--muted);
            line-height: 1.8;
            margin-top: 15px;
        }

        /* Features */

        .feature-card {
            background: white;
            padding: 32px;
            height: 100%;
            border: 1px solid #edf0f5;
            border-radius: 15px;
            transition: .3s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(20, 35, 70, .09);
            border-color: transparent;
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: #edf0ff;
            color: var(--primary);
            font-size: 24px;
            margin-bottom: 25px;
        }

        .feature-card h4 {
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 13px;
        }

        .feature-card p {
            color: var(--muted);
            line-height: 1.8;
            margin: 0;
        }

        /* How it works */

        .how-section {
            background: var(--light);
        }

        .step-card {
            background: white;
            border-radius: 15px;
            padding: 30px 20px;
            height: 100%;
            border: 1px solid #edf0f5;
            transition: .3s;
        }

        .step-card:hover {
            transform: translateY(-5px);
        }

        .step-number {
            font-size: 38px;
            font-weight: 800;
            color: #dce2ff;
            margin-bottom: 15px;
        }

        .step-card h5 {
            font-weight: 700;
            color: var(--navy);
        }

        .step-card p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 0;
        }

        /* Property showcase */

        .property-card {
            border-radius: 16px;
            overflow: hidden;
            background: white;
            border: 1px solid #edf0f5;
            height: 100%;
            transition: .3s;
        }

        .property-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(20, 35, 70, .1);
        }

        .property-card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }

        .property-info {
            padding: 22px;
        }

        .property-info h5 {
            font-weight: 700;
            color: var(--navy);
        }

        .property-info p {
            color: var(--muted);
            font-size: 14px;
        }

        .property-tag {
            background: #edf0ff;
            color: var(--primary);
            border-radius: 20px;
            font-size: 11px;
            padding: 6px 11px;
            font-weight: 700;
        }

        /* CTA */

        .cta-section {
            background:
                linear-gradient(110deg, #182b54, #354fa5);
            padding: 65px 35px;
            border-radius: 20px;
            color: white;
        }

        .cta-section h2 {
            color: white;
            font-weight: 800;
            font-size: 36px;
        }

        .cta-section p {
            color: #dce5fa;
        }

        /* Footer */

        .footer {
            background: #101d39;
            color: white;
            padding: 65px 0 25px;
            margin-top: 80px;
        }

        .footer h4 {
            color: white;
            font-weight: 800;
        }

        .footer p {
            color: #aebbd2;
            line-height: 1.8;
        }

        .footer a {
            display: block;
            color: #c3cde0;
            margin-bottom: 12px;
            transition: .3s;
        }

        .footer a:hover {
            color: white;
            padding-left: 4px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, .12);
            padding-top: 22px;
            margin-top: 35px;
            color: #aebbd2;
            font-size: 13px;
        }

        /* Responsive */

        @media(max-width: 991px) {
            .hero-content {
                padding: 55px 35px;
            }

            .section-padding {
                padding: 65px 0;
            }
        }

        @media(max-width: 576px) {
            .hero {
                min-height: 480px;
                background-position: 60% center;
            }

            .hero-content {
                padding: 45px 22px;
            }

            .hero h1 {
                font-size: 38px;
            }

            .hero p {
                font-size: 15px;
            }

            .stats-box {
                padding: 20px 10px;
            }

            .stat-item h3 {
                font-size: 24px;
            }

            .cta-section {
                padding: 40px 22px;
            }

            .cta-section h2 {
                font-size: 28px;
            }
        }

/* Scroll Reveal Animation */

.reveal {
    opacity: 0;
    transform: translateY(35px);
    transition: opacity .8s ease, transform .8s ease;
}

.reveal.show {
    opacity: 1;
    transform: translateY(0);
}

/* Respect users who prefer reduced motion */
@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: .01ms !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
    }

    .reveal {
        opacity: 1;
        transform: none;
    }
}

    </style>

</head>

<body>

    <div id="main-wrapper">

        <!-- NAVBAR -->
        <?php include "navbar.php"; ?>


        <!-- HERO SECTION -->
        <section class="hero-wrapper">
            <div class="container-fluid px-lg-5">

                <div class="hero">

                    <!-- Left: Text -->
                    <div class="hero-content">

                        <!-- <div class="hero-label">
                            <i class="fas fa-building"></i>
                            SMART REAL ESTATE INVESTING
                        </div> -->

                        <h1>
                            Own a Piece of
                            <span>Real Estate.</span>
                            Build Your Future.
                        </h1>

                        <p>
                            Discover a smarter way to explore real estate.
                            Invest in fractional property ownership, explore
                            premium opportunities and track your investment
                            journey with Fracto.
                        </p>

                        <div class="hero-actions">

                            <a href="property-list.php" class="btn btn-fracto">
                                Explore Properties
                                <i class="fas fa-arrow-right ms-2"></i>
                            </a>

                            <a href="about.php" class="btn btn-outline-fracto">
                                Discover Fracto
                            </a>

                        </div>

                    </div>

                    <!-- Right: Property Image -->
                    <div class="hero-image">

                        <img
                            src="assets/images/hero-property.jpg"
                            alt="Modern luxury residential property"
                            fetchpriority="high"
                            decoding="async"
                            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=85';">

                    </div>

                </div>

            </div>
        </section>


        <!-- STATISTICS -->
        <section class="stats-section">

            <div class="container">

                <div class="stats-box">

                    <div class="row g-3">

                        <div class="col-6 col-lg-3">
                            <div class="stat-item">
                                <h3><i class="fas fa-house"></i></h3>
                                <p>Property Opportunities</p>
                            </div>
                        </div>

                        <div class="col-6 col-lg-3">
                            <div class="stat-item">
                                <h3><i class="fas fa-users"></i></h3>
                                <p>Investor Community</p>
                            </div>
                        </div>

                        <div class="col-6 col-lg-3">
                            <div class="stat-item">
                                <h3><i class="fas fa-chart-pie"></i></h3>
                                <p>Fractional Ownership</p>
                            </div>
                        </div>

                        <div class="col-6 col-lg-3">
                            <div class="stat-item">
                                <h3><i class="fas fa-shield-halved"></i></h3>
                                <p>Investment Tracking</p>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- WHY FRACTO -->
        <section class="section-padding">

            <div class="container">

                <div class="section-heading">

                    <span class="section-tag">Why Choose Fracto</span>

                    <h2>Real Estate Investing, Reimagined.</h2>

                    <p>
                        We bring property opportunities and investors
                        together through a simple fractional investment
                        experience.
                    </p>

                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-4">

                        <div class="feature-card">

                            <div class="feature-icon">
                                <i class="fas fa-building"></i>
                            </div>

                            <h4>Fractional Ownership</h4>

                            <p>
                                Explore property ownership through shares
                                without purchasing an entire property.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-4">

                        <div class="feature-card">

                            <div class="feature-icon">
                                <i class="fas fa-wallet"></i>
                            </div>

                            <h4>Flexible Opportunities</h4>

                            <p>
                                Discover different properties and explore
                                investment opportunities that suit your budget.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-4">

                        <div class="feature-card">

                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>

                            <h4>Investment Tracking</h4>

                            <p>
                                Keep track of your requests, purchased shares
                                and investment profit information.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-4">

                        <div class="feature-card">

                            <div class="feature-icon">
                                <i class="fas fa-search"></i>
                            </div>

                            <h4>Property Discovery</h4>

                            <p>
                                Browse available properties and explore
                                their details before submitting a request.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-4">

                        <div class="feature-card">

                            <div class="feature-icon">
                                <i class="fas fa-clipboard-check"></i>
                            </div>

                            <h4>Request Management</h4>

                            <p>
                                Follow your investment requests and
                                check their approval status.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-4">

                        <div class="feature-card">

                            <div class="feature-icon">
                                <i class="fas fa-user-shield"></i>
                            </div>

                            <h4>Investor Dashboard</h4>

                            <p>
                                Access your personal investment information
                                through one centralized dashboard.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- HOW IT WORKS -->
        <section class="section-padding how-section">

            <div class="container">

                <div class="section-heading">

                    <span class="section-tag">Getting Started</span>

                    <h2>Your Investment Journey in Four Steps</h2>

                    <p>
                        Getting started with Fracto is designed to be
                        simple and straightforward.
                    </p>

                </div>

                <div class="row g-4">

                    <div class="col-6 col-lg-3">

                        <div class="step-card">

                            <div class="step-number text-black">01</div>

                            <h5>Explore Properties</h5>

                            <p>
                                Browse the available properties and
                                discover their investment details.
                            </p>

                        </div>

                    </div>

                    <div class="col-6 col-lg-3">

                        <div class="step-card">

                            <div class="step-number text-black">02</div>

                            <h5>Select Your Shares</h5>

                            <p>
                                Choose the number of property shares
                                you would like to request.
                            </p>

                        </div>

                    </div>

                    <div class="col-6 col-lg-3">

                        <div class="step-card">

                            <div class="step-number text-black">03</div>

                            <h5>Submit Your Request</h5>

                            <p>
                                Submit your investment request
                                for the property owner's review.
                            </p>

                        </div>

                    </div>

                    <div class="col-6 col-lg-3">

                        <div class="step-card">

                            <div class="step-number text-black">04</div>

                            <h5>Track Your Investment</h5>

                            <p>
                                Monitor your investment status,
                                shares and profit information.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>





        <?php include "footer.php"; ?>