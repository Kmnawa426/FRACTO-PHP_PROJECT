
<?php

include "../../config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$admin = new Admin();


// REDIRECT FUNCTION
function profitRedirect($status, $message)
{
    header(
        "Location: ../manage-profits.php?status=" .
        urlencode($status) .
        "&message=" .
        urlencode($message)
    );

    exit;
}


// CHECK OWNER LOGIN
$o_id = (int)($_SESSION['o_id'] ?? 0);

if ($o_id <= 0) {
    header("Location: ../login.php");
    exit;
}


// CHECK FORM SUBMISSION
if (!isset($_POST['distribute_profit'])) {
    profitRedirect("error", "Invalid request.");
}


// GET FORM VALUES
$prop_id = (int)($_POST['prop_id'] ?? 0);

$total_profit = trim($_POST['total_profit'] ?? '');

$profit_source = trim($_POST['profit_reason'] ?? '');

$profit_description = trim($_POST['profit_description'] ?? '');

$profit_date = trim($_POST['profit_date'] ?? '');


// VALIDATE PROPERTY ID
if ($prop_id <= 0) {
    profitRedirect("error", "Please select a valid property.");
}


// VALIDATE PROFIT AMOUNT
if (
    !is_numeric($total_profit) ||
    (float)$total_profit <= 0 ||
    (float)$total_profit > 9999999999.99
) {
    profitRedirect("error", "Please enter a valid profit amount.");
}

// CONVERT PROFIT INTO PAISE
$total_cents = (int)round((float)$total_profit * 100);

if ($total_cents <= 0) {
    profitRedirect("error", "Profit amount must be at least ₹0.01.");
}


// VALIDATE PROFIT SOURCE
$allowed_sources = [
    "Rental Income",
    "Property Resale",
    "Property Appreciation",
    "Commercial Income",
    "Other"
];

if (!in_array($profit_source, $allowed_sources, true)) {
    profitRedirect("error", "Please select a valid profit source.");
}


// VALIDATE DESCRIPTION
if ($profit_description == "") {
    profitRedirect("error", "Please enter the profit description.");
}

if (strlen($profit_description) > 500) {
    profitRedirect("error", "Description cannot exceed 500 characters.");
}


// VALIDATE DATE
$dateObject = DateTime::createFromFormat('!Y-m-d', $profit_date);

if (
    !$dateObject ||
    $dateObject->format('Y-m-d') !== $profit_date ||
    $profit_date > date('Y-m-d')
) {
    profitRedirect("error", "Please select a valid profit date.");
}


// CHECK PROPERTY OWNERSHIP
$propertyStmt = $admin->ret("
    SELECT prop_id, prop_name
    FROM properties
    WHERE prop_id = '$prop_id'
      AND o_id = '$o_id'
      AND LOWER(TRIM(prop_status)) = 'approved'
");

$property = $propertyStmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    profitRedirect("error", "Property not found or not approved.");
}


// COMBINE PROFIT SOURCE AND DESCRIPTION
$profit_reason = $profit_source . " - " . $profit_description;

// Encode the text before inserting it into the database.
$encoded_reason = base64_encode($profit_reason);


// START TRANSACTION
$transactionStarted = false;

