<?php
include "navbar.php";

$o_id = (int)($_SESSION['o_id'] ?? 0);

if ($o_id <= 0) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

function invEscape($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function invMoney($value)
{
    return '₹' . number_format((float)$value, 2);
}

// Every request is its own row. "Already holds" = shares this investor
// has already PAID for in the same property.
$stmt = $admin->ret("
    SELECT
        i.inv_id,
        i.purchased_shares,
        i.inv_status,
        i.inv_date,
        i.payment,
        i.pendingAmt,

        inv.i_name,
        inv.i_email,

        p.prop_name,
        p.location,
        p.sharePrice,

        (
            SELECT COALESCE(SUM(CAST(old.purchased_shares AS DECIMAL(12,2))), 0)
            FROM investments old
            WHERE old.i_id = i.i_id
              AND old.prop_id = i.prop_id
              AND LOWER(TRIM(old.payment)) IN ('received', 'recieved')
        ) AS holds

    FROM investments i
    INNER JOIN properties p ON p.prop_id = i.prop_id
    INNER JOIN investor inv ON inv.i_id = i.i_id
    WHERE p.o_id = '$o_id'
    ORDER BY
        CASE
            WHEN LOWER(TRIM(i.inv_status)) IN ('pending', 'pendning') THEN 0
            WHEN LOWER(TRIM(i.inv_status)) = 'approved' THEN 1
            ELSE 2
        END,
        i.inv_id DESC
");

$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pendingCount = 0;
$approvedCount = 0;
$rejectedCount = 0;

foreach ($requests as $r) {
    $s = strtolower(trim($r['inv_status'] ?? ''));
    if (in_array($s, ['pending', 'pendning'])) {
        $pendingCount++;
    } elseif ($s === 'approved') {
        $approvedCount++;
    } elseif ($s === 'rejected') {
        $rejectedCount++;
    }
}
?>

<main class="content-body">
    <div class="container-fluid">

        <div class="page-title">
            <h3>Investment Requests</h3>
        </div>

        <?php $admin->sessionMessage(); ?>

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <h4 class="card-title mb-0">Requests</h4>

                <div>
                    <span class="badge badge-warning text-black">Pending: <?= $pendingCount ?></span>
                    <span class="badge badge-success text-black">Approved: <?= $approvedCount ?></span>
                    <span class="badge badge-danger text-black">Rejected: <?= $rejectedCount ?></span>
                </div>
            </div>

            <div class="card-body">

                <?php if (count($requests) > 0) { ?>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Investor</th>
                                    <th>Property</th>
                                    <th>Shares Requested</th>
                                    <th>Already Holds</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $sl = 1;

                                foreach ($requests as $r) {

                                    $inv_id = $r['inv_id'];
                                    $status = strtolower($r['inv_status']);
                                    $payment = strtolower($r['payment']);

                                    $shares = $r['purchased_shares'];
                                    $amount = $r['pendingAmt'] > 0 ? $r['pendingAmt'] : ($shares * $r['sharePrice']);
                                ?>

                                    <tr>
                                        <td><?= $sl++ ?></td>

                                        <td>
                                            <strong><?= $r['i_name'] ?></strong>
                                            <small class="d-block text-muted"><?= $r['i_email'] ?></small>
                                        </td>

                                        <td>
                                            <strong><?= $r['prop_name'] ?></strong>
                                            <small class="d-block text-muted"><?= $r['location'] ?></small>
                                        </td>

                                        <td><strong><?= number_format($shares) ?></strong></td>

                                        <td><?= number_format($r['holds']) ?></td>

                                        <td><?= invMoney($amount) ?></td>

                                        <td>
                                            <?= !empty($r['inv_date']) ? date('d M Y', strtotime($r['inv_date'])) : '-' ?>
                                        </td>

                                        <!-- Payment Status -->
                                        <td>
                                            <span class="badge <?= ($payment == 'received' || $payment == 'recieved') ? 'badge-success light' : (($status == 'rejected' || $payment == 'failed') ? 'badge-danger light' : 'badge-warning light') ?> text-black">
                                                <?= ($payment == 'received' || $payment == 'recieved') ? 'Received' : (($status == 'rejected' || $payment == 'failed') ? 'Failed' : 'Pending') ?>
                                            </span>
                                        </td>

                                        <!-- Investment Status -->
                                        <td>
                                            <?php if ($status == 'pending' || $status == 'pendning') { ?>

                                                <form action="Controller/investment.php" method="POST" class="d-flex gap-1">
                                                    <input type="hidden" name="inv_id" value="<?= $inv_id ?>">

                                                    <button type="submit" name="inv_status" value="Approved"
                                                        class="btn btn-sm btn-success"
                                                        onclick="return confirm('Approve this request?')">
                                                        Approve
                                                    </button>

                                                    <button type="submit" name="inv_status" value="Rejected"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Reject this request? This cannot be undone.')">
                                                        Reject
                                                    </button>
                                                </form>

                                            <?php } else { ?>

                                                <span class="badge <?= $status == 'rejected' ? 'badge-danger' : 'badge-success' ?> light text-black">
                                                    <?= ucfirst($status) ?>
                                                </span>

                                            <?php } ?>
                                        </td>

                                    </tr>

                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                <?php } else { ?>

                    <p class="text-center text-muted py-5 mb-0">No investment requests yet.</p>

                <?php } ?>

            </div>
        </div>

    </div>
</main>

<div class="footer">
    <div class="copyright">
        <p>
            Copyright © Designed &amp; Developed by
            <a href="#">Fracto</a>
            <span class="current-year">2026</span>
        </p>
    </div>
</div>

</div>

<script src="assets/vendor/jquery/dist/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/vendor/metismenu/dist/metisMenu.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.js"></script>

</body>

</html>