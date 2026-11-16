
<?php
include "navbar.php";


/* =====================================
   DASHBOARD DATA
===================================== */

// Helper function to fetch a single value
function dashboardCount($admin, $query)
{
    $result = $admin->ret($query);
    $row = $result->fetch(PDO::FETCH_ASSOC);

    return $row ? ($row['total'] ?? 0) : 0;
}
// Total Properties
$totalProperties = dashboardCount(
    $admin,
    "SELECT COUNT(*) AS total FROM properties"
);

// Total Owners
$totalOwners = dashboardCount(
    $admin,
    "SELECT COUNT(*) AS total FROM owner"
);

// Pending Owner Approvals
$pendingOwners = dashboardCount(
    $admin,
    "SELECT COUNT(*) AS total FROM owner WHERE o_status='Pending'"
);

// Approved Owners
$approvedOwners = dashboardCount(
    $admin,
    "SELECT COUNT(*) AS total FROM owner WHERE o_status='Approved'"
);

// Total Investors
$totalInvestors = dashboardCount(
    $admin,
    "SELECT COUNT(*) AS total FROM investor"
);

// Total Investments
$totalInvestments = dashboardCount(
    $admin,
    "SELECT COUNT(*) AS total FROM investments"
);

// Total Shares Invested
$totalShares = dashboardCount(
    $admin,
    "SELECT COALESCE(SUM(purchased_shares),0) AS total FROM investments"
);

// Total Investment Value
$totalInvestmentValue = dashboardCount(
    $admin,
    "SELECT COALESCE(SUM(i.purchased_shares * p.sharePrice),0) AS total
     FROM investments i
     INNER JOIN properties p ON p.prop_id = i.prop_id"
);

// Received Investment Amount
$receivedAmount = dashboardCount(
    $admin,
    "SELECT COALESCE(SUM(i.purchased_shares * p.sharePrice),0) AS total
     FROM investments i
     INNER JOIN properties p ON p.prop_id = i.prop_id
     WHERE i.payment='recieved'"
);

// Total Available Shares
$availableShares = dashboardCount(
    $admin,
    "SELECT COALESCE(SUM(total_shares - sold_shares),0) AS total
     FROM properties"
);

// Recent Properties
$recentProperties = $admin->ret(
    "SELECT p.*, o.o_name
     FROM properties p
     LEFT JOIN owner o ON p.o_id = o.o_id
     ORDER BY p.created_date DESC
     LIMIT 5"
);

?>

