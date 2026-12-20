<?php
include_once('chklogin.php');

if (!isset($_GET['id'])) {
    die('Invalid Request');
}

$sno = intval($_GET['id']); // ✅ SAFE

// Fetch credit note
$qry_Sel = "SELECT * FROM credit_not WHERE sno = '$sno'";
$rs_sel = mysqli_query($conn, $qry_Sel);

if (mysqli_num_rows($rs_sel) == 0) {
    die('Record not found');
}

$rowre = mysqli_fetch_assoc($rs_sel);
$invoice_no = $rowre['invoice'];

// Delete from credit_not
mysqli_query($conn, "DELETE FROM credit_not WHERE sno = '$sno'");

// Delete from credit_not_pre1
mysqli_query($conn, "DELETE FROM credit_not_pre1 WHERE credit_not_id = '$sno'");

// Delete from ledger
mysqli_query($conn, "DELETE FROM tbl_ledger WHERE ref_ids = '$sno'");

// Update sales table
mysqli_query(
    $conn,
    "UPDATE sales 
     SET credit_note_total = '0', credit_note_blance = '0' 
     WHERE invoice = '$invoice_no'"
);

echo "<script>alert('Credit note deleted successfully');window.location.href ='credit_note.php?p=1'</script>";
?>
