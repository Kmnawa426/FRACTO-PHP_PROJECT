
<?php
require_once "config.php";

$admin = new Admin();

$profile = [];
$successMessage = "";
$errorMessage = "";

// Get logged-in investor details
if (isset($_SESSION['i_id'])) {
    $i_id = (int) $_SESSION['i_id'];

    $stmt = $admin->ret("SELECT * FROM investor WHERE i_id='$i_id'");
    $profile = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Handle contact form submission
if (isset($_POST['send_message'])) {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name == "" || $email == "" || $subject == "" || $message == "") {
        $errorMessage = "Please fill in all the fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = "Please enter a valid email address.";
    } else {

        // Escape single quotes for the existing Admin cud() method
        $name = str_replace("'", "''", $name);
        $email = str_replace("'", "''", $email);
        $subject = str_replace("'", "''", $subject);
        $message = str_replace("'", "''", $message);

        $sql = "INSERT INTO contact_messages
                (name, email, subject, message)
                VALUES
                ('$name', '$email', '$subject', '$message')";

        $result = $admin->cud($sql, "");

        if ($result) {
            $successMessage = "Your message has been sent successfully! Our team will get back to you.";
            $_POST = [];
        } else {
            $errorMessage = "Unable to send your message. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us | Fracto</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --primary: #4055c7;
            --primary-dark: #293d9c;
            --navy: #101d39;
            --muted: #758096;
            --light: #f5f7fc;
            --border: #e9edf5;
        }

        body {
            background: #ffffff;
            color: #202a40;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        /* HERO SECTION */

        .contact-hero {
            position: relative;
            padding: 100px 20px;
            text-align: center;
            background:
                linear-gradient(100deg, rgba(16, 29, 57, .94), rgba(41, 61, 156, .83)),
                url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1800&q=85');

            background-size: cover;
            background-position: center;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255, 255, 255, .13);
            border: 1px solid rgba(255, 255, 255, .2);
            color: #e1eaff;
            padding: 9px 18px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .contact-hero h1 {
            font-size: clamp(38px, 5vw, 58px);
            font-weight: 800;
            color: #ffffff;
            margin: 22px 0;
        }

        .contact-hero h1 span {
            color: #82baff;
        }

        .contact-hero p {
            color: #dce5f5;
            max-width: 620px;
            margin: auto;
            line-height: 1.9;
            font-size: 16px;
        }

        /* COMMON SECTIONS */

        .section-padding {
            padding: 80px 0;
        }

        .section-tag {
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .section-title {
            font-size: clamp(28px, 4vw, 38px);
            font-weight: 800;
            color: var(--navy);
            margin-top: 12px;
        }

        .section-description {
            color: var(--muted);
            line-height: 1.8;
        }

        /* CONTACT CARDS */

        .contact-card {
            background: #ffffff;
            border: 1px solid var(--border);
            padding: 32px 25px;
            border-radius: 15px;
            height: 100%;
            transition: .3s ease;
        }

        .contact-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(20, 35, 70, .08);
            border-color: #dce2ff;
        }

        .contact-icon {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #edf0ff;
            color: var(--primary);
            font-size: 23px;
            margin-bottom: 22px;
        }

        .contact-card h5 {
            font-weight: 750;
            color: var(--navy);
            margin-bottom: 12px;
        }

        .contact-card p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 0;
        }

        /* FORM SECTION */

        .form-section {
            background: var(--light);
        }

        .contact-form {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 40px;
            box-shadow: 0 10px 35px rgba(20, 35, 70, .04);
        }

        .contact-form label {
            color: var(--navy);
            font-weight: 650;
            margin-bottom: 9px;
            font-size: 14px;
        }

        .contact-form .form-control {
            border: 1px solid #e3e7ef;
            padding: 13px 15px;
            border-radius: 8px;
            font-size: 14px;
            box-shadow: none;
        }

        .contact-form .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(64, 85, 199, .08);
        }

        .contact-form textarea {
            resize: vertical;
            min-height: 155px;
        }

        .btn-fracto {
            background: var(--primary);
            border: 1px solid var(--primary);
            color: #ffffff;
            padding: 14px 25px;
            border-radius: 8px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-fracto:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* LEFT CONTACT PANEL */

        .contact-side {
            background: var(--navy);
            color: #ffffff;
            border-radius: 18px;
            padding: 40px 32px;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .contact-side::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 50%;
            right: -100px;
            bottom: -100px;
            box-shadow: 0 0 0 25px rgba(255,255,255,.025),
                        0 0 0 50px rgba(255,255,255,.02);
        }

        .contact-side h3 {
            color: #ffffff;
            font-weight: 800;
            font-size: 29px;
            line-height: 1.4;
        }

        .contact-side > p {
            color: #b9c7e0;
            line-height: 1.9;
        }

        .side-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-top: 35px;
            position: relative;
            z-index: 1;
        }

        .side-item i {
            color: #82baff;
            font-size: 20px;
            margin-top: 4px;
        }

        .side-item h6 {
            color: #ffffff;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .side-item p {
            color: #b9c7e0;
            font-size: 14px;
            line-height: 1.7;
            margin: 0;
        }

        /* FAQ */

        .faq-section {
            background: #ffffff;
        }

        .faq-item {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 23px;
            margin-bottom: 15px;
            transition: .3s;
        }

        .faq-item:hover {
            border-color: #d4dcff;
            box-shadow: 0 8px 25px rgba(20, 35, 70, .04);
        }

        .faq-item h6 {
            color: var(--navy);
            font-weight: 750;
        }

        .faq-item p {
            color: var(--muted);
            margin: 0;
            font-size: 14px;
            line-height: 1.8;
        }

        /* ANIMATIONS */

        .reveal {
            opacity: 0;
            transform: translateY(25px);
            transition: opacity .7s ease, transform .7s ease;
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* RESPONSIVE */

        @media(max-width: 768px) {
            .contact-hero {
                padding: 75px 20px;
            }

            .section-padding {
                padding: 55px 0;
            }

            .contact-form {
                padding: 25px 20px;
            }

            .contact-side {
                padding: 30px 25px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            .reveal,
            .contact-card,
            .faq-item,
            .btn-fracto {
                transition: none;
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

    <section class="contact-hero">

        <div class="container">


            <h1>
                Get in <span>Touch.</span>
            </h1>

            <p>
                Have questions about Fracto, property listings or investment requests?
                We'd love to hear from you. Send us a message and our team will be
                happy to assist you.
            </p>

        </div>

    </section>


    <!-- CONTACT INFORMATION -->

    <section class="section-padding pb-0">

        <div class="container">

            <div class="text-center mb-5">

                <span class="section-tag">CONTACT US</span>

                <h2 class="section-title">
                    We'd Love to Hear From You
                </h2>

                <p class="section-description">
                    We're here to make your Fracto experience easier.
                    Reach out to us through our contact form.
                </p>

            </div>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="contact-card">

                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>

                        <h5>Email Enquiries</h5>

                        <p>
                            Have a question about our platform?
                            Send us a message using the contact form.
                        </p>

                        <p class="mt-3 fw-semibold text-primary">
                            We're ready to assist
                        </p>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="contact-card">

                        <div class="contact-icon">
                            <i class="fas fa-comments"></i>
                        </div>

                        <h5>General Support</h5>

                        <p>
                            Need help understanding fractional ownership
                            or navigating the Fracto platform?
                        </p>

                        <p class="mt-3 fw-semibold text-primary">
                            Let us guide you
                        </p>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="contact-card">

                        <div class="contact-icon">
                            <i class="fas fa-building"></i>
                        </div>

                        <h5>Property Enquiries</h5>

                        <p>
                            Interested in a property or have questions
                            about investment opportunities?
                        </p>

                        <p class="mt-3 fw-semibold text-primary">
                            Talk to our team
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- CONTACT FORM SECTION -->

    <section class="section-padding form-section">

        <div class="container">

            <div class="row g-4 align-items-stretch">

                <!-- LEFT INFORMATION -->

                <div class="col-lg-5">

                    <div class="contact-side">

                        <span class="small fw-bold"
                              style="color:#82baff;letter-spacing:2px;">
                            CONTACT FRACTO
                        </span>

                        <h3 class="mt-3">
                            Let's Start a Conversation.
                        </h3>

                        <p class="mt-3">
                            Whether you're an investor exploring opportunities
                            or a property owner interested in our platform,
                            we're here to help you.
                        </p>


                        <div class="side-item">

                            <i class="fas fa-envelope"></i>

                            <div>
                                <h6>Send a Message</h6>
                                <p>
                                    Submit your enquiry through our
                                    contact form.
                                </p>
                            </div>

                        </div>


                        <div class="side-item">

                            <i class="fas fa-building"></i>

                            <div>
                                <h6>Property Support</h6>
                                <p>
                                    Get assistance with property listings
                                    and investment-related questions.
                                </p>
                            </div>

                        </div>


                        <div class="side-item">

                            <i class="fas fa-user-tie"></i>

                            <div>
                                <h6>Investor Support</h6>
                                <p>
                                    Get help with investment requests,
                                    account details and tracking.
                                </p>
                            </div>

                        </div>


                        <hr style="border-color:rgba(255,255,255,.2);margin-top:40px;">

                        <p class="small mb-0">
                            Thank you for choosing Fracto.
                            We're happy to be part of your journey.
                        </p>

                    </div>

                </div>


                <!-- RIGHT CONTACT FORM -->

                <div class="col-lg-7">

                    <div class="contact-form">

                        <span class="section-tag">SEND US A MESSAGE</span>

                        <h3 class="fw-bold mt-2 mb-4"
                            style="color:#101d39;">
                            How Can We Help You?
                        </h3>




                        <form method="POST" action="">

                            <div class="row g-3">

                                <div class="col-md-6">

                                    <label>Your Name</label>

                                    <input
                                        type="text"
                                        name="name"
                                        class="form-control"
                                        placeholder="Enter your name"
                                        value="<?php echo htmlspecialchars($_POST['name'] ?? ($profile['i_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                                        maxlength="100"
                                        required>

                                </div>


                                <div class="col-md-6">

                                    <label>Email Address</label>

                                    <input
                                        type="email"
                                        name="email"
                                        class="form-control"
                                        placeholder="Enter your email"
                                        value="<?php echo htmlspecialchars($_POST['email'] ?? ($profile['i_email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                                        maxlength="150"
                                        required>

                                </div>


                                <div class="col-12">

                                    <label>Subject</label>

                                    <input
                                        type="text"
                                        name="subject"
                                        class="form-control"
                                        placeholder="What is this regarding?"
                                        value="<?php echo htmlspecialchars($_POST['subject'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                        maxlength="200"
                                        required>

                                </div>


                                <div class="col-12">

                                    <label>Your Message</label>

                                    <textarea
                                        name="message"
                                        class="form-control"
                                        placeholder="Write your message here..."
                                        maxlength="5000"
                                        required><?php echo htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>

                                </div>


                                <div class="col-12 mt-4">
                                    <?php if($i_id){?>
                                    <button
                                        type="submit"
                                        name="send_message"
                                        onclick="alert('Message Sent Successfully')"
                                        class="btn btn-fracto w-10 text-center" style="border-radius:25px;margin-left:200px;background-color:black;color:white;">

                                        Send Message
                                        <i class="fas fa-paper-plane ms-2"></i>

                                    </button>
                                    <?php }else {?>
                                    <button
                                        type="button"
                                        onclick="alert('Login To Send Message')"
                                        class="btn btn-fracto w-10 text-center" style="border-radius:25px;margin-left:200px;background-color:black;color:white;">

                                        Send Message
                                        <i class="fas fa-paper-plane ms-2"></i>

                                    </button>
                                    <?php } ?>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- FAQ SECTION -->

    <section class="section-padding faq-section">

        <div class="container">

            <div class="text-center mb-5">

                <span class="section-tag">COMMON QUESTIONS</span>

                <h2 class="section-title">
                    Frequently Asked Questions
                </h2>

                <p class="section-description">
                    Here are some quick answers about using Fracto.
                </p>

            </div>


            <div class="row justify-content-center">

                <div class="col-lg-8">

                    <div class="faq-item">

                        <h6>
                            <i class="fas fa-question-circle text-primary me-2"></i>
                            What is Fracto?
                        </h6>

                        <p class="mt-2">
                            Fracto is a platform that allows investors to explore
                            fractional real estate investment opportunities and
                            property owners to manage their listed properties.
                        </p>

                    </div>


                    <div class="faq-item">

                        <h6>
                            <i class="fas fa-question-circle text-primary me-2"></i>
                            How can I invest in a property?
                        </h6>

                        <p class="mt-2">
                            Browse available properties, view their details,
                            choose the number of shares and submit an
                            investment request.
                        </p>

                    </div>


                    <div class="faq-item">

                        <h6>
                            <i class="fas fa-question-circle text-primary me-2"></i>
                            Can I track my investment requests?
                        </h6>

                        <p class="mt-2">
                            Yes. Investors can access the request tracking page
                            to view their investment request statuses.
                        </p>

                    </div>


                    <div class="faq-item">

                        <h6>
                            <i class="fas fa-question-circle text-primary me-2"></i>
                            Can property owners list properties?
                        </h6>

                        <p class="mt-2">
                            Property owners can use the platform's property
                            management features to list properties and manage
                            investment requests, subject to the approval process.
                        </p>

                    </div>


                    <div class="faq-item">

                        <h6>
                            <i class="fas fa-question-circle text-primary me-2"></i>
                            How can I contact the Fracto team?
                        </h6>

                        <p class="mt-2">
                            Fill in the contact form on this page.
                            Your message will be saved and made available
                            to the Fracto administration team.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


</div>

<!-- FOOTER -->
<?php include "footer.php"; ?>


<!-- SCROLL ANIMATION -->

<script>
document.addEventListener("DOMContentLoaded", function () {

    const elements = document.querySelectorAll(
        ".contact-card, .contact-form, .contact-side, .faq-item"
    );

    elements.forEach(function (element) {
        element.classList.add("reveal");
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

        elements.forEach(function (element) {
            observer.observe(element);
        });

    } else {

        elements.forEach(function (element) {
            element.classList.add("show");
        });

    }

});
</script>

</body>
</html>
