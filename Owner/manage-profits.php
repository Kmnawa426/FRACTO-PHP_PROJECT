
<?php
include "navbar.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$o_id = (int)($_SESSION['o_id'] ?? 0);

if ($o_id <= 0) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

function profitEscape($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// FETCH OWNER PROPERTIES AND ELIGIBLE INVESTOR DETAILS
// Only approved investments with completed payments are eligible.
$propertyStmt = $admin->ret("
    SELECT
        p.prop_id,
        p.prop_name,
        p.location,
        p.prop_image,
        p.total_shares,
        p.sold_shares,

        COUNT(DISTINCT i.i_id) AS investor_count,

        COALESCE(SUM(i.purchased_shares), 0) AS eligible_shares

    FROM properties p

    LEFT JOIN investments i
        ON i.prop_id = p.prop_id
        AND LOWER(TRIM(i.inv_status)) = 'approved'
        AND LOWER(TRIM(i.payment)) IN ('received', 'recieved', 'paid')
        AND CAST(i.purchased_shares AS DECIMAL(12,2)) > 0

    WHERE p.o_id = '$o_id'
      AND LOWER(TRIM(p.prop_status)) = 'approved'

    GROUP BY
        p.prop_id,
        p.prop_name,
        p.location,
        p.prop_image,
        p.total_shares,
        p.sold_shares

    ORDER BY p.prop_id DESC
");

$properties = $propertyStmt->fetchAll(PDO::FETCH_ASSOC);


// FETCH PROFIT HISTORY
$historyStmt = $admin->ret("
    SELECT
        pp.profit_id,
        pp.total_profit,
        pp.profit_reason,
        pp.profit_date,
        p.prop_name,

        COUNT(DISTINCT pa.i_id) AS investor_count,

        COALESCE(SUM(pa.allocated_amount), 0) AS distributed_amount

    FROM property_profits pp

    INNER JOIN properties p
        ON p.prop_id = pp.prop_id

    LEFT JOIN profit_allocations pa
        ON pa.profit_id = pp.profit_id

    WHERE pp.o_id = '$o_id'

    GROUP BY
        pp.profit_id,
        pp.total_profit,
        pp.profit_reason,
        pp.profit_date,
        p.prop_name

    ORDER BY pp.profit_id DESC
");

$history = $historyStmt->fetchAll(PDO::FETCH_ASSOC);


// SUMMARY
$totalProfitStmt = $admin->ret("
    SELECT
        COUNT(*) AS total_records,
        COALESCE(SUM(total_profit), 0) AS total_profit

    FROM property_profits

    WHERE o_id = '$o_id'
");

$totalProfitData = $totalProfitStmt->fetch(PDO::FETCH_ASSOC);

$totalRecords = (int)($totalProfitData['total_records'] ?? 0);
$totalProfit = (float)($totalProfitData['total_profit'] ?? 0);

$status = $_GET['status'] ?? '';
$message = $_GET['message'] ?? '';
?>

<style>
    .profit-page .summary-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 10px;
        padding: 20px;
        height: 100%;
    }

    .profit-page .summary-label {
        font-size: 13px;
        color: #858d9d;
        margin-bottom: 8px;
    }

    .profit-page .summary-value {
        font-size: 25px;
        font-weight: 700;
        color: #202b3c;
        margin-bottom: 0;
    }

    .profit-page .form-label {
        font-weight: 600;
        color: #444;
        margin-bottom: 8px;
    }

    .profit-page .form-control,
    .profit-page .form-select {
        min-height: 45px;
    }

    .profit-page textarea.form-control {
        min-height: 110px;
    }

    .profit-page .distribution-preview {
        background: #f7f9fc;
        border: 1px solid #e8edf4;
        border-radius: 10px;
        padding: 18px;
    }

    .profit-page .preview-amount {
        font-size: 26px;
        font-weight: 700;
        color: #198754;
    }

    .profit-page .table td {
        vertical-align: middle;
    }

    .profit-page .history-reason {
        max-width: 260px;
        white-space: normal;
    }

    #profitDate {
        cursor: pointer !important;
        position: relative;
    }

    .profit-page .form-control:not([type="date"]),
    .profit-page .form-select {
        cursor: auto;
    }
</style>


<div class="content-body profit-page">
    <div class="container-fluid">

        <!-- PAGE HEADING -->
        <div class="page-title">
            <h3>Manage Property Profits</h3>

            <p class="text-muted">
                Record property earnings and distribute profits according to eligible shares.
            </p>
        </div>


        <!-- ALERT MESSAGES -->
        <?php if ($status === 'success') { ?>

            <div class="alert alert-success alert-dismissible fade show">
                <strong>Success!</strong>

                <?= profitEscape($message ?: 'Profit distributed successfully.') ?>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
                </button>
            </div>

        <?php } elseif ($status === 'error') { ?>

            <div class="alert alert-danger alert-dismissible fade show">
                <strong>Error!</strong>

                <?= profitEscape($message ?: 'Unable to process the profit distribution.') ?>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
                </button>
            </div>

        <?php } ?>


        <!-- SUMMARY CARDS -->
        <div class="row mb-4">

            <div class="col-xl-6 col-md-6 mb-3">
                <div class="summary-card">

                    <div class="summary-label">
                        Total Profit Recorded
                    </div>

                    <h3 class="summary-value">
                        ₹<?= number_format($totalProfit, 2) ?>
                    </h3>

                    <small class="text-muted">
                        Across all your properties
                    </small>

                </div>
            </div>


            <div class="col-xl-6 col-md-6 mb-3">
                <div class="summary-card">

                    <div class="summary-label">
                        Profit Distribution Records
                    </div>

                    <h3 class="summary-value">
                        <?= $totalRecords ?>
                    </h3>

                    <small class="text-muted">
                        Total profit events recorded
                    </small>

                </div>
            </div>

        </div>


        <!-- ADD PROFIT -->
        <div class="row">

            <div class="col-xl-8 col-lg-7 mb-4">

                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title">
                            Record New Property Profit
                        </h4>
                    </div>


                    <div class="card-body">

                        <?php if (count($properties) > 0) { ?>

                            <form
                                action="Controller/manage-profits.php"
                                method="POST"
                                id="profitForm">


                                <!-- PROPERTY -->
                                <div class="mb-3">

                                    <label class="form-label">
                                        Select Property *
                                    </label>

                                    <select
                                        name="prop_id"
                                        id="propertySelect"
                                        class="form-select"
                                        required>

                                        <option value="">
                                            Choose a property
                                        </option>

                                        <?php foreach ($properties as $property) { ?>

                                            <option
                                                value="<?= (int)$property['prop_id'] ?>"
                                                data-investors="<?= (int)$property['investor_count'] ?>"
                                                data-shares="<?= profitEscape($property['eligible_shares']) ?>"
                                                data-name="<?= profitEscape($property['prop_name']) ?>"
                                                <?= ((float)$property['eligible_shares'] <= 0) ? 'disabled' : '' ?>>

                                                <?= profitEscape($property['prop_name']) ?>
                                                -
                                                <?= profitEscape($property['location']) ?>

                                                (<?= (int)$property['investor_count'] ?> investors,
                                                <?= number_format((float)$property['eligible_shares'], 2) ?> eligible shares)

                                            </option>

                                        <?php } ?>

                                    </select>

                                    <small class="text-muted">
                                        Only approved properties are listed.
                                        Only approved investments with completed payments are eligible for profit.
                                    </small>

                                </div>


                                <!-- PROFIT AMOUNT -->
                                <div class="mb-3">

                                    <label class="form-label">
                                        Total Profit Amount (₹) *
                                    </label>

                                    <input
                                        type="number"
                                        name="total_profit"
                                        id="totalProfitInput"
                                        class="form-control"
                                        placeholder="Enter total profit"
                                        min="0.01"
                                        max="9999999999.99"
                                        step="0.01"
                                        required>

                                </div>


                                <!-- PROFIT REASON -->
                                <div class="mb-3">

                                    <label class="form-label">
                                        Profit Generated By *
                                    </label>

                                    <select
                                        name="profit_reason"
                                        id="profitReason"
                                        class="form-select"
                                        required>

                                        <option value="">
                                            Select profit source
                                        </option>

                                        <option value="Rental Income">
                                            Rental Income
                                        </option>

                                        <option value="Property Resale">
                                            Property Resale
                                        </option>

                                        <option value="Property Appreciation">
                                            Property Appreciation
                                        </option>

                                        <option value="Commercial Income">
                                            Commercial Income
                                        </option>

                                        <option value="Other">
                                            Other
                                        </option>

                                    </select>

                                </div>


                                <!-- DESCRIPTION -->
                                <div class="mb-3">

                                    <label class="form-label">
                                        Profit Description *
                                    </label>

                                    <textarea
                                        name="profit_description"
                                        id="profitDescription"
                                        class="form-control"
                                        maxlength="500"
                                        placeholder="Explain how this property generated the profit..."
                                        required></textarea>

                                </div>


                                <!-- PROFIT DATE -->
                                <div class="mb-4">

                                    <label class="form-label">
                                        Profit Earned Date *
                                    </label>

                                    <input
                                        type="date"
                                        name="profit_date"
                                        id="profitDate"
                                        class="form-control"
                                        max="<?= date('Y-m-d') ?>"
                                        value="<?= date('Y-m-d') ?>"
                                        required>

                                </div>


                                <!-- DISTRIBUTION PREVIEW -->
                                <div class="distribution-preview mb-4">

                                    <h5 class="mb-3">
                                        <i class="fa fa-calculator me-2"></i>
                                        Distribution Preview
                                    </h5>


                                    <div class="row">

                                        <div class="col-md-6 mb-3">

                                            <small class="text-muted">
                                                Total Profit
                                            </small>

                                            <h4 id="previewTotal">
                                                ₹0.00
                                            </h4>

                                        </div>


                                        <div class="col-md-6 mb-3">

                                            <small class="text-muted">
                                                Eligible Investors
                                            </small>

                                            <h4 id="previewInvestors">
                                                0
                                            </h4>

                                        </div>


                                        <div class="col-md-6 mb-3">

                                            <small class="text-muted">
                                                Total Eligible Shares
                                            </small>

                                            <h4 id="previewShares">
                                                0
                                            </h4>

                                        </div>


                                        <div class="col-12">

                                            <small class="text-muted">
                                                Profit Per Share
                                            </small>

                                            <div class="preview-amount"
                                                id="previewShare">

                                                ₹0.00

                                            </div>

                                            <small class="text-muted">
                                                Each investor receives profit according to their eligible purchased shares.
                                            </small>

                                        </div>

                                    </div>

                                </div>


                                <!-- WARNING -->
                                <div class="alert alert-warning">

                                    <i class="fa fa-exclamation-triangle me-2"></i>

                                    Once distributed, the profit record and investor allocations
                                    cannot be edited through this page. Verify the amount and
                                    description before submitting.

                                </div>


                                <!-- SUBMIT -->
                                <button
                                    type="submit"
                                    name="distribute_profit"
                                    class="btn btn-primary"
                                    id="submitProfit">

                                    <i class="fa fa-share-alt me-2"></i>
                                    Distribute Profit

                                </button>


                                <!-- RESET -->
                                <button
                                    type="reset"
                                    class="btn btn-light ms-2"
                                    id="resetProfit">

                                    Reset

                                </button>


                            </form>

                        <?php } else { ?>

                            <div class="alert alert-info mb-0">

                                You currently have no approved properties with eligible investors.

                            </div>

                        <?php } ?>

                    </div>
                </div>

            </div>


            <!-- INFORMATION CARD -->
            <div class="col-xl-4 col-lg-5 mb-4">

                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title">
                            How It Works
                        </h4>
                    </div>


                    <div class="card-body">

                        <div class="mb-4">

                            <h5>
                                <span class="badge badge-primary text-black">01</span>
                                Select Property
                            </h5>

                            <p class="text-muted">
                                Choose the property that generated the profit.
                            </p>

                        </div>


                        <div class="mb-4">

                            <h5>
                                <span class="badge badge-primary text-black">02</span>
                                Enter Profit
                            </h5>

                            <p class="text-muted">
                                Enter the total amount and explain its source.
                            </p>

                        </div>


                        <div class="mb-4">

                            <h5>
                                <span class="badge badge-primary text-black">03</span>
                                Review Distribution
                            </h5>

                            <p class="text-muted">
                                Check the total eligible shares and profit per share.
                            </p>

                        </div>


                        <div>

                            <h5>
                                <span class="badge badge-primary text-black">04</span>
                                Distribute
                            </h5>

                            <p class="text-muted">
                                Fracto records the profit and creates individual investor allocations based on their shares.
                            </p>

                        </div>


                        <hr>


                        <h5>
                            Important
                        </h5>

                        <p class="text-muted mb-0">
                            Profit is distributed proportionally according to eligible
                            purchased shares. Pending, rejected, unpaid and unsold
                            shares do not receive profit.
                        </p>

                    </div>
                </div>

            </div>

        </div>


        <!-- PROFIT HISTORY -->
        <div class="card">

            <div class="card-header">

                <h4 class="card-title">
                    Property Profit History
                </h4>

            </div>


            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Property</th>
                                <th>Profit Source</th>
                                <th>Total Profit</th>
                                <th>Investors</th>
                                <th>Distributed</th>
                                <th>Date</th>
                            </tr>
                        </thead>


                        <tbody>

                            <?php if (count($history) > 0) { ?>

                                <?php $i = 1; ?>

                                <?php foreach ($history as $record) { ?>

                                    <tr>

                                        <td>
                                            <?= $i++ ?>
                                        </td>


                                        <td>

                                            <strong>
                                                <?= profitEscape($record['prop_name']) ?>
                                            </strong>

                                            <br>

                                            <small class="text-muted">
                                                Profit ID: #<?= (int)$record['profit_id'] ?>
                                            </small>

                                        </td>


                                        <td class="history-reason">

                                            <?= profitEscape($record['profit_reason']) ?>

                                        </td>


                                        <td>

                                            <strong>
                                                ₹<?= number_format((float)$record['total_profit'], 2) ?>
                                            </strong>

                                        </td>


                                        <td>
                                            <?= (int)$record['investor_count'] ?>
                                        </td>


                                        <td>

                                            <span class="text-success fw-bold">
                                                ₹<?= number_format((float)$record['distributed_amount'], 2) ?>
                                            </span>

                                        </td>


                                        <td>

                                            <?= date('d M Y', strtotime($record['profit_date'])) ?>

                                        </td>

                                    </tr>

                                <?php } ?>

                            <?php } else { ?>

                                <tr>

                                    <td colspan="7" class="text-center py-4">

                                        <i class="fa fa-folder-open fa-2x text-muted mb-2"></i>

                                        <p class="mb-0 text-muted">
                                            No profit records found.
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


<!-- PROFIT DISTRIBUTION PREVIEW SCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", function() {

    const propertySelect = document.getElementById("propertySelect");
    const profitInput = document.getElementById("totalProfitInput");

    const previewTotal = document.getElementById("previewTotal");
    const previewInvestors = document.getElementById("previewInvestors");
    const previewShares = document.getElementById("previewShares");
    const previewShare = document.getElementById("previewShare");

    const form = document.getElementById("profitForm");


    function formatRupees(amount) {

        return "₹" + amount.toLocaleString("en-IN", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

    }


    function updatePreview() {

        if (!propertySelect || !profitInput) {
            return;
        }

        const selected = propertySelect.options[propertySelect.selectedIndex];

        let investorCount = 0;
        let eligibleShares = 0;

        if (selected && selected.value) {

            investorCount = parseInt(selected.dataset.investors || 0);

            eligibleShares = parseFloat(selected.dataset.shares || 0);

        }

        const total = Math.round(
            (parseFloat(profitInput.value) || 0) * 100
        ) / 100;


        let profitPerShare = 0;

        if (eligibleShares > 0) {

            profitPerShare = total / eligibleShares;

        }


        previewTotal.textContent = formatRupees(total);

        previewInvestors.textContent = investorCount;

        previewShares.textContent = eligibleShares.toLocaleString("en-IN", {
            maximumFractionDigits: 2
        });

        previewShare.textContent = formatRupees(profitPerShare);

    }


    // PROPERTY CHANGE
    if (propertySelect) {

        propertySelect.addEventListener("change", updatePreview);

    }


    // PROFIT AMOUNT CHANGE
    if (profitInput) {

        profitInput.addEventListener("input", updatePreview);

    }


    // FORM SUBMISSION CONFIRMATION
    if (form) {

        form.addEventListener("submit", function(event) {

            const selected = propertySelect.options[propertySelect.selectedIndex];


            if (!selected || !selected.value) {

                event.preventDefault();

                alert("Please select a property.");

                return;

            }


            const total = parseFloat(profitInput.value);

            const investorCount = parseInt(selected.dataset.investors || 0);

            const eligibleShares = parseFloat(selected.dataset.shares || 0);


            if (!Number.isFinite(total) || total <= 0) {

                event.preventDefault();

                alert("Please enter a valid profit amount.");

                return;

            }


            if (investorCount <= 0 || eligibleShares <= 0) {

                event.preventDefault();

                alert("This property has no eligible investors or shares.");

                return;

            }


            const profitPerShare = total / eligibleShares;


            const confirmed = confirm(

                "Are you sure you want to distribute this profit?\n\n" +

                "Property: " + selected.dataset.name + "\n" +

                "Total Profit: " + formatRupees(total) + "\n" +

                "Eligible Investors: " + investorCount + "\n" +

                "Eligible Shares: " + eligibleShares + "\n" +

                "Profit Per Share: " + formatRupees(profitPerShare) + "\n\n" +

                "Profit will be distributed according to each investor's eligible shares.\n\n" +

                "This action cannot be undone through this page."

            );


            if (!confirmed) {

                event.preventDefault();

            }

        });


        // RESET PREVIEW
        form.addEventListener("reset", function() {

            setTimeout(updatePreview, 0);

        });

    }


    updatePreview();

});
</script>


<!-- DATE INPUT SCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", function() {

    const dateInput = document.getElementById("profitDate");

    if (!dateInput) return;


    // Remove focus when clicking outside
    document.addEventListener("pointerdown", function(event) {

        if (!dateInput.contains(event.target)) {

            setTimeout(function() {

                dateInput.blur();

            }, 100);

        }

    }, true);


    // Remove focus after selecting a date
    dateInput.addEventListener("change", function() {

        dateInput.blur();

    });


    // Close on Escape
    dateInput.addEventListener("keydown", function(event) {

        if (event.key === "Escape") {

            dateInput.blur();

        }

    });

});
</script>


<!-- SCRIPTS -->
<script src="assets/vendor/jquery/dist/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/vendor/metismenu/dist/metisMenu.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.js"></script>

</body>
</html>
