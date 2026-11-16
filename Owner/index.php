<?php
include "navbar.php"; 
$o_id = (int) $_SESSION['o_id'];

function h($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function money($value) {
    return '₹' . number_format((float)$value, 2);
}

try {
    /*
    | OWNER PROPERTIES SUMMARY
    */
    $propertyStmt = $admin->ret("
        SELECT *
        FROM properties
        WHERE o_id = '$o_id'
        ORDER BY prop_id DESC
    ");

    $properties = $propertyStmt->fetchAll(PDO::FETCH_ASSOC);

    $totalProperties = count($properties);
    $approvedProperties = 0;
    $pendingProperties = 0;
    $rejectedProperties = 0;
    $totalSharesUploaded = 0;
    $totalSharesSold = 0;
    $totalValue = 0;

    foreach ($properties as $property) {
        $status = strtolower(trim($property['prop_status'] ?? ''));
        $shares = (int)($property['total_shares'] ?? 0);
        $sold = (int)($property['sold_shares'] ?? 0);
        $price = (float)($property['sharePrice'] ?? 0);

        $totalSharesUploaded += $shares;
        $totalSharesSold += $sold;
        $totalValue += ($shares * $price);

        if ($status === 'approved') {
            $approvedProperties++;
        } elseif ($status === 'rejected') {
            $rejectedProperties++;
        } else {
            $pendingProperties++;
        }
    }

} catch (PDOException $e) {
    error_log("Owner dashboard error: " . $e->getMessage());

    $properties = [];
    $totalProperties = 0;
    $approvedProperties = 0;
    $pendingProperties = 0;
    $rejectedProperties = 0;
    $totalSharesUploaded = 0;
    $totalSharesSold = 0;
    $totalValue = 0;
}
?>

<main class="content-body">
    <div class="container-fluid">

        <!-- PAGE HEADER -->
        <div class="d-md-flex mb-4 align-items-center">
            <div class="me-auto">
                <h2 class="text-black fw-semibold">Owner Dashboard</h2>
                <p class="mb-0">Track your properties, share distributions, and admin approval status.</p>
            </div>

            <a href="owner-dashboard.php" class="btn bg-primary-subtle rounded-3 border">
                <i class="fa fa-refresh me-2"></i>Refresh
            </a>
        </div>

        <!-- SUMMARY CARDS -->
        <div class="row">

            <!-- TOTAL PROPERTIES -->
            <div class="col-xl-3 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-2 text-muted">Total Properties</p>
                                <h3 class="text-black fw-bold mb-1">
                                    <?= $totalProperties; ?>
                                </h3>
                                <span class="fs-13 text-muted">
                                    Properties uploaded by you
                                </span>
                            </div>
                            <div class="rounded-circle bg-primary-subtle p-3">
                                <i class="fa fa-building text-primary fs-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- APPROVED PROPERTIES -->
            <div class="col-xl-3 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-2 text-muted">Approved Properties</p>
                                <h3 class="text-success fw-bold mb-1">
                                    <?= $approvedProperties; ?>
                                </h3>
                                <span class="fs-13 text-muted">
                                    Verified & live on platform
                                </span>
                            </div>
                            <div class="rounded-circle bg-success-subtle p-3">
                                <i class="fa fa-check-circle text-success fs-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SHARES SOLD -->
            <div class="col-xl-3 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-2 text-muted">Total Shares Sold</p>
                                <h3 class="text-info fw-bold mb-1">
                                    <?= number_format($totalSharesSold); ?> / <?= number_format($totalSharesUploaded); ?>
                                </h3>
                                <span class="fs-13 text-muted">
                                    Out of total uploaded shares
                                </span>
                            </div>
                            <div class="rounded-circle bg-info-subtle p-3">
                                <i class="fa fa-pie-chart text-info fs-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PENDING APPROVAL -->
            <div class="col-xl-3 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-2 text-muted">Pending Verification</p>
                                <h3 class="text-warning fw-bold mb-1">
                                    <?= $pendingProperties; ?>
                                </h3>
                                <span class="fs-13 text-muted">
                                    Awaiting admin review
                                </span>
                            </div>
                            <div class="rounded-circle bg-warning-subtle p-3">
                                <i class="fa fa-clock text-warning fs-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- STATUS BREAKDOWN CARDS -->
        <div class="row">

            <div class="col-xl-4 col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-2">Approved Status</p>
                        <h3 class="text-success fw-bold"><?= $approvedProperties; ?></h3>
                        <span class="badge badge-success">Live Properties</span>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-2">Pending Status</p>
                        <h3 class="text-warning fw-bold"><?= $pendingProperties; ?></h3>
                        <span class="badge badge-warning">Under Review</span>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-2">Rejected Status</p>
                        <h3 class="text-danger fw-bold"><?= $rejectedProperties; ?></h3>
                        <span class="badge badge-danger">Needs Correction</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- PROPERTIES LIST TABLE -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header border-0 pb-0 d-flex align-items-center">
                        <div>
                            <h3 class="card-title">My Uploaded Properties</h3>
                            <p class="mb-0 text-muted fs-13">
                                Track whether your property has been approved or rejected by the admin.
                            </p>
                        </div>
                        <div class="ms-auto">
                            <a href="add-property.php" class="btn btn-primary btn-sm">
                                <i class="fa fa-plus me-1"></i> Add Property
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Property Details</th>
                                        <th>Type</th>
                                        <th>Share Price</th>
                                        <th>Shares (Sold / Total)</th>
                                        <th>Created Date</th>
                                        <th>Admin Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                <?php if (!empty($properties)) { ?>

                                    <?php foreach ($properties as $prop) {
                                        $propStatus = strtolower(trim($prop['prop_status'] ?? 'pending'));
                                        $imagePath = !empty($prop['prop_image']) ? h($prop['prop_image']) : 'assets/images/no-image.png';
                                    ?>

                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="controller/<?= $imagePath ?>" alt="" class="rounded border me-3" style="width: 50px; height: 45px; object-fit: cover;">
                                                    <div>
                                                        <h6 class="mb-1 text-black">
                                                            <?= h($prop['prop_name']); ?>
                                                        </h6>
                                                        <small class="text-muted">
                                                            <i class="fa fa-map-marker me-1"></i> <?= h($prop['location']); ?>
                                                        </small>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <span class="badge badge-info light"><?= h($prop['prop_type'] ?? 'General'); ?></span>
                                            </td>

                                            <td>
                                                <?= money($prop['sharePrice']); ?>
                                            </td>

                                            <td>
                                                <strong><?= number_format((int)$prop['sold_shares']); ?></strong> / 
                                                <?= number_format((int)$prop['total_shares']); ?>
                                            </td>

                                            <td>
                                                <?= h($prop['created_date']); ?>
                                            </td>

                                            <td>
                                                <?php if ($propStatus === 'approved') { ?>
                                                    <span class="badge badge-success text-black">
                                                        <i class="fa fa-check-circle me-1"></i> Approved
                                                    </span>
                                                <?php } elseif ($propStatus === 'rejected') { ?>
                                                    <span class="badge badge-danger text-black">
                                                        <i class="fa fa-times-circle me-1"></i> Rejected
                                                    </span>
                                                <?php } else { ?>
                                                    <span class="badge badge-warning text-black">
                                                        <i class="fa fa-clock me-1"></i> Pending
                                                    </span>
                                                <?php } ?>
                                            </td>
                                        </tr>

                                    <?php } ?>

                                <?php } else { ?>

                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="fa fa-building fs-30 text-muted mb-2"></i>
                                            <p class="mb-0 text-muted">
                                                You haven't uploaded any properties yet.
                                            </p>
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
            Copyright © Fracto
            <span class="current-year"><?= date('Y'); ?></span>
        </p>
    </div>
</div>

</div>
</div>

<!-- SCRIPTS -->
<script src="assets/vendor/jquery/dist/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/vendor/metismenu/dist/metisMenu.min.js"></script>
<script src="assets/vendor/owl-carousel/owl.carousel.js"></script>
<script src="assets/vendor/apexcharts/dist/apexcharts.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.js"></script>

</body>
</html>