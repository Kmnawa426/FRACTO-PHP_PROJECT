
<?php
include "navbar.php";

// Get approved properties
$stmt = $admin->ret("SELECT * FROM properties WHERE prop_status='Approved'");
$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Function to safely display text
function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Get unique locations
$locations = [];

foreach ($properties as $p) {
    if (!empty($p['location']) && !in_array($p['location'], $locations)) {
        $locations[] = $p['location'];
    }
}

// Get unique property types
$propertyTypes = [];

foreach ($properties as $p) {
    if (!empty($p['prop_type']) && !in_array($p['prop_type'], $propertyTypes)) {
        $propertyTypes[] = $p['prop_type'];
    }
}
?>

<style>
    .property-card {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        transition: 0.3s;
    }

    .property-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.10);
    }

    .property-card-img {
        width: 100%;
        height: 220px;
        object-fit: cover;
    }

    .property-description {
        color: #777;
        font-size: 14px;
    }

    /* Modal image */
    .share-modal-image {
        width: 100%;
        height: 250px;
        object-fit: contain;
        background: #f5f5f5;
        border-radius: 12px;
    }

    .share-stepper {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .share-stepper button {
        width: 42px;
        height: 42px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background: #f8f9fa;
        font-size: 20px;
    }

    .share-stepper input {
        width: 85px;
        height: 42px;
        text-align: center;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    .investment-summary {
        background: #f5f7ff;
        border: 1px solid #e1e6ff;
        border-radius: 12px;
        padding: 18px;
    }

    .total-amount {
        font-size: 25px;
        font-weight: bold;
        color: #3157c8;
    }
</style>

<main class="content-body mx-auto">
    <div class="container-fluid">

        <!-- Page heading -->
        <div class="mb-4">
            <h3 class="fw-bold">Explore Properties</h3>
            <p class="text-muted">
                Discover properties and invest in fractional ownership.
            </p>
        </div>

        <!-- Property Filters -->
        <div class="row mb-3 g-3">

            <!-- Location Filter -->
            <div class="col-lg-3 col-md-6">
                <select class="form-select" id="locationFilter">
                    <option value="">All Locations</option>

                    <?php foreach ($locations as $location) { ?>
                        <option value="<?= e($location) ?>">
                            <?= e($location) ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <!-- Property Type Filter -->
            <div class="col-lg-3 col-md-6">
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

        <p class="text-muted" id="propertyCount">
            Showing <?= count($properties) ?> Properties
        </p>

        <!-- Property cards -->
        <div class="row" id="propertyContainer">

            <?php foreach ($properties as $p) {

                // Image path
                $image = 'owner/controller/' . ltrim($p['prop_image'] ?? '', '/');

                // Property name
                $name = $p['prop_name'] ?? $p['p_name'] ?? 'Property';

                // Share price
                $price = (float)$p['sharePrice'];
                $totalShares = (int)$p['total_shares'];
                $soldShares = (int)$p['sold_shares'];
                $availableShares = max(0, $totalShares - $soldShares);

            ?>

                <div class="col-xl-4 col-lg-6 mb-4 property-item"
                    data-location="<?= e($p['location']) ?>"
                    data-type="<?= e($p['prop_type']) ?>">

                    <div class="card property-card">

                        <!-- Property image -->
                        <div class="position-relative">

                            <img
                                src="<?= e($image) ?>"
                                class="property-card-img"
                                alt="<?= e($name) ?>"
                                loading="lazy">

                            <span class="badge bg-primary position-absolute top-0 start-0 m-3">
                                <i class="fa fa-map-marker-alt me-1"></i>
                                <?= e($p['location']) ?>
                            </span>

                        </div>

                        <!-- Property information -->
                        <div class="card-body">

                            <h4 class="fw-bold">
                                <?= e($name) ?>
                            </h4>

                            <span class="badge bg-light text-dark mb-2">
                                <?= e($p['prop_type']) ?>
                            </span>

                            <h3 class="text-primary fw-bold">
                                ₹<?= number_format($price, 2) ?>
                                <small class="fs-6 text-muted">/ Share</small>
                            </h3>

                            <p class="property-description">
                                <?= e($p['prop_details']) ?>
                            </p>

                            <hr>

                            <div class="d-flex justify-content-between">

                                <a href="property-details.php?id=<?= (int)$p['prop_id'] ?>"
                                    class="btn btn-outline-primary btn-sm">

                                    <i class="fa fa-eye me-1"></i>
                                    View

                                </a>

                                <!-- Buy shares button -->
                                <?php if ($_SESSION['i_id'] ?? 0) { ?>

                                    <button
                                        type="button"
                                        class="btn btn-primary btn-sm buy-share-btn"

                                        data-bs-toggle="modal"
                                        data-bs-target="#sharemodal"

                                        data-id="<?= (int)$p['prop_id'] ?>"
                                        data-name="<?= e($name) ?>"
                                        data-location="<?= e($p['location']) ?>"
                                        data-image="<?= e($image) ?>"
                                        data-price="<?= e($price) ?>"
                                        data-available="<?= $availableShares ?>"
                                        data-details="<?= e($p['prop_details']) ?>">

                                        <i class="fa fa-shopping-cart me-1"></i>
                                        Buy Shares

                                    </button>

                                <?php } else { ?>

                                    <button
                                        type="button"
                                        class="btn btn-primary btn-sm"
                                        onclick="alert('Please Login to Request Shares')">
                                        Buy Shares
                                    </button>

                                <?php } ?>

                            </div>

                        </div>
                    </div>
                </div>

            <?php } ?>

            <?php if (empty($properties)) { ?>

                <div class="col-12">
                    <div class="alert alert-info">
                        No properties available currently.
                    </div>
                </div>

            <?php } ?>

        </div>
    </div>
</main>


<!-- ================= PURCHASE MODAL ================= -->

<div class="modal fade" id="sharemodal" tabindex="-1">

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

                <!-- Selected property -->
                <div class="row mb-4">

                    <div class="col-md-5 mb-3">

                        <img
                            src=""
                            id="modalImage"
                            class="share-modal-image"
                            alt="Selected property">

                    </div>

                    <div class="col-md-7">

                        <h4 class="fw-bold" id="modalName"></h4>

                        <p class="text-muted">
                            <i class="fa fa-map-marker-alt me-1"></i>
                            <span id="modalLocation"></span>
                        </p>

                        <p class="property-description" id="modalDetails"></p>

                        <h5 class="text-primary fw-bold">
                            ₹<span id="modalPrice">0.00</span>
                            <small class="text-muted">per share</small>
                        </h5>

                    </div>

                </div>

                <hr>

                <!-- Investment form -->
                <form method="POST" action="Controller/properties.php">

                    <input type="hidden" name="property_id" id="modalId">

                    <input type="hidden" name="share_price" id="modalPriceInput">

                    <!-- Number of shares -->
                    <label class="form-label fw-semibold">
                        Number of Shares
                    </label>

                    <div class="share-stepper mb-4">

                        <button type="button" id="decreaseShares">−</button>

                        <input
                            type="number"
                            name="quantity"
                            id="shareQuantity"
                            value="1"
                            min="1"
                            step="1"
                            required
                            class="form-control">

                        <button type="button" id="increaseShares">+</button>

                    </div>

                    <div id="shareError" class="text-danger small mb-3"></div>

                    <!-- Investment summary -->
                    <div class="investment-summary mb-4">

                        <div class="d-flex justify-content-between mb-2">

                            <span class="text-muted">Price per share</span>

                            <strong>₹<span id="summaryPrice">0.00</span></strong>

                        </div>

                        <div class="d-flex justify-content-between mb-2">

                            <span class="text-muted">Available Shares</span>

                            <strong id="modalAvailableShares">0</strong>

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

                    <p class="text-muted text-center mt-3 mb-0" style="font-size:12px;">
                        Your investment request will be subject to approval.
                    </p>

                </form>

            </div>

        </div>

    </div>

</div>


<!-- ================= JAVASCRIPT ================= -->

<script>

const modal = document.getElementById('sharemodal');
const quantity = document.getElementById('shareQuantity');

let sharePrice = 0;
let availableShares = 0;

function money(amount) {
    return Number(amount).toLocaleString('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

// Validate quantity and calculate investment
function updateTotal() {

    let shares = parseInt(quantity.value);
    let error = '';

    if (quantity.value === '' || isNaN(shares)) {
        error = 'Please enter the number of shares.';
    } else if (!Number.isInteger(Number(quantity.value))) {
        error = 'Shares must be a whole number.';
    } else if (shares < 1) {
        error = 'You must purchase at least 1 share.';
    } else if (shares > availableShares) {
        error = 'Only ' + availableShares + ' shares are available.';
    }

    document.getElementById('shareError').textContent = error;

    if (error !== '') {
        document.getElementById('summaryQuantity').textContent = '0';
        document.getElementById('totalInvestment').textContent = '0.00';
        return false;
    }

    document.getElementById('summaryPrice').textContent = money(sharePrice);
    document.getElementById('summaryQuantity').textContent = shares;

    document.getElementById('totalInvestment').textContent =
        money(sharePrice * shares);

    return true;
}

// Open modal and load selected property
modal.addEventListener('show.bs.modal', function(event) {

    let property = event.relatedTarget.dataset;

    document.getElementById('modalId').value = property.id;
    document.getElementById('modalName').textContent = property.name;
    document.getElementById('modalLocation').textContent = property.location;
    document.getElementById('modalDetails').textContent = property.details;
    document.getElementById('modalImage').src = property.image;

    sharePrice = parseFloat(property.price) || 0;
    availableShares = parseInt(property.available) || 0;

    document.getElementById('modalPrice').textContent = money(sharePrice);
    document.getElementById('modalPriceInput').value = sharePrice;
    document.getElementById('modalAvailableShares').textContent = availableShares;

    quantity.value = 1;

    updateTotal();

    // Disable purchase if no shares are available
    document.querySelector('#sharemodal button[name="reqshare"]').disabled =
        availableShares <= 0 || sharePrice <= 0;

});

// Increase shares
document.getElementById('increaseShares').addEventListener('click', function() {

    let shares = parseInt(quantity.value) || 0;

    if (shares < availableShares) {
        quantity.value = shares + 1;
    }

    updateTotal();

});

// Decrease shares
document.getElementById('decreaseShares').addEventListener('click', function() {

    let shares = parseInt(quantity.value) || 1;

    quantity.value = Math.max(1, shares - 1);

    updateTotal();

});

// Validate when user types
quantity.addEventListener('input', updateTotal);

// Prevent invalid form submission
document.querySelector('#sharemodal form').addEventListener('submit', function(event) {

    if (!updateTotal()) {
        event.preventDefault();
        quantity.focus();
    }

});


// ================= PROPERTY FILTERS =================

// Location Filter
const locationFilter = document.getElementById('locationFilter');

// Property Type Filter
const typeFilter = document.getElementById('typeFilter');

// Filter properties
function filterProperties() {

    let selectedLocation = locationFilter.value;
    let selectedType = typeFilter.value;

    let visibleCount = 0;

    document.querySelectorAll('.property-item').forEach(function(card) {

        let propertyLocation = card.dataset.location;
        let propertyType = card.dataset.type;

        let locationMatch =
            selectedLocation === '' || propertyLocation === selectedLocation;

        let typeMatch =
            selectedType === '' || propertyType === selectedType;

        if (locationMatch && typeMatch) {

            card.style.display = '';
            visibleCount++;

        } else {

            card.style.display = 'none';

        }

    });

    document.getElementById('propertyCount').textContent =
        'Showing ' + visibleCount + ' Properties';

}

// Apply filters
locationFilter.addEventListener('change', filterProperties);
typeFilter.addEventListener('change', filterProperties);

</script>

<?php include "footer.php"; ?>
