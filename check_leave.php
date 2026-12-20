<?php


require_once "config.php";

	 
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);   


$today = date("d");
$today_2 = date("d");
$today_1 = date("d-m");
$evening_21 = "23:30:00";
$evening_22 = "24:00:00";

$evening_23 = "01:30:00";
$evening_24 = "02:00:00";
if ($today_2 == "01" && $time >= $evening23 && $time < $evening24) {
    $qrytrans = "select * from employee where company = 'Muds Management Private Limited' ";
    ($rstrans = mysql_query($qrytrans, $db)) or die(mysql_error($db));
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        $company_name = $rowtrans["company"];
        $qrytrans1 = "select * from company_info where company_name ='$company_name'";
        ($rstrans1 = mysql_query($qrytrans1, $db)) or die(mysql_error($db));
        while ($row = mysql_fetch_array($rstrans1)) {
            $company_id = $row["company_id"];
        }
        $cl_limit = 0;
        $emp_id = $rowtrans["sno"];
        $cl = $pl = $sl = $lwp = $pal = $mal = 0;
        $cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr = 0;
        $date_c2 = $leave_months = date("Y-m-d");
        $qrytran_2 = "select * from `leave_details` where emp_id ='$emp_id' and date(leave_months)<='$date_c2'";
        $rstran_s2 = $conn->query($qrytran_2);
        while ($row2 = $rstran_s2->fetch_assoc()) {
            $cl += $row2["cl_cr"];
            $pl += $row2["pl_cr"];
            $sl += $row2["sl_cr"];
            $lwp += $row2["lwp_cr"];
            $pal += $row2["pal_cr"];
            $mal += $row2["mal_cr"];
        }
        $qrytran_1 = "select * from `leave_details` where emp_id ='$emp_id' and leave_months <='$date_c2'";
        $rstran_s1 = $conn->query($qrytran_1);
        while ($row1 = $rstran_s1->fetch_assoc()) {
            $cl_dr += $row1["cl_dr"];
            $pl_dr += $row1["pl_dr"];
            $sl_dr += $row1["sl_dr"];
            $lwp_dr += $row1["lwp_dr"];
            $pal_dr += $row1["pal_dr"];
            $mal_dr += $row1["mal_dr"];
        }
        //$leave_months ="2018-11-01";
        $cl_p = $cl - $cl_dr; //echo "=======CL";
        if ($cl_p < 0) {
            $cl_p = 0;
        }
        $cl_p = $cl - $cl_dr; //echo "=======CL";
        $pl_p = $pl - $pl_dr; //echo "====PL";
        if ($pl_p < 0) {
            $pl_p = 0;
        }
        $pl_p1 = $pl_p;
        if ($pl_p >= $cl_limit) {
            $pl_p1 = $cl_limit;
        }
        $sl_p = $sl - $sl_dr; //echo "====SL";
        if ($sl_p > 0) {
            $sl_p = 0;
        }
        $lwp_p = $lwp - $lwp_dr; //echo "====LWP";
        if ($lwp_p > 0) {
            $lwp_p = 0;
        }
        $pal_p = $pal - $pal_dr; //echo "====PAL";
        if ($pal_p > 0) {
            $pal_p = 0;
        }
        $mal_p = $mal - $mal_dr; ////echo "====MAL";
        if ($mal_p > 0) {
            $mal_p = 0;
        }
        $pl_p2 = $pl_p - $pl_p1;
        //        echo "<br>KKR<br>";
        $sq_ins = "INSERT INTO `goodpickborg`.`leave_details` (`sno`, `emp_id`, `cl_cr`, `cl_dr`, `pl_cr`, `pl_dr`, `sl_cr`, `sl_dr`, `lwp_cr`, `lwp_dr`, `pal_cr`, `pal_dr`, `mal_cr`, `mal_dr`,`company_id`,`leave_months`, `add_date`) VALUES (NULL, '$emp_id','$cl_p', '', '$pl_p2', '', '$sl_p', '', '$lwp_p', '', '$pal_p', '', '$mal_p', '', '$company_id','$leave_months',CURRENT_TIMESTAMP);";
        //    echo "<br>";
        mysql_query($sq_ins, $db) or die(mysql_error($db));
    }
}
$evening_25 = "04:30:00";
$evening_26 = "05:00:00";
// if ($today == "01" && $time >= $evening25 && $time < $evening26) {
if ('01' == '01') {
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
        $leave_months = '2026-01-01';
        echo $sq_ins = "INSERT INTO `leave_details` (`sno`, `emp_id`, `cl_cr`, `cl_dr`, `pl_cr`, `pl_dr`, `sl_cr`, `sl_dr`, `lwp_cr`, `lwp_dr`, `pal_cr`, `pal_dr`, `mal_cr`, `mal_dr`,`company_id`,`leave_months`, `add_date`) VALUES (NULL, '$emp_id','$cl', '', '$pl', '', '$sl', '', '$lwp', '', '$pal', '', '$mal', '', '$company_id','$leave_months',CURRENT_TIMESTAMP);";
        mysql_query($sq_ins, $db) or die(mysql_error($db));
    }
}
//---------------------------Leave Cr---------------------------

?>