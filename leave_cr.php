<?php
set_time_limit ( 300 );
require_once('config.php');
$today = date("d");
echo $today ;
exit;

$evening_25 = "04:30:00";
$evening_26 = "05:00:00";
// if ($today == "01" && $time >= $evening_25 && $time < $evening_26) {
if (1 == 1) {
    $qrytrans = "select * from employee where company = 'Muds Management Private Limited' ";
    ($rstrans = mysql_query($qrytrans, $db)) or die(mysql_error($db));
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        $company_name = $rowtrans["company"];
        $qrytrans1 = "select * from company_info where company_name ='$company_name'";
        ($rstrans1 = mysql_query($qrytrans1, $db)) or die(mysql_error($db));
        while ($row = mysql_fetch_array($rstrans1)) {
            $company_id = $row["company_id"];
        }
        $emp_id = $rowtrans["sno"];
        $cl = $rowtrans["cl"];
        $pl = $rowtrans["pl"];
        $sl = $rowtrans["sl"];
        $lwp = $rowtrans["lwp"];
        $pal = $rowtrans["pal"];
        $mal = $rowtrans["mal"];
        $leave_months = date("Y-m-d"); //'2018-08-01';
        $leave_months = '2026-03-01'; //'2018-08-01';
        $sq_ins = "INSERT INTO `leave_details` (`sno`, `emp_id`, `cl_cr`, `cl_dr`, `pl_cr`, `pl_dr`, `sl_cr`, `sl_dr`, `lwp_cr`, `lwp_dr`, `pal_cr`, `pal_dr`, `mal_cr`, `mal_dr`,`company_id`,`leave_months`, `add_date`) VALUES (NULL, '$emp_id','$cl', '', '$pl', '', '$sl', '', '$lwp', '', '$pal', '', '$mal', '', '$company_id','$leave_months',CURRENT_TIMESTAMP);";
        //    echo "<br>";
        mysql_query($sq_ins, $db) or die(mysql_error($db));
    }
}
?>