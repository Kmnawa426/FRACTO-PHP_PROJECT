<?php
include "navbar.php";

$i_id = (int)$_SESSION['i_id'];

$result = $admin->ret(
    "SELECT * FROM investor WHERE i_id='$i_id'");

$investor = $result->fetch(PDO::FETCH_ASSOC);

if (!$investor) {
    echo "<script>alert('Investor profile not found.');</script>";
    exit;
}
?>

<style>
    .profile-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.04);
        background: #ffffff;
        overflow: hidden;
    }
    .profile-banner {
        height: 110px;
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
    }
    .profile-avatar-wrapper {
        margin-top: -45px;
        display: flex;
        justify-content: center;
    }
    .profile-avatar {
        width: 90px;
        height: 90px;
        font-size: 34px;
        font-weight: 700;
        border: 4px solid #ffffff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        color: #ffffff;
    }
    .form-label-custom {
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.4rem;
    }
    .form-control-modern {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        padding: 0.65rem 0.95rem;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        background-color: #f8fafc;
    }
    .form-control-modern:focus {
        background-color: #ffffff;
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12);
    }
    .form-control-modern[readonly] {
        background-color: #f1f5f9;
        color: #64748b;
        cursor: not-allowed;
    }
    .btn-modern {
        border-radius: 10px;
        padding: 0.6rem 1.4rem;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.2s ease;
    }
    .info-pill {
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        border-radius: 10px;
        padding: 0.75rem 1rem;
    }
</style>

<main class="content-body">
    <div class="container-fluid py-3">

        <!-- Page Heading -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1 text-dark">Account Settings</h3>
                <p class="text-muted mb-0 small">
                    Manage your personal profile details and contact information.
                </p>
            </div>
        </div>

        <div class="row g-4">

            <!-- Left Column: Profile Overview Card -->
            <div class="col-xl-4 col-lg-5">
                <div class="card profile-card h-100">
                    <div class="profile-banner"></div>
                    <div class="card-body text-center pt-0 px-4 pb-4">
                        <div class="profile-avatar-wrapper mb-3">
                            <div class="rounded-circle profile-avatar d-flex align-items-center justify-content-center">
                                <?php echo strtoupper(substr($investor['i_name'], 0, 1)); ?>
                            </div>
                        </div>

                        <h4 class="fw-bold mb-1 text-dark">
                            <?php echo htmlspecialchars($investor['i_name']); ?>
                        </h4>
                        <div class="mb-3">
                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2 fw-semibold">
                                <i class="fa fa-check-circle me-1"></i> Verified Investor
                            </span>
                        </div>

                        <hr class="my-4 text-muted opacity-25">

                        <div class="text-start d-flex flex-column gap-2">
                            <div class="info-pill d-flex justify-content-between align-items-center">
                                <span class="text-muted small"><i class="fa fa-id-badge me-2 text-primary"></i>Investor ID</span>
                                <span class="fw-semibold text-dark">#<?php echo htmlspecialchars($investor['i_id']); ?></span>
                            </div>
                            <div class="info-pill d-flex justify-content-between align-items-center">
                                <span class="text-muted small"><i class="fa fa-envelope me-2 text-primary"></i>Email</span>
                                <span class="fw-semibold text-dark text-truncate" style="max-width: 180px;">
                                    <?php echo htmlspecialchars($investor['i_email']); ?>
                                </span>
                            </div>
                            <div class="info-pill d-flex justify-content-between align-items-center">
                                <span class="text-muted small"><i class="fa fa-phone me-2 text-primary"></i>Phone</span>
                                <span class="fw-semibold text-dark"><?php echo htmlspecialchars($investor['i_phone']); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Edit Form -->
            <div class="col-xl-8 col-lg-7">
                <div class="card profile-card">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="card-title fw-bold mb-0 text-dark">Personal Information</h5>
                        <small class="text-muted">Update your details below and click save to apply changes.</small>
                    </div>

                    <div class="card-body p-4">
                        <form action="Controller/manage-profile.php" method="POST">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label-custom">Investor ID</label>
                                    <input type="text"
                                           class="form-control form-control-modern"
                                           value="<?php echo htmlspecialchars($investor['i_id']); ?>"
                                           readonly>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-custom">Full Name</label>
                                    <input type="text"
                                           name="i_name"
                                           class="form-control form-control-modern"
                                           placeholder="Enter your full name"
                                           value="<?php echo htmlspecialchars($investor['i_name']); ?>"
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-custom">Email Address</label>
                                    <input type="email"
                                           name="i_email"
                                           class="form-control form-control-modern"
                                           placeholder="Enter your email"
                                           value="<?php echo htmlspecialchars($investor['i_email']); ?>"
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-custom">Phone Number</label>
                                    <input type="tel"
                                           name="i_phone"
                                           class="form-control form-control-modern"
                                           placeholder="Enter your phone number"
                                           value="<?php echo htmlspecialchars($investor['i_phone']); ?>"
                                           required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label-custom">Residential Address</label>
                                    <textarea name="i_address"
                                              class="form-control form-control-modern"
                                              rows="3"
                                              placeholder="Enter your residential address"
                                              required><?php echo htmlspecialchars($investor['i_address']); ?></textarea>
                                </div>

                            </div>

                            <hr class="my-4 text-muted opacity-25">

                            <div class="d-flex justify-content-end gap-2">
                                <button type="reset" class="btn btn-light btn-modern border">
                                    Reset
                                </button>

                                <button type="submit"
                                        name="update_profile"
                                        class="btn btn-primary btn-modern shadow-sm">
                                    <i class="fa fa-save me-1"></i>
                                    Save Changes
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<script>
function validatePasswordForm() {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;

    if (newPassword.length < 8) {
        alert('Password must contain at least 8 characters.');
        return false;
    }

    if (newPassword !== confirmPassword) {
        alert('New password and confirmation do not match.');
        return false;
    }

    return confirm('Are you sure you want to change your password?');
}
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