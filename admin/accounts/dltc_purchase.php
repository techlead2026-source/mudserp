<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	
function purchase_delete_fail($db, $message)
{
    mysql_query("ROLLBACK", $db);

    echo '<div style="
        margin:30px;
        padding:15px;
        color:#721c24;
        background:#f8d7da;
        border:1px solid #f5c6cb;
        font-family:Arial;
    ">
        <strong>Purchase delete failed:</strong> '
        . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') .
        '<br><br>
        <a href="javascript:history.back()">Go back</a>
    </div>';

    exit;
}

if ($val == 1) {

    $purchaseId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($purchaseId <= 0) {
        echo '<div style="margin:30px;color:#721c24;">
            Purchase ID is missing or invalid.
        </div>';
        exit;
    }

    $company = mysql_real_escape_string($_SESSION['company'], $db);

    if (!mysql_query("START TRANSACTION", $db)) {
        purchase_delete_fail($db, mysql_error($db));
    }

    /* Get the purchase record */
    $qry_pur = "
        SELECT *
        FROM purchase
        WHERE sno = '$purchaseId'
          AND company = '$company'
        LIMIT 1
    ";

    $rs_pur = mysql_query($qry_pur, $db);

    if (!$rs_pur) {
        purchase_delete_fail($db, mysql_error($db));
    }

    $row_pur = mysql_fetch_assoc($rs_pur);

    if (!$row_pur) {
        purchase_delete_fail(
            $db,
            "Purchase record was not found for ID " . $purchaseId . "."
        );
    }

    $sessionId = mysql_real_escape_string($row_pur['session_id'], $db);
    $maxId = mysql_real_escape_string($row_pur['maxid'], $db);
    $vendor = mysql_real_escape_string($row_pur['vendor'], $db);
    $companyId = (int)$_SESSION['company_id'];

    /*
     * Confirm the related purchase_pre rows exist.
     * Do not filter by company_id here: the add code links these rows
     * using session_id, maxid and vendor.
     */
    $qry_pre_count = "
        SELECT COUNT(*) AS row_count
        FROM purchase_pre
        WHERE session_id = '$sessionId'
          AND maxid = '$maxId'
          AND vendor = '$vendor'
    ";

    $rs_pre_count = mysql_query($qry_pre_count, $db);

    if (!$rs_pre_count) {
        purchase_delete_fail($db, mysql_error($db));
    }

    $row_pre_count = mysql_fetch_assoc($rs_pre_count);
    $expectedPreRows = (int)$row_pre_count['row_count'];

    if ($expectedPreRows <= 0) {
        purchase_delete_fail(
            $db,
            "Related purchase_pre rows were not found. No records were deleted."
        );
    }

    /* Delete matching bank transactions */
    $qry_trans = "
        SELECT sno
        FROM purchase_trans
        WHERE purchase_id = '$purchaseId'
          AND company = '$company'
    ";

    $rs_trans = mysql_query($qry_trans, $db);

    if (!$rs_trans) {
        purchase_delete_fail($db, mysql_error($db));
    }

    while ($row_trans = mysql_fetch_assoc($rs_trans)) {
        $transId = (int)$row_trans['sno'];

        $qry_bank = "
            DELETE FROM bank_trans
            WHERE c_id = '$purchaseId'
              AND trans_id = '$transId'
              AND credit = '0.00'
              AND company = '$company'
        ";

        if (!mysql_query($qry_bank, $db)) {
            purchase_delete_fail($db, mysql_error($db));
        }
    }

    /* Delete purchase transactions */
    $qry_delete_trans = "
        DELETE FROM purchase_trans
        WHERE purchase_id = '$purchaseId'
          AND company = '$company'
    ";

    if (!mysql_query($qry_delete_trans, $db)) {
        purchase_delete_fail($db, mysql_error($db));
    }

    /* Delete all related purchase_pre rows */
    $qry_delete_pre = "
        DELETE FROM purchase_pre
        WHERE session_id = '$sessionId'
          AND maxid = '$maxId'
          AND vendor = '$vendor'
    ";

    if (!mysql_query($qry_delete_pre, $db)) {
        purchase_delete_fail($db, mysql_error($db));
    }

    $deletedPreRows = mysql_affected_rows($db);

    if ($deletedPreRows != $expectedPreRows) {
        purchase_delete_fail(
            $db,
            "Only $deletedPreRows of $expectedPreRows related purchase_pre rows were deleted."
        );
    }

    /* Update inventory and add stock transaction logs */
    $qry_inventory = "
        SELECT *
        FROM products_trans
        WHERE purchase_id = '$purchaseId'
    ";

    $rs_inventory = mysql_query($qry_inventory, $db);

    if (!$rs_inventory) {
        purchase_delete_fail($db, mysql_error($db));
    }

    while ($row_inventory = mysql_fetch_assoc($rs_inventory)) {
        $quantity = (float)$row_inventory['quantity'];
        $product = mysql_real_escape_string($row_inventory['product'], $db);
        $category = mysql_real_escape_string($row_inventory['category'], $db);
        $productId = mysql_real_escape_string($row_inventory['product_id'], $db);
        $productName = mysql_real_escape_string($row_inventory['product'], $db);
        $price = mysql_real_escape_string($row_inventory['price'], $db);
        $companyIdSql = (int)$_SESSION['company_id'];

        $qry_update_product = "
            UPDATE products
            SET quantity = quantity - $quantity
            WHERE product = '$product'
              AND category = '$category'
              AND company = '$company'
        ";

        if (!mysql_query($qry_update_product, $db)) {
            purchase_delete_fail($db, mysql_error($db));
        }

        $qry_stock = "
            INSERT INTO stock_trans
                (sno, remarks, price, cate_name, product_id, product_name,
                 product_cr, product_dr, company, company_id, add_date)
            VALUES
                (NULL, 'Delete Purchase', '$price', '$category', '$productId',
                 '$productName', '', '$quantity', '$company', '$companyIdSql',
                 CURRENT_TIMESTAMP)
        ";

        if (!mysql_query($qry_stock, $db)) {
            purchase_delete_fail($db, mysql_error($db));
        }
    }

    /* Delete product transaction rows */
    $qry_delete_products = "
        DELETE FROM products_trans
        WHERE purchase_id = '$purchaseId'
    ";

    if (!mysql_query($qry_delete_products, $db)) {
        purchase_delete_fail($db, mysql_error($db));
    }

    /* Delete purchase record */
    $qry_delete_purchase = "
        DELETE FROM purchase
        WHERE sno = '$purchaseId'
          AND company = '$company'
    ";

    if (!mysql_query($qry_delete_purchase, $db)) {
        purchase_delete_fail($db, mysql_error($db));
    }

    if (mysql_affected_rows($db) != 1) {
        purchase_delete_fail(
            $db,
            "Purchase record was not deleted. No changes were saved."
        );
    }

    /* Delete profit/loss, ledger, and related records */
    $qry_delete_profit = "
        DELETE FROM profit_loss
        WHERE purchase_id = '$purchaseId'
          AND company = '$company'
    ";

    if (!mysql_query($qry_delete_profit, $db)) {
        purchase_delete_fail($db, mysql_error($db));
    }

    $qry_delete_ledger = "
        DELETE FROM tbl_ledger
        WHERE ref_ids = '$purchaseId'
          AND ref_type = 'Purchase'
          AND company = '$company'
    ";

    if (!mysql_query($qry_delete_ledger, $db)) {
        purchase_delete_fail($db, mysql_error($db));
    }

    /* Save all database changes together */
    if (!mysql_query("COMMIT", $db)) {
        purchase_delete_fail($db, mysql_error($db));
    }

    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Account Manager/Purchase Entry Deleted Successfully ' . $purchaseId,
        $_SERVER['REQUEST_URI'],
        isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ''
    );

    echo '<script>
        alert("Purchase Entry Deleted Successfully");
        window.location = "purchase.php?p=1";
    </script>';
    exit;
}
?>
<html lang="en">
  <head>
  
    <?php include_once('head.php'); ?>
	
  </head>
  <body>
    
  </body>
</html>
<?php
}
	 ?>

