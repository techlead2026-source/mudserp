<?php 
include_once('chklogin.php');

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$ticket_id = $_GET['ticket_id'];
$qry_tkt = "select cust_id from support_tktdetails where tkt_id = '$ticket_id'";
$rs_tkt = mysqli_query($conn,$qry_tkt);
$row_tkt = mysqli_fetch_assoc($rs_tkt);
$cust_id = $row_tkt['cust_id'];

$cust = "select email,contact from customer where email ='$cust_id' AND company_id='".$_SESSION['company_id']."'";
$rs_cust = mysqli_query($conn,$cust);
$row_cust = mysqli_fetch_assoc($rs_cust);

echo json_encode([
    'email'  => $row_cust['email'],
    'mobile' => $row_cust['contact']
]);


?>