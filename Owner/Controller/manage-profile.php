
<?php
include_once dirname(__DIR__, 2) . "/config.php";

$admin = new Admin();

if (!isset($_SESSION['o_id'])) {
    echo "<script>
        alert('Please login to continue.');
        window.location.href='../login.php';
    </script>";
    exit;
}

$o_id = (int)$_SESSION['o_id'];

// UPDATE PERSONAL INFORMATION
if (isset($_POST['update_profile'])) {

    $name = trim($_POST['o_name'] ?? '');
    $email = trim($_POST['o_email'] ?? '');
    $phone = trim($_POST['o_phone'] ?? '');
    $address = trim($_POST['o_address'] ?? '');

    if ($name === '' || $email === '' || $phone === '' || $address === '') {
        echo "<script>
            alert('Please fill in all fields.');
            window.history.back();
        </script>";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>
            alert('Please enter a valid email address.');
            window.history.back();
        </script>";
        exit;
    }

    if (!preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) {
        echo "<script>
            alert('Please enter a valid phone number.');
            window.history.back();
        </script>";
        exit;
    }

    $safeEmail = addslashes($email);

    $duplicate = $admin->ret(
        "SELECT o_id FROM owner
         WHERE o_email='$safeEmail' AND o_id!='$o_id'");

    if ($duplicate && $duplicate->rowCount() > 0) {
        echo "<script>
            alert('Email address already exists.');
            window.history.back();
        </script>";
        exit;
    }

    $name = addslashes($name);
    $email = addslashes($email);
    $phone = addslashes($phone);
    $address = addslashes($address);

    $stmt = $admin->cud(
        "UPDATE owner SET
            o_name='$name',
            o_email='$email',
            o_phone='$phone',
            o_address='$address'
         WHERE o_id='$o_id'",
        ""
    );

    if ($stmt) {
        echo "<script>
            alert('Profile updated successfully!');
            window.location.href='../manage-profile.php';
        </script>";
    } else {
        echo "<script>
            alert('Unable to update profile.');
            window.history.back();
        </script>";
    }

    exit;
}


// CHANGE PASSWORD
if (isset($_POST['change_password'])) {

    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($current_password === '' || $new_password === '' || $confirm_password === '') {
        echo "<script>
            alert('Please fill in all password fields.');
            window.history.back();
        </script>";
        exit;
    }

    if (strlen($new_password) < 8) {
        echo "<script>
            alert('Password must contain at least 8 characters.');
            window.history.back();
        </script>";
        exit;
    }

    if ($new_password !== $confirm_password) {
        echo "<script>
            alert('New passwords do not match.');
            window.history.back();
        </script>";
        exit;
    }

    $result = $admin->ret(
        "SELECT o_pass FROM owner WHERE o_id='$o_id'");

    $owner = $result ? $result->fetch(PDO::FETCH_ASSOC) : false;

    if (!$owner) {
        die("Owner account not found.");
    }

    $storedPassword = $owner['o_pass'];

    // Support existing bcrypt hashes and legacy plain-text passwords.
    $passwordInfo = password_get_info($storedPassword);

    $isHashed = !empty($passwordInfo['algo']);

    $passwordValid = $isHashed
        ? password_verify($current_password, $storedPassword)
        : hash_equals($storedPassword, $current_password);

    if (!$passwordValid) {
        echo "<script>
            alert('Current password is incorrect.');
            window.history.back();
        </script>";
        exit;
    }

    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $hashed_password = addslashes($hashed_password);

    $stmt = $admin->cud(
        "UPDATE owner SET o_pass='$hashed_password'
         WHERE o_id='$o_id'",
        ""
    );

    if ($stmt) {
        echo "<script>
            alert('Password changed successfully!');
            window.location.href='../manage-profile.php';
        </script>";
    } else {
        echo "<script>
            alert('Password update failed.');
            window.history.back();
        </script>";
    }

    exit;
}
?>
