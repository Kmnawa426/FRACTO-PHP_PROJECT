
<?php
include "navbar.php";

$i = 1;

// Secure output
function h($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function money($amount)
{
    return '₹' . number_format((float)$amount, 2);
}

// Fetch all investors
$stmt = $admin->ret("
    SELECT *
    FROM investor
    ORDER BY i_id ASC
");

// Get investor count
$countStmt = $admin->ret("
    SELECT COUNT(*) AS total
    FROM investor
");

// Fetch all investment requests with property details
// Also calculate previously rejected shares for each request
$investmentStmt = $admin->ret("
    SELECT
        inv.*,
        p.prop_name,
        p.location,
        p.sharePrice,

        (
            SELECT COALESCE(SUM(CAST(old.purchased_shares AS DECIMAL(12,2))), 0)
            FROM investments old
            WHERE old.i_id = inv.i_id
              AND old.prop_id = inv.prop_id
              AND LOWER(old.inv_status) = 'rejected'
              AND old.inv_id < inv.inv_id
        ) AS previous_rejected_shares,

        (
            SELECT COALESCE(SUM(pa.allocated_amount), 0)
            FROM profit_allocations pa
            WHERE pa.i_id = inv.i_id
              AND pa.prop_id = inv.prop_id
        ) AS total_profit

    FROM investments inv

    INNER JOIN properties p
        ON inv.prop_id = p.prop_id

    ORDER BY inv.inv_id DESC
");

// Group investments by investor
$investorInvestments = [];

while ($investment = $investmentStmt->fetch(PDO::FETCH_ASSOC)) {

    $investorId = (int)$investment['i_id'];

    if (!isset($investorInvestments[$investorId])) {
        $investorInvestments[$investorId] = [];
    }

    $investorInvestments[$investorId][] = $investment;
}

$counts = $countStmt->fetch(PDO::FETCH_ASSOC);
$totalInvestors = (int)($counts['total'] ?? 0);

?>

<style>
    .investor-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(13, 110, 253, .12);
        color: #0d6efd;
        font-weight: 700;
        font-size: 17px;
        flex-shrink: 0;
    }

    .investor-info {
        min-width: 0;
    }

    .investor-info h6 {
        overflow-wrap: anywhere;
    }

    .investor-detail-label {
        font-size: 12px;
        color: #777;
        margin-bottom: 5px;
    }

    .investor-detail-value {
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .investor-row {
        transition: background-color .2s ease;
    }

    .investor-row:hover {
        background-color: rgba(13, 110, 253, .035);
    }

    .investor-search {
        min-width: 220px;
    }

    .investor-empty {
        display: none;
    }

    .retry-box {
        background: #fff8e6;
        border: 1px solid #ffe3a3;
        border-radius: 8px;
        padding: 12px;
    }

    .retry-number {
        color: #9a6700;
        font-weight: 700;
    }
</style>

<main class="content-body">

    <div class="container-fluid">

        <!-- PAGE HEADER -->
        <div class="page-title mb-4">
            <div>
                <h1>Manage Investors</h1>
                <p class="text-muted mb-0">
                    View and manage registered investors and their investment requests.
                </p>
            </div>
        </div>

        <!-- SUMMARY -->
        <div class="row">

            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Investors</p>
                            <h3 class="mb-0">
                                <?= number_format($totalInvestors) ?>
                            </h3>
                            <small class="text-muted">Registered accounts</small>
                        </div>

                        <div class="rounded-circle bg-primary text-white p-3">
                            <i class="fa fa-users fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Investor Records</p>
                            <h3 class="mb-0">
                                <?= number_format($totalInvestors) ?>
                            </h3>
                            <small class="text-muted">Available in database</small>
                        </div>

                        <div class="rounded-circle bg-success text-white p-3">
                            <i class="fa fa-database fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- INVESTOR TABLE -->
        <div class="row">

            <div class="col-12">

                <div class="card">

                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <div>
                            <h4 class="card-title mb-1">Investor Directory</h4>
                            <small class="text-muted">
                                View investor information and investment history.
                            </small>
                        </div>

                        <div>
                            <input
                                type="text"
                                id="investorSearch"
                                class="form-control investor-search"
                                placeholder="Search investors..."
                            >
                        </div>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-hover align-middle" id="investorTable">

                                <thead>
                                    <tr>
                                        <th>Sl No.</th>
                                        <th>Investor</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Shares Owned</th>
                                        <th>Total Investment</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php
                                    $i = 1;

                                    while ($investor = $stmt->fetch(PDO::FETCH_ASSOC)) {

                                        $id = (int)$investor['i_id'];
                                        $name = $investor['i_name'] ?? '';
                                        $email = $investor['i_email'] ?? '';
                                        $phone = $investor['i_phone'] ?? '';
                                        $address = $investor['i_address'] ?? '';

                                        $investments = $investorInvestments[$id] ?? [];

                                        $totalInvestment = 0;
                                        $totalShares = 0;
                                        $retryShares = 0;

                                        // Keep the latest pending request for each property.
                                        // This avoids counting the same rejected history twice.
                                        $latestPending = [];

                                        foreach ($investments as $inv) {

                                            $status = strtolower(trim($inv['inv_status'] ?? ''));
                                            $payment = strtolower(trim($inv['payment'] ?? ''));

                                            $shares = (float)$inv['purchased_shares'];
                                            $price = (float)$inv['sharePrice'];

                                            // Count only approved and paid investments as owned.
                                            if (
                                                $status === 'approved' &&
                                                in_array($payment, ['received', 'recieved'])
                                            ) {
                                                $totalShares += $shares;
                                                $totalInvestment += ($shares * $price);
                                            }

                                            // Track the latest pending request per property.
                                            if ($status === 'pending') {

                                                $propertyId = (int)$inv['prop_id'];

                                                if (!isset($latestPending[$propertyId])) {
                                                    $latestPending[$propertyId] = $inv;
                                                }
                                            }
                                        }

                                        // Previous rejected shares + latest pending shares.
                                        foreach ($latestPending as $pending) {

                                            $previousRejected = (float)$pending['previous_rejected_shares'];
                                            $currentRequest = (float)$pending['purchased_shares'];

                                            $retryShares += ($previousRejected + $currentRequest);
                                        }

                                        $initial = strtoupper(substr(trim($name), 0, 1));

                                        $investmentJson = htmlspecialchars(
                                            json_encode(
                                                $investments,
                                                JSON_HEX_APOS |
                                                JSON_HEX_QUOT |
                                                JSON_HEX_TAG |
                                                JSON_HEX_AMP
                                            ),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        );
                                    ?>

                                        <tr class="investor-row">

                                            <td><?= $i++ ?></td>

                                            <!-- INVESTOR NAME -->
                                            <td>
                                                <div class="d-flex align-items-center gap-3">

                                                    <div class="investor-avatar">
                                                        <?= h($initial) ?>
                                                    </div>

                                                    <div class="investor-info">
                                                        <h6 class="mb-1">
                                                            <?= h($name) ?>
                                                        </h6>

                                                        <small class="text-muted">
                                                            Investor #<?= $id ?>
                                                        </small>
                                                    </div>

                                                </div>
                                            </td>

                                            <!-- EMAIL -->
                                            <td><?= h($email) ?></td>

                                            <!-- PHONE -->
                                            <td><?= h($phone) ?></td>


                                            <!-- APPROVED SHARES -->
                                            <td>
                                                <strong>
                                                    <?= number_format($totalShares) ?>
                                                </strong>
                                            </td>

                                            <!-- APPROVED INVESTMENT -->
                                            <td>
                                                <strong class="text-success">
                                                    <?= money($totalInvestment) ?>
                                                </strong>
                                            </td>

                                            <!-- ACTION -->
                                            <td>

                                                <button
                                                    type="button"
                                                    class="btn btn-info btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#investorDetailsModal"

                                                    data-id="<?= $id ?>"
                                                    data-name="<?= h($name) ?>"
                                                    data-email="<?= h($email) ?>"
                                                    data-phone="<?= h($phone) ?>"
                                                    data-address="<?= h($address) ?>"
                                                    data-investments="<?= $investmentJson ?>"
                                                >
                                                    <i class="fa fa-eye me-1"></i>
                                                    View
                                                </button>

                                            </td>

                                        </tr>

                                    <?php } ?>

                                </tbody>

                            </table>

                        </div>

                        <!-- EMPTY SEARCH RESULT -->
                        <div id="noInvestors" class="investor-empty text-center py-5">

                            <i class="fa fa-search fa-3x text-muted mb-3"></i>

                            <h5>No Investors Found</h5>

                            <p class="text-muted mb-0">
                                Try searching with a different name, email or phone number.
                            </p>

                        </div>

                        <!-- EMPTY DATABASE -->
                        <?php if ($totalInvestors === 0) { ?>

                            <div class="text-center py-5">

                                <i class="fa fa-users fa-3x text-muted mb-3"></i>

                                <h5>No Investors Registered Yet</h5>

                                <p class="text-muted mb-0">
                                    Investor accounts will appear here after registration.
                                </p>

                            </div>

                        <?php } ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</main>


<!-- INVESTOR DETAILS MODAL -->
<div class="modal fade" id="investorDetailsModal" tabindex="-1">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    <i class="fa fa-user-circle text-primary me-2"></i>
                    Investor Details
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <!-- PROFILE HEADER -->
                <div class="d-flex align-items-center gap-3 mb-4">

                    <div
                        class="investor-avatar"
                        id="detail_avatar"
                        style="width:65px;height:65px;font-size:24px;">
                        I
                    </div>

                    <div>
                        <h4 class="mb-1" id="detail_name"></h4>
                        <span class="badge badge-primary" id="detail_id"></span>
                    </div>

                </div>

                <hr>

                <!-- PERSONAL INFORMATION -->
                <h5 class="mb-3">Personal Information</h5>

                <div class="row">

                    <div class="col-md-6 mb-4">
                        <div class="investor-detail-label">Full Name</div>
                        <div class="investor-detail-value" id="detail_fullname"></div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="investor-detail-label">Email Address</div>
                        <div class="investor-detail-value" id="detail_email"></div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="investor-detail-label">Phone Number</div>
                        <div class="investor-detail-value" id="detail_phone"></div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="investor-detail-label">Investor ID</div>
                        <div class="investor-detail-value" id="detail_investor_id"></div>
                    </div>

                    <div class="col-12 mb-3">
                        <div class="investor-detail-label">Address</div>
                        <div class="investor-detail-value" id="detail_address"></div>
                    </div>

                </div>

                <hr class="my-4">

                <!-- PORTFOLIO -->
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                    <div>
                        <h5 class="mb-1">Investment Portfolio</h5>
                        <small class="text-muted">
                            Investment requests and ownership details.
                        </small>
                    </div>

                    <span class="badge badge-primary" id="portfolio_count">
                        0 Requests
                    </span>

                </div>

                <!-- SUMMARY CARDS -->
                <div class="row mb-3">

                    <div class="col-md-3 col-6 mb-3">
                        <div class="card border">
                            <div class="card-body">
                                <small class="text-muted">Total Investment</small>
                                <h5 class="text-success mb-0" id="portfolio_total">
                                    ₹0.00
                                </h5>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-6 mb-3">
                        <div class="card border">
                            <div class="card-body">
                                <small class="text-muted">Shares Owned</small>
                                <h5 class="mb-0" id="portfolio_shares">
                                    0
                                </h5>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-6 mb-3">
                        <div class="card border">
                            <div class="card-body">
                                <small class="text-muted">Total Profit Earned</small>
                                <h5 class="text-success mb-0" id="portfolio_profit">
                                    ₹0.00
                                </h5>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-6 mb-3">
                        <div class="card border">
                            <div class="card-body">
                                <small class="text-muted">Retry Shares</small>
                                <h5 class="mb-0 text-warning" id="portfolio_retry">
                                    0
                                </h5>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- INVESTMENT TABLE -->
                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Property</th>
                                <th>Request ID</th>
                                <th>Requested</th>
                                <th>Previous Rejected</th>
                                <th>Retry Total</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody id="portfolio_table">

                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    No investment requests found.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Close
                </button>

            </div>

        </div>

    </div>

</div>


<!-- FOOTER -->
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

// Format Indian currency
function formatMoney(amount) {

    return '₹' + Number(amount || 0).toLocaleString('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

}

// Format shares
function formatShares(amount) {

    return Number(amount || 0).toLocaleString('en-IN');

}

// Escape text before inserting into HTML
function safe(value) {

    return String(value ?? '').replace(/[&<>"']/g, function(char) {

        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char];

    });

}


// Open investor modal
document.getElementById('investorDetailsModal')
    .addEventListener('show.bs.modal', function(event) {

        const data = event.relatedTarget.dataset;

        // Personal information
        document.getElementById('detail_name').textContent = data.name;
        document.getElementById('detail_fullname').textContent = data.name;
        document.getElementById('detail_email').textContent = data.email;
        document.getElementById('detail_phone').textContent = data.phone;
        document.getElementById('detail_address').textContent = data.address;

        document.getElementById('detail_id').textContent =
            'Investor #' + data.id;

        document.getElementById('detail_investor_id').textContent =
            '#' + data.id;

        document.getElementById('detail_avatar').textContent =
            data.name.trim().charAt(0).toUpperCase() || 'I';


        // Investment records
        const investments = JSON.parse(data.investments || '[]');

        let totalInvestment = 0;
        let totalShares = 0;
        let totalProfit = 0;
        let retryShares = 0;

        let html = '';

        // Find the latest pending request for each property
        const latestPending = {};

        investments.forEach(inv => {

            const status = String(inv.inv_status || '').toLowerCase();

            if (status === 'pending') {

                const propertyId = inv.prop_id;

                if (
                    !latestPending[propertyId] ||
                    Number(inv.inv_id) > Number(latestPending[propertyId].inv_id)
                ) {
                    latestPending[propertyId] = inv;
                }

            }

        });


        // Calculate approved ownership and investment
        investments.forEach(inv => {

            const status = String(inv.inv_status || '').toLowerCase();
            const payment = String(inv.payment || '').toLowerCase();

            const shares = Number(inv.purchased_shares) || 0;
            const price = Number(inv.sharePrice) || 0;

            if (
                status === 'approved' &&
                (payment === 'received' || payment === 'recieved')
            ) {

                totalShares += shares;
                totalInvestment += shares * price;

            }

        });


        // Calculate retry shares
        Object.values(latestPending).forEach(inv => {

            const oldRejected = Number(inv.previous_rejected_shares) || 0;
            const currentShares = Number(inv.purchased_shares) || 0;

            retryShares += oldRejected + currentShares;

        });


        // Calculate profit only once per property
        const propertyProfits = {};

        investments.forEach(inv => {

            const propertyId = inv.prop_id;

            if (propertyProfits[propertyId] === undefined) {

                propertyProfits[propertyId] =
                    Number(inv.total_profit) || 0;

            }

        });

        Object.values(propertyProfits).forEach(profit => {

            totalProfit += profit;

        });


        // Build request history table
        investments.forEach(inv => {

            const shares = Number(inv.purchased_shares) || 0;

            const oldRejected =
                Number(inv.previous_rejected_shares) || 0;

            const status =
                String(inv.inv_status || 'Pending');

            const payment =
                String(inv.payment || 'Pending');

            const isLatestPending =
                status.toLowerCase() === 'pending' &&
                latestPending[inv.prop_id] &&
                Number(latestPending[inv.prop_id].inv_id) === Number(inv.inv_id);

            // Show retry total only for the latest pending request.
            const retryTotal = isLatestPending
                ? oldRejected + shares
                : 0;

            let badgeClass = 'badge-secondary';

            if (status.toLowerCase() === 'approved') {
                badgeClass = 'badge-success';
            } else if (status.toLowerCase() === 'pending') {
                badgeClass = 'badge-warning';
            } else if (status.toLowerCase() === 'rejected') {
                badgeClass = 'badge-danger';
            }

            let paymentClass = 'badge-secondary';

            if (payment.toLowerCase() === 'received' ||
                payment.toLowerCase() === 'recieved') {

                paymentClass = 'badge-success';

            } else if (payment.toLowerCase() === 'pending') {

                paymentClass = 'badge-warning';

            }

            html += `
                <tr>

                    <td>
                        <strong>${safe(inv.prop_name)}</strong>
                        <br>
                        <small class="text-muted">
                            ${safe(inv.location)}
                        </small>
                    </td>

                    <td>
                        #${safe(inv.inv_id)}
                    </td>

                    <td>
                        <strong>${formatShares(shares)}</strong>
                    </td>

                    <td>
                        ${
                            isLatestPending
                                ? `<span class="text-danger">${formatShares(oldRejected)}</span>`
                                : '<span class="text-muted">-</span>'
                        }
                    </td>

                    <td>
                        ${
                            isLatestPending
                                ? `<strong class="text-warning">${formatShares(retryTotal)}</strong>`
                                : '<span class="text-muted">-</span>'
                        }
                    </td>

                    <td>
                        <span class="badge ${badgeClass} light text-black">
                            ${safe(status)}
                        </span>
                    </td>

                    <td>
                        <span class="badge ${paymentClass} light text-black">
                            ${safe(payment)}
                        </span>
                    </td>

                    <td>
                        ${safe(inv.inv_date)}
                    </td>

                </tr>
            `;

        });


        // Update summary cards
        document.getElementById('portfolio_total').textContent =
            formatMoney(totalInvestment);

        document.getElementById('portfolio_shares').textContent =
            formatShares(totalShares);

        document.getElementById('portfolio_profit').textContent =
            formatMoney(totalProfit);

        document.getElementById('portfolio_retry').textContent =
            formatShares(retryShares);

        document.getElementById('portfolio_count').textContent =
            investments.length + ' Requests';


        // Display table
        document.getElementById('portfolio_table').innerHTML =

            html || `
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        <i class="fa fa-folder-open fa-2x mb-2"></i>
                        <p class="mb-0">
                            This investor has not made any investment requests yet.
                        </p>
                    </td>
                </tr>
            `;

    });


// Investor search
document.getElementById('investorSearch')
    .addEventListener('input', function() {

        const search = this.value.toLowerCase();

        const rows = document.querySelectorAll('#investorTable tbody tr');

        let visibleCount = 0;

        rows.forEach(row => {

            const text = row.textContent.toLowerCase();

            if (text.includes(search)) {

                row.style.display = '';
                visibleCount++;

            } else {

                row.style.display = 'none';

            }

        });

        document.getElementById('noInvestors').style.display =
            visibleCount === 0 ? 'block' : 'none';

    });

</script>

</body>
</html>
