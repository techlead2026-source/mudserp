<?php
     include_once('chklogin.php');
     if ($val==1)
     {
require_once('../config.php');
$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Expense from ".$_GET['s_date']." To ".$_GET['e_date'];
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Manage Expense .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php

 if (date('m') <= 3) {
    $s_date = (date('Y')-1)."-03-31";
    $e_date = date('Y')."-04-01";
} else {
    $s_date = date('Y')."-03-31";
    $e_date = (date('Y')+1)."-04-01";
} 

		/* ---------- Date Filters ---------- */
if (isset($_REQUEST['s_date']) && $_REQUEST['s_date'] != '') {
    $s_date = date('Y-m-d', strtotime($_REQUEST['s_date']));
}

if (isset($_REQUEST['e_date']) && $_REQUEST['e_date'] != '') {
    $e_date = date('Y-m-d', strtotime($_REQUEST['e_date']));
}

/* ---------- WHERE Conditions ---------- */
$where = array();
$where[] = "company = '" . $_SESSION['company'] . "'";

if ($s_date != '' && $e_date != '') {
    $where[] = "date BETWEEN '$s_date' AND '$e_date'";
}

/* ---------- Search Filter ---------- */
if (isset($_GET['search'])) {

    $userid  = isset($_GET['userid']) ? $_GET['userid'] : '';
    $e_id    = isset($_GET['e_id']) ? $_GET['e_id'] : '';
    $service = isset($_GET['service']) ? $_GET['service'] : '';

    $cc_ser = "&s_date=".$s_date
            ."&e_date=".$e_date
            ."&emp_name=".$userid
            ."&sno=".$e_id
            ."&type=".$service
            ."&search=search";

    if ($userid != '') {
        $where[] = "emp_name LIKE '%" . mysqli_real_escape_string($db, $userid) . "%'";
    }

    if ($e_id != '') {
        $where[] = "sno LIKE '%" . mysqli_real_escape_string($db, $e_id) . "%'";
    }

    if (isset($_GET['acc_n1']) && $_GET['acc_n1'] != '') {
        $acc_n1 = mysqli_real_escape_string($db, $_GET['acc_n1']);
        $where[] = "type LIKE '%$acc_n1%'";
    }

    if (isset($_GET['pro_ser']) && $_GET['pro_ser'] != '') {
        $pro_ser = mysqli_real_escape_string($db, $_GET['pro_ser']);
        $where[] = "pro_service = '$pro_ser'";
    }

    if (isset($_GET['ticket_id']) && $_GET['ticket_id'] != '') {
        $ticket_id = mysqli_real_escape_string($db, $_GET['ticket_id']);
        $where[] = "ticket_id LIKE '%$ticket_id%'";
    }

} else {

    $cc_ser = "&s_date=".$s_date."&e_date=".$e_date."&search=search1";
}

/* ---------- Final WHERE ---------- */
$aaa = "WHERE " . implode(" AND ", $where);

$qrytrans="select * from emp_expenses $aaa and expenses_type!='Fixed Assets' and b_id=0 order by date desc";
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";


echo "Exp-id" ."\t". "Ticket ID." ."\t". "Bill/Voucher No." ."\t". "Expense Account Name" ."\t". "Payee Name" ."\t". "Date" ."\t". "Net Payable" ."\t". "Product/Service" ."\t". "Account To"."\n";
while ($rowtrans = mysql_fetch_array($result1)){
    
    echo $rowtrans['sno']."\t".$rowtrans['ticket_id']."\t".$rowtrans['voucher']."\t".$rowtrans['type']."\t".$rowtrans['emp_name']."\t".date('d-m-Y',strtotime($rowtrans['date']))."\t".$rowtrans['total']."\t".$rowtrans['pro_service']."\t".$rowtrans['sel_acc_t']."\n";

     
}

?>



<?php
}
?>