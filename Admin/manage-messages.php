<?php
include "navbar.php";

?>

<style>
    .owner-page {
        padding-bottom: 25px;
    }

    .owner-page .page-heading {
        margin-bottom: 25px;
    }

    .owner-page .page-heading h3 {
        font-size: 25px;
        font-weight: 700;
        color: #202b3c;
        margin-bottom: 6px;
    }

    .owner-page .page-heading p {
        color: #858d9d;
        font-size: 14px;
    }

    /* Summary cards */
    .owner-page .summary-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 3px 15px rgba(30, 50, 80, .035);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .owner-page .summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 22px rgba(30, 50, 80, .08);
    }

    .owner-page .summary-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .owner-page .summary-label {
        font-size: 13px;
        color: #8992a3;
        font-weight: 500;
    }

    .owner-page .summary-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 19px;
    }

    .owner-page .icon-total {
        background: #edf2ff;
        color: #4169e1;
    }

    .owner-page .icon-pending {
        background: #fff5df;
        color: #d69b20;
    }

    .owner-page .icon-approved {
        background: #e4f8ee;
        color: #1b9b61;
    }

    .owner-page .icon-rejected {
        background: #ffebeb;
        color: #df5252;
    }

    .owner-page .summary-value {
        font-size: 27px;
        line-height: 1.2;
        font-weight: 700;
        color: #263348;
        margin: 0;
    }

    /* Table card */
    .owner-page .owners-card {
        border: 1px solid #edf0f5;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 15px rgba(30, 50, 80, .035);
        overflow: visible;
    }

    .owner-page .owners-card-header {
        padding: 22px 24px;
        border-bottom: 1px solid #edf0f5;
    }

    .owner-page .owners-card-header h5 {
        color: #263348;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .owner-page .owners-card-header small {
        color: #8992a3;
    }

    .owner-page .table-tools {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .owner-page .search-box {
        position: relative;
        min-width: 230px;
    }

    .owner-page .search-box i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ba4b2;
    }

    .owner-page .search-box input {
        padding-left: 37px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #e5e9f0;
        font-size: 13px;
    }

    .owner-page .filter-select {
        min-width: 155px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #e5e9f0;
        font-size: 13px;
    }

    .owner-page .table-responsive {
        width: 100%;
        overflow: visible !important;
    }

    .owner-page .owner-table {
        margin-bottom: 0;
        min-width: 900px;
    }

    .owner-page .owner-table thead th {
        background: #f8f9fc;
        color: #818b9b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .55px;
        text-transform: uppercase;
        padding: 15px 18px;
        border-bottom: 1px solid #edf0f5;
        white-space: nowrap;
    }

    .owner-page .owner-table tbody td {
        padding: 16px 18px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f2f6;
        color: #586477;
        font-size: 13px;
    }

    .owner-page .owner-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .owner-page .owner-table tbody tr:hover {
        background: #fbfcff;
    }

    .owner-page .owner-profile {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 175px;
    }

    .owner-page .owner-avatar {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #edf2ff;
        color: #4169e1;
        font-size: 15px;
        font-weight: 700;
    }

    .owner-page .owner-name {
        font-size: 13px;
        font-weight: 700;
        color: #303d52;
        margin-bottom: 3px;
    }

    .owner-page .owner-id {
        color: #9aa2af;
        font-size: 11px;
    }

    .owner-page .owner-email {
        color: #53647e;
        overflow-wrap: anywhere;
    }

    .owner-page .owner-phone {
        white-space: nowrap;
    }

    .owner-page .owner-address {
        max-width: 220px;
        min-width: 130px;
        white-space: normal;
        line-height: 1.5;
    }

    /* Status labels */
    .owner-page .status-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 20px;
        padding: 6px 11px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .owner-page .status-label::before {
        content: "";
        display: inline-block;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .owner-page .status-label.pending {
        background: #fff5df;
        color: #ad790d;
    }

    .owner-page .status-label.approved {
        background: #e4f8ee;
        color: #168450;
    }

    .owner-page .status-label.rejected {
        background: #ffebeb;
        color: #c63e3e;
    }

    .owner-page .status-label.unknown {
        background: #eef0f3;
        color: #687386;
    }

    /* Accept / Reject buttons */
    .owner-page .status-form {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 195px;
        margin: 0;
    }

    .owner-page .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        height: 34px;
        padding: 0 12px;
        border: 0;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        color: #fff;
        cursor: pointer;
        transition: background .2s ease;
    }

    .owner-page .action-btn:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    .owner-page .accept-btn {
        background: #1b9b61;
    }

    .owner-page .accept-btn:hover {
        background: #158250;
    }

    .owner-page .reject-btn {
        background: #df5252;
    }

    .owner-page .reject-btn:hover {
        background: #c63e3e;
    }

    .owner-page .locked-note {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        color: #98a1af;
    }

    /* Empty state */
    .owner-page .empty-state {
        text-align: center;
        padding: 55px 20px !important;
        color: #98a1af !important;
    }

    .owner-page .empty-state i {
        font-size: 35px;
        display: block;
        margin-bottom: 12px;
    }

    .owner-page .empty-state strong {
        display: block;
        color: #586477;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .owner-page .empty-state span {
        font-size: 12px;
    }

    .owner-page .result-count {
        color: #8b95a5;
        font-size: 12px;
        padding: 14px 22px;
        border-top: 1px solid #edf0f5;
    }

    @media (max-width: 767px) {
        .owner-page .owners-card-header {
            padding: 18px;
        }

        .owner-page .table-tools {
            width: 100%;
        }

        .owner-page .search-box {
            width: 100%;
            min-width: 100%;
        }

        .owner-page .filter-select {
            width: 100%;
        }

        .owner-page .summary-value {
            font-size: 23px;
        }
    }
</style>

<main class="content-body">
    <div class="container-fluid owner-page">

        <div class="page-heading">
            <h3>Manage Messages</h3>
            <p>Review Customer Queries.</p>
        </div>


        <!-- OWNERS TABLE -->
        <div class="owners-card">

            <div class="owners-card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h5>Messages</h5>
                        <small>Owner details and approval management</small>
                    </div>

                    <div class="search-box">
                        <!-- <i class="bi bi-search"></i>
                        <input type="sear   ch" id="ownerSearch" class="form-control"
                            placeholder="Search owners..." autocomplete="off"> -->
                    </div>
                    <div class="table-tools">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table owner-table" id="ownersTable">
                    <thead>
                        <tr>
                            <th>Message id</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $stmt = $admin->ret("SELECT * FROM `contact_messages` WHERE 1");
                        while ($msgs = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        ?>
                            <tr>
                                <td><?php echo $msgs['message_id'] ?></td>
                                <td><?php echo $msgs['name'] ?></td>
                                <td><?php echo $msgs['email'] ?></td>
                                <td><?php echo $msgs['subject'] ?></td>
                                <td><?php echo $msgs['message'] ?></td>
                            </tr>
                        <?php } ?>

                    </tbody>
                </table>

                <div id="noSearchResults" class="empty-state d-none">
                    <i class="bi bi-search"></i>
                    <strong>No matching owners found</strong>
                    <span>Try changing your search or status filter.</span>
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

</body>

</html>