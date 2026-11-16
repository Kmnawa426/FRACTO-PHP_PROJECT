
<?php

include "navbar.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$i_id = (int)($_SESSION['i_id'] ?? 0);

if ($i_id <= 0) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

function investorProfitEscape($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}


// FETCH INVESTOR PROFIT ALLOCATIONS
$profitStmt = $admin->ret("
    SELECT
        pa.allocation_id,
        pa.allocated_amount,
        pa.created_at,
        pp.profit_id,
        pp.total_profit,
        pp.profit_reason,
        pp.profit_date,
        p.prop_id,
        p.prop_name,
        p.location
    FROM profit_allocations pa
    INNER JOIN property_profits pp
        ON pp.profit_id = pa.profit_id
    INNER JOIN properties p
        ON p.prop_id = pa.prop_id
    WHERE pa.i_id = '$i_id'
    ORDER BY pa.allocation_id DESC
");

$profits = $profitStmt->fetchAll(PDO::FETCH_ASSOC);


// SUMMARY
$summaryStmt = $admin->ret("
    SELECT
        COUNT(*) AS total_records,
        COALESCE(SUM(allocated_amount), 0) AS total_earned
    FROM profit_allocations
    WHERE i_id = '$i_id'
");

$summary = $summaryStmt->fetch(PDO::FETCH_ASSOC);

$totalRecords = (int)($summary['total_records'] ?? 0);
$totalEarned = (float)($summary['total_earned'] ?? 0);

?>

<div class="content-body mx-auto">
    <div class="container-fluid">

        <div class="page-title">
            <h3>My Property Profits</h3>
            <p class="text-muted">
                View your profit allocations from invested properties.
            </p>
        </div>


        <!-- SUMMARY -->
        <div class="row mb-4">

            <div class="col-xl-6 col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-2">Total Profit Earned</p>

                        <h3 class="text-success">
                            ₹<?= number_format($totalEarned, 2) ?>
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-2">Profit Allocations</p>

                        <h3>
                            <?= $totalRecords ?>
                        </h3>
                    </div>
                </div>
            </div>

        </div>


        <!-- PROFIT HISTORY -->
        <div class="card">

            <div class="card-header">
                <h4 class="card-title">Profit History</h4>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Property</th>
                                <th>Profit Source</th>
                                <th>Total Property Profit</th>
                                <th>Your Profit</th>
                                <th>Profit Date</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (count($profits) > 0) { ?>

                            <?php $count = 1; ?>

                            <?php foreach ($profits as $profit) { ?>

                                <tr>

                                    <td><?= $count++ ?></td>

                                    <td>
                                        <strong>
                                            <?= investorProfitEscape($profit['prop_name']) ?>
                                        </strong>

                                        <br>

                                        <small class="text-muted">
                                            <?= investorProfitEscape($profit['location']) ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?= investorProfitEscape($profit['profit_reason']) ?>
                                    </td>

                                    <td>
                                        ₹<?= number_format((float)$profit['total_profit'], 2) ?>
                                    </td>

                                    <td>
                                        <strong class="text-success">
                                            ₹<?= number_format((float)$profit['allocated_amount'], 2) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= date('d M Y', strtotime($profit['profit_date'])) ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="fa fa-chart-line fa-2x text-muted mb-2"></i>

                                    <p class="text-muted mb-0">
                                        You haven't received any profit allocations yet.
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



<!-- SCRIPTS -->
<script src="assets/vendor/jquery/dist/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/vendor/metismenu/dist/metisMenu.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.js"></script>

</body>
</html>
