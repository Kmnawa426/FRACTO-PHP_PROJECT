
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

    <title>About Us | Fracto</title>

    <!-- Template CSS -->
    <link href="assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
    <link href="assets/css/switcher.css" rel="stylesheet">
    <link href="assets/css/plugins.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">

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
            --border: #edf0f5;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: #ffffff !important;
            color: var(--text);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        /* Common Sections */

        .section-padding {
            padding: 85px 0;
        }

        .section-tag {
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-title {
            color: var(--navy);
            font-size: clamp(28px, 4vw, 40px);
            font-weight: 800;
            margin-top: 12px;
        }

        .section-description {
            color: var(--muted);
            line-height: 1.9;
            font-size: 15px;
            max-width: 650px;
            margin: 12px auto 0;
        }

        .btn-fracto {
            display: inline-block;
            background: var(--primary);
            color: #ffffff;
            padding: 13px 25px;
            border-radius: 8px;
            font-weight: 600;
            border: 1px solid var(--primary);
            transition: all .3s ease;
        }

        .btn-fracto:hover {
            background: var(--primary-dark);
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 9px 22px rgba(64,85,199,.2);
        }


        /* HERO SECTION */

        .about-hero {
            padding: 45px 0 65px;
            background: #f7f9ff;
        }

        .about-hero-inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            min-height: 460px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 18px 55px rgba(30,50,100,.07);
        }

        .about-hero-content {
            padding: 55px;
            animation: heroTextIn .9s ease both;
        }

        .hero-badge {
            display: inline-block;
            padding: 9px 17px;
            background: #edf0ff;
            border: 1px solid #e1e6ff;
            border-radius: 30px;
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .about-hero h1 {
            color: var(--navy);
            font-size: clamp(38px, 5vw, 58px);
            font-weight: 800;
            line-height: 1.12;
            margin: 23px 0;
        }

        .about-hero h1 span {
            color: var(--primary);
        }

        .about-hero p {
            max-width: 540px;
            color: var(--muted);
            font-size: 16px;
            line-height: 1.9;
            margin: 0;
        }

        .about-hero-image {
            height: 100%;
            min-height: 460px;
            overflow: hidden;
        }

        .about-hero-image img {
            width: 100%;
            height: 100%;
            min-height: 460px;
            object-fit: cover;
            display: block;
            transition: transform 1s ease;
        }

        .about-hero-inner:hover .about-hero-image img {
            transform: scale(1.045);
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


        /* OUR STORY */

        .story-image {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
        }

        .story-image img {
            width: 100%;
            height: 430px;
            object-fit: cover;
            border-radius: 18px;
            transition: transform .8s ease;
        }

        .story-image:hover img {
            transform: scale(1.04);
        }

        .story-content h2 {
            font-weight: 800;
            color: var(--navy);
            font-size: 37px;
            line-height: 1.25;
        }

        .story-content p {
            color: var(--muted);
            line-height: 1.9;
        }

        .story-highlight {
            display: flex;
            gap: 15px;
            align-items: flex-start;
            margin-top: 22px;
        }

        .story-highlight i {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            background: #edf0ff;
            color: var(--primary);
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
        }

        .story-highlight h6 {
            color: var(--navy);
            font-weight: 700;
        }

        .story-highlight p {
            font-size: 14px;
            margin: 0;
        }


        /* MISSION AND VISION */

        .mission-section {
            background: var(--light);
        }

        .info-card {
            background: #ffffff;
            padding: 35px;
            border-radius: 16px;
            height: 100%;
            border: 1px solid var(--border);
            transition: all .3s ease;
        }

        .info-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(20,35,70,.08);
            border-color: #dce2ff;
        }

        .info-icon {
            width: 60px;
            height: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 14px;
            background: #edf0ff;
            color: var(--primary);
            font-size: 24px;
            margin-bottom: 25px;
        }

        .info-card h4 {
            color: var(--navy);
            font-weight: 700;
            margin-bottom: 15px;
        }

        .info-card p {
            color: var(--muted);
            line-height: 1.8;
            margin: 0;
        }


        /* WHY FRACTO */

        .why-card {
            padding: 28px;
            height: 100%;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 14px;
            transition: all .3s ease;
        }

        .why-card:hover {
            background: #f8f9ff;
            border-color: #dce2ff;
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(20,35,70,.06);
        }

        .why-card i {
            font-size: 26px;
            color: var(--primary);
            margin-bottom: 18px;
        }

        .why-card h5 {
            color: var(--navy);
            font-weight: 700;
        }

        .why-card p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
            margin: 0;
        }


        /* CORE VALUES */

        .values-section {
            background: #f5f7fc;
            color: var(--text);
        }

        .value-card {
            padding: 27px;
            height: 100%;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 14px;
            transition: all .3s ease;
        }

        .value-card:hover {
            border-color: #dce2ff;
            box-shadow: 0 15px 35px rgba(20,35,70,.08);
            transform: translateY(-6px);
        }

        .value-card i {
            font-size: 27px;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .value-card h5 {
            color: var(--navy);
            font-weight: 700;
        }

        .value-card p {
            color: var(--muted);
            line-height: 1.8;
            font-size: 14px;
            margin: 0;
        }


        /* CALL TO ACTION */

        .cta-section {
            background: linear-gradient(110deg, #edf1ff, #f7f9ff);
            padding: 55px 35px;
            border: 1px solid #e4e9fb;
            border-radius: 20px;
            color: var(--text);
        }

        .cta-section h2 {
            color: var(--navy);
            font-weight: 800;
            font-size: 36px;
        }

        .cta-section p {
            color: var(--muted);
            line-height: 1.8;
        }

        .cta-eyebrow {
            color: var(--primary);
            letter-spacing: 2px;
        }


        /* SCROLL ANIMATIONS */

        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity .75s ease, transform .75s ease;
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }


        /* RESPONSIVE */

        @media(max-width: 991px) {

            .about-hero-inner {
                grid-template-columns: 1fr;
            }

            .about-hero-content {
                padding: 45px 35px;
            }

            .about-hero-image,
            .about-hero-image img {
                height: 350px;
                min-height: 350px;
            }

        }

        @media(max-width: 768px) {

            .about-hero {
                padding: 30px 0 45px;
            }

            .section-padding {
                padding: 60px 0;
            }

            .story-image img {
                height: 300px;
            }

            .story-content {
                margin-top: 15px;
            }

            .cta-section {
                padding: 40px 22px;
            }

            .cta-section h2 {
                font-size: 28px;
            }

        }

        @media(max-width: 576px) {

            .about-hero-content {
                padding: 35px 23px;
            }

            .about-hero h1 {
                font-size: 38px;
            }

            .about-hero-image,
            .about-hero-image img {
                height: 260px;
                min-height: 260px;
            }

            .story-content h2 {
                font-size: 29px;
            }

        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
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

    <section class="about-hero">

        <div class="container-fluid px-lg-5">

            <div class="about-hero-inner">

                <div class="about-hero-content">


                    <h1>
                        About <span>Fracto.</span>
                    </h1>

                    <p>
                        We believe property investment should be easier
                        to explore and understand. Fracto brings fractional
                        real estate ownership into one convenient platform.
                    </p>

                    <a href="property-list.php" class="btn btn-fracto mt-4">
                        Explore Properties
                        <i class="fas fa-arrow-right ms-2"></i>
                    </a>

                </div>


                <div class="about-hero-image">

                    <img
                        src="assets/images/about-property.jpg"
                        alt="Modern real estate architecture"
                        fetchpriority="high"
                        decoding="async"
                        onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=85';">

                </div>

            </div>

        </div>

    </section>


    <!-- OUR STORY -->

    <section class="section-padding">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <div class="story-image">

                        <img
                            src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1000&q=85"
                            alt="Modern luxury property"
                            loading="lazy"
                            decoding="async">

                    </div>

                </div>


                <div class="col-lg-6">

                    <div class="story-content">

                        <span class="section-tag">OUR STORY</span>

                        <h2 class="mt-3">
                            Making Property Investment More Accessible.
                        </h2>

                        <p class="mt-4">
                            Fracto is a fractional real estate investment
                            platform designed to connect property owners
                            and investors through a streamlined digital
                            experience.
                        </p>

                        <p>
                            Traditionally, purchasing an entire property
                            requires substantial financial resources.
                            Fracto introduces a platform where investors
                            can explore properties and request ownership
                            through shares.
                        </p>


                        <div class="story-highlight">

                            <i class="fas fa-lightbulb"></i>

                            <div>

                                <h6>A New Way to Explore Real Estate</h6>

                                <p>
                                    Discover property opportunities through
                                    a convenient digital platform.
                                </p>

                            </div>

                        </div>


                        <div class="story-highlight">

                            <i class="fas fa-chart-line"></i>

                            <div>

                                <h6>Investment Transparency</h6>

                                <p>
                                    Monitor your requests, shares and
                                    profit information in one place.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- MISSION AND VISION -->

    <section class="section-padding mission-section">

        <div class="container">

            <div class="text-center mb-5">

                <span class="section-tag">OUR PURPOSE</span>

                <h2 class="section-title">
                    Our Mission & Vision
                </h2>

                <p class="section-description">
                    The principles that guide the Fracto platform
                    and its approach to property investment.
                </p>

            </div>


            <div class="row g-4">

                <div class="col-md-6">

                    <div class="info-card">

                        <div class="info-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>

                        <h4>Our Mission</h4>

                        <p>
                            To simplify the real estate investment
                            experience by providing a digital platform
                            where property owners and investors can
                            connect, manage investment requests and
                            track ownership information.
                        </p>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="info-card">

                        <div class="info-icon">
                            <i class="fas fa-eye"></i>
                        </div>

                        <h4>Our Vision</h4>

                        <p>
                            To create an accessible and organized
                            digital environment for fractional
                            property investment, making property
                            opportunities easier to discover and manage.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- WHY FRACTO -->

    <section class="section-padding">

        <div class="container">

            <div class="text-center mb-5">

                <span class="section-tag">WHY FRACTO</span>

                <h2 class="section-title">
                    Everything in One Platform.
                </h2>

                <p class="section-description">
                    A streamlined experience for exploring and
                    managing fractional property investments.
                </p>

            </div>


            <div class="row g-4">

                <div class="col-md-6 col-lg-4">

                    <div class="why-card">

                        <i class="fas fa-house"></i>

                        <h5>Property Discovery</h5>

                        <p>
                            Browse property listings and explore
                            their details and available shares.
                        </p>

                    </div>

                </div>


                <div class="col-md-6 col-lg-4">

                    <div class="why-card">

                        <i class="fas fa-layer-group"></i>

                        <h5>Fractional Ownership</h5>

                        <p>
                            Explore the possibility of owning
                            a portion of a listed property.
                        </p>

                    </div>

                </div>


                <div class="col-md-6 col-lg-4">

                    <div class="why-card">

                        <i class="fas fa-clipboard-list"></i>

                        <h5>Request Tracking</h5>

                        <p>
                            Keep track of submitted investment
                            requests and their current status.
                        </p>

                    </div>

                </div>


                <div class="col-md-6 col-lg-4">

                    <div class="why-card">

                        <i class="fas fa-wallet"></i>

                        <h5>Investment Management</h5>

                        <p>
                            View your purchased shares and
                            investment information in one place.
                        </p>

                    </div>

                </div>


                <div class="col-md-6 col-lg-4">

                    <div class="why-card">

                        <i class="fas fa-chart-pie"></i>

                        <h5>Profit Information</h5>

                        <p>
                            Access profit information associated
                            with your property investments.
                        </p>

                    </div>

                </div>


                <div class="col-md-6 col-lg-4">

                    <div class="why-card">

                        <i class="fas fa-user-circle"></i>

                        <h5>Personal Dashboard</h5>

                        <p>
                            Access your investment activity
                            through a centralized investor dashboard.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- CORE VALUES -->

    <section class="section-padding values-section">

        <div class="container">

            <div class="text-center mb-5">

                <span class="section-tag">
                    WHAT WE BELIEVE IN
                </span>

                <h2 class="section-title">
                    Our Core Values
                </h2>

                <p class="section-description">
                    The values behind our approach to building
                    a better property investment experience.
                </p>

            </div>


            <div class="row g-4">

                <div class="col-md-6 col-lg-3">

                    <div class="value-card">

                        <i class="fas fa-eye"></i>

                        <h5>Transparency</h5>

                        <p>
                            We emphasize clear property information
                            and visible investment request statuses.
                        </p>

                    </div>

                </div>


                <div class="col-md-6 col-lg-3">

                    <div class="value-card">

                        <i class="fas fa-lightbulb"></i>

                        <h5>Innovation</h5>

                        <p>
                            We use digital solutions to simplify
                            the property investment experience.
                        </p>

                    </div>

                </div>


                <div class="col-md-6 col-lg-3">

                    <div class="value-card">

                        <i class="fas fa-handshake"></i>

                        <h5>Accessibility</h5>

                        <p>
                            We aim to make fractional property
                            opportunities easier to explore.
                        </p>

                    </div>

                </div>


                <div class="col-md-6 col-lg-3">

                    <div class="value-card">

                        <i class="fas fa-shield-alt"></i>

                        <h5>Responsibility</h5>

                        <p>
                            We encourage informed decisions through
                            accessible property and investment details.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- CALL TO ACTION -->

    <section class="container mt-5 mb-5">

        <div class="cta-section">

            <div class="row align-items-center">

                <div class="col-lg-8">

                    <span class="small fw-semibold text-uppercase cta-eyebrow">
                        YOUR JOURNEY STARTS HERE
                    </span>

                    <h2 class="mt-3">
                        Discover a New Perspective on Real Estate.
                    </h2>

                    <p class="mt-3 mb-0">
                        Explore properties, understand fractional
                        ownership and discover what Fracto has to offer.
                    </p>

                </div>


                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">

                    <a href="property-list.php"
                       class="btn btn-fracto btn-lg px-4">

                        Explore Properties
                        <i class="fas fa-arrow-right ms-2"></i>

                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- SCROLL REVEAL ANIMATION -->

    <script>

        document.addEventListener("DOMContentLoaded", function () {

            const targets = document.querySelectorAll(
                ".section-padding .container > .row, .info-card, .why-card, .value-card, .cta-section, .story-image, .story-content"
            );

            targets.forEach(function (item) {
                item.classList.add("reveal");
            });

            if ("IntersectionObserver" in window) {

                const observer = new IntersectionObserver(function (entries) {

                    entries.forEach(function (entry) {

                        if (entry.isIntersecting) {

                            entry.target.classList.add("show");

                            observer.unobserve(entry.target);

                        }

                    });

                }, {
                    threshold: 0.12
                });

                targets.forEach(function (item) {
                    observer.observe(item);
                });

            } else {

                targets.forEach(function (item) {
                    item.classList.add("show");
                });

            }

        });

    </script>


    <!-- FOOTER -->
    <?php include "footer.php"; ?>

</div>

</body>
</html>
