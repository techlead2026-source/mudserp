<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
<?php
//require_once('../config.php');
include_once('chklogin.php');
$val=1;
if ($val == 1) {
//    echo "test";
    /* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
    include '../../modules/accounts/invoice.php';
//    include '../../modules/4.php';
}

?>
<?php // include_once("footer.php"); ?>