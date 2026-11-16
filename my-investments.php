
<?php
include "navbar.php";

// Check investor session
if (!isset($_SESSION['i_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$i_id = (int)$_SESSION['i_id'];

// Secure output
function h($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Format Indian currency
function money($amount) {
    return '₹' . number_format((float)$amount, 2);
}


// FETCH INVESTMENTS AND ACTUAL DISTRIBUTED PROFITS
$stmt = $admin->ret("
    SELECT
        p.prop_id,
        p.prop_name,
        p.prop_details,
        p.prop_image,
        p.location,
        p.sharePrice,
        p.total_shares,
        p.sold_shares,
        p.prop_type,

        SUM(inv.purchased_shares) AS purchased_shares,

        MIN(inv.inv_date) AS inv_date,

        COUNT(inv.inv_id) AS investment_count,

        (
            SELECT COALESCE(SUM(pa.allocated_amount), 0)
            FROM profit_allocations pa
            WHERE pa.i_id = '$i_id'
              AND pa.prop_id = p.prop_id
        ) AS current_profits

    FROM investments inv

    INNER JOIN properties p
        ON p.prop_id = inv.prop_id

    WHERE inv.i_id = '$i_id'

      AND LOWER(TRIM(inv.inv_status)) = 'approved'

      AND LOWER(TRIM(inv.payment)) IN (
          'received',
          'recieved',
          'paid'
      )

    GROUP BY
        p.prop_id,
        p.prop_name,
        p.prop_details,
        p.prop_image,
        p.location,
        p.sharePrice,
        p.total_shares,
        p.sold_shares,
        p.prop_type

    ORDER BY MAX(inv.inv_id) DESC
");

$investments = $stmt->fetchAll(PDO::FETCH_ASSOC);


// CALCULATE SUMMARY
$totalShares = 0;
$totalInvestment = 0;
$totalProfits = 0;

foreach ($investments as $investment) {

    $shares = (float)$investment['purchased_shares'];
    $sharePrice = (float)$investment['sharePrice'];
    $profits = (float)$investment['current_profits'];

    $totalShares += $shares;
    $totalInvestment += ($shares * $sharePrice);
    $totalProfits += $profits;
}
?>

<!-- CONTENT BODY -->
<main class="content-body mx-auto">

    <div class="container-fluid">

        <!-- PAGE TITLE -->
        <div class="page-title">
            <h3>My Investments</h3>

            <p class="text-muted mb-0">
                Track your property investments, shares and accumulated profits.
            </p>
        </div>


        <!-- SUMMARY CARDS -->
        <div class="row">

            <!-- TOTAL INVESTMENT -->
            <div class="col-xl-4 col-sm-6">

                <div class="card">
                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between">

                            <div>
                                <p class="mb-1 text-muted">
                                    Total Investment
                                </p>

                                <h3 class="mb-0 text-primary">
                                    <?php echo money($totalInvestment); ?>
                                </h3>
                            </div>

                            <div class="rounded-circle bg-primary-light p-3">
                                <i class="fa fa-wallet text-primary fs-4"></i>
                            </div>

                        </div>

                    </div>
                </div>

            </div>


            <!-- TOTAL SHARES -->
            <div class="col-xl-4 col-sm-6">

                <div class="card">
                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between">

                            <div>
                                <p class="mb-1 text-muted">
                                    Total Shares Owned
                                </p>

                                <h3 class="mb-0 text-success">
                                    <?php echo number_format($totalShares, 2); ?>
                                </h3>
                            </div>

                            <div class="rounded-circle bg-success-light p-3">
                                <i class="fa fa-pie-chart text-success fs-4"></i>
                            </div>

                        </div>

                    </div>
                </div>

            </div>


            <!-- TOTAL PROFITS -->
            <div class="col-xl-4 col-sm-6">

                <div class="card">
                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between">

                            <div>
                                <p class="mb-1 text-muted">
                                    Accumulated Profits
                                </p>

                                <h3 class="mb-0 text-info">
                                    <?php echo money($totalProfits); ?>
                                </h3>
                            </div>

                            <div class="rounded-circle bg-info-light p-3">
                                <i class="fa fa-line-chart text-info fs-4"></i>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

        </div>


        <!-- PROPERTY INVESTMENT LIST -->
        <div class="row mt-3">

            <div class="col-12">

                <div class="card">

                    <!-- HEADER -->
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">

                        <div>
                            <h4 class="card-title mb-1">
                                My Property Investments
                            </h4>

                            <p class="text-muted mb-0 fs-13">
                                Expand a property to view your investment details.
                            </p>
                        </div>

                        <span class="badge badge-primary text-black">
                            <?php echo count($investments); ?> Properties
                        </span>

                    </div>


                    <!-- BODY -->
                    <div class="card-body">

                        <?php if (count($investments) > 0) { ?>

                            <div class="table-responsive">

                                <table class="table table-hover align-middle">

                                    <thead>
                                        <tr>
                                            <th>Property</th>
                                            <th>Shares Owned</th>
                                            <th>Investment</th>
                                            <th>Profit</th>
                                            <th>Status</th>
                                            <th class="text-center">Details</th>
                                        </tr>
                                    </thead>


                                    <tbody>

                                        <?php foreach ($investments as $prop) {

                                            $shares = (float)$prop['purchased_shares'];

                                            $sharePrice = (float)$prop['sharePrice'];

                                            $investmentAmount = $shares * $sharePrice;

                                            $profits = (float)$prop['current_profits'];

                                            $collapseId = "propertyDetails_" . (int)$prop['prop_id'];

                                            $imagePath = !empty($prop['prop_image'])
                                                ? "owner/controller/" . $prop['prop_image']
                                                : "assets/images/no-image.png";

                                        ?>

                                            <!-- MAIN PROPERTY ROW -->
                                            <tr>

                                                <!-- PROPERTY -->
                                                <td>

                                                    <div class="d-flex align-items-center">

                                                        <a href="property-details.php?id=<?php echo h($prop['prop_id']); ?>">

                                                            <img
                                                                src="<?php echo h($imagePath); ?>"
                                                                onerror="this.onerror=null;this.src='assets/images/no-image.png';"
                                                                alt="<?php echo h($prop['prop_name']); ?>"
                                                                class="me-3 rounded"
                                                                style="width:60px;height:55px;object-fit:cover;"
                                                            >

                                                        </a>

                                                        <div>

                                                            <h6 class="mb-1">
                                                                <?php echo h($prop['prop_name']); ?>
                                                            </h6>

                                                            <small class="text-muted">
                                                                <i class="fa fa-map-marker text-primary"></i>
                                                                <?php echo h($prop['location']); ?>
                                                            </small>

                                                        </div>

                                                    </div>

                                                </td>


                                                <!-- SHARES -->
                                                <td>

                                                    <strong class="text-dark">
                                                        <?php echo number_format($shares, 2); ?>
                                                    </strong>

                                                </td>


                                                <!-- INVESTMENT -->
                                                <td>

                                                    <strong>
                                                        <?php echo money($investmentAmount); ?>
                                                    </strong>

                                                </td>


                                                <!-- PROFIT -->
                                                <td>

                                                    <strong class="<?php echo $profits > 0 ? 'text-success' : 'text-muted'; ?>">

                                                        <?php
                                                        echo ($profits > 0 ? '+' : '') . money($profits);
                                                        ?>

                                                    </strong>

                                                </td>


                                                <!-- STATUS -->
                                                <td>

                                                    <span class="badge badge-success light text-black">
                                                        Approved
                                                    </span>

                                                </td>


                                                <!-- DETAILS BUTTON -->
                                                <td class="text-center">

                                                    <button
                                                        class="btn btn-sm btn-outline-primary"
                                                        type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#<?php echo $collapseId; ?>"
                                                        aria-expanded="false"
                                                        aria-controls="<?php echo $collapseId; ?>"
                                                    >

                                                        <i class="fa fa-eye me-1"></i>
                                                        View

                                                    </button>

                                                </td>

                                            </tr>


                                            <!-- EXPANDABLE DETAILS -->
                                            <tr class="collapse" id="<?php echo $collapseId; ?>">

                                                <td colspan="6" class="bg-light">

                                                    <div class="p-3">

                                                        <!-- HEADING -->
                                                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">

                                                            <div>

                                                                <h5 class="mb-1">
                                                                    <?php echo h($prop['prop_name']); ?>
                                                                </h5>

                                                                <small class="text-muted">
                                                                    Your investment breakdown
                                                                </small>

                                                            </div>

                                                            <span class="badge badge-success text-black">
                                                                Approved Investment
                                                            </span>

                                                        </div>


                                                        <!-- DETAILS -->
                                                        <div class="row">

                                                            <div class="col-md-3 col-6 mb-3">
                                                                <small class="text-muted">Property ID</small>
                                                                <h6>
                                                                    #<?php echo h($prop['prop_id']); ?>
                                                                </h6>
                                                            </div>


                                                            <div class="col-md-3 col-6 mb-3">
                                                                <small class="text-muted">Property Type</small>
                                                                <h6>
                                                                    <?php echo h($prop['prop_type']); ?>
                                                                </h6>
                                                            </div>


                                                            <div class="col-md-3 col-6 mb-3">
                                                                <small class="text-muted">Shares Purchased</small>
                                                                <h6 class="text-primary">
                                                                    <?php echo number_format($shares, 2); ?>
                                                                </h6>
                                                            </div>


                                                            <div class="col-md-3 col-6 mb-3">
                                                                <small class="text-muted">Price Per Share</small>
                                                                <h6>
                                                                    <?php echo money($sharePrice); ?>
                                                                </h6>
                                                            </div>


                                                            <div class="col-md-3 col-6 mb-3">
                                                                <small class="text-muted">Total Investment</small>
                                                                <h6>
                                                                    <?php echo money($investmentAmount); ?>
                                                                </h6>
                                                            </div>


                                                            <div class="col-md-3 col-6 mb-3">
                                                                <small class="text-muted">Accumulated Profit</small>
                                                                <h6 class="text-success">
                                                                    <?php echo money($profits); ?>
                                                                </h6>
                                                            </div>


                                                            <div class="col-md-3 col-6 mb-3">
                                                                <small class="text-muted">Investment Date</small>
                                                                <h6>

                                                                    <?php
                                                                    echo !empty($prop['inv_date'])
                                                                        ? date('d M Y', strtotime($prop['inv_date']))
                                                                        : 'N/A';
                                                                    ?>

                                                                </h6>
                                                            </div>


                                                            <div class="col-md-3 col-6 mb-3">
                                                                <small class="text-muted">Purchase Transactions</small>
                                                                <h6>
                                                                    <?php echo (int)$prop['investment_count']; ?>
                                                                </h6>
                                                            </div>

                                                        </div>


                                                        <hr>


                                                        <!-- PROPERTY DESCRIPTION -->
                                                        <div>

                                                            <h6>
                                                                <i class="fa fa-info-circle text-primary me-1"></i>
                                                                Property Description
                                                            </h6>

                                                            <p class="text-muted mb-0">
                                                                <?php echo h($prop['prop_details']); ?>
                                                            </p>

                                                        </div>

                                                    </div>

                                                </td>

                                            </tr>

                                        <?php } ?>

                                    </tbody>

                                </table>

                            </div>


                        <?php } else { ?>

                            <!-- EMPTY STATE -->
                            <div class="text-center py-5">

                                <div class="mb-4">
                                    <i
                                        class="fa fa-building-o text-muted"
                                        style="font-size:65px;"
                                    ></i>
                                </div>

                                <h4>No Investments Found</h4>

                                <p class="text-muted mb-4">
                                    You haven't made any confirmed property investments yet.
                                    Explore available properties and start investing.
                                </p>

                                <a href="propertiy-list.php" class="btn btn-primary">

                                    <i class="fa fa-search me-2"></i>
                                    Explore Properties

                                </a>

                            </div>

                        <?php } ?>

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
            Copyright © Designed &amp; Developed by
            <a href="#" target="_blank">Fracto</a>
            <span class="current-year">2026</span>
        </p>

    </div>

</div>


</div>
<!-- END MAIN WRAPPER -->


<!-- SCRIPTS -->
<script src="assets/vendor/jquery/dist/jquery.min.js"></script>

<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>

<script src="assets/vendor/%40yaireo/tagify/dist/tagify.js"></script>

<script src="assets/vendor/metismenu/dist/metisMenu.min.js"></script>

<script src="assets/vendor/star-rating/jquery.star-rating-svg.js"></script>

<script src="assets/vendor/i18n/i18n.js"></script>

<script src="assets/js/translator.js"></script>

<script src="assets/js/deznav-init.js"></script>

<script src="assets/js/custom.js"></script>

<script src="assets/js/styleSwitcher.js"></script>

<script src="assets/js/demo.js"></script>

</body>
</html>
