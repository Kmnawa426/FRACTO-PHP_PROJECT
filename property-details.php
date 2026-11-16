<?php
include "navbar.php";
$p_id = $_GET['id'];
?>

<style>
    .property-details .details-card {
        background: var(--bs-card-bg, var(--bs-body-bg));
        border: 1px solid var(--bs-border-color);
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 24px;
    }

    .property-details .section-title {
        font-size: 19px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .property-details .main-property-image {
        width: 100%;
        height: 430px;
        object-fit: cover;
        border-radius: 12px;
        background: var(--bs-tertiary-bg);
    }

    .property-details .property-price {
        color: #4054b2;
        font-weight: 700;
        font-size: 25px;
    }

    .property-details .detail-box {
        background: var(--bs-tertiary-bg);
        padding: 18px;
        border-radius: 10px;
        height: 100%;
    }

    .property-details .detail-box small {
        color: var(--bs-secondary-color);
    }

    .property-details .detail-box h5 {
        font-size: 19px;
        font-weight: 700;
        margin-top: 7px;
        margin-bottom: 0;
    }

    .property-details .detail-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 0;
        border-bottom: 1px solid var(--bs-border-color);
    }

    .property-details .detail-row:last-child {
        border-bottom: 0;
    }

    .property-details .detail-label {
        color: var(--bs-secondary-color);
    }

    .property-details .detail-value {
        font-weight: 600;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .property-details .owner-avatar {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: rgba(64, 84, 178, .12);
        color: #4054b2;
        font-size: 22px;
        font-weight: 700;
    }

    .property-details .status-badge {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 7px;
        background: rgba(25, 135, 84, .12);
        color: #198754;
        font-size: 12px;
        font-weight: 600;
    }

    @media(max-width: 767px) {
        .property-details .main-property-image {
            height: 260px;
        }
    }
</style>

<main class="content-body mx-auto">
    <div class="container-fluid property-details">

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h3 class="fw-semibold mb-1">Property Details</h3>
                <p class="text-muted mb-0">View complete property and investment information.</p>
            </div>
            <a href="property-list.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-2"></i> Back to Properties
            </a>
        </div>

        <?php
        $stmt = $admin->ret("SELECT * FROM properties WHERE prop_id='$p_id'");
        while ($prop = $stmt->fetch(PDO::FETCH_ASSOC)) {
        ?>

            <div class="row">
                <!-- Left Column -->
                <div class="col-xl-8">
                    <!-- Image Card -->
                    <div class="details-card">
                        <div class="card-body p-4">
                            <img src="owner/Controller/<?php echo $prop['prop_image'] ?>" class="main-property-image" alt="Property Images">
                        </div>
                    </div>

                   
                    

                </div>

                <!-- Right Column -->
                <div class="col-xl-4">

                    <!-- Status Card -->
                    <!-- <div class="details-card">
                        <div class="card-body p-4">
                            <h4 class="section-title">Property Status</h4>
                            <div class="detail-row">
                                <span class="detail-label">Current Status</span>
                                <span class="status-badge">Approved</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Property ID</span>
                                <span class="detail-value">#0</span>
                            </div>
                        </div>
                    </div> -->

                    <!-- Owner Details Card -->
                    <!-- <div class="details-card">
                        <div class="card-body p-4">
                            <h4 class="section-title">Property Owner</h4>
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="owner-avatar">O</div>
                                <div>
                                    <h5 class="fw-semibold mb-1">Owner Name</h5>
                                    <small class="text-muted">Property Owner</small>
                                </div>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Email</span>
                                <span class="detail-value">owner@example.com</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Phone</span>
                                <span class="detail-value">+91 00000 00000</span>
                            </div>
                        </div>
                    </div> -->
                     <!-- Information Card -->
                    <div class="details-card">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                                <div>
                                    <h3 class="fw-semibold mb-2"><?php echo $prop['prop_name'] ?></h3>
                                    <p class="text-muted mb-0">
                                        <i class="bi bi-geo-alt-fill me-2"></i><?php echo $prop['location'] ?>
                                    </p>
                                </div>
                                <div class="text-md-end">
                                    <small class="text-muted">Price Per Share</small>
                                    <h3 class="property-price mb-0">₹<?php echo $prop['sharePrice']?></h3>
                                </div>
                            </div>

                            <hr class="my-4">

                            <h4 class="section-title">Property Description</h4>
                            <p class="text-muted mb-0" style="line-height: 1.8;">
                                <?php echo $prop['prop_details'] ?>
                            </p>
                        </div>
                    </div>

                    <!-- Investment Info Card -->
                    <div class="details-card">
                        <div class="card-body p-4">
                            <h4 class="section-title">Investment Information</h4>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="detail-box">
                                        <small>Total Shares</small>
                                        <h5><?php echo $prop['total_shares'] ?></h5>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="detail-box">
                                        <small>Sold Shares</small>
                                        <h5><?php echo $prop['sold_shares'] ?></h5>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="detail-box">
                                        <small>Available Shares</small>
                                        <h5 class="text-success"><?php echo $prop['total_shares']-$prop['sold_shares'] ?></h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        <?php } ?>
    </div>
</main>


<!-- SPARK ADMIN SCRIPTS -->
<script src="assets/vendor/jquery/dist/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/vendor/metismenu/dist/metisMenu.min.js"></script>

<!-- TEMPLATE INITIALIZATION -->
<script src="assets/vendor/i18n/i18n.js"></script>
<script src="assets/js/translator.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.js"></script>
<script src="assets/js/styleSwitcher.js"></script>
<script src="assets/js/demo.js"></script>

</body>
</html>
