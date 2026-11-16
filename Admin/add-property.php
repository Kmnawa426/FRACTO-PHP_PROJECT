<?php
include "navbar.php";
?>

<!-- Start - Content body -->
<main class="content-body">
    <div class="container-fluid">

        <!-- Page Title & Breadcrumb -->
        <div class="page-title">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li>
                        <h1>Add Property</h1>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="index.php">
                            <i class="bi bi-house-door me-1"></i>
                            Home
                        </a>
                    </li>
                    <li class="breadcrumb-item active">
                        Add Property
                    </li>
                </ol>
            </nav>
        </div>

        <div class="row">

            <div class="col-12">

                <div class="card">

                    <div class="card-header">
                        <div>
                            <h4 class="card-title mb-1">Property Information</h4>
                            <p class="text-muted mb-0 fs-13">
                                Add your property details and make it available for fractional investment.
                            </p>
                        </div>
                    </div>

                    <div class="card-body">

                        <form id="propertyForm" method="POST" action="Controller/properties.php" enctype="multipart/form-data">

                            <!-- Basic Property Information -->
                            <h5 class="mb-3">
                                <i class="bi bi-building text-primary me-2"></i>
                                Basic Information
                            </h5>

                            <div class="row">

                                <!-- Property Name -->
                                <div class="mb-3 col-lg-6 col-md-6">
                                    <label class="form-label fs-14">
                                        Property Name <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        name="prop_name"
                                        placeholder="Enter property name"
                                        required>
                                </div>

                                <!-- Total Shares -->
                                <div class="mb-3 col-lg-3 col-md-6">
                                    <label class="form-label fs-14">
                                        Total Shares <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        name="total_shares"
                                        type="number"
                                        class="form-control"
                                        placeholder="e.g. 1000"
                                        min="1"
                                        required>
                                </div>
                                <!-- Price per Shares -->
                                <div class="mb-3 col-lg-3 col-md-6">
                                    <label class="form-label fs-14">
                                        Price Per Share <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        name="sharePrice"
                                        type="number"
                                        class="form-control"
                                        placeholder="e.g. 1000"
                                        min="1"
                                        required>
                                </div>
                                <!-- property location -->
                                <div class="mb-3 col-lg-3 col-md-6">
                                    <label class="form-label fs-14">
                                      Property located in <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        name="location"
                                        type="text"
                                        class="form-control"
                                        placeholder="Mumbai/Bangalore.."
                                        min="1"
                                        required>
                                </div>
                                <!-- Property Type  -->
                                <div class="mb-3 col-lg-3 col-md-6">
                                    <label class="form-label fs-14">
                                        Property Type <span class="text-danger">*</span>
                                    </label>
                                    <select
                                        name="prop_type"
                                        class="form-control"
                                        required>
                                        <option value="" disabled selected>Select Property Type</option>
                                        <option value="Wide Area">Wide Area</option>
                                        <option value="Commercial">Commercial</option>
                                        <option value="Building">Building</option>
                                        <option value="Residential">Residential</option>
                                    </select>
                                </div>


                                <!-- Description -->
                                <div class="mb-4 col-12">
                                    <label class="form-label fs-14">
                                        Property Description <span class="text-danger">*</span>
                                    </label>
                                    <textarea
                                        class="form-control"
                                        rows="5"
                                        name="prop_details"
                                        placeholder="Describe your property, facilities, features and other important details..."
                                        required></textarea>
                                    <small class="text-muted">
                                        Provide detailed information to help investors understand your property.
                                    </small>
                                </div>

                            </div>

                            <hr class="my-4">

                            <!-- Property Image -->
                            <h5 class="mb-3">
                                <i class="bi bi-images text-primary me-2"></i>
                                Property Media
                            </h5>

                            <div class="mb-4">

                                <label class="form-label fs-14">
                                    Property Image <span class="text-danger">*</span>
                                </label>

                                <div
                                    class="border rounded-3 p-4 text-center"
                                    style="border-style:dashed !important; background:#fafbff; cursor:pointer;"
                                    onclick="document.getElementById('propertyImage').click()"
                                    id="uploadArea">

                                    <div id="uploadContent">
                                        <i class="fas fa-cloud-upload-alt text-primary"
                                            style="font-size:40px;"></i>

                                        <h6 class="mt-3 mb-1">
                                            Drop your property image here or click to upload
                                        </h6>

                                        <p class="text-muted fs-13 mb-0">
                                            Supported formats: JPG, JPEG, PNG, WEBP
                                        </p>
                                    </div>

                                    <input
                                        type="file"
                                        id="propertyImage"
                                        name="prop_image"
                                        class="d-none"
                                        accept="image/jpeg,image/png,image/webp"
                                        required>

                                    <div id="previewContainer" class="d-none mt-3">
                                        <img
                                            id="imagePreview"
                                            src=""
                                            class="img-fluid rounded"
                                            style="max-height:250px; object-fit:cover;">
                                        <p class="text-success mt-2 mb-0 fs-13">
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            Image selected successfully
                                        </p>
                                    </div>

                                </div>

                                <small class="text-muted">
                                    Upload a clear image that represents your property.
                                </small>

                            </div>

                            <hr class="my-4">

                            <!-- Approval Information -->
                            <div class="alert alert-info d-flex align-items-start mb-4">

                                <i class="bi bi-info-circle-fill fs-4 me-3"></i>

                                <div>
                                    <h6 class="mb-1">Property Approval Process</h6>
                                    <p class="mb-0 fs-13">
                                        After submission, the property will be reviewed by the
                                        Fracto administration team. It will become available
                                        to investors after approval.
                                    </p>
                                </div>

                            </div>

                            <!-- Buttons -->
                            <div class="d-flex flex-wrap justify-content-end gap-2">

                                <button
                                    type="reset"
                                    class="btn btn-light">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                                    Reset
                                </button>

                                <button
                                    type="submit"
                                    name="addprop"
                                    class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Add Property
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</main>
<!-- End - Content body -->


<!-- Footer -->
<div class="footer">
    <div class="copyright">
        <p>
            Copyright © Fracto
            <span class="current-year">2026</span>
            All Rights Reserved.
        </p>
    </div>
</div>
<!-- End - Footer -->


<!-- Image Preview & UI Interaction -->
<script>
    const propertyImage = document.getElementById("propertyImage");
    const imagePreview = document.getElementById("imagePreview");
    const previewContainer = document.getElementById("previewContainer");
    const uploadContent = document.getElementById("uploadContent");
    const propertyForm = document.getElementById("propertyForm");

    propertyImage.addEventListener("change", function() {

        const file = this.files[0];

        if (file) {

            if (!file.type.startsWith("image/")) {
                alert("Please select a valid image.");
                this.value = "";
                return;
            }

            imagePreview.src = URL.createObjectURL(file);

            previewContainer.classList.remove("d-none");
            uploadContent.classList.add("d-none");

        }

    });
</script>


<!-- Fracto Template Scripts -->
<script src="assets/vendor/jquery/dist/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/vendor/@yaireo/tagify/dist/tagify.js"></script>
<script src="assets/vendor/metismenu/dist/metisMenu.min.js"></script>

<script src="assets/vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
<script src="assets/vendor/dropzone/dist/dropzone.js"></script>

<script src="assets/vendor/i18n/i18n.js"></script>
<script src="assets/js/translator.js"></script>

<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.js"></script>

<script src="assets/js/demo.js"></script>
<script src="assets/js/styleSwitcher.js"></script>

</body>

</html>