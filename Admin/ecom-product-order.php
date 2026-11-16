<?php
include "navbar.php";
$i_id = $_SESSION['i_id'];
?>

<!-- Start - Content Body -->
<main class="content-body">
    <div class="container-fluid">

        <!-- Start - Page Title & Breadcrumb -->
        <div class="page-title">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li>
                        <h1>Investment Status</h1>
                    </li>
                </ol>
            </nav>
        </div>
        <!-- End - Page Title & Breadcrumb -->

        <div class="row">

            <!-- Start - Order Table -->
            <div class="col-lg-12">
                <div class="card">
                    <div class="p-3">
                        <div class="table-responsive check-wrapper">
                            <table class="table mb-0 table-bottom-borderless">
                                <thead>
                                    <tr>
                                        <th class="mw-50">Sl No.</th>
                                        <th class="mw-220">Property Name</th>
                                        <th class="mw-300">Details</th>
                                        <th class="mw-120 text-end">Status</th>
                                        <th class="mw-120 text-end">Amount</th>
                                        <th class="mw-120 text-end">Payment</th>
                                        <th class="no-sort">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    $stmt = $admin->ret("SELECT * FROM investments INNER JOIN properties ON properties.prop_id=investments.prop_id WHERE i_id='$i_id' AND payment='pending' ");
                                    
                                    while ($stat = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                        $total_amount = $stat['purchased_shares'] * $stat['sharePrice'];
                                    ?>

                                        <tr>
                                            <td> <?php echo $i++; ?> </td>
                                            <td><?php echo htmlspecialchars($stat['prop_name']); ?></td>
                                            <td><?php echo htmlspecialchars($stat['prop_details']); ?></td>
                                            <td class="text-end">
                                                <span class="badge text-bg-<?php echo $stat['inv_status'] == 'approved' ? 'success' : 'danger'; ?> badge-sm">
                                                    <?php echo $stat['inv_status']; ?>
                                                    <span class="ms-1 fa fa-check"></span>
                                                </span>
                                            </td>
                                            <td class="text-end">₹<?php echo number_format($total_amount, 2); ?></td>

                                            <td class="text-end">
                                                <span class="badge text-bg-<?php echo $stat['payment'] == 'approved' ? 'success' : 'danger'; ?> badge-sm">
                                                    <?php echo $stat['payment']; ?>
                                                    <span class="ms-1 fa fa-check"></span>
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <?php if ($stat['inv_status'] == 'approved') { ?>
                                                    <button type="button" 
                                                            class="btn btn-sm btn-primary make-payment-btn" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#paymentModal"
                                                            data-inv-id="<?php echo $stat['inv_id']; ?>"
                                                            data-amount="<?php echo $total_amount; ?>"
                                                            data-prop-name="<?php echo htmlspecialchars($stat['prop_name']); ?>">
                                                        Make Payment
                                                    </button>
                                                <?php } else { ?>
                                                    <button class="badge text-bg-warning badge-sm border-0" disabled>
                                                        Not Approved yet
                                                    </button>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php }?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End - Order Table -->

        </div>
    </div>
</main>
<!-- End - Content Body -->

<!-- Start - Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentModalLabel">Complete Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="Controller/investment.php" method="POST" id="paymentForm">
                <div class="modal-body text-center">
                    <input type="hidden" name="inv_id" id="modal_inv_id">
                    
                    <h6 class="mb-1" id="modal_prop_name">Property Name</h6>
                    <h4 class="text-primary mb-3">Amount to Pay: ₹<span id="modal_amount">0</span></h4>

                    <!-- QR Code -->
                    <div class="mb-3">
                        <img src="assets/images/qr-code.png" alt="Payment QR Code" id="modal_qr" class="img-fluid rounded border p-2" style="max-width: 220px;">
                        <p class="text-muted small mt-2">Scan this QR using any UPI app (GPay, PhonePe, Paytm)</p>
                    </div>

                    <!-- Transaction ID Field -->
                    <div class="form-group text-start">
                        <label for="txn_id" class="form-label font-weight-bold">Enter Transaction ID / UTR (12-14 digits):</label>
                        <input type="text" 
                               class="form-control" 
                               id="txn_id" 
                               name="txn_id" 
                               placeholder="e.g. 4028XXXXXXXX" 
                               pattern="\d{12,14}" 
                               min=12
                               max=14
                               title="Transaction ID must be between 12 to 14 digits" 
                               required>
                        <div class="invalid-feedback">
                            Please enter a valid 12 to 14-digit numeric Transaction ID/UTR.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="submit_payment" class="btn btn-primary">Submit Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Start - Footer -->
<div class="footer">
    <div class="copyright">
        <p>Copyright © Designed &amp; Developed by <a href="http://dexignzone.com/" target="_blank">DexignZone</a> <span class="current-year">2024</span></p>
    </div>
</div>
<!-- End - Footer -->

</div>
<!-- End - Main wrapper -->

<!-- Start - Script -->
<script src="assets/vendor/jquery/dist/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/vendor/%40yaireo/tagify/dist/tagify.js"></script>
<script src="assets/vendor/metismenu/dist/metisMenu.min.js"></script>

<!-- Script For Multiple Languages -->
<script src="assets/vendor/i18n/i18n.js"></script>
<script src="assets/js/translator.js"></script>

<!-- Script For Custom JS -->
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.js"></script>

<!-- Script For demo Styleswitcher -->
<script src="assets/js/styleSwitcher.js"></script>
<script src="assets/js/demo.js"></script>

<script>
$(document).ready(function() {
    // Populate modal data dynamically when button is clicked
    $('.make-payment-btn').on('click', function() {
        var invId = $(this).data('inv-id');
        var amount = $(this).data('amount');
        var propName = $(this).data('prop-name');

        $('#modal_inv_id').val(invId);
        $('#modal_amount').text(amount);
        $('#modal_prop_name').text(propName);
        
        // Dynamic QR code standard (Optional: replace with your static image path like 'assets/images/qr-code.png')
        var upiId = "yourcompany@upi"; 
        var qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=upi://pay?pa=" + upiId + "%26pn=Company%26am=" + amount + "%26cu=INR";
        $('#modal_qr').attr('src', qrUrl);
    });

    // Client-side HTML5 validation setup
    var form = document.getElementById('paymentForm');
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    }, false);
});
</script>

</body>
</html>