try {

    $admin->cud("START TRANSACTION", "");

    $transactionStarted = true;


    // FETCH ELIGIBLE INVESTORS AND THEIR TOTAL SHARES
    // Multiple approved investments of the same investor are combined.

    $investorStmt = $admin->ret("
        SELECT
            i.i_id,

            SUM(
                CAST(i.purchased_shares AS DECIMAL(12,2))
            ) AS investor_shares

        FROM investments i

        WHERE i.prop_id = '$prop_id'

          AND LOWER(TRIM(i.inv_status)) = 'approved'

          AND LOWER(TRIM(i.payment)) IN (
              'received',
              'recieved',
              'paid'
          )

          AND CAST(i.purchased_shares AS DECIMAL(12,2)) > 0

        GROUP BY i.i_id

        ORDER BY i.i_id ASC
    ");


    $investors = $investorStmt->fetchAll(PDO::FETCH_ASSOC);


    if (count($investors) == 0) {

        $admin->cud("ROLLBACK", "");

        $transactionStarted = false;

        profitRedirect(
            "error",
            "This property has no eligible investors."
        );

    }


    // PREPARE INVESTOR SHARE DETAILS
    $eligibleInvestors = [];

    $totalShareUnits = 0;


    foreach ($investors as $investor) {

        $investorShares = (float)$investor['investor_shares'];

        // Store shares in hundredths to support decimal shares.
        $shareUnits = (int)round($investorShares * 100);

        if ($shareUnits <= 0) {
            continue;
        }

        $eligibleInvestors[] = [
            'i_id' => (int)$investor['i_id'],
            'shares' => $shareUnits
        ];

        $totalShareUnits += $shareUnits;

    }


    if ($totalShareUnits <= 0 || count($eligibleInvestors) == 0) {

        $admin->cud("ROLLBACK", "");

        $transactionStarted = false;

        profitRedirect(
            "error",
            "No eligible purchased shares were found."
        );

    }


    // CALCULATE PROFIT FOR EACH INVESTOR
    // Profit is distributed according to their share ownership.

    $allocations = [];

    $distributedCents = 0;


    foreach ($eligibleInvestors as $investor) {

        $i_id = $investor['i_id'];

        $shares = $investor['shares'];


        // Exact profit in paise for this investor.
        $exactCents = $total_cents * (
            $shares / $totalShareUnits
        );


        // Initially allocate only whole paise.
        $allocatedCents = (int)floor($exactCents);

        $remainder = $exactCents - $allocatedCents;


        $allocations[] = [
            'i_id' => $i_id,
            'shares' => $shares,
            'amount_cents' => $allocatedCents,
            'remainder' => $remainder
        ];


        $distributedCents += $allocatedCents;

    }


    // HANDLE ROUNDING DIFFERENCES
    // Give remaining paise to investors with the largest fractional remainder.

    $remainingCents = $total_cents - $distributedCents;


    usort($allocations, function($a, $b) {

        if ($a['remainder'] == $b['remainder']) {
            return $a['i_id'] <=> $b['i_id'];
        }

        return $b['remainder'] <=> $a['remainder'];

    });


    $allocationCount = count($allocations);


    for ($i = 0; $i < $remainingCents; $i++) {

        $index = $i % $allocationCount;

        $allocations[$index]['amount_cents']++;

    }


    // VERIFY TOTAL DISTRIBUTION
    $checkTotal = 0;

    foreach ($allocations as $allocation) {

        $checkTotal += $allocation['amount_cents'];

    }


    if ($checkTotal !== $total_cents) {
        throw new Exception("Profit calculation mismatch.");
    }


    // INSERT PROPERTY PROFIT RECORD
    $profitAmount = number_format(
        $total_cents / 100,
        2,
        '.',
        ''
    );


    $insertProfit = $admin->cud("
        INSERT INTO property_profits
        (
            total_profit,
            profit_reason,
            profit_date,
            o_id,
            prop_id
        )

        VALUES
        (
            '$profitAmount',
            FROM_BASE64('$encoded_reason'),
            '$profit_date',
            '$o_id',
            '$prop_id'
        )
    ", "");


    if (!$insertProfit) {
        throw new Exception("Unable to save profit record.");
    }


    // GET NEW PROFIT ID
    $profitIdStmt = $admin->ret("
        SELECT LAST_INSERT_ID() AS profit_id
    ");

    $profitData = $profitIdStmt->fetch(PDO::FETCH_ASSOC);

    $profit_id = (int)($profitData['profit_id'] ?? 0);


    if ($profit_id <= 0) {
        throw new Exception("Unable to get profit record ID.");
    }


    // INSERT EACH INVESTOR'S PROFIT
    foreach ($allocations as $allocation) {

        $i_id = (int)$allocation['i_id'];

        $allocatedAmount = number_format(
            $allocation['amount_cents'] / 100,
            2,
            '.',
            ''
        );


        $insertAllocation = $admin->cud("
            INSERT INTO profit_allocations
            (
                profit_id,
                i_id,
                prop_id,
                allocated_amount
            )

            VALUES
            (
                '$profit_id',
                '$i_id',
                '$prop_id',
                '$allocatedAmount'
            )
        ", "");


        if (!$insertAllocation) {
            throw new Exception("Unable to save investor allocation.");
        }

    }


    // COMMIT TRANSACTION
    $admin->cud("COMMIT", "");

    $transactionStarted = false;


    // SUCCESS
    profitRedirect(
        "success",
        "Profit distributed successfully among " .
        count($allocations) .
        " eligible investors."
    );


} catch (Throwable $e) {

    // ROLLBACK IF SOMETHING FAILS
    if ($transactionStarted) {

        try {
            $admin->cud("ROLLBACK", "");
        } catch (Throwable $rollbackError) {
            error_log($rollbackError->getMessage());
        }

    }


    // LOG THE ACTUAL ERROR FOR DEBUGGING
    error_log("Fracto Profit Distribution Error: " . $e->getMessage());


    profitRedirect(
        "error",
        "Something went wrong while distributing profit. Please try again."
    );

}

?>
