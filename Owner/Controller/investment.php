<?php
        include "../../config.php";

        $admin=new Admin();

        // Check owner login
        $o_id = (int)($_SESSION['o_id'] ?? 0);

        if ($o_id <= 0) {
            header("Location: ../login.php");
            exit;
        }

        // Only process the status dropdown submission
        if (isset($_POST['inv_id'], $_POST['inv_status'])) {

            $inv_id = (int)$_POST['inv_id'];
            $status = trim($_POST['inv_status']);

            // Only allow these statuses
            $allowedStatuses = ['Pending', 'Approved', 'Rejected'];

            if ($inv_id <= 0 || !in_array($status, $allowedStatuses, true)) {
                $_SESSION['error_message'] = "Invalid investment request or status.";
                header("Location: ../manage-investments.php");
                exit;
            }

            // Confirm this investment belongs to the logged-in owner's property
            $check = $admin->ret("
                SELECT
                    i.inv_id,
                    i.inv_status,
                    i.payment
                FROM investments i
                INNER JOIN properties p
                    ON p.prop_id = i.prop_id
                WHERE i.inv_id = '$inv_id'
                AND p.o_id = '$o_id'
                LIMIT 1
            ");

            $investment = $check->fetch(PDO::FETCH_ASSOC);

            if (!$investment) {
                $_SESSION['error_message'] = "Investment request not found.";
                header("Location: ../manage-investments.php");
                exit;
            }

            // Do not change the request after payment has been received
            $payment = strtolower(trim($investment['payment'] ?? ''));

            if (in_array($payment, ['received', 'recieved'], true)) {
                $_SESSION['error_message'] = "This investment has already been paid.";
                header("Location: ../manage-investments.php");
                exit;
            }

            // Rejected request => payment is Failed.
            // Approved / Pending request => payment stays Pending (until investor pays).
            $newPayment = ($status === 'Rejected') ? 'Failed' : 'Pending';

            $updated = $admin->cud("
                UPDATE investments i
                INNER JOIN properties p
                    ON p.prop_id = i.prop_id
                SET i.inv_status = '$status',
                    i.payment = '$newPayment'
                WHERE i.inv_id = '$inv_id'
                AND p.o_id = '$o_id'
            ", "");

            if ($updated) {
                $_SESSION['success_message'] = "Investment request status updated to $status.";
            } else {
                $_SESSION['error_message'] = "Unable to update investment request.";
            }

            header("Location: ../manage-investments.php");
            exit;
        }

        header("Location: ../manage-investments.php");
        exit;

        ?>