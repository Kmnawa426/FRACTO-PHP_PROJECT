<?php
include "navbar.php";

$o_id = (int)$_SESSION['o_id'];

$result = $admin->ret(
    "SELECT * FROM owner WHERE o_id='$o_id'");

$owner = $result->fetch(PDO::FETCH_ASSOC);

if (!$owner) {
    die("Owner profile not found.");
}
?>

<style>
    :root {
        --fracto-primary: #2563eb;
        --fracto-primary-dark: #1d4ed8;
        --fracto-surface: #ffffff;
        --fracto-bg-subtle: #f8fafc;
        --fracto-border: #e2e8f0;
        --fracto-text-main: #0f172a;
        --fracto-text-muted: #64748b;
    }

    .profile-shell {
        max-width: 1280px;
        margin: 0 auto;
    }

    .profile-card {
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 20px;
        box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.04), 0 4px 10px -2px rgba(15, 23, 42, 0.02);
        background: var(--fracto-surface);
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    /* Mesh-style gradient cover banner */
    .profile-banner {
        height: 125px;
        background: 
            radial-gradient(circle at 15% 20%, rgba(96, 165, 250, 0.45) 0%, transparent 45%),
            radial-gradient(circle at 85% 80%, rgba(99, 102, 241, 0.45) 0%, transparent 50%),
            linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
        position: relative;
    }

    .profile-banner::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.14) 1px, transparent 1px);
        background-size: 16px 16px;
    }

    .profile-avatar-wrapper {
        margin-top: -52px;
        display: flex;
        justify-content: center;
        position: relative;
        z-index: 2;
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        font-size: 36px;
        font-weight: 700;
        letter-spacing: -0.5px;
        border: 5px solid #ffffff;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
        background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
        color: #ffffff;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #10b981;
        display: inline-block;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }

    /* Modern Segmented Pill Tabs */
    .nav-pills-modern {
        background: #f1f5f9;
        padding: 5px;
        border-radius: 14px;
        display: inline-flex;
        gap: 4px;
    }

    .nav-pills-modern .nav-link {
        border-radius: 10px;
        color: var(--fracto-text-muted);
        font-weight: 600;
        font-size: 0.9rem;
        padding: 0.55rem 1.2rem;
        transition: all 0.2s ease;
        border: none;
    }

    .nav-pills-modern .nav-link:hover {
        color: var(--fracto-text-main);
    }

    .nav-pills-modern .nav-link.active {
        background: #ffffff;
        color: var(--fracto-primary);
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }

    /* Input Styling with Icons */
    .form-label-custom {
        font-size: 0.82rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #475569;
        margin-bottom: 0.45rem;
    }

    .input-icon-group {
        position: relative;
    }

    .input-icon-left {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.95rem;
        pointer-events: none;
        transition: color 0.2s ease;
    }

    .textarea-icon-left {
        top: 18px;
        transform: none;
    }

    .form-control-modern {
        border-radius: 12px;
        border: 1.5px solid var(--fracto-border);
        padding: 0.7rem 1rem 0.7rem 2.65rem;
        font-size: 0.95rem;
        color: var(--fracto-text-main);
        background-color: var(--fracto-bg-subtle);
        transition: all 0.2s ease;
    }

    .form-control-modern:focus {
        background-color: #ffffff;
        border-color: var(--fracto-primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }

    .input-icon-group:focus-within .input-icon-left {
        color: var(--fracto-primary);
    }

    .form-control-modern[readonly] {
        background-color: #f1f5f9;
        border-color: #e2e8f0;
        color: #64748b;
        cursor: not-allowed;
    }

    .password-toggle-btn {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #94a3b8;
        padding: 4px 6px;
        cursor: pointer;
        transition: color 0.2s ease;
    }

    .password-toggle-btn:hover {
        color: var(--fracto-text-main);
    }

    .btn-modern {
        border-radius: 12px;
        padding: 0.65rem 1.5rem;
        font-weight: 600;
        font-size: 0.92rem;
        transition: all 0.2s ease;
    }

    .btn-primary-modern {
        background: linear-gradient(135deg, var(--fracto-primary) 0%, var(--fracto-primary-dark) 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }

    .btn-primary-modern:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
    }

    .info-row {
        padding: 0.85rem 1rem;
        border-radius: 12px;
        background: var(--fracto-bg-subtle);
        border: 1px solid #f1f5f9;
        transition: background 0.2s ease;
    }

    .info-row:hover {
        background: #f1f5f9;
    }

    .security-callout {
        background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%);
        border: 1px solid #a7f3d0;
        border-radius: 20px;
    }

    .security-icon-box {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.15);
        flex-shrink: 0;
    }

    .strength-bar-track {
        height: 6px;
        background: #e2e8f0;
        border-radius: 99px;
        overflow: hidden;
    }

    .strength-bar-fill {
        height: 100%;
        width: 0%;
        border-radius: 99px;
        transition: width 0.3s ease, background-color 0.3s ease;
    }

    @media (min-width: 992px) {
        .sticky-sidebar {
            position: sticky;
            top: 90px;
        }
    }
