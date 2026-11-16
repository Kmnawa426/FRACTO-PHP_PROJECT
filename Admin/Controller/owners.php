
<?php
include "../../config.php";

$admin = new Admin();

/* ---------- UPDATE OWNER STATUS ---------- */

if (isset($_POST['o_status'])) {

    $o_id = (int)$_POST['o_id'];
    $status = $_POST['o_status'];

    // Validate status
    if ($o_id <= 0 || !in_array($status, ['Approved', 'Rejected'], true)) {
        echo "<script>
            alert('Invalid request');
            window.location.href='../manageowners.php';
        </script>";
        exit;
    }

    // Update only the selected pending owner
    $stmt = $admin->cud("
        UPDATE owner
        SET o_status='$status'
        WHERE o_id='$o_id'
        AND LOWER(TRIM(o_status))='pending'
    ", "");

    if ($stmt) {
        echo "<script>
            alert('Owner Status Updated Successfully');
            window.location.href='../manageowners.php';
        </script>";
    } else {
        echo "<script>
            alert('Could not Update Status');
            window.location.href='../manageowners.php';
        </script>";
    }

    exit;
}


/* ---------- DELETE OWNER ---------- */

if (isset($_POST['deleteowner'])) {

    $o_id = (int)$_POST['o_id'];

    if ($o_id <= 0) {
        echo "<script>
            alert('Invalid Owner');
            window.location.href='../manageowners.php';
        </script>";
        exit;
    }

    // Delete owner's properties
    $admin->cud("
        DELETE FROM properties
        WHERE o_id='$o_id'
    ", "");

    // Delete only the selected owner
    $stmt = $admin->cud("
        DELETE FROM owner
        WHERE o_id='$o_id'
    ", "");

    if ($stmt) {
        echo "<script>
            alert('Owner Deleted Successfully');
            window.location.href='../manageowners.php';
        </script>";
    } else {
        echo "<script>
            alert('Unable to Delete Owner');
            window.location.href='../manageowners.php';
        </script>";
    }

    exit;
}

header("Location: ../manageowners.php");
exit;

?>
