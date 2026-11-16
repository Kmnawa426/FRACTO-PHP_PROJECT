
<?php
include '../config.php';

$admin = new Admin();

if (!isset($_SESSION['i_id'])) {
    echo "<script>
        alert('Please login to continue.');
        window.location.href='../login.php';
    </script>";
    exit;
}

$i_id = (int)$_SESSION['i_id'];

// UPDATE PERSONAL DETAILS
if (isset($_POST['update_profile'])) {

    $name = trim($_POST['i_name'] ?? '');
    $email = trim($_POST['i_email'] ?? '');
    $phone = trim($_POST['i_phone'] ?? '');
    $address = trim($_POST['i_address'] ?? '');

    if ($name === '' || $email === '' || $phone === '' || $address === '') {
        echo "<script>
            alert('Please fill in all profile fields.');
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

    // Check duplicate email belonging to another investor
    $safeEmail = addslashes($email);

    $duplicate = $admin->ret(
        "SELECT i_id FROM investor
         WHERE i_email='$safeEmail' AND i_id!='$i_id'");

    if ($duplicate && $duplicate->rowCount() > 0) {
        echo "<script>
            alert('This email address is already registered.');
            window.history.back();
        </script>";
        exit;
    }

    // Escape user input before using in SQL
    $name = addslashes($name);
    $email = addslashes($email);
    $phone = addslashes($phone);
    $address = addslashes($address);

    $stmt = $admin->cud(
        "UPDATE investor SET
            i_name='$name',
            i_email='$email',
            i_phone='$phone',
            i_address='$address'
         WHERE i_id='$i_id'",
        ""
    );

    if ($stmt) {
        echo "<script>
            alert('Profile updated successfully!');
            window.location.href='../manage-profile.php';
        </script>";
    } else {
        echo "<script>
            alert('Unable to update profile. Please try again.');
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
            alert('New password must contain at least 8 characters.');
            window.history.back();
        </script>";
        exit;
    }

    if ($new_password !== $confirm_password) {
        echo "<script>
            alert('New password and confirmation do not match.');
            window.history.back();
        </script>";
        exit;
    }

    $result = $admin->ret(
        "SELECT i_pass FROM investor WHERE i_id='$i_id'");

    $investor = $result ? $result->fetch(PDO::FETCH_ASSOC) : false;

    if (!$investor || !password_verify($current_password, $investor['i_pass'])) {
        echo "<script>
            alert('Your current password is incorrect.');
            window.history.back();
        </script>";
        exit;
    }

    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $hashed_password = addslashes($hashed_password);

    $stmt = $admin->cud(
        "UPDATE investor SET i_pass='$hashed_password'
         WHERE i_id='$i_id'",
        ""
    );

    if ($stmt) {
        echo "<script>
            alert('Password changed successfully!');
            window.location.href='../manage-profile.php';
        </script>";
    } else {
        echo "<script>
            alert('Password update failed. Please try again.');
            window.history.back();
        </script>";
    }

    exit;
}
?>
