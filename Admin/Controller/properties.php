<?php
include "../../config.php";
$admin = new Admin();
$a_id = $_SESSION['a_id']??0;
if (isset($_POST['addprop'])) {
    $name = $_POST['prop_name'];
    $total_shares = $_POST['total_shares'];
    $prop_details = $_POST['prop_details'];
    $prop_type = $_POST['prop_type'];
    $sharePrice = $_POST['sharePrice'];
    $location = $_POST['location'];
    $image = "Uploads/" . basename($_FILES['prop_image']['name']);
    move_uploaded_file($_FILES['prop_image']['tmp_name'], $image);
    $stmt = $admin->cud("INSERT INTO `properties`( `prop_name`, `prop_details`, `prop_image`, `total_shares`,`created_date`, `o_id`, `prop_status`,`prop_type`,`location`,`sharePrice`) VALUES ('$name','$prop_details','$image','$total_shares',CURDATE(),'1','Approved','$prop_type','$location','$sharePrice')", "");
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
        ","");

        echo "<script>
            alert('Property status updated successfully!');
            window.location.href='../manageproperty.php';
        </script>";
        exit;
    }
}


?>