<?php

include "navbar.php";



$h = function ($value) {

    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
};



// --------------------------------------------------

// FETCH PROPERTIES WITH OWNER DETAILS

// --------------------------------------------------



$stmt = $admin->ret("
    SELECT
        p.*,
        o.o_name,
        o.o_email,
        o.o_phone,
        o.o_address
    FROM properties p
    INNER JOIN owner o ON p.o_id = o.o_id

    ORDER BY
        CASE
            WHEN LOWER(TRIM(p.prop_status)) IN ('pending', 'pendning') THEN 0
            WHEN LOWER(TRIM(p.prop_status)) = 'approved' THEN 1
            WHEN LOWER(TRIM(p.prop_status)) = 'rejected' THEN 2
            ELSE 3
        END,
        p.created_date DESC
");


$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);



// --------------------------------------------------

// GET UNIQUE LOCATIONS

// --------------------------------------------------



$locations = [];



foreach ($properties as $prop) {

    $location = trim($prop['location'] ?? '');



    if ($location !== '') {

        $locations[] = $location;
    }
}



$locations = array_unique($locations);

sort($locations);



// --------------------------------------------------

// PROPERTY SUMMARY

// --------------------------------------------------



$countStmt = $admin->ret("

    SELECT

        COUNT(*) AS total,



        SUM(

            CASE

                WHEN LOWER(TRIM(prop_status)) IN ('pending', 'pendning')

                THEN 1 ELSE 0

            END

        ) AS pending,



        SUM(

            CASE

                WHEN LOWER(TRIM(prop_status)) = 'approved'

                THEN 1 ELSE 0

            END

        ) AS approved,



        SUM(

            CASE

                WHEN LOWER(TRIM(prop_status)) = 'rejected'

                THEN 1 ELSE 0

            END

        ) AS rejected



    FROM properties

");



$counts = $countStmt->fetch(PDO::FETCH_ASSOC);



// --------------------------------------------------

// Property image path is built inside the property loop.

?>



<main class="content-body">



    <div class="container-fluid">



        <!-- PAGE HEADER -->

        <div class="page-title mb-4">



            <div>

                <h1>Manage Properties</h1>



                <p class="text-muted mb-0">

                    Review, verify and manage submitted properties.

                </p>

            </div>



        </div>





        <!-- PROPERTY SUMMARY CARDS -->



        <div class="row">



            <div class="col-xl-3 col-md-6">



                <div class="card">



                    <div class="card-body d-flex justify-content-between align-items-center">



                        <div>

                            <p class="text-muted mb-1">Total Properties</p>

                            <h3><?= (int)$counts['total'] ?></h3>

                        </div>



                        <div class="rounded-circle bg-primary text-white p-3">

                            <i class="fa fa-building fa-lg"></i>

                        </div>



                    </div>



                </div>



            </div>





            <div class="col-xl-3 col-md-6">



                <div class="card">



                    <div class="card-body d-flex justify-content-between align-items-center">



                        <div>

                            <p class="text-muted mb-1">Pending</p>

                            <h3 class="text-warning">

                                <?= (int)$counts['pending'] ?>

                            </h3>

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

                            <p class="text-muted mb-1">Approved</p>

                            <h3 class="text-success">

                                <?= (int)$counts['approved'] ?>

                            </h3>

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

                            <p class="text-muted mb-1">Rejected</p>

                            <h3 class="text-danger">

                                <?= (int)$counts['rejected'] ?>

                            </h3>

                        </div>



                        <div class="rounded-circle bg-danger text-white p-3">

                            <i class="fa fa-times-circle fa-lg"></i>

                        </div>



                    </div>



                </div>



            </div>



        </div>





        <!-- PROPERTY TABLE -->



        <div class="row">



            <div class="col-12">



                <div class="card">



                    <!-- CARD HEADER -->



                    <div class="card-header d-block">



                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">



                            <div>

                                <h4 class="card-title mb-1">

                                    Property Listings

                                </h4>



                                <small class="text-muted">

                                    Verify property information before approval.

                                </small>

                            </div>



                            <a href="allproperties.php" class="btn btn-info btn-sm">

                                <i class="fa fa-list me-1"></i>

                                View All Properties

                            </a>



                        </div>





                        <!-- FILTERS -->



                        <div class="row g-3 mt-3">



                            <div class="col-lg-4 col-md-6">



                                <input

                                    type="text"

                                    id="searchProperty"

                                    class="form-control"

                                    placeholder="Search property, owner or location...">



                            </div>





                            <div class="col-lg-3 col-md-6">



                                <select id="statusFilter" class="form-control">



                                    <option value="all">All Status</option>

                                    <option value="pending">Pending</option>

                                    <option value="approved">Approved</option>

                                    <option value="rejected">Rejected</option>



                                </select>



                            </div>





                            <div class="col-lg-3 col-md-6">



                                <select id="locationFilter" class="form-control">



                                    <option value="all">All Locations</option>



                                    <?php foreach ($locations as $loc) { ?>



                                        <option value="<?= $h($loc) ?>">

                                            <?= $h($loc) ?>

                                        </option>



                                    <?php } ?>



                                </select>



                            </div>



                            <div class="col-lg-2 col-md-6">



                                <button

                                    type="button"

                                    class="btn btn-light w-100"

                                    onclick="resetFilters()">



                                    <i class="fa fa-refresh me-1"></i>

                                    Reset



                                </button>



                            </div>



                        </div>



                    </div>





                    <!-- CARD BODY -->



                    <div class="card-body">



                        <div class="table-responsive">



                            <table

                                class="table table-hover align-middle"

                                id="propertyTable">



                                <thead>



                                    <tr>

                                        <th>Sl No.</th>

                                        <th>Property</th>

                                        <th>Owner</th>

                                        <th>Location</th>

                                        <th>Share Price</th>

                                        <th>Available Shares</th>

                                        <th>Status</th>

                                        <th>View</th>

                                        <th>Action</th>

                                    </tr>



                                </thead>





                                <tbody>



                                    <?php if (count($properties) > 0) { ?>



                                        <?php $i = 1; ?>



                                        <?php foreach ($properties as $prop) { ?>



                                            <?php



                                            $id = (int)$prop['prop_id'];



                                            $status = strtolower(

                                                trim($prop['prop_status'] ?? 'pending')

                                            );



                                            if (in_array($status, ['pending', 'pendning'])) {

                                                $status = 'pending';
                                            }



                                            $totalShares = (int)($prop['total_shares'] ?? 0);

                                            $soldShares = (int)($prop['sold_shares'] ?? 0);



                                            $availableShares = max(

                                                0,

                                                $totalShares - $soldShares

                                            );



                                            $imageUrl = '../owner/controller/' . ($prop['prop_image'] ?? '');



                                            $propertyName = $prop['prop_name'] ?? 'Unnamed Property';

                                            $imageUrl = '../owner/controller/' . ($prop['prop_image'] ?? '');



                                            ?>





                                            <tr

                                                class="property-row"

                                                data-status="<?= $h($status) ?>"

                                                data-location="<?= $h(strtolower(trim($prop['location'] ?? ''))) ?>">



                                                <!-- SERIAL NUMBER -->



                                                <td>

                                                    <?= $i++ ?>

                                                </td>





                                                <!-- PROPERTY DETAILS -->



                                                <td>



                                                    <div class="d-flex align-items-center gap-3">



                                                        <img

                                                            src="<?= $h($imageUrl) ?>"

                                                            onerror="this.onerror=null;this.src='assets/images/no-image.png';"

                                                            style="width:65px;height:55px;object-fit:cover;border-radius:8px;"

                                                            alt="Property">



                                                        <div>



                                                            <h6 class="mb-1">

                                                                <?= $h($propertyName) ?>

                                                            </h6>



                                                            <small class="text-muted">

                                                                ID: #<?= $id ?>

                                                            </small>



                                                        </div>



                                                    </div>



                                                </td>





                                                <!-- OWNER -->



                                                <td>



                                                    <strong>

                                                        <?= $h($prop['o_name']) ?>

                                                    </strong>



                                                    <br>



                                                    <small class="text-muted">

                                                        <?= $h($prop['o_email']) ?>

                                                    </small>



                                                </td>





                                                <!-- LOCATION -->



                                                <td>

                                                    <?= $h($prop['location']) ?>

                                                </td>





                                                <!-- SHARE PRICE -->



                                                <td>



                                                    <strong>

                                                        ₹<?= number_format(

                                                                (float)$prop['sharePrice'],

                                                                2

                                                            ) ?>

                                                    </strong>



                                                </td>





                                                <!-- AVAILABLE SHARES -->



                                                <td>



                                                    <?= number_format($availableShares) ?>



                                                    <small class="text-muted">

                                                        / <?= number_format($totalShares) ?>

                                                    </small>



                                                </td>





                                                <!-- STATUS -->



                                                <td>



                                                    <?php if ($status === 'approved') { ?>



                                                        <span class="badge badge-success light">

                                                            Approved

                                                        </span>



                                                    <?php } elseif ($status === 'rejected') { ?>



                                                        <span class="badge badge-danger light">

                                                            Rejected

                                                        </span>



                                                    <?php } else { ?>



                                                        <span class="badge badge-warning light">

                                                            Pending

                                                        </span>



                                                    <?php } ?>



                                                </td>





                                                <!-- VIEW BUTTON -->



                                                <td>



                                                    <button

                                                        type="button"

                                                        class="btn btn-info btn-sm view-property-btn"



                                                        data-bs-toggle="modal"

                                                        data-bs-target="#propertyDetailsModal"



                                                        data-id="<?= $id ?>"

                                                        data-name="<?= $h($propertyName) ?>"

                                                        data-details="<?= $h($prop['prop_details'] ?? '') ?>"

                                                        data-image="<?= $h($imageUrl) ?>"

                                                        data-location="<?= $h($prop['location'] ?? '') ?>"

                                                        data-type="<?= $h($prop['prop_type'] ?? '') ?>"

                                                        data-price="<?= $h($prop['sharePrice'] ?? 0) ?>"

                                                        data-total="<?= $totalShares ?>"

                                                        data-sold="<?= $soldShares ?>"

                                                        data-owner="<?= $h($prop['o_name'] ?? '') ?>"

                                                        data-email="<?= $h($prop['o_email'] ?? '') ?>"

                                                        data-phone="<?= $h($prop['o_phone'] ?? '') ?>"

                                                        data-address="<?= $h($prop['o_address'] ?? '') ?>"

                                                        data-date="<?= $h($prop['created_date'] ?? '') ?>"

                                                        data-status="<?= $h($prop['prop_status'] ?? '') ?>">



                                                        <i class="fa fa-eye"></i>



                                                    </button>



                                                </td>





                                                <!-- ACTION -->



                                                <td>



                                                    <?php if ($status === 'approved') { ?>



                                                        <span class="badge badge-success light">

                                                            <i class="fa fa-check me-1"></i>

                                                            No Action

                                                        </span>



                                                    <?php } elseif ($status === 'rejected') { ?>



                                                        <span class="badge badge-danger light">

                                                            <i class="fa fa-times me-1"></i>

                                                            Rejected

                                                        </span>



                                                    <?php } else { ?>



                                                        <form

                                                            action="Controller/properties.php"

                                                            method="POST"

                                                            class="status-update-form">



                                                            <input

                                                                type="hidden"

                                                                name="prop_id"

                                                                value="<?= $id ?>">



                                                            <input

                                                                type="hidden"

                                                                name="update_property_status"

                                                                value="1">



                                                            <select

                                                                name="prop_status"

                                                                class="form-control form-control-sm"

                                                                onchange="confirmStatusUpdate(this)"

                                                                style="min-width:110px;">



                                                                <option value="" selected disabled>

                                                                    Update

                                                                </option>



                                                                <option value="Approved">

                                                                    Approve

                                                                </option>



                                                                <option value="Rejected">

                                                                    Reject

                                                                </option>



                                                            </select>



                                                        </form>



                                                    <?php } ?>



                                                </td>



                                            </tr>



                                        <?php } ?>



                                    <?php } else { ?>



                                        <tr>



                                            <td colspan="9" class="text-center py-5">



                                                <i class="fa fa-building fa-3x text-muted mb-3"></i>



                                                <h5>No Properties Found</h5>



                                                <p class="text-muted mb-0">

                                                    No property listings have been submitted yet.

                                                </p>



                                            </td>



                                        </tr>



                                    <?php } ?>



                                </tbody>



                            </table>



                        </div>





                        <!-- NO SEARCH RESULTS -->



                        <div

                            id="noResults"

                            class="text-center text-muted py-4"

                            style="display:none;">



                            <i class="fa fa-search fa-2x mb-2"></i>



                            <p>No matching properties found.</p>



                        </div>



                    </div>



                </div>



            </div>



        </div>



    </div>



</main>





<!-- ==================================================

     PROPERTY DETAILS MODAL

\================================================== -->



<div

    class="modal fade"

    id="propertyDetailsModal"

    tabindex="-1"

    aria-hidden="true">



    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">



        <div class="modal-content">



            <div class="modal-header">



                <h5 class="modal-title">



                    <i class="fa fa-building text-primary me-2"></i>



                    Property Details



                </h5>



                <button

                    type="button"

                    class="btn-close"

                    data-bs-dismiss="modal">

                </button>



            </div>





            <div class="modal-body">



                <div class="row g-4">





                    <!-- LEFT SIDE -->



                    <div class="col-lg-5">



                        <img
                            id="detail_image"
                            src="assets/images/no-image.png"
                            alt="Property image"
                            onerror="this.onerror=null;this.src='assets/images/no-image.png';"
                            style="width:100%;height:320px;object-fit:cover;border-radius:10px;">

                        <h4 class=" mt-3 mb-2" id="detail_name"></h4>



                        <p class="text-muted">



                            <i class="fa fa-map-marker me-2"></i>



                            <span id="detail_location"></span>



                        </p>



                        <span class="badge badge-info" id="detail_type"></span>



                        <span class="badge badge-warning" id="detail_status"></span>



                    </div>





                    <!-- RIGHT SIDE -->



                    <div class="col-lg-7">



                        <h5 class="mb-3">

                            Property Information

                        </h5>



                        <p class="text-muted" id="detail_description"></p>





                        <div class="row">



                            <div class="col-md-6 mb-3">



                                <small class="text-muted">Share Price</small>



                                <h5 id="detail_price"></h5>



                            </div>





                            <div class="col-md-6 mb-3">



                                <small class="text-muted">Total Shares</small>



                                <h5 id="detail_total"></h5>



                            </div>





                            <div class="col-md-6 mb-3">



                                <small class="text-muted">Sold Shares</small>



                                <h5 id="detail_sold"></h5>



                            </div>





                            <div class="col-md-6 mb-3">



                                <small class="text-muted">Available Shares</small>



                                <h5 id="detail_available"></h5>



                            </div>





                            <div class="col-md-6 mb-3">



                                <small class="text-muted">Submitted Date</small>



                                <h6 id="detail_date"></h6>



                            </div>



                        </div>





                        <hr>





                        <h5 class="mb-3">

                            Owner Information

                        </h5>





                        <div class="row">



                            <div class="col-md-6 mb-3">



                                <small class="text-muted">Owner Name</small>



                                <h6 id="detail_owner"></h6>



                            </div>





                            <div class="col-md-6 mb-3">



                                <small class="text-muted">Email</small>



                                <h6 id="detail_email"></h6>



                            </div>





                            <div class="col-md-6 mb-3">



                                <small class="text-muted">Phone</small>



                                <h6 id="detail_phone"></h6>



                            </div>





                            <div class="col-md-6 mb-3">



                                <small class="text-muted">Address</small>



                                <h6 id="detail_address"></h6>



                            </div>



                        </div>



                    </div>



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





<!-- ==================================================

     FOOTER

\================================================== -->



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





<!-- ==================================================

     SCRIPTS

\================================================== -->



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
    // ==================================================

    // PROPERTY DETAILS MODAL

    // ==================================================



    document.getElementById('propertyDetailsModal')

        .addEventListener('show.bs.modal', function(event) {



            const button = event.relatedTarget;



            if (!button) return;



            const data = button.dataset;



            const setText = (id, value) => {

                document.getElementById(id).textContent = value || 'N/A';

            };



            const propertyImage = document.getElementById('detail_image');



            propertyImage.src = data.image || 'assets/images/no-image.png';



            setText('detail_name', data.name);

            setText('detail_location', data.location);

            setText('detail_type', data.type);

            setText('detail_status', data.status);

            setText('detail_description', data.details);



            setText(

                'detail_price',

                '₹' + Number(data.price || 0).toLocaleString('en-IN')

            );



            setText(

                'detail_total',

                Number(data.total || 0).toLocaleString('en-IN')

            );



            setText(

                'detail_sold',

                Number(data.sold || 0).toLocaleString('en-IN')

            );



            setText(

                'detail_available',

                Math.max(

                    0,

                    Number(data.total || 0) - Number(data.sold || 0)

                ).toLocaleString('en-IN')

            );



            setText('detail_date', data.date);

            setText('detail_owner', data.owner);

            setText('detail_email', data.email);

            setText('detail_phone', data.phone);

            setText('detail_address', data.address);



        });





    // ==================================================

    // SEARCH + STATUS + LOCATION FILTER

    // ==================================================



    function filterProperties() {



        const search = document

            .getElementById('searchProperty')

            .value

            .toLowerCase()

            .trim();



        const statusFilter = document

            .getElementById('statusFilter')

            .value

            .toLowerCase();



        const locationFilter = document

            .getElementById('locationFilter')

            .value

            .toLowerCase();



        const rows = document.querySelectorAll('.property-row');



        let visible = 0;



        rows.forEach(row => {



            const rowText = row.innerText.toLowerCase();



            const rowStatus = row.dataset.status;



            const rowLocation = row.dataset.location;



            const matchesSearch = rowText.includes(search);



            const matchesStatus =

                statusFilter === 'all' || rowStatus === statusFilter;



            const matchesLocation =

                locationFilter === 'all' || rowLocation === locationFilter;



            if (matchesSearch && matchesStatus && matchesLocation) {



                row.style.display = '';

                visible++;



            } else {



                row.style.display = 'none';



            }



        });



        const noResults = document.getElementById('noResults');



        noResults.style.display = visible === 0 ? 'block' : 'none';



    }





    // SEARCH EVENT



    document.getElementById('searchProperty')

        .addEventListener('input', filterProperties);





    // STATUS EVENT



    document.getElementById('statusFilter')

        .addEventListener('change', filterProperties);





    // LOCATION EVENT



    document.getElementById('locationFilter')

        .addEventListener('change', filterProperties);





    // RESET FILTERS



    function resetFilters() {



        document.getElementById('searchProperty').value = '';



        document.getElementById('statusFilter').value = 'all';



        document.getElementById('locationFilter').value = 'all';



        filterProperties();



    }





    // ==================================================

    // APPROVE / REJECT CONFIRMATION

    // ==================================================



    function confirmStatusUpdate(select) {



        const selectedStatus = select.value;



        if (!selectedStatus) return;



        const form = select.closest('form');



        let message = '';



        if (selectedStatus === 'Approved') {



            message = 'Are you sure you want to approve this property?';



        } else if (selectedStatus === 'Rejected') {



            message = 'Are you sure you want to reject this property?';



        }



        if (confirm(message)) {



            form.submit();



        } else {



            select.value = '';



        }



    }
</script>



</body>



</html>