<?php
include "navbar.php";

$i_id = (int)($_SESSION['i_id'] ?? 0);

if ($i_id <= 0) {
    echo "<script>alert('Please login first'); window.location.href='login.php';</script>";
    exit;
}

// Fetch ALL investment requests of the logged-in investor
$stmt = $admin->ret("
    SELECT
        investments.*,
        properties.prop_name,
        properties.prop_details,
        properties.location,
        properties.prop_image,
        properties.sharePrice
    FROM investments
    INNER JOIN properties
        ON properties.prop_id = investments.prop_id
    WHERE investments.i_id = '$i_id'
    ORDER BY investments.inv_id DESC
");

$investments = $stmt->fetchAll(PDO::FETCH_ASSOC);

function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$totalRequests = count($investments);
$pendingRequests = 0;
$approvedRequests = 0;
$pendingPayments = 0;
$completedPayments = 0;

foreach ($investments as $investment) {

    $invStatus = strtolower(trim($investment['inv_status'] ?? 'pending'));
    $paymentStatus = strtolower(trim($investment['payment'] ?? 'pending'));
    $prop_id = $investment['prop_id'];
    $sharePrice = $investment['sharePrice'];

    if ($invStatus === 'pending') {
        $pendingRequests++;
    }

    if ($invStatus === 'approved') {
        $approvedRequests++;
    }

    if ($invStatus === 'approved' && $paymentStatus === 'pending') {
        $pendingPayments++;
    }

    if ($paymentStatus === 'recieved' || $paymentStatus === 'approved') {
        $completedPayments++;
    }
}
?>

<main class="content-body mx-auto">

    <div class="container-fluid">

        <!-- PAGE HEADER -->

        <div class="page-title mb-4">

            <div>
                <h1>Investment Status</h1>

                <p class="text-muted mb-0">
                    Track your share requests and complete pending payments.
                </p>
            </div>

        </div>


        <!-- SUMMARY CARDS -->

        <div class="row">

            <div class="col-xl-3 col-md-6">

                <div class="card">

                    <div class="card-body d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-1">Total Requests</p>
                            <h3><?= $totalRequests ?></h3>
                        </div>

                        <div class="rounded-circle bg-primary text-white p-3">
                            <i class="fa fa-file-text fa-lg"></i>
                        </div>

                    </div>

                </div>

            </div>


            <div class="col-xl-3 col-md-6">

                <div class="card">

                    <div class="card-body d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-1">Approved Requests</p>
                            <h3 class="text-success"><?= $approvedRequests ?></h3>
                        </div>

                        <div class="rounded-circle bg-success text-white p-3">
                            <i class="fa fa-check-circle fa-lg"></i>
                        </div>

                    </div>

                </div>

            </div>


            <div class="col-xl-3 col-md-6">

                <div class="card">

                    <div class="card-body d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-1">Pending Requests</p>
                            <h3 class="text-warning"><?= $pendingRequests ?></h3>
                        </div>

                        <div class="rounded-circle bg-warning text-white p-3">
                            <i class="fa fa-clock fa-lg"></i>
                        </div>

                    </div>

                </div>

            </div>


            <div class="col-xl-3 col-md-6">

                <div class="card">

                    <div class="card-body d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-1">Pending Payments</p>
                            <h3 class="text-danger"><?= $pendingPayments ?></h3>
                        </div>

                        <div class="rounded-circle bg-danger text-white p-3">
                            <i class="fa fa-credit-card fa-lg"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- INVESTMENT REQUESTS -->

        <div class="row">

            <div class="col-12">

                <div class="card">

                    <div class="card-header">

                        <div>
                            <h4 class="card-title mb-1">
                                My Investment Requests
                            </h4>

                            <small class="text-muted">
                                View request approval and payment information.
                            </small>
                        </div>

                    </div>


                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead>
                                    <tr>
                                        <th>Sl No.</th>
                                        <th>Property</th>
                                        <th>Shares</th>
                                        <th>Share Price</th>
                                        <th>Total Amount</th>
                                        <th>Request Status</th>
                                        <th>Payment Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>


                                <tbody>

                                    <?php if ($totalRequests > 0) { ?>

                                        <?php $i = 1; ?>

                                        <?php foreach ($investments as $stat) { ?>

                                            <?php

                                            $invId = (int)$stat['inv_id'];

                                            $invStatus = strtolower(
                                                trim($stat['inv_status'] ?? 'pending')
                                            );

                                            $paymentStatus = strtolower(
                                                trim($stat['payment'] ?? 'pending')
                                            );

                                            $shares = (int)$stat['purchased_shares'];

                                            $sharePrice = (float)$stat['sharePrice'];

                                            // Agar pendingAmt column database mein hai toh usko use karein, warna calculate karein
                                            $totalAmount = isset($stat['pendingAmt']) && $stat['pendingAmt'] > 0
                                                ? (float)$stat['pendingAmt']
                                                : ($shares * $sharePrice);

                                            $canPay = (
                                                $invStatus === 'approved' &&
                                                $paymentStatus === 'pending'
                                            );

                                            $isPaid = ($paymentStatus === 'recieved' || $paymentStatus === 'approved');

                                            ?>


                                            <tr>

                                                <!-- SERIAL NUMBER -->

                                                <td><?= $i++ ?></td>


                                                <!-- PROPERTY -->

                                                <td>

                                                    <strong>
                                                        <?= e($stat['prop_name']) ?>
                                                    </strong>

                                                    <br>

                                                    <small class="text-muted">
                                                        <?= e($stat['location']) ?>
                                                    </small>

                                                </td>


                                                <!-- REQUESTED SHARES -->

                                                <td>
                                                    <?= number_format($shares) ?>
                                                </td>


                                                <!-- SHARE PRICE -->

                                                <td>
                                                    ₹<?= number_format($sharePrice, 2) ?>
                                                </td>


                                                <!-- TOTAL AMOUNT -->

                                                <td>

                                                    <strong>
                                                        ₹<?= number_format($totalAmount, 2) ?>
                                                    </strong>

                                                </td>


                                                <!-- INVESTMENT STATUS -->

                                                <td>

                                                    <?php if ($invStatus === 'approved') { ?>

                                                        <span class="badge badge-success light">
                                                            <i class="fa fa-check-circle me-1"></i>
                                                            Approved
                                                        </span>

                                                    <?php } elseif ($invStatus === 'rejected') { ?>

                                                        <span class="badge badge-danger light">
                                                            <i class="fa fa-times-circle me-1"></i>
                                                            Rejected
                                                        </span>

                                                    <?php } else { ?>

                                                        <span class="badge badge-warning light">
                                                            <i class="fa fa-clock me-1"></i>
                                                            Pending
                                                        </span>

                                                    <?php } ?>

                                                </td>


                                                <!-- PAYMENT STATUS -->

                                                <td>

                                                    <?php if ($paymentStatus === 'recieved' || $paymentStatus === 'received') { ?>

                                                        <span class="badge badge-success light text-black">
                                                            Received
                                                        </span>

                                                    <?php } elseif ($paymentStatus === 'submitted') { ?>

                                                        <span class="badge badge-info light text-black">
                                                            Verification Pending
                                                        </span>

                                                    <?php } elseif ($paymentStatus === 'pending') { ?>

                                                        <span class="badge badge-warning light text-black">
                                                            Pending
                                                        </span>

                                                    <?php } else { ?>

                                                        <span class="badge badge-danger light text-black">
                                                            <?= e(ucfirst($paymentStatus)) ?>
                                                        </span>

                                                    <?php } ?>

                                                </td>


                                                <!-- ACTION -->


                                                <?php
                                                $invStatus = strtolower(trim($stat['inv_status']));
                                                $paymentStatus = strtolower(trim($stat['payment']));
                                                ?>

                                                <td>
                                                    <?php if ($invStatus == 'pending') { ?>

                                                        <span class="text-warning">Awaiting owner approval</span>

                                                    <?php } elseif ($invStatus == 'approved' && $paymentStatus == 'pending') { ?>

                                                        <button type="button"
                                                            class="btn btn-primary btn-sm make-payment-btn"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#paymentModal"
                                                            data-inv-id="<?= (int)$stat['inv_id'] ?>"
                                                            data-amount="<?= (float)$stat['pendingAmt'] ?>"
                                                            data-prop-name="<?= htmlspecialchars($stat['prop_name']) ?>">
                                                            Make Payment
                                                        </button>

                                                    <?php } elseif ($paymentStatus == 'paid') { ?>

                                                        <span class="text-success">Payment Completed</span>

                                                    <?php } else { ?>

                                                        <span class="text-secondary">No action required</span>

                                                    <?php } ?>
                                                </td>


                                            </tr>

                                        <?php } ?>

                                    <?php } else { ?>

                                        <tr>

                                            <td colspan="8" class="text-center py-5">

                                                <i class="fa fa-folder-open fa-3x text-muted mb-3"></i>

                                                <h5>No Investment Requests</h5>

                                                <p class="text-muted mb-0">
                                                    You haven't requested any property shares yet.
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


<!-- ==============================================
     PAYMENT MODAL
================================================== -->

<div class="modal fade" id="paymentModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    <i class="fa fa-credit-card text-primary me-2"></i>
                    Complete Payment
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>



            <form action="Controller/properties.php"
                method="POST"
                id="paymentForm">

                <div class="modal-body text-center">

                    <!-- Investment ID: Keep only ONE -->
                    <input type="hidden"
                        name="inv_id"
                        id="modal_inv_id">

                    <h6 id="modal_prop_name"></h6>

                    <p class="text-muted mb-1">Amount to Pay</p>

                    <h3 class="text-primary mb-3">
                        ₹<span id="modal_amount">0.00</span>
                    </h3>

                    <!-- QR Code -->
                    <div class="mb-4">
                        <img src="assets/images/qr-code.png"
                            alt="Payment QR Code"
                            id="modal_qr"
                            class="img-fluid rounded border p-2"
                            style="max-width:220px;">

                        <p class="text-muted small mt-2">
                            Scan using Google Pay, PhonePe or Paytm.
                        </p>
                    </div>

                    <!-- UTR -->
                    <div class="form-group text-start">
                        <label for="txn_id" class="form-label">
                            Transaction ID / UTR
                        </label>

                        <input type="text"
                            class="form-control"
                            id="txn_id"
                            name="txn_id"
                            placeholder="Enter your 12-14 digit UTR"
                            minlength="12"
                            maxlength="14"
                            required>
                    </div>

                    <div class="alert alert-info text-start mt-3">
                        Your payment will be submitted for admin verification.
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                        name="submit_payment"
                        class="btn btn-primary">
                        Submit Payment
                    </button>

                </div>

            </form>


        </div>

    </div>

</div>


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


<script>
    // ================================================
    // PAYMENT MODAL
    // ================================================

    document.querySelectorAll('.make-payment-btn').forEach(button => {

        button.addEventListener('click', function() {

            const invId = this.dataset.invId;
            const amount = Number(this.dataset.amount);
            const propName = this.dataset.propName;

            document.getElementById('modal_inv_id').value = invId;

            document.getElementById('modal_amount').textContent =
                amount.toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

            document.getElementById('modal_prop_name').textContent = propName;

            document.getElementById('txn_id').value = '';

            // Replace with your actual UPI ID
            const upiId = 'yourcompany@upi';

            const upiUrl =
                'upi://pay?pa=' + encodeURIComponent(upiId) +
                '&pn=' + encodeURIComponent('Fracto') +
                '&am=' + encodeURIComponent(amount.toFixed(2)) +
                '&cu=INR';

            const qrUrl =
                'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' +
                encodeURIComponent(upiUrl);

            document.getElementById('modal_qr').src = qrUrl;

        });

    });


    // ================================================
    // PAYMENT FORM VALIDATION
    // ================================================

    document.getElementById('paymentForm').addEventListener('submit', function(event) {

        if (!this.checkValidity()) {

            event.preventDefault();
            event.stopPropagation();

        }

        this.classList.add('was-validated');

    });
</script>

</body>

</html>