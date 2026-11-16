<?php
include "navbar.php";

/* ---------- FETCH OWNERS ---------- */
$ownersStmt = $admin->ret("
    SELECT o_id, o_name, o_email, o_phone, o_address, o_status
    FROM owner
    ORDER BY o_id DESC
");
$owners = $ownersStmt->fetchAll(PDO::FETCH_ASSOC);

/* ---------- SUMMARY COUNTS ---------- */
$statsStmt = $admin->ret("
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN LOWER(TRIM(o_status)) = 'pending'  THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN LOWER(TRIM(o_status)) = 'approved' THEN 1 ELSE 0 END) AS approved,
        SUM(CASE WHEN LOWER(TRIM(o_status)) = 'rejected' THEN 1 ELSE 0 END) AS rejected
    FROM owner
");
$stats = $statsStmt->fetch(PDO::FETCH_ASSOC);

$total    = (int)($stats['total'] ?? 0);
$pending  = (int)($stats['pending'] ?? 0);
$approved = (int)($stats['approved'] ?? 0);
$rejected = (int)($stats['rejected'] ?? 0);

/* ---------- HELPERS ---------- */
if (!function_exists('ownerEscape')) {
    function ownerEscape($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('ownerStatusClass')) {
    function ownerStatusClass($status)
    {
        $status = strtolower(trim((string)$status));
        if (in_array($status, ['approved', 'rejected', 'pending'], true)) {
            return $status;
        }
        return 'unknown';
    }
}
?>

<style>
.owner-page { padding-bottom: 25px; }
.owner-page .page-heading { margin-bottom: 25px; }
.owner-page .page-heading h3 { font-size: 25px; font-weight: 700; color: #202b3c; margin-bottom: 6px; }
.owner-page .page-heading p { color: #858d9d; font-size: 14px; }

/* Summary cards */
.owner-page .summary-card {
    background: #fff; border: 1px solid #edf0f5; border-radius: 12px; padding: 20px;
    height: 100%; box-shadow: 0 3px 15px rgba(30,50,80,.035);
    transition: transform .2s ease, box-shadow .2s ease;
}
.owner-page .summary-card:hover { transform: translateY(-3px); box-shadow: 0 7px 22px rgba(30,50,80,.08); }
.owner-page .summary-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px; }
.owner-page .summary-label { font-size: 13px; color: #8992a3; font-weight: 500; }
.owner-page .summary-icon {
    width: 42px; height: 42px; display: flex; align-items: center; justify-content: center;
    border-radius: 10px; font-size: 19px;
}
.owner-page .icon-total    { background: #edf2ff; color: #4169e1; }
.owner-page .icon-pending  { background: #fff5df; color: #d69b20; }
.owner-page .icon-approved { background: #e4f8ee; color: #1b9b61; }
.owner-page .icon-rejected { background: #ffebeb; color: #df5252; }
.owner-page .summary-value { font-size: 27px; line-height: 1.2; font-weight: 700; color: #263348; margin: 0; }

/* Table card */
.owner-page .owners-card {
    border: 1px solid #edf0f5; border-radius: 12px; background: #fff;
    box-shadow: 0 3px 15px rgba(30,50,80,.035); overflow: visible;
}
.owner-page .owners-card-header { padding: 22px 24px; border-bottom: 1px solid #edf0f5; }
.owner-page .owners-card-header h5 { color: #263348; font-size: 17px; font-weight: 700; margin-bottom: 5px; }
.owner-page .owners-card-header small { color: #8992a3; }
.owner-page .table-tools { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.owner-page .search-box { position: relative; min-width: 230px; }
.owner-page .search-box i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #9ba4b2; }
.owner-page .search-box input {
    padding-left: 37px; height: 40px; border-radius: 8px; border: 1px solid #e5e9f0; font-size: 13px;
}
.owner-page .filter-select { min-width: 155px; height: 40px; border-radius: 8px; border: 1px solid #e5e9f0; font-size: 13px; }

.owner-page .table-responsive { width: 100%; overflow: visible !important; }
.owner-page .owner-table { margin-bottom: 0; min-width: 900px; }
.owner-page .owner-table thead th {
    background: #f8f9fc; color: #818b9b; font-size: 11px; font-weight: 700; letter-spacing: .55px;
    text-transform: uppercase; padding: 15px 18px; border-bottom: 1px solid #edf0f5; white-space: nowrap;
}
.owner-page .owner-table tbody td {
    padding: 16px 18px; vertical-align: middle; border-bottom: 1px solid #f0f2f6; color: #586477; font-size: 13px;
}
.owner-page .owner-table tbody tr:last-child td { border-bottom: 0; }
.owner-page .owner-table tbody tr:hover { background: #fbfcff; }

.owner-page .owner-profile { display: flex; align-items: center; gap: 11px; min-width: 175px; }
.owner-page .owner-avatar {
    width: 40px; height: 40px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;
    border-radius: 10px; background: #edf2ff; color: #4169e1; font-size: 15px; font-weight: 700;
}
.owner-page .owner-name { font-size: 13px; font-weight: 700; color: #303d52; margin-bottom: 3px; }
.owner-page .owner-id { color: #9aa2af; font-size: 11px; }
.owner-page .owner-email { color: #53647e; overflow-wrap: anywhere; }
.owner-page .owner-phone { white-space: nowrap; }
.owner-page .owner-address { max-width: 220px; min-width: 130px; white-space: normal; line-height: 1.5; }

/* Status labels */
.owner-page .status-label {
    display: inline-flex; align-items: center; gap: 6px; border-radius: 20px;
    padding: 6px 11px; font-size: 11px; font-weight: 700; white-space: nowrap;
}
.owner-page .status-label::before {
    content: ""; display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: currentColor;
}
.owner-page .status-label.pending  { background: #fff5df; color: #ad790d; }
.owner-page .status-label.approved { background: #e4f8ee; color: #168450; }
.owner-page .status-label.rejected { background: #ffebeb; color: #c63e3e; }
.owner-page .status-label.unknown  { background: #eef0f3; color: #687386; }

/* Accept / Reject buttons */
.owner-page .status-form { display: flex; align-items: center; gap: 8px; min-width: 195px; margin: 0; }
.owner-page .action-btn {
    display: inline-flex; align-items: center; gap: 5px; height: 34px; padding: 0 12px;
    border: 0; border-radius: 7px; font-size: 12px; font-weight: 600; color: #fff;
    cursor: pointer; transition: background .2s ease;
}
.owner-page .action-btn:disabled { opacity: .5; cursor: not-allowed; }
.owner-page .accept-btn { background: #1b9b61; }
.owner-page .accept-btn:hover { background: #158250; }
.owner-page .reject-btn { background: #df5252; }
.owner-page .reject-btn:hover { background: #c63e3e; }
.owner-page .locked-note { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; color: #98a1af; }

/* Empty state */
.owner-page .empty-state { text-align: center; padding: 55px 20px !important; color: #98a1af !important; }
.owner-page .empty-state i { font-size: 35px; display: block; margin-bottom: 12px; }
.owner-page .empty-state strong { display: block; color: #586477; font-size: 14px; margin-bottom: 5px; }
.owner-page .empty-state span { font-size: 12px; }
.owner-page .result-count { color: #8b95a5; font-size: 12px; padding: 14px 22px; border-top: 1px solid #edf0f5; }

@media (max-width: 767px) {
    .owner-page .owners-card-header { padding: 18px; }
    .owner-page .table-tools { width: 100%; }
    .owner-page .search-box { width: 100%; min-width: 100%; }
    .owner-page .filter-select { width: 100%; }
    .owner-page .summary-value { font-size: 23px; }
}
</style>

<main class="content-body">
    <div class="container-fluid owner-page">

        <div class="page-heading">
            <h3>Manage Property Owners</h3>
            <p>Review owner registrations and approve or reject their accounts.</p>
        </div>

        <?php if (isset($_GET['success']) && $_GET['success'] !== ''): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= ownerEscape($_GET['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] !== ''): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= ownerEscape($_GET['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- SUMMARY CARDS -->
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6 col-6">
                <div class="summary-card">
                    <div class="summary-top">
                        <span class="summary-label">Total Owners</span>
                        <span class="summary-icon icon-total"><i class="bi bi-people"></i></span>
                    </div>
                    <h3 class="summary-value"><?= $total ?></h3>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-6">
                <div class="summary-card">
                    <div class="summary-top">
                        <span class="summary-label">Pending</span>
                        <span class="summary-icon icon-pending"><i class="bi bi-hourglass-split"></i></span>
                    </div>
                    <h3 class="summary-value"><?= $pending ?></h3>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-6">
                <div class="summary-card">
                    <div class="summary-top">
                        <span class="summary-label">Approved</span>
                        <span class="summary-icon icon-approved"><i class="bi bi-check-circle"></i></span>
                    </div>
                    <h3 class="summary-value"><?= $approved ?></h3>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-6">
                <div class="summary-card">
                    <div class="summary-top">
                        <span class="summary-label">Rejected</span>
                        <span class="summary-icon icon-rejected"><i class="bi bi-x-circle"></i></span>
                    </div>
                    <h3 class="summary-value"><?= $rejected ?></h3>
                </div>
            </div>
        </div>

        <!-- OWNERS TABLE -->
        <div class="owners-card">

            <div class="owners-card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h5>Registered Owners</h5>
                        <small>Owner details and approval management</small>
                    </div>

                        <div class="search-box">
                            <!-- <i class="bi bi-search"></i>
                            <input type="sear   ch" id="ownerSearch" class="form-control"
                                   placeholder="Search owners..." autocomplete="off"> -->
                        </div>
                    <div class="table-tools">

                        <!-- <seleact id="ownerFilter" class="form-select filter-select">
                            <option value="all">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select> -->
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table owner-table" id="ownersTable">
                    <thead>
                        <tr>
                            <th>Owner</th>
                            <th>Email Address</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Current Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (!empty($owners)): ?>
                        <?php foreach ($owners as $owner): ?>
                            <?php
                                $ownerId   = (int)($owner['o_id'] ?? 0);
                                $ownerName = (string)($owner['o_name'] ?? 'Unknown Owner');
                                $status    = strtolower(trim((string)($owner['o_status'] ?? 'pending')));

                                if (!in_array($status, ['pending', 'approved', 'rejected'], true)) {
                                    $status = 'pending';
                                }

                                $statusClass = ownerStatusClass($status);
                                $initial     = strtoupper(substr($ownerName, 0, 1));
                            ?>

                            <tr data-status="<?= ownerEscape($status) ?>"
                                data-search="<?= ownerEscape(
                                    $ownerName . ' ' .
                                    ($owner['o_email'] ?? '') . ' ' .
                                    ($owner['o_phone'] ?? '') . ' ' .
                                    ($owner['o_address'] ?? '') . ' ' .
                                    $ownerId
                                ) ?>">

                                <td>
                                    <div class="owner-profile">
                                        <div class="owner-avatar"><?= ownerEscape($initial) ?></div>
                                        <div>
                                            <div class="owner-name"><?= ownerEscape($ownerName) ?></div>
                                            <div class="owner-id">Owner #<?= $ownerId ?></div>
                                        </div>
                                    </div>
                                </td>

                                <td><span class="owner-email"><?= ownerEscape($owner['o_email'] ?? '') ?></span></td>
                                <td><span class="owner-phone"><?= ownerEscape($owner['o_phone'] ?? '') ?></span></td>
                                <td><div class="owner-address"><?= ownerEscape($owner['o_address'] ?? '') ?></div></td>

                                <td>
                                    <span class="status-label <?= ownerEscape($statusClass) ?>">
                                        <?= ownerEscape(ucfirst($status)) ?>
                                    </span>
                                </td>

                                <!-- ACTION -->
                                <td>
                                    <?php if ($status === 'pending'): ?>

                                        <form action="Controller/owners.php"
                                              method="POST"
                                              class="status-form"
                                              onsubmit="return confirmOwnerStatus(event);">

                                            <input type="hidden" name="o_id" value="<?= $ownerId ?>">

                                            <button type="submit" name="o_status" value="Approved"
                                                    class="action-btn accept-btn">
                                                <i class="bi bi-check-lg"></i> Accept
                                            </button>

                                            <button type="submit" name="o_status" value="Rejected"
                                                    class="action-btn reject-btn">
                                                <i class="bi bi-x-lg"></i> Reject
                                            </button>
                                        </form>

                                    <?php else: ?>

                                        <span class="locked-note">
                                            <i class="bi bi-lock-fill"></i>
                                            <?= $status === 'approved' ? 'Accepted' : 'Rejected' ?> (final)
                                        </span>

                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="bi bi-people"></i>
                                <strong>No property owners found</strong>
                                <span>Owner registrations will appear here.</span>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>

                <div id="noSearchResults" class="empty-state d-none">
                    <i class="bi bi-search"></i>
                    <strong>No matching owners found</strong>
                    <span>Try changing your search or status filter.</span>
                </div>
            </div>

            <div class="result-count">
                Showing <strong id="visibleOwnerCount"><?= count($owners) ?></strong>
                of <strong><?= count($owners) ?></strong> owners
            </div>
        </div>

    </div>
</main>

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

<!-- CLOSE MAIN WRAPPER -->
</div>

<!-- SPARK ADMIN SCRIPTS -->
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
/* ---------- SEARCH AND FILTER ---------- */
document.addEventListener('DOMContentLoaded', function () {

    const searchInput  = document.getElementById('ownerSearch');
    const filterInput  = document.getElementById('ownerFilter');
    const table        = document.getElementById('ownersTable');
    const noResults    = document.getElementById('noSearchResults');
    const countElement = document.getElementById('visibleOwnerCount');

    if (!searchInput || !filterInput || !table) return;

    const rows = Array.from(table.querySelectorAll('tbody tr[data-status]'));

    function filterOwners() {
        const searchText    = searchInput.value.trim().toLowerCase();
        const selectedStatus = filterInput.value.toLowerCase();
        let visibleCount = 0;

        rows.forEach(function (row) {
            const rowSearch = (row.dataset.search || '').toLowerCase();
            const rowStatus = (row.dataset.status || '').toLowerCase();

            const show = rowSearch.includes(searchText) &&
                         (selectedStatus === 'all' || rowStatus === selectedStatus);

            row.hidden = !show;
            if (show) visibleCount++;
        });

        if (countElement) countElement.textContent = visibleCount;
        if (noResults) noResults.classList.toggle('d-none', visibleCount > 0 || rows.length === 0);
    }

    searchInput.addEventListener('input', filterOwners);
    filterInput.addEventListener('change', filterOwners);
});

/* ---------- ACCEPT / REJECT CONFIRMATION ---------- */
function confirmOwnerStatus(e) {
    const action = e.submitter ? e.submitter.value : '';
    const word   = action === 'Approved' ? 'accept' : 'reject';

    const ok = confirm(
        'Are you sure you want to ' + word + ' this owner? ' +
        'This decision cannot be changed later.'
    );

    // Prevent double clicks while the request is being sent
    if (ok) {
        e.target.querySelectorAll('button').forEach(function (b) {
            setTimeout(function () { b.disabled = true; }, 0);
        });
    }

    return ok;
}
</script>

</body>
</html>