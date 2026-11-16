
<!-- ===================== FRACTO WEBSITE FOOTER ===================== -->

<style>
    .fracto-footer {
        background: #101b35;
        color: #aebbd1;
        padding: 65px 0 0;
        font-family: inherit;
    }

    .fracto-footer h4,
    .fracto-footer h5 {
        color: #ffffff;
        font-weight: 700;
        margin-bottom: 22px;
    }

    .fracto-footer .footer-brand {
        font-size: 29px;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -1px;
        text-decoration: none;
    }

    .fracto-footer .footer-brand span {
        color: #4f9cf9;
    }

    .fracto-footer p {
        color: #aebbd1;
        line-height: 1.8;
        font-size: 14px;
    }

    .fracto-footer .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .fracto-footer .footer-links li {
        margin-bottom: 13px;
    }

    .fracto-footer .footer-links a {
        color: #aebbd1;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }

    .fracto-footer .footer-links a:hover {
        color: #4f9cf9;
        padding-left: 5px;
    }

    .fracto-footer .footer-contact {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 15px;
        font-size: 14px;
    }

    .fracto-footer .footer-contact i {
        color: #4f9cf9;
        font-size: 17px;
        margin-top: 3px;
    }

    .fracto-footer .social-links {
        display: flex;
        gap: 10px;
        margin-top: 22px;
    }

    .fracto-footer .social-links a {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: #ffffff;
        background: rgba(255,255,255,0.08);
        text-decoration: none;
        transition: 0.3s;
        font-size: 15px;
    }

    .fracto-footer .social-links a:hover {
        background: #4f9cf9;
        transform: translateY(-4px);
    }

    .fracto-footer .footer-bottom {
        margin-top: 50px;
        padding: 22px 0;
        border-top: 1px solid rgba(255,255,255,0.10);
    }

    .fracto-footer .footer-bottom p {
        margin: 0;
        font-size: 13px;
    }

    .fracto-footer .footer-bottom a {
        color: #aebbd1;
        text-decoration: none;
    }

    .fracto-footer .footer-bottom a:hover {
        color: #4f9cf9;
    }

    @media(max-width: 767px) {
        .fracto-footer {
            padding-top: 45px;
        }

        .fracto-footer .footer-column {
            margin-bottom: 30px;
        }

        .fracto-footer .footer-bottom {
            text-align: center;
        }
    }
</style>

<footer class="fracto-footer mt-4">

    <div class="container">

        <div class="row">

            <!-- Brand Section -->
            <div class="col-lg-4 col-md-6 footer-column">

                <a href="index.php" class="footer-brand">
                    FRACT<span>O.</span>
                </a>

                <p class="mt-3 pe-lg-4">
                    Making real estate investment accessible to everyone.
                    Discover premium properties, invest in fractional shares,
                    and build your wealth with Fracto.
                </p>


            </div>


            <!-- Quick Links -->
            <div class="col-lg-4 col-md-6 footer-column" >

                <h5>Quick Links</h5>

                <ul class="footer-links " >
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="property-list.php">Explore Properties</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>

            </div>



            <!-- Contact Details -->
            <div class="col-lg-4 col-md-6 footer-column">

                <h5>Get In Touch</h5>

                <div class="footer-contact">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>India</span>
                </div>

                <div class="footer-contact">
                    <i class="fas fa-envelope"></i>
                    <span>support@fracto.com</span>
                </div>

                <div class="footer-contact">
                    <i class="fas fa-globe"></i>
                    <span>www.fracto.com</span>
                </div>

                <div class="footer-contact">
                    <i class="fas fa-clock"></i>
                    <span>Monday - Saturday</span>
                </div>

            </div>

        </div>


        <!-- Bottom Footer -->
        <div class="footer-bottom">

            <div class="row align-items-center">

                <div class="col-md-6">
                    <p>
                        &copy; <?php echo date("Y"); ?>
                        <strong class="text-white">Fracto</strong>.
                        All Rights Reserved.
                    </p>
                </div>

                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <p>
                        Built with <span style="color:#4f9cf9;">&#9829;</span>
                        for smarter real estate investing.
                    </p>
                </div>

            </div>

        </div>

    </div>

</footer>


<!-- ===================== FRACTO TEMPLATE SCRIPTS ===================== -->

<script src="assets/vendor/jquery/dist/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/vendor/@yaireo/tagify/dist/tagify.js"></script>
<script src="assets/vendor/metismenu/dist/metisMenu.min.js"></script>

<script src="assets/vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
<script src="assets/vendor/dropzone/dist/dropzone.js"></script>

<script src="assets/vendor/i18n/i18n.js"></script>
<script src="assets/js/translator.js"></script>

<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.js"></script>

<script src="assets/js/demo.js"></script>
<script src="assets/js/styleSwitcher.js"></script>

</body>
</html>
