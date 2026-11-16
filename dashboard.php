
<?php
include "navbar.php";

$i_id = (int)($_SESSION['i_id'] ?? 0);

if ($i_id <= 0) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

// Escape output
function h($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Format money
function money($value)
{
    return '₹' . number_format((float)$value, 2);
}

try {

    /*
    | INVESTOR INVESTMENTS
    */

    $investmentStmt = $admin->ret("
        SELECT
            inv.inv_id,
            inv.i_id,
            inv.prop_id,
            inv.purchased_shares,
            inv.current_profits,
            inv.inv_status,
            inv.inv_date,
            inv.payment,
            p.prop_name,
            p.prop_image,
            p.location,
            p.sharePrice,
            p.total_shares,
            p.sold_shares
        FROM investments inv
        INNER JOIN properties p
            ON p.prop_id = inv.prop_id
        WHERE inv.i_id = '$i_id'
        ORDER BY inv.inv_id DESC
    ");

    $investments = $investmentStmt->fetchAll(PDO::FETCH_ASSOC);


    /*
    | TOTAL PROFIT
    | Same logic as my-profits.php
    */

    $profitSummaryStmt = $admin->ret("
        SELECT
            COUNT(*) AS total_records,
            COALESCE(SUM(allocated_amount), 0) AS total_profits
        FROM profit_allocations
        WHERE i_id = '$i_id'
    ");

    $profitSummary = $profitSummaryStmt->fetch(PDO::FETCH_ASSOC);

    $totalProfits = (float)($profitSummary['total_profits'] ?? 0);


    /*
    | INVESTMENT SUMMARY
    */

    $totalInvested = 0;
    $totalShares = 0;

    $totalRequests = count($investments);
    $approvedRequests = 0;
    $pendingRequests = 0;
    $pendingPayments = 0;
    $completedInvestments = 0;

    $investedProperties = [];

    foreach ($investments as $investment) {

        $status = strtolower(trim($investment['inv_status'] ?? ''));
        $payment = strtolower(trim($investment['payment'] ?? ''));

        $shares = (float)($investment['purchased_shares'] ?? 0);
        $sharePrice = (float)($investment['sharePrice'] ?? 0);

        if ($status === 'approved') {
            $approvedRequests++;
        }

        if ($status === 'pending') {
            $pendingRequests++;
        }

        // Payment received
        $paymentReceived = in_array(
            $payment,
            ['paid', 'recieved', 'received'],
            true
        );

        // Count only approved and paid investments
        if ($status === 'approved' && $paymentReceived) {

            $totalInvested += $shares * $sharePrice;

            $totalShares += $shares;

            $completedInvestments++;

            $investedProperties[$investment['prop_id']] = true;
        }

        // Approved but payment pending
        if (
            $status === 'approved' &&
            in_array($payment, ['pending', ''], true)
        ) {
            $pendingPayments++;
        }
    }

    $totalPropertiesInvested = count($investedProperties);


    /*
    | RECENT APPROVED PROPERTIES
    */

    $propertyStmt = $admin->ret("
        SELECT
            prop_id,
            prop_name,
            prop_image,
            location,
            sharePrice,
            total_shares,
            sold_shares,
            prop_type
        FROM properties
        WHERE prop_status = 'Approved'
        ORDER BY prop_id DESC
        LIMIT 5
    ");

    $recentProperties = $propertyStmt->fetchAll(PDO::FETCH_ASSOC);


} catch (PDOException $e) {

    error_log("Investor dashboard error: " . $e->getMessage());

    $investments = [];
    $recentProperties = [];

    $totalInvested = 0;
    $totalProfits = 0;
    $totalShares = 0;

    $totalRequests = 0;
    $approvedRequests = 0;
    $pendingRequests = 0;
    $pendingPayments = 0;
    $completedInvestments = 0;
    $totalPropertiesInvested = 0;
}

?>

<main class="content-body mx-auto">

    <div class="container-fluid">

        <!-- PAGE HEADER -->
        <div class="d-md-flex mb-4 align-items-center">

            <div class="me-auto">

                <h2 class="text-black fw-semibold">
                    Investor Dashboard
                </h2>

                <p class="mb-0">
                    Welcome to your Fracto investment overview.
                </p>

            </div>

            <a href="index.php" class="btn bg-primary-subtle rounded-3 border">
                <i class="fa fa-refresh me-2"></i>
                Refresh
            </a>

        </div>


        <!-- SUMMARY CARDS -->
        <div class="row">

            <!-- TOTAL INVESTED -->
            <div class="col-xl-3 col-sm-6">

                <div class="card">

                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between">

                            <div>

                                <p class="mb-2 text-muted">
                                    Total Invested
                                </p>

                                <h3 class="text-black fw-bold mb-1">
                                    <?= money($totalInvested); ?>
                                </h3>

                                <span class="fs-13 text-muted">
                                    Amount from paid investments
                                </span>

                            </div>

                            <div class="rounded-circle bg-primary-subtle p-3">
                                <i class="fa fa-wallet text-primary fs-24"></i>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- TOTAL PROFITS -->
            <div class="col-xl-3 col-sm-6">

                <div class="card">

                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between">

                            <div>

                                <p class="mb-2 text-muted">
                                    Total Profits
                                </p>

                                <h3 class="text-success fw-bold mb-1">
                                    <?= money($totalProfits); ?>
                                </h3>

                                <span class="fs-13 text-muted">
                                    Total allocated profits
                                </span>

                            </div>

                            <div class="rounded-circle bg-success-subtle p-3">
                                <i class="fa fa-line-chart text-success fs-24"></i>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- TOTAL SHARES -->
            <div class="col-xl-3 col-sm-6">

                <div class="card">

                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between">

                            <div>

                                <p class="mb-2 text-muted">
                                    Shares Owned
                                </p>

                                <h3 class="text-black fw-bold mb-1">
                                    <?= number_format($totalShares); ?>
                                </h3>

                                <span class="fs-13 text-muted">
                                    Shares from approved and paid investments
                                </span>

                            </div>

                            <div class="rounded-circle bg-info-subtle p-3">
                                <i class="fa fa-pie-chart text-info fs-24"></i>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- PROPERTIES INVESTED -->
            <div class="col-xl-3 col-sm-6">

                <div class="card">

                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between">

                            <div>

                                <p class="mb-2 text-muted">
                                    Properties Invested
                                </p>

                                <h3 class="text-black fw-bold mb-1">
                                    <?= $totalPropertiesInvested; ?>
                                </h3>

                                <span class="fs-13 text-muted">
                                    Unique properties owned
                                </span>

                            </div>

                            <div class="rounded-circle bg-warning-subtle p-3">
                                <i class="fa fa-building text-warning fs-24"></i>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- REQUEST AND PAYMENT STATUS -->
        <div class="row">

            <!-- TOTAL REQUESTS -->
            <div class="col-xl-3 col-sm-6">

                <div class="card">

                    <div class="card-body">

                        <p class="text-muted mb-2">
                            Total Requests
                        </p>

                        <h3 class="text-black fw-bold">
                            <?= $totalRequests; ?>
                        </h3>

                        <span class="badge badge-primary text-black">
                            All investment requests
                        </span>

                    </div>

                </div>

            </div>


            <!-- APPROVED REQUESTS -->
            <div class="col-xl-3 col-sm-6">

                <div class="card">

                    <div class="card-body">

                        <p class="text-muted mb-2">
                            Approved Requests
                        </p>

                        <h3 class="text-success fw-bold">
                            <?= $approvedRequests; ?>
                        </h3>

                        <span class="badge badge-success text-black">
                            Approved
                        </span>

                    </div>

                </div>

            </div>


            <!-- PENDING REQUESTS -->
            <div class="col-xl-3 col-sm-6">

                <div class="card">

                    <div class="card-body">

                        <p class="text-muted mb-2">
                            Pending Requests
                        </p>

                        <h3 class="text-warning fw-bold">
                            <?= $pendingRequests; ?>
                        </h3>

                        <span class="badge badge-warning text-black">
                            Awaiting approval
                        </span>

                    </div>

                </div>

            </div>


            <!-- PENDING PAYMENTS -->
            <div class="col-xl-3 col-sm-6">

                <div class="card">

                    <div class="card-body">

                        <p class="text-muted mb-2">
                            Pending Payments
                        </p>

                        <h3 class="text-danger fw-bold">
                            <?= $pendingPayments; ?>
                        </h3>

                        <span class="badge badge-danger text-black">
                            Payment required
                        </span>

                    </div>

                </div>

            </div>

        </div>


        <!-- RECENT INVESTMENTS -->
        <div class="row">

            <div class="col-xl-12">

                <div class="card">

                    <div class="card-header border-0 pb-0 d-flex align-items-center">

                        <div>

                            <h3 class="card-title">
                                My Recent Investments
                            </h3>

                            <p class="mb-0 text-muted fs-13">
                                Your latest investment requests and their status
                            </p>

                        </div>

                        <div class="ms-auto">

                            <a href="my-investments.php" class="btn btn-primary btn-sm">
                                View All
                            </a>

                        </div>

                    </div>


                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-hover">

                                <thead>

                                    <tr>
                                        <th>Property</th>
                                        <th>Shares</th>
                                        <th>Share Price</th>
                                        <th>Investment Amount</th>
                                        <th>Request Status</th>
                                        <th>Payment Status</th>
                                        <th>Date</th>
                                    </tr>

                                </thead>


                                <tbody>

                                    <?php if (!empty($investments)) { ?>

                                        <?php foreach (array_slice($investments, 0, 5) as $inv) {

                                            $amount = (float)$inv['purchased_shares'] *
                                                (float)$inv['sharePrice'];

                                            $invStatus = strtolower(trim($inv['inv_status'] ?? ''));

                                            $payStatus = strtolower(trim($inv['payment'] ?? ''));

                                            $paymentReceived = in_array(
                                                $payStatus,
                                                ['paid', 'recieved', 'received'],
                                                true
                                            );

                                        ?>

                                            <tr>

                                                <!-- PROPERTY -->
                                                <td>

                                                    <div class="d-flex align-items-center">

                                                        <div>

                                                            <h6 class="mb-1 text-black">
                                                                <?= h($inv['prop_name']); ?>
                                                            </h6>

                                                            <small class="text-muted">
                                                                <?= h($inv['location']); ?>
                                                            </small>

                                                        </div>

                                                    </div>

                                                </td>


                                                <!-- SHARES -->
                                                <td>
                                                    <?= number_format((float)$inv['purchased_shares']); ?>
                                                </td>


                                                <!-- SHARE PRICE -->
                                                <td>
                                                    <?= money($inv['sharePrice']); ?>
                                                </td>


                                                <!-- INVESTMENT AMOUNT -->
                                                <td class="fw-semibold">
                                                    <?= money($amount); ?>
                                                </td>


                                                <!-- REQUEST STATUS -->
                                                <td>

                                                    <?php if ($invStatus === 'approved') { ?>

                                                        <span class="badge badge-success light text-black">
                                                            Approved
                                                        </span>

                                                    <?php } elseif ($invStatus === 'pending') { ?>

                                                        <span class="badge badge-warning light text-black">
                                                            Pending
                                                        </span>

                                                    <?php } else { ?>

                                                        <span class="badge badge-danger light text-black">
                                                            <?= h(ucfirst($invStatus ?: 'Unknown')); ?>
                                                        </span>

                                                    <?php } ?>

                                                </td>


                                                <!-- PAYMENT STATUS -->
                                                <td>

                                                    <?php if ($paymentReceived) { ?>

                                                        <span class="badge badge-success light text-black">
                                                            Paid
                                                        </span>

                                                    <?php } elseif ($payStatus === 'pending' || $payStatus === '') { ?>

                                                        <span class="badge badge-warning light text-black">
                                                            Pending
                                                        </span>

                                                    <?php } else { ?>

                                                        <span class="badge badge-secondary light     text-black">
                                                            <?= h(ucfirst($payStatus)); ?>
                                                        </span>

                                                    <?php } ?>

                                                </td>


                                                <!-- DATE -->
                                                <td>
                                                    <?= h($inv['inv_date']); ?>
                                                </td>

                                            </tr>

                                        <?php } ?>

                                    <?php } else { ?>

                                        <tr>

                                            <td colspan="7" class="text-center py-4">

                                                <i class="fa fa-folder-open fs-30 text-muted mb-2"></i>

                                                <p class="mb-0 text-muted">
                                                    You haven't made any investments yet.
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


        <!-- RECENT PROPERTIES -->
        <div class="row">

            <div class="col-xl-12">

                <div class="card">

                    <div class="card-header border-0 pb-0">

                        <div>

                            <h3 class="card-title">
                                Recently Added Properties
                            </h3>

                            <p class="text-muted mb-0 fs-13">
                                Latest approved properties available on Fracto
                            </p>

                        </div>

                    </div>


                    <div class="card-body">

                        <div class="row">

                            <?php if (!empty($recentProperties)) { ?>

                                <?php foreach ($recentProperties as $property) {

                                    $totalSharesAvailable = (float)$property['total_shares'];

                                    $soldShares = (float)$property['sold_shares'];

                                    $availableShares = max(
                                        0,
                                        $totalSharesAvailable - $soldShares
                                    );

                                    $imagePath = $property['prop_image'] ?? '';

                                ?>

                                    <div class="col-xl-4 col-md-6 mb-4">

                                        <div class="card border h-100 mb-0">

                                            <?php if (!empty($imagePath)) { ?>

                                                <img
                                                    src="<?= h($imagePath); ?>"
                                                    class="card-img-top"
                                                    alt="<?= h($property['prop_name']); ?>"
                                                    style="height:210px;object-fit:cover;"
                                                    onerror="this.style.display='none';">

                                            <?php } ?>


                                            <div class="card-body">

                                                <h4 class="fs-18 text-black fw-semibold mb-2">
                                                    <?= h($property['prop_name']); ?>
                                                </h4>


                                                <p class="text-muted mb-3">

                                                    <i class="fa fa-map-marker me-2"></i>

                                                    <?= h($property['location']); ?>

                                                </p>


                                                <div class="d-flex justify-content-between mb-2">

                                                    <span class="text-muted">
                                                        Share Price
                                                    </span>

                                                    <strong class="text-black">
                                                        <?= money($property['sharePrice']); ?>
                                                    </strong>

                                                </div>


                                                <div class="d-flex justify-content-between mb-2">

                                                    <span class="text-muted">
                                                        Total Shares
                                                    </span>

                                                    <strong>
                                                        <?= number_format($totalSharesAvailable); ?>
                                                    </strong>

                                                </div>


                                                <div class="d-flex justify-content-between mb-3">

                                                    <span class="text-muted">
                                                        Available Shares
                                                    </span>

                                                    <strong class="text-success">
                                                        <?= number_format($availableShares); ?>
                                                    </strong>

                                                </div>


                                                <span class="badge badge-primary text-black">
                                                    <?= h($property['prop_type'] ?? 'Property'); ?>
                                                </span>

                                            </div>

                                        </div>

                                    </div>

                                <?php } ?>

                            <?php } else { ?>

                                <div class="col-12 text-center py-4">

                                    <p class="text-muted mb-0">
                                        No approved properties are available currently.
                                    </p>

                                </div>

                            <?php } ?>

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