</style>

<main class="content-body">
    <div class="container-fluid py-3 profile-shell">

        <!-- Top Page Header & Tab Navigation -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold mb-1 text-dark" style="letter-spacing: -0.02em;">Manage Profile</h3>
                <p class="text-muted mb-0 small">
                    Manage your personal details, contact info, and Fracto account security.
                </p>
            </div>

            <!-- Segmented Tabs for Clean Focus -->
            <ul class="nav nav-pills-modern" id="profileTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="general-tab" data-bs-toggle="pill" data-bs-target="#general-pane" type="button" role="tab">
                        <i class="fa fa-user-circle me-2"></i>General Info
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="security-tab" data-bs-toggle="pill" data-bs-target="#security-pane" type="button" role="tab">
                        <i class="fa fa-shield-alt me-2"></i>Password & Security
                    </button>
                </li>
            </ul>
        </div>

        <div class="row g-4 align-items-start">

            <!-- Left/Main Column: Tabbed Forms -->
            <div class="col-xl-8 col-lg-7">
                <div class="tab-content" id="profileTabsContent">

                    <!-- TAB 1: Personal Information -->
                    <div class="tab-pane fade show active" id="general-pane" role="tabpanel">
                        <div class="card profile-card">
                            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title fw-bold mb-0 text-dark">Personal Information</h5>
                                    <small class="text-muted">Keep your contact and residential records up to date.</small>
                                </div>
                                <span class="badge bg-light text-muted border px-3 py-2 rounded-pill">
                                    ID #<?php echo htmlspecialchars($owner['o_id']); ?>
                                </span>
                            </div>

                            <div class="card-body p-4">
                                <form action="Controller/manage-profile.php" method="POST">
                                    <div class="row g-4">

                                        <div class="col-md-6">
                                            <label class="form-label-custom">Owner ID</label>
                                            <div class="input-icon-group">
                                                <i class="fa fa-hashtag input-icon-left"></i>
                                                <input type="text"
                                                       class="form-control form-control-modern"
                                                       value="<?php echo htmlspecialchars($owner['o_id']); ?>"
                                                       readonly>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label-custom">Full Name</label>
                                            <div class="input-icon-group">
                                                <i class="fa fa-user input-icon-left"></i>
                                                <input type="text"
                                                       name="o_name"
                                                       class="form-control form-control-modern"
                                                       value="<?php echo htmlspecialchars($owner['o_name']); ?>"
                                                       placeholder="Enter your full name"
                                                       required>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label-custom">Email Address</label>
                                            <div class="input-icon-group">
                                                <i class="fa fa-envelope input-icon-left"></i>
                                                <input type="email"
                                                       name="o_email"
                                                       class="form-control form-control-modern"
                                                       value="<?php echo htmlspecialchars($owner['o_email']); ?>"
                                                       placeholder="Enter your email"
                                                       required>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label-custom">Phone Number</label>
                                            <div class="input-icon-group">
                                                <i class="fa fa-phone input-icon-left"></i>
                                                <input type="tel"
                                                       name="o_phone"
                                                       class="form-control form-control-modern"
                                                       value="<?php echo htmlspecialchars($owner['o_phone']); ?>"
                                                       placeholder="Enter phone number"
                                                       required>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label-custom">Residential Address</label>
                                            <div class="input-icon-group">
                                                <i class="fa fa-map-marker-alt input-icon-left textarea-icon-left"></i>
                                                <textarea name="o_address"
                                                          class="form-control form-control-modern"
                                                          rows="3"
                                                          placeholder="Enter your address"
                                                          required><?php echo htmlspecialchars($owner['o_address']); ?></textarea>
                                            </div>
                                        </div>

                                    </div>

                                    <hr class="my-4 text-muted opacity-25">

                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                        <small class="text-muted">
                                            <i class="fa fa-info-circle me-1"></i> Changes apply immediately across your listings.
                                        </small>
                                        <div class="d-flex gap-2">
                                            <button type="reset" class="btn btn-light btn-modern border text-muted">
                                                Discard
                                            </button>
                                            <button type="submit"
                                                    name="update_profile"
                                                    class="btn btn-primary-modern btn-modern">
                                                <i class="fa fa-check me-1"></i>
                                                Save Changes
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: Change Password -->
                    <div class="tab-pane fade" id="security-pane" role="tabpanel">
                        <div class="card profile-card">
                            <div class="card-header bg-white border-bottom py-3 px-4">
                                <h5 class="card-title fw-bold mb-0 text-dark">Change Password</h5>
                                <small class="text-muted">Keep your Fracto account secure by updating your password regularly.</small>
                            </div>

                            <div class="card-body p-4">
                                <form action="Controller/manage-profile.php"
                                      method="POST"
                                      onsubmit="return validatePasswordForm()">

                                    <div class="row g-4">

                                        <div class="col-12">
                                            <label class="form-label-custom">Current Password</label>
                                            <div class="input-icon-group">
                                                <i class="fa fa-key input-icon-left"></i>
                                                <input type="password"
                                                       name="current_password"
                                                       id="current_password"
                                                       class="form-control form-control-modern pe-5"
                                                       autocomplete="current-password"
                                                       placeholder="Enter current password"
                                                       required>
                                                <button type="button" class="password-toggle-btn" onclick="togglePassword('current_password', this)" aria-label="Toggle password visibility">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label-custom">New Password</label>
                                            <div class="input-icon-group">
                                                <i class="fa fa-lock input-icon-left"></i>
                                                <input type="password"
                                                       name="new_password"
                                                       id="new_password"
                                                       class="form-control form-control-modern pe-5"
                                                       minlength="8"
                                                       autocomplete="new-password"
                                                       placeholder="Minimum 8 characters"
                                                       oninput="checkPasswordStrength(this.value)"
                                                       required>
                                                <button type="button" class="password-toggle-btn" onclick="togglePassword('new_password', this)" aria-label="Toggle password visibility">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            </div>

                                            <!-- Live Strength Indicator -->
                                            <div class="mt-2">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span class="text-muted" style="font-size: 0.75rem;">Password Strength</span>
                                                    <span id="strength-label" class="fw-semibold" style="font-size: 0.75rem; color: #94a3b8;">None</span>
                                                </div>
                                                <div class="strength-bar-track">
                                                    <div id="strength-bar" class="strength-bar-fill"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label-custom">Confirm New Password</label>
                                            <div class="input-icon-group">
                                                <i class="fa fa-check-double input-icon-left"></i>
                                                <input type="password"
                                                       name="confirm_password"
                                                       id="confirm_password"
                                                       class="form-control form-control-modern pe-5"
                                                       minlength="8"
                                                       autocomplete="new-password"
                                                       placeholder="Confirm new password"
                                                       required>
                                                <button type="button" class="password-toggle-btn" onclick="togglePassword('confirm_password', this)" aria-label="Toggle password visibility">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>

                                    </div>

                                    <hr class="my-4 text-muted opacity-25">

                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                        <small class="text-muted">
                                            <i class="fa fa-shield-alt me-1 text-success"></i> Use 8+ characters with numbers & symbols.
                                        </small>
                                        <button type="submit"
                                                name="change_password"
                                                class="btn btn-primary-modern btn-modern">
                                            <i class="fa fa-lock me-1"></i>
                                            Update Password
                                        </button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>


            <!-- Right Column: Sticky Account Overview & Security -->
            <div class="col-xl-4 col-lg-5 sticky-sidebar">

                <!-- Profile Identity Card -->
                <div class="card profile-card">
                    <div class="profile-banner"></div>
                    <div class="card-body text-center pt-0 px-4 pb-4">
                        <div class="profile-avatar-wrapper mb-3">
                            <div class="rounded-circle profile-avatar d-flex align-items-center justify-content-center">
                                <?php echo strtoupper(substr($owner['o_name'], 0, 1)); ?>
                            </div>
                        </div>

                        <h4 class="fw-bold mb-1 text-dark">
                            <?php echo htmlspecialchars($owner['o_name']); ?>
                        </h4>

                        <div class="d-flex justify-content-center align-items-center gap-2 mb-3">
                            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-2 fw-semibold">
                                <i class="fa fa-building me-1"></i> Property Owner
                            </span>
                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2">
                                <span class="status-dot"></span>
                                <?php echo htmlspecialchars(ucfirst($owner['o_status'])); ?>
                            </span>
                        </div>

                        <hr class="my-4 text-muted opacity-25">

                        <div class="text-start d-flex flex-column gap-2">
                            <div class="info-row d-flex justify-content-between align-items-center">
                                <span class="text-muted small"><i class="fa fa-id-badge me-2 text-primary"></i>Account ID</span>
                                <strong class="text-dark">#<?php echo htmlspecialchars($owner['o_id']); ?></strong>
                            </div>

                            <div class="info-row">
                                <div class="text-muted small mb-1"><i class="fa fa-envelope me-2 text-primary"></i>Registered Email</div>
                                <div class="fw-semibold text-dark text-break small">
                                    <?php echo htmlspecialchars($owner['o_email']); ?>
                                </div>
                            </div>

                            <div class="info-row">
                                <div class="text-muted small mb-1"><i class="fa fa-phone me-2 text-primary"></i>Registered Phone</div>
                                <div class="fw-semibold text-dark small">
                                    <?php echo htmlspecialchars($owner['o_phone']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

        </div>
    </div>
</main>

<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

function checkPasswordStrength(password) {
    const bar = document.getElementById('strength-bar');
    const label = document.getElementById('strength-label');
    let score = 0;

    if (password.length >= 8) score++;
    if (/[A-Z]/.test(password) && /[a-z]/.test(password)) score++;
    if (/\d/.test(password)) score++;
    if (/[^A-Za-z0-9]/.test(password)) score++;

    const levels = [
        { width: '0%', color: '#e2e8f0', text: 'None', textColor: '#94a3b8' },
        { width: '25%', color: '#ef4444', text: 'Weak', textColor: '#ef4444' },
        { width: '50%', color: '#f59e0b', text: 'Fair', textColor: '#f59e0b' },
        { width: '75%', color: '#3b82f6', text: 'Good', textColor: '#3b82f6' },
        { width: '100%', color: '#10b981', text: 'Strong', textColor: '#10b981' }
    ];

    const current = password.length === 0 ? levels[0] : levels[Math.max(1, score)];
    bar.style.width = current.width;
    bar.style.backgroundColor = current.color;
    label.textContent = current.text;
    label.style.color = current.textColor;
}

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