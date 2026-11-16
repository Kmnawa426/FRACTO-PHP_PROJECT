<?php
include "navbar.php";

// ---- Variables the page expects (paste your PHP logic here, or include it) ----
$properties = [];   // each item: id, name, location, image, price, details
$locations  = [];   // list of location names for the filter

// property-list-logic.php
// Needs $admin (from navbar.php / your config) to be available.

// Safe output helper
function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Fetch all properties
$stmt = $admin->ret("SELECT * FROM properties");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Build a clean array so the view needs no logic
$properties = [];

foreach ($rows as $row) {
    $properties[] = [
        'id'       => $row['prop_id'],
        'name'     => $row['prop_name'] ?? $row['p_name'] ?? ('Property #' . $row['prop_id']),
        'location' => $row['location'],
        'image'    => 'Controller/' . ltrim($row['prop_image'] ?? '', '/'),
        'price'    => (float)$row['sharePrice'],
        'details'  => $row['prop_details'],
    ];
}

// Unique locations for the filter dropdown
$locations = array_unique(array_column($properties, 'location'));
?>

<style>
    .property-card { border-radius: 14px; overflow: hidden; transition: .25s; }
    .property-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,.1); }
    .property-card-img, .share-modal-image { width: 100%; object-fit: cover; }
    .property-card-img { height: 220px; }
    .share-modal-image { height: 210px; border-radius: 12px; }
    .property-description { color: #777; font-size: 14px; }
    .share-stepper { display: flex; gap: 10px; }
    .share-stepper button, .share-stepper input { height: 42px; border: 1px solid #dee2e6; border-radius: 8px; }
    .share-stepper button { width: 42px; background: #f8f9fa; font-size: 22px; }
    .share-stepper input { width: 85px; text-align: center; font-weight: 600; }
    .investment-summary { background: #f5f7ff; border: 1px solid #e1e6ff; border-radius: 12px; padding: 18px; }
    .total-amount { font-size: 27px; font-weight: 700; color: #3157c8; }
</style>

<main class="content-body">
    <div class="container-fluid">

        <!-- Heading -->
        <div class="mb-3">
            <h3 class="fw-bold">Explore Properties</h3>
            <p class="text-muted">Discover properties and invest in fractional ownership.</p>
        </div>

        <!-- Filter -->
        <div class="row mb-3">
            <div class="col-lg-3 col-md-6">
                <select class="form-select" id="locationFilter">
                    <option value="">All Locations</option>
                    <?php foreach ($locations as $loc) { ?>
                        <option value="<?= e($loc) ?>"><?= e($loc) ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <p class="text-muted">Showing <?= count($properties) ?> Properties</p>

        <!-- Property cards -->
        <div class="row">
            <?php foreach ($properties as $p) { ?>
                <div class="col-xl-4 col-lg-6 mb-4 property-item" data-location="<?= e($p['location']) ?>">
                    <div class="card property-card p-0">

                        <div class="position-relative">
                            <img src="<?= e($p['image']) ?>" class="property-card-img" alt="<?= e($p['name']) ?>">
                            <span class="badge bg-primary position-absolute top-0 start-0 m-3">
                                <i class="fa fa-map-marker-alt me-1"></i><?= e($p['location']) ?>
                            </span>
                        </div>

                        <div class="card-body">
                            <h4 class="fw-bold"><?= e($p['name']) ?></h4>
                            <h3 class="text-primary fw-bold">
                                ₹<?= number_format($p['price'], 2) ?>
                                <small class="fs-6 text-muted">/ Share</small>
                            </h3>
                            <p class="property-description"><?= e($p['details']) ?></p>
                            <hr>

                            <div class="d-flex justify-content-between">
                                <a href="property-details.php?id=<?= e($p['id']) ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fa fa-eye me-1"></i> View
                                </a>

                                <button type="button" class="btn btn-primary btn-sm buy-share-btn"
                                    data-bs-toggle="modal" data-bs-target="#sharemodal"
                                    data-id="<?= e($p['id']) ?>"
                                    data-name="<?= e($p['name']) ?>"
                                    data-location="<?= e($p['location']) ?>"
                                    data-image="<?= e($p['image']) ?>"
                                    data-price="<?= e($p['price']) ?>"
                                    data-details="<?= e($p['details']) ?>">
                                    <i class="fa fa-shopping-cart me-1"></i> Buy Shares
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <?php if (empty($properties)) { ?>
                <div class="col-12"><div class="alert alert-info">No properties available currently.</div></div>
            <?php } ?>
        </div>

    </div>
</main>

<div class="footer">
    <div class="copyright">
        <p>Copyright © Designed &amp; Developed by Fracto <span class="current-year">2026</span></p>
    </div>
</div>

<!-- Purchase modal -->
<div class="modal fade" id="sharemodal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title fw-bold">Purchase Property Shares</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">

                <!-- Selected property -->
                <div class="row mb-4">
                    <div class="col-md-5 mb-3 mb-md-0">
                        <img src="" id="modalImage" class="share-modal-image" alt="Selected Property">
                    </div>
                    <div class="col-md-7">
                        <h4 class="fw-bold" id="modalName"></h4>
                        <p class="text-muted mb-2">
                            <i class="fa fa-map-marker-alt me-1"></i><span id="modalLocation"></span>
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
                    <label class="form-label fw-semibold">Number of Shares</label>
                    <div class="share-stepper mb-4">
                        <button type="button" id="decreaseShares">−</button>
                        <input type="number" id="shareQuantity" name="quantity" value="1" min="1" step="1" required>
                        <button type="button" id="increaseShares">+</button>
                    </div>

                    <!-- Summary -->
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
                            <span class="total-amount">₹<span id="totalInvestment">0.00</span></span>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg" name="reqshare">
                            <i class="fa fa-paper-plane me-2"></i> Submit Investment Request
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
        const $ = id => document.getElementById(id);
        const qty = $('shareQuantity');
        let price = 0;

        const money = n => Number(n).toLocaleString('en-IN', {
            minimumFractionDigits: 2, maximumFractionDigits: 2
        });

        function getQty() {
            return Math.max(1, parseInt(qty.value, 10) || 1);
        }

        function update() {
            const q = getQty();
            $('summaryPrice').textContent = money(price);
            $('summaryQuantity').textContent = q;
            $('totalInvestment').textContent = money(price * q);
        }

        // Fill modal when "Buy Shares" is clicked
        $('sharemodal').addEventListener('show.bs.modal', function (event) {
            const d = event.relatedTarget.dataset;

            $('modalId').value = d.id;
            $('modalName').textContent = d.name;
            $('modalLocation').textContent = d.location;
            $('modalDetails').textContent = d.details;
            $('modalImage').src = d.image;

            price = parseFloat(d.price) || 0;
            $('modalPrice').textContent = money(price);
            $('modalPriceInput').value = price;

            qty.value = 1;
            update();
        });

        // Stepper buttons
        $('increaseShares').onclick = () => { qty.value = getQty() + 1; update(); };
        $('decreaseShares').onclick = () => { qty.value = Math.max(1, getQty() - 1); update(); };
        qty.addEventListener('input', update);

        // Location filter
        $('locationFilter').addEventListener('change', function () {
            document.querySelectorAll('.property-item').forEach(item => {
                item.style.display = (!this.value || item.dataset.location === this.value) ? '' : 'none';
            });
        });
    });
</script>

</body>
</html>
