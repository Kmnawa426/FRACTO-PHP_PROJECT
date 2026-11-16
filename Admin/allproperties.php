
<?php
include "navbar.php";

// Safe output helper
function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Fetch approved properties
$stmt = $admin->ret("SELECT * FROM properties WHERE prop_status='Approved'");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Prepare properties
$properties = [];

foreach ($rows as $row) {
    $properties[] = [
        'id'       => $row['prop_id'],
        'name'     => $row['prop_name'] ?? $row['p_name'] ?? ('Property #' . $row['prop_id']),
        'location' => $row['location'] ?? '',
        'type'     => $row['prop_type'] ?? '',
        'image'    => '../owner/Controller/' . ltrim($row['prop_image'] ?? '', '/'),
        'price'    => (float)($row['sharePrice'] ?? 0),
        'details'  => $row['prop_details'] ?? ''
    ];
}

// Unique locations
$locations = array_unique(array_filter(array_column($properties, 'location')));
sort($locations);

// Unique property types
$propertyTypes = array_unique(array_filter(array_column($properties, 'type')));
sort($propertyTypes);
?>

<style>
    .property-card {
        border-radius: 14px;
        overflow: hidden;
        transition: .25s;
    }

    .property-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0,0,0,.1);
    }

    .property-card-img,
    .share-modal-image {
        width: 100%;
        object-fit: cover;
    }

    .property-card-img {
        height: 220px;
    }

    .share-modal-image {
        height: 210px;
        border-radius: 12px;
    }

    .property-description {
        color: #777;
        font-size: 14px;
    }

    .share-stepper {
        display: flex;
        gap: 10px;
    }

    .share-stepper button,
    .share-stepper input {
        height: 42px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
    }

    .share-stepper button {
        width: 42px;
        background: #f8f9fa;
        font-size: 22px;
    }

    .share-stepper input {
        width: 85px;
        text-align: center;
        font-weight: 600;
    }

    .investment-summary {
        background: #f5f7ff;
        border: 1px solid #e1e6ff;
        border-radius: 12px;
        padding: 18px;
    }

    .total-amount {
        font-size: 27px;
        font-weight: 700;
        color: #3157c8;
    }
</style>