<main class="content-body">
<div class="container-fluid">

    <!-- PAGE HEADER -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="text-black fw-semibold">Dashboard</h2>
            <p class="mb-0">Welcome to Fracto Property Admin</p>
        </div>

        <a href="index.php" class="btn btn-primary rounded-3">
            <i class="fa fa-refresh me-2"></i>Refresh
        </a>
    </div>


    <!-- MAIN STATISTICS -->
    <div class="row">

        <!-- TOTAL PROPERTIES -->
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Properties</p>
                            <h2 class="text-black fw-bold mb-0">
                                <?= number_format($totalProperties) ?>
                            </h2>
                        </div>
                        <div class="rounded-3 p-3 bg-primary-subtle">
                            <i class="fa fa-building text-primary fs-3"></i>
                        </div>
                    </div>
                    <p class="text-muted fs-13 mt-3 mb-0">
                        Properties registered in Fracto
                    </p>
                </div>
            </div>
        </div>

        <!-- TOTAL OWNERS -->
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Property Owners</p>
                            <h2 class="text-black fw-bold mb-0">
                                <?= number_format($totalOwners) ?>
                            </h2>
                        </div>
                        <div class="rounded-3 p-3 bg-info-subtle">
                            <i class="fa fa-users text-info fs-3"></i>
                        </div>
                    </div>
                    <p class="text-muted fs-13 mt-3 mb-0">
                        Registered property owners
                    </p>
                </div>
            </div>
        </div>

        <!-- PENDING APPROVALS -->
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Pending Approvals</p>
                            <h2 class="text-warning fw-bold mb-0">
                                <?= number_format($pendingOwners) ?>
                            </h2>
                        </div>
                        <div class="rounded-3 p-3 bg-warning-subtle">
                            <i class="fa fa-clock text-warning fs-3"></i>
                        </div>
                    </div>
                    <a href="manageowners.php" class="text-primary fs-13 mt-3 d-block">
                        Review owner applications →
                    </a>
                </div>
            </div>
        </div>

        <!-- INVESTORS -->
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Investors</p>
                            <h2 class="text-black fw-bold mb-0">
                                <?= number_format($totalInvestors) ?>
                            </h2>
                        </div>
                        <div class="rounded-3 p-3 bg-success-subtle">
                            <i class="fa fa-user text-success fs-3"></i>
                        </div>
                    </div>
                    <p class="text-muted fs-13 mt-3 mb-0">
                        Registered investors
                    </p>
                </div>
            </div>
        </div>

    </div>


    <!-- INVESTMENT STATISTICS -->
    <div class="row">

        <!-- TOTAL INVESTMENT VALUE -->
        <div class="col-xl-6 col-md-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-white mb-2">Total Investment Value</p>
                            <h2 class="text-white fw-bold mb-2">
                                ₹<?= number_format($totalInvestmentValue, 2) ?>
                            </h2>
                            <small class="text-white">
                                Calculated using purchased shares × share price
                            </small>
                        </div>
                        <i class="fa fa-inr fs-1 text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- RECEIVED AMOUNT -->
        <div class="col-xl-6 col-md-12">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-white mb-2">Received Investment Amount</p>
                            <h2 class="text-white fw-bold mb-2">
                                ₹<?= number_format($receivedAmount, 2) ?>
                            </h2>
                            <small class="text-white">
                                Investments with received payment status
                            </small>
                        </div>
                        <i class="fa fa-wallet fs-1 text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- TOTAL INVESTMENTS -->
        <div class="col-xl-4 col-md-6">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Investments</p>
                    <h2 class="text-black fw-bold">
                        <?= number_format($totalInvestments) ?>
                    </h2>
                    <span class="text-muted fs-13">
                        Investment records
                    </span>
                </div>
            </div>
        </div>

        <!-- SHARES PURCHASED -->
        <div class="col-xl-4 col-md-6">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Shares Invested</p>
                    <h2 class="text-black fw-bold">
                        <?= number_format($totalShares) ?>
                    </h2>
                    <span class="text-muted fs-13">
                        Shares purchased by investors
                    </span>
                </div>
            </div>
        </div>

        <!-- AVAILABLE SHARES -->
        <div class="col-xl-4 col-md-6">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-2">Available Shares</p>
                    <h2 class="text-black fw-bold">
                        <?= number_format($availableShares) ?>
                    </h2>
                    <span class="text-muted fs-13">
                        Shares remaining across properties
                    </span>
                </div>
            </div>
        </div>

    </div>


    <!-- OWNER APPROVAL OVERVIEW -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header border-0">
                    <h3 class="card-title">Owner Approval Overview</h3>
                    <a href="owners.php" class="btn btn-primary btn-sm">
                        Manage Owners
                    </a>
                </div>

                <div class="card-body">
                    <?php
                    $approvalPercentage = $totalOwners > 0
                        ? round(($approvedOwners / $totalOwners) * 100)
                        : 0;
                    ?>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-black fw-medium">
                            Approved Owners
                        </span>
                        <span class="text-success fw-semibold">
                            <?= $approvedOwners ?> / <?= $totalOwners ?>
                        </span>
                    </div>

                    <div class="progress mb-3" style="height:12px;">
                        <div class="progress-bar bg-success"
                             role="progressbar"
                             style="width: <?= $approvalPercentage ?>%">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <span class="text-success">
                            Approved: <?= $approvedOwners ?>
                        </span>

                        <span class="text-warning">
                            Pending: <?= $pendingOwners ?>
                        </span>

                        <span class="text-black">
                            Approval Rate: <?= $approvalPercentage ?>%
                        </span>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <!-- RECENT PROPERTIES -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card">

                <div class="card-header border-0">
                    <h3 class="card-title">Recently Added Properties</h3>

                    <a href="allproperties.php" class="btn btn-primary btn-sm">
                        View All Properties
                    </a>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Property Name</th>
                                    <th>Owner</th>
                                    <th>Location</th>
                                    <th>Total Shares</th>
                                    <th>Sold Shares</th>
                                    <th>Share Price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php
                            if ($recentProperties->rowCount() > 0) {
                                $i = 1;

                                while ($property = $recentProperties->fetch(PDO::FETCH_ASSOC)) {
                            ?>

                                <tr>
                                    <td><?= $i++ ?></td>

                                    <td>
                                        <strong class="text-black">
                                            <?= htmlspecialchars($property['prop_name']) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($property['o_name'] ?? 'N/A') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($property['location']) ?>
                                    </td>

                                    <td>
                                        <?= number_format($property['total_shares']) ?>
                                    </td>

                                    <td>
                                        <?php echo $property['sold_shares'] ?>
                                    </td>

                                    <td>
                                        ₹<?= number_format($property['sharePrice'], 2) ?>
                                    </td>

                                    <td>
                                        <?php
                                        $status = $property['prop_status'];

                                        if ($status == 'Approved') {
                                            echo '<span class="badge badge-success text-gray badge-sm light">Approved</span>';
                                        } elseif ($status == 'Pending') {
                                            echo '<span class="badge badge-warning text-gray badge-sm light">Pending</span>';
                                        } else {
                                            echo '<span class="badge badge-secondary text-gray badge-sm light">'
                                                . htmlspecialchars($status)
                                                . '</span>';
                                        }
                                        ?>
                                    </td>

                                </tr>

                            <?php
                                }
                            } else {
                            ?>

                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        No properties available.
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
            Copyright © Fracto Property Admin
            <span class="current-year">2026</span>
        </p>
    </div>
</div>


<!-- SCRIPTS -->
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

</body>
</html>
