<?php
include "../config.php";
$admin = new Admin();
$a_id = $_SESSION['a_id']??0;
if (isset($_POST['addprop'])) {
    echo "hi";
    $name = $_POST['prop_name'];
    $total_shares = $_POST['total_shares'];
    $prop_details = $_POST['prop_details'];
    $prop_type = $_POST['prop_type'];
    $sharePrice = $_POST['sharePrice'];
    $location = $_POST['location'];
    $image = "Uploads/" . basename($_FILES['prop_image']['name']);
    move_uploaded_file($_FILES['prop_image']['tmp_name'], $image);
    $stmt = $admin->cud("INSERT INTO `properties`( `prop_name`, `prop_details`, `prop_image`, `total_shares`,`created_date`, `o_id`, `prop_status`,`prop_type`,`location`,`sharePrice`) VALUES ('$name','$prop_details','$image','$total_shares',CURDATE(),'1','Pending','$prop_type','$location','$sharePrice')", "");
    if ($stmt) {
        echo "
        <script>
        alert(`Property Uploaded Successfully`);
        window.location.href=`../add-property.php`;
        </script>
        ";
    } else {
        echo "
        <script>
        alert(`Property Didnt Uploaded`);
        </script>";
    }
}

if (isset($_POST['updateprop'])) {
    $prop_id = $_POST['prop_id'];
    $name = $_POST['prop_name'];
    $total_shares = $_POST['total_shares'];
    $prop_details = $_POST['prop_details'];
    $prop_type = $_POST['prop_type'];
    $sharePrice = $_POST['sharePrice'];
    $location = $_POST['location'];

    if ($_FILES['prop_image']['name'] != "") {
        $image = "Uploads/" . basename($_FILES['prop_image']['name']);
        move_uploaded_file($_FILES['prop_image']['tmp_name'], $image);

        $stmt = $admin->cud("UPDATE `properties` SET `prop_name`='$name',`prop_details`='$prop_details',`prop_image`='$image',`total_shares`='$total_shares',`prop_type`='$prop_type',`location`='$location',`sharePrice`='$sharePrice' WHERE `prop_id`='$prop_id'", "");
    } else {
        $stmt = $admin->cud("UPDATE `properties` SET `prop_name`='$name',`prop_details`='$prop_details',`total_shares`='$total_shares',`prop_type`='$prop_type',`location`='$location',`sharePrice`='$sharePrice' WHERE `prop_id`='$prop_id'", "");
    }

    if ($stmt) {
        echo "
        <script>
        alert(`Property Updated Successfully`);
        window.location.href=`../properties.php`;
        </script>
        ";
    } else {
        echo "
        <script>
        alert(`Property Didnt Updated`);
        </script>";
    }
}
if (isset($_GET['approveprop'])) {
    $prop_id = $_GET['approveprop'];

    $stmt = $admin->cud("UPDATE `properties` SET `prop_status`='Approved' WHERE `prop_id`='$prop_id'", "");

    if ($stmt) {
        echo "
        <script>
        alert(`Property Approved Successfully`);
        window.location.href=`../properties.php`;
        </script>
        ";
    }
}
if (isset($_GET['rejectprop'])) {
    $prop_id = $_GET['rejectprop'];

    $stmt = $admin->cud("UPDATE `properties` SET `prop_status`='Rejected' WHERE `prop_id`='$prop_id'", "");

    if ($stmt) {
        echo "
        <script>
        alert(`Property Rejected Successfully`);
        window.location.href=`../properties.php`;
        </script>
        ";
    }
}



