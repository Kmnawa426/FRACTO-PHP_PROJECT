<?php
include "navbar.php"; // Ya owner ka navigation bar file include karein

// Check karein ki owner logged in hai ya nahi (Session variable apne setup ke hisaab se adjust kar sakte hain)
$o_id = (int)($_SESSION['o_id'] ?? 1); 

if ($o_id <= 0) {
    echo "<script>alert('Please login first'); window.location.href='login.php';</script>";
    exit;
}

// Owner ki sari properties fetch karein database se
$stmt = $admin->ret("
    SELECT * 
    FROM properties 
    WHERE o_id = '$o_id' 
    ORDER BY prop_id DESC
");

$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$totalProperties = count($properties);
$approvedProperties = 0;
$pendingProperties = 0;
$rejectedProperties = 0;

foreach ($properties as $prop) {
    $status = strtolower(trim($prop['prop_status'] ?? 'pending'));

    if ($status === 'approved') {
        $approvedProperties++;
    } elseif ($status === 'rejected') {
        $rejectedProperties++;
    } else {
        $pendingProperties++;
    }
}
?>

<main class="content-body">

    <div class="container-fluid">

        <!-- PAGE HEADER -->

        <div class="page-title mb-4">
            <div>
                <h1>Manage Properties</h1>
                <p class="text-muted mb-0">
                    Track your uploaded properties and check admin approval status.
                </p>
            </div>
        </div>


        <!-- SUMMARY CARDS -->

        <div class="row">

            <div class="col-xl-4 col-md-4">
                <div class="card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Properties</p>
                            <h3><?= $totalProperties ?></h3>
                        </div>
                        <div class="rounded-circle bg-primary text-white p-3">
                            <i class="fa fa-building fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-4">
                <div class="card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Approved Properties</p>
                            <h3 class="text-success"><?= $approvedProperties ?></h3>
                        </div>
                        <div class="rounded-circle bg-success text-white p-3">
                            <i class="fa fa-check-circle fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-4">
                <div class="card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Pending Approval</p>
                            <h3 class="text-warning"><?= $pendingProperties ?></h3>
                        </div>
                        <div class="rounded-circle bg-warning text-white p-3">
                            <i class="fa fa-clock fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>


        <!-- PROPERTIES TABLE -->

        <div class="row">

            <div class="col-12">

                <div class="card">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title mb-1">My Uploaded Properties</h4>
                            <small class="text-muted">Real-time status of your property verification.</small>
                        </div>
                        <a href="add-property.php" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus me-1"></i> Add New Property
                        </a>
                    </div>


                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead>
                                    <tr>
                                        <th>Sl No.</th>
                                        <th>Property Image</th>
                                        <th>Property Details</th>
                                        <th>Type & Shares</th>
                                        <th>Share Price</th>
                                        <th>Created Date</th>
                                        <th>Admin Status</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php if ($totalProperties > 0) { ?>

                                        <?php $i = 1; ?>

                                        <?php foreach ($properties as $prop) { ?>

                                            <?php 
                                            $propStatus = strtolower(trim($prop['prop_status'] ?? 'pending'));
                                            $imagePath = !empty($prop['prop_image']) ? e($prop['prop_image']) : 'assets/images/no-image.png';
                                            ?>

                                            <tr>
                                                <!-- SERIAL NUMBER -->
                                                <td><?= $i++ ?></td>

                                                <!-- PROPERTY IMAGE -->
                                                <td>
                                                    <img src="controller/<?= $imagePath ?>" alt="Property Image" class="rounded border" style="width: 60px; height: 50px; object-fit: cover;">
                                                </td>

                                                <!-- PROPERTY NAME & LOCATION -->
                                                <td>
                                                    <strong><?= e($prop['prop_name']) ?></strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        <i class="fa fa-map-marker-alt me-1"></i> <?= e($prop['location']) ?>
                                                    </small>
                                                </td>

                                                <!-- TYPE & SHARES -->
                                                <td>
                                                    <span class="badge badge-info light mb-1"><?= e($prop['prop_type']) ?></span>
                                                    <br>
                                                    <small class="text-muted">Total: <?= number_format($prop['total_shares']) ?> shares</small>
                                                </td>

                                                <!-- SHARE PRICE -->
                                                <td>
                                                    <strong>₹<?= number_format((float)$prop['sharePrice'], 2) ?></strong>
                                                </td>

                                                <!-- CREATED DATE -->
                                                <td>
                                                    <?= e($prop['created_date']) ?>
                                                </td>

                                                <!-- ADMIN STATUS -->
                                                <td>
                                                    <?php if ($propStatus === 'approved') { ?>

                                                        <span class="badge badge-success light">
                                                            <i class="fa fa-check-circle me-1"></i> Approved
                                                        </span>

                                                    <?php } elseif ($propStatus === 'rejected') { ?>

                                                        <span class="badge badge-danger light">
                                                            <i class="fa fa-times-circle me-1"></i> Rejected
                                                        </span>

                                                    <?php } else { ?>

                                                        <span class="badge badge-warning light">
                                                            <i class="fa fa-clock me-1"></i> Pending Verification
                                                        </span>

                                                    <?php } ?>
                                                </td>

                                            </tr>

                                        <?php } ?>

                                    <?php } else { ?>

                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                <i class="fa fa-building fa-3x text-muted mb-3"></i>
                                                <h5>No Properties Found</h5>
                                                <p class="text-muted mb-0">You haven't uploaded any properties yet.</p>
                                            </td>
                                        </tr>

                                    <?php } ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</main>


<!-- FOOTER -->

<div class="footer">
    <div class="copyright">
        <p>
            Copyright © Designed & Developed by
            <a href="#">Fracto</a>
            <span class="current-year">2026</span>
        </p>
    </div>
</div>

</div>


<!-- SCRIPTS -->

<script src="assets/vendor/jquery/dist/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/vendor/metismenu/dist/metisMenu.min.js"></script>

<script src="assets/vendor/i18n/i18n.js"></script>
<script src="assets/js/translator.js"></script>

<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.js"></script>
<script src="assets/js/styleSwitcher.js"></script>
<script src="assets/js/demo.js"></script>

</body>
</html>