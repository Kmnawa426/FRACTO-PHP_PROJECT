<?php
    include "../../config.php";
    $admin = new Admin();
    $o_id = $_SESSION['o_id'];

    if(isset($_POST['addprop'])){
        $prop_name=$_POST['prop_name'];
        $total_shares=$_POST['total_shares'];
        $sharePrice=$_POST['sharePrice'];
        $location=$_POST['location'];
        $prop_type=$_POST['prop_type'];
        $prop_detail=addslashes($_POST['prop_details']);
        $prop_image = "uploads/" . basename($_FILES['prop_image']['name']);
        move_uploaded_file($_FILES['prop_image']['tmp_name'], $prop_image);
        $stmt=$admin->cud("INSERT INTO `properties`( `prop_name`, `prop_details`, `prop_image`, `total_shares`, `created_date`, `o_id`, `prop_status`, `sharePrice`, `location`, `prop_type`) VALUES ('$prop_name','$prop_detail','$prop_image','$total_shares',CURDATE(),'$o_id','pending','$sharePrice','$location','$prop_type')","");
        
        if($stmt){
            echo "
            <script>
            alert(`Property Sent for Approval`);
            window.location.href=`../trackstatus.php`;
            </script>
            ";
        }else{
            
            echo "
            <script>
            alert(`unable to add property`);
            window.location.href=`../trackstatus.php`;
            </script>
            ";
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

        $inv_id = $_POST['inv_id'];
        $i_id = $_SESSION['i_id'];

        if ($inv_id <= 0) {
            echo "<script>
                alert('Invalid Investment ID');
                window.location.href='../pending-investments.php';
            </script>";
            exit;
        }

        // Simplified query for testing
        $stmt = $admin->cud("
            UPDATE investments i
            INNER JOIN properties p
                ON p.prop_id = i.prop_id
            SET
                i.payment = 'recieved',
                i.pendingAmt = '0',
                p.sold_shares = p.sold_shares + i.purchased_shares
            WHERE
                i.i_id = '$i_id'
                AND i.inv_id = '$inv_id'
        ", "");

        if ($stmt) {
            echo "<script>
                alert('Payment Successful!');
                window.location.href='../pending-investments.php';
            </script>";
        } else {
            echo "<script>
                alert('Unable to make payment. Please try again.');
                window.location.href='../pending-investments.php';
            </script>";
        }

        exit;
    }


    $o_id = (int)$_SESSION['o_id'];


    // ========================================
    // APPROVE INVESTMENT
    // ========================================

    
if (isset($_POST['approve_investment'])) {

    $inv_id = (int)$_POST['inv_id'];
    $o_id = (int)$_SESSION['o_id'];

    // Check investment belongs to this owner's property
    $check = $admin->ret("
        SELECT i.inv_id
        FROM investments i
        INNER JOIN properties p ON p.prop_id = i.prop_id
        WHERE i.inv_id = '$inv_id'
        AND p.o_id = '$o_id'
        AND LOWER(TRIM(i.inv_status)) = 'pending'
    ");

    if ($check->rowCount() > 0) {

        $stmt = $admin->cud("
            UPDATE investments i
            INNER JOIN properties p ON p.prop_id = i.prop_id
            SET
                i.inv_status = 'Approved',
                i.payment = 'Pending'
            WHERE i.inv_id = '$inv_id'
            AND p.o_id = '$o_id'
            AND LOWER(TRIM(i.inv_status)) = 'pending'
        ", "");

        if ($stmt) {
            echo "<script>
                alert('Investment Approved! Investor can now make payment.');
                window.location.href='../manage-investments.php';
            </script>";
        } else {
            echo "<script>
                alert('Unable to approve investment.');
                window.location.href='../manage-investments.php';
            </script>";
        }

    } else {

        echo "<script>
            alert('Investment not found or already processed.');
            window.location.href='../manage-investments.php';
        </script>";

    }

    exit;
}



    // ========================================
    // REJECT INVESTMENT
    // ========================================

    if (isset($_POST['reject_investment'])) {

        $inv_id = (int)$_POST['inv_id'];

        if ($inv_id <= 0) {
            echo "<script>
                alert('Invalid investment request');
                window.location.href='../manage-investments.php';
            </script>";
            exit;
        }

        // Verify investment belongs to owner's property
        $check = $admin->ret("
            SELECT i.inv_id
            FROM investments i
            INNER JOIN properties p
                ON p.prop_id = i.prop_id
            WHERE i.inv_id = '$inv_id'
            AND p.o_id = '$o_id'
            AND LOWER(i.inv_status) IN ('pending', 'pendning')
        ");

        if ($check->rowCount() > 0) {

            $stmt = $admin->cud("
                UPDATE investments i
                INNER JOIN properties p
                    ON p.prop_id = i.prop_id
                SET
                    i.inv_status = 'Rejected',
                    i.payment = 'Rejected',
                    i.pendingAmt = 0
                WHERE i.inv_id = '$inv_id'
                AND p.o_id = '$o_id'
                AND LOWER(i.inv_status) IN ('pending', 'pendning')
            ", "");

            if ($stmt) {
                echo "<script>
                    alert('Investment Rejected Successfully!');
                    window.location.href='../manage-investments.php';
                </script>";
            } else {
                echo "<script>
                    alert('Unable to reject investment.');
                    window.location.href='../manage-investments.php';
                </script>";
            }
        } else {
            echo "<script>
                alert('Investment not found or already processed.');
                window.location.href='../manage-investments.php';
            </script>";
        }

        exit;
    }


    exit;

    ?>

    ?>