if (isset($_POST['update_property_status'])) {

    $propId = (int)$_POST['prop_id'];
    $status = $_POST['prop_status'];

    if ($propId > 0 && in_array($status, ['Approved', 'Rejected'])) {

        $admin->cud("
            UPDATE properties
            SET prop_status = '$status'
            WHERE prop_id = '$propId'
            AND LOWER(prop_status) IN ('pending', 'pendning')
        ", "");

        echo "<script>
            alert('Property status updated successfully!');
            window.location.href='../manageproperty.php';
        </script>";
        exit;
    }
}
if (isset($_POST['reqshare'])) {
    $pid = (int)$_POST['property_id'];
    $quantity = (int)$_POST['quantity'];
    $share_price = (int)$_POST['share_price'];
    $total = intval($quantity) * intval($share_price);
    $i_id = $_SESSION['i_id'];
    // Every request is a NEW row (history). Never merge into an older request,
    // otherwise rejected shares get added to the new request.
    $stmt = $admin->cud("INSERT INTO `investments`( `i_id`, `prop_id`, `purchased_shares`, `current_profits`, `inv_status`, `inv_date`, `payment`,`pendingAmt`) VALUES ('$i_id','$pid','$quantity','0','pending',CURDATE(),'Pending','$total')", "");
    if ($stmt) {
        echo "
        <script>
        alert('Investment Request Sent');
        window.location.href='../property-list.php';
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Request Failed');
        window.location.href='../property-list.php'
        </script>
        ";
    }
}



if (isset($_POST['submit_payment'])) {

    $i_id = (int)$_SESSION['i_id'];
    $inv_id = (int)$_POST['inv_id'];
    $txn_id = trim($_POST['txn_id']);

    // Check investment ID
    if ($inv_id <= 0) {
        echo "<script>alert('Invalid investment ID'); window.location.href='../pending-investments.php';</script>";
        exit;
    }

    // Validate UTR
    if (!preg_match('/^[0-9]{12,14}$/', $txn_id)) {
        echo "<script>alert('Enter a valid 12-14 digit UTR number'); window.location.href='../pending-investments.php';</script>";
        exit;
    }

    // Get approved investment
    $st = $admin->ret("
        SELECT i.*, p.sharePrice
        FROM investments i
        INNER JOIN properties p ON p.prop_id = i.prop_id
        WHERE i.inv_id = '$inv_id'
        AND i.i_id = '$i_id'
        AND LOWER(TRIM(i.inv_status)) = 'approved'
        AND LOWER(TRIM(i.payment)) = 'pending'
    ");

    if ($st->rowCount() == 0) {
        echo "<script>alert('Investment not found or payment already completed'); window.location.href='../pending-investments.php';</script>";
        exit;
    }

    $data = $st->fetch(PDO::FETCH_ASSOC);

    $prop_id = (int)$data['prop_id'];
    $quantity = (int)$data['purchased_shares'];
    $sharePrice = (float)$data['sharePrice'];
    $txn_amt = (float)$data['pendingAmt'];

    if ($txn_amt <= 0) {
        $txn_amt = $quantity * $sharePrice;
    }

    // Check duplicate UTR
    $check = $admin->ret("
        SELECT txn_no FROM transactions
        WHERE txn_no = '$txn_id'
    ");

    if ($check->rowCount() > 0) {
        echo "<script>alert('This UTR number is already used'); window.location.href='../pending-investments.php';</script>";
        exit;
    }

    // Insert payment transaction
    $stmt = $admin->cud("
        INSERT INTO transactions
        (i_id, inv_id, prop_id, txn_no, txn_amt, purchased_shares, share_price, txn_date)
        VALUES
        ('$i_id', '$inv_id', '$prop_id', '$txn_id', '$txn_amt', '$quantity', '$sharePrice', NOW())
    ", "");

    // Only update payment if transaction insertion succeeds
    if ($stmt) {

        $update = $admin->cud("
            UPDATE investments
            SET payment = 'Recieved'
            WHERE inv_id = '$inv_id'
            AND i_id = '$i_id'
        ", "");
        $updatePROP = $admin->cud("
            UPDATE properties
            SET sold_shares =sold_shares+1
            WHERE prop_id='$prop_id'
        ", "");

        echo "<script>
            alert('Payment submitted successfully!');
            window.location.href='../pending-investments.php';
        </script>";

    } else {

        echo "<script>
            alert('Payment submission failed. Please try again.');
            window.location.href='../pending-investments.php';
        </script>";
    }

    exit;
}

?>