<main class="content-body">
    <div class="container-fluid">

        <!-- Heading -->
        <div class="mb-3">
            <h3 class="fw-bold">Explore Properties</h3>
            <p class="text-muted">
                Discover properties and invest in fractional ownership.
            </p>
        </div>

        <!-- Filters -->
        <div class="row mb-3">

            <!-- Location Filter -->
            <div class="col-lg-3 col-md-6 mb-2">
                <select class="form-select" id="locationFilter">
                    <option value="">All Locations</option>

                    <?php foreach ($locations as $loc) { ?>
                        <option value="<?= e($loc) ?>">
                            <?= e($loc) ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <!-- Property Type Filter -->
            <div class="col-lg-3 col-md-6 mb-2">
                <select class="form-select" id="typeFilter">
                    <option value="">All Property Types</option>

                    <?php foreach ($propertyTypes as $type) { ?>
                        <option value="<?= e($type) ?>">
                            <?= e($type) ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

        </div>

        <!-- Property Count -->
        <p class="text-muted">
            Showing <strong id="propertyCount"><?= count($properties) ?></strong>
            Properties
        </p>

        <!-- Property Cards -->
        <div class="row" id="propertyContainer">

            <?php foreach ($properties as $p) { ?>

                <div class="col-xl-4 col-lg-6 mb-4 property-item"
                     data-location="<?= e($p['location']) ?>"
                     data-type="<?= e($p['type']) ?>">

                    <div class="card property-card p-0">

                        <!-- Image -->
                        <div class="position-relative">

                            <img src="<?= e($p['image']) ?>"
                                 class="property-card-img"
                                 alt="<?= e($p['name']) ?>">

                            <span class="badge bg-primary text-white position-absolute top-0 start-0 m-3">
                                <i class="fa fa-map-marker-alt me-1"></i>
                                <?= e($p['location']) ?>
                            </span>

                        </div>

                        <!-- Details -->
                        <div class="card-body">

                            <h4 class="fw-bold">
                                <?= e($p['name']) ?>
                            </h4>

                            <span class="badge bg-light text-dark mb-2">
                                <?= e($p['type']) ?>
                            </span>

                            <h3 class="text-primary fw-bold">
                                ₹<?= number_format($p['price'], 2) ?>
                                <small class="fs-6 text-muted">/ Share</small>
                            </h3>

                            <p class="property-description">
                                <?= e($p['details']) ?>
                            </p>

                            <hr>

                            <div class="d-flex justify-content-between">

                                <a href="property-details.php?id=<?= e($p['id']) ?>"
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fa fa-eye me-1"></i>
                                    View
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            <?php } ?>

            <!-- No Properties -->
            <?php if (empty($properties)) { ?>

                <div class="col-12">
                    <div class="alert alert-info">
                        No properties available currently.
                    </div>
                </div>

            <?php } ?>

            <!-- No Matching Results -->
            <div class="col-12" id="noResults" style="display:none;">
                <div class="alert alert-info">
                    No properties found for the selected filters.
                </div>
            </div>

        </div>

    </div>
</main>

<!-- Footer -->
<div class="footer">
    <div class="copyright">
        <p>
            Copyright © Designed &amp; Developed by Fracto
            <span class="current-year">2026</span>
        </p>
    </div>
</div>

<!-- Purchase Modal -->
<div class="modal fade" id="sharemodal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title fw-bold">
                    Purchase Property Shares
                </h4>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body p-4">

                <!-- Selected Property -->
                <div class="row mb-4">

                    <div class="col-md-5 mb-3 mb-md-0">
                        <img src=""
                             id="modalImage"
                             class="share-modal-image"
                             alt="Selected Property">
                    </div>

                    <div class="col-md-7">

                        <h4 class="fw-bold" id="modalName"></h4>

                        <p class="text-muted mb-2">
                            <i class="fa fa-map-marker-alt me-1"></i>
                            <span id="modalLocation"></span>
                        </p>

                        <p class="property-description" id="modalDetails"></p>

                        <h5 class="text-primary fw-bold">
                            ₹<span id="modalPrice">0</span>
                            <small class="text-muted fs-6">per share</small>
                        </h5>

                    </div>

                </div>

                <hr>

                <form method="POST" action="Controller/properties.php">

                    <input type="hidden" name="property_id" id="modalId">
                    <input type="hidden" name="share_price" id="modalPriceInput">

                    <!-- Quantity -->
                    <label class="form-label fw-semibold">
                        Number of Shares
                    </label>

                    <div class="share-stepper mb-4">

                        <button type="button" id="decreaseShares">−</button>

                        <input type="number"
                               id="shareQuantity"
                               name="quantity"
                               value="1"
                               min="1"
                               step="1"
                               required>

                        <button type="button" id="increaseShares">+</button>

                    </div>

                    <!-- Investment Summary -->
                    <div class="investment-summary mb-4">

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Price per share</span>
                            <strong>₹<span id="summaryPrice">0.00</span></strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Number of shares</span>
                            <strong id="summaryQuantity">1</strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Total Investment</span>

                            <span class="total-amount">
                                ₹<span id="totalInvestment">0.00</span>
                            </span>
                        </div>

                    </div>

                    <div class="d-grid">
                        <button type="submit"
                                class="btn btn-primary btn-lg"
                                name="reqshare">

                            <i class="fa fa-paper-plane me-2"></i>
                            Submit Investment Request

                        </button>
                    </div>

                    <p class="text-muted text-center mt-3 mb-0"
                       style="font-size:12px;">

                        Your investment request will be subject to approval.

                    </p>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- Scripts -->
<script src="assets/vendor/jquery/dist/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/vendor/%40yaireo/tagify/dist/tagify.js"></script>
<script src="assets/vendor/metismenu/dist/metisMenu.min.js"></script>
<script src="assets/vendor/swiper/js/swiper-bundle.min.js"></script>
<script src="assets/vendor/magnific-popup/magnific-popup.js"></script>
<script src="assets/vendor/nouislider/nouislider.min.js"></script>
<script src="assets/vendor/wnumb/wNumb.js"></script>
<script src="assets/js/dashboard/cms.js"></script>
<script src="assets/vendor/i18n/i18n.js"></script>
<script src="assets/js/translator.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.js"></script>
<script src="assets/js/demo.js"></script>
<script src="assets/js/styleSwitcher.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Get elements
    const locationFilter = document.getElementById('locationFilter');
    const typeFilter = document.getElementById('typeFilter');
    const propertyItems = document.querySelectorAll('.property-item');
    const propertyCount = document.getElementById('propertyCount');
    const noResults = document.getElementById('noResults');

    // Filter properties
    function filterProperties() {

        const selectedLocation = locationFilter.value;
        const selectedType = typeFilter.value;

        let count = 0;

        propertyItems.forEach(function (item) {

            const location = item.dataset.location;
            const type = item.dataset.type;

            const locationMatch =
                selectedLocation === '' || location === selectedLocation;

            const typeMatch =
                selectedType === '' || type === selectedType;

            if (locationMatch && typeMatch) {

                item.style.display = '';
                count++;

            } else {

                item.style.display = 'none';

            }

        });

        // Update count
        propertyCount.textContent = count;

        // Show message when no results
        noResults.style.display = count === 0 ? '' : 'none';
    }

    // Listen for filter changes
    locationFilter.addEventListener('change', filterProperties);
    typeFilter.addEventListener('change', filterProperties);


    // Purchase Modal Logic
    const getElement = id => document.getElementById(id);

    const qty = getElement('shareQuantity');
    const modal = getElement('sharemodal');

    let price = 0;

    const money = function (amount) {

        return Number(amount).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

    };

    function getQty() {

        return Math.max(1, parseInt(qty.value, 10) || 1);

    }

    function update() {

        const quantity = getQty();

        getElement('summaryPrice').textContent = money(price);
        getElement('summaryQuantity').textContent = quantity;
        getElement('totalInvestment').textContent = money(price * quantity);

    }

    // Fill modal when opened
    modal.addEventListener('show.bs.modal', function (event) {

        if (!event.relatedTarget) return;

        const data = event.relatedTarget.dataset;

        getElement('modalId').value = data.id;
        getElement('modalName').textContent = data.name;
        getElement('modalLocation').textContent = data.location;
        getElement('modalDetails').textContent = data.details;
        getElement('modalImage').src = data.image;

        price = parseFloat(data.price) || 0;

        getElement('modalPrice').textContent = money(price);
        getElement('modalPriceInput').value = price;

        qty.value = 1;

        update();

    });

    // Increase shares
    getElement('increaseShares').onclick = function () {

        qty.value = getQty() + 1;
        update();

    };

    // Decrease shares
    getElement('decreaseShares').onclick = function () {

        qty.value = Math.max(1, getQty() - 1);
        update();

    };

    // Manual quantity change
    qty.addEventListener('input', update);

});
</script>

</body>
</html>
