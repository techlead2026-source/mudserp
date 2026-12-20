<?php
include_once('chklogin.php');
     if ($val==1)
     {

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
    $title = "Leave Calendar Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
   $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
   HEADER("Content-Type: application/$file_type");
   HEADER("Content-Disposition: attachment; filename=Leave_Details .$file_ending");
   HEADER("Pragma: no-cache");
   HEADER("Expires: 0");
//$date_c = date('Y-m');
//        $date_c2 = date('Y-m-d');
$aaa = "eid like '%" . $_GET['empcode'] . "%' and company='" . $_SESSION['company'] . "'";
    $date_c = $_GET['year']."-".$_GET['month']; //date('Y-m');
     $a_date = $_GET['year']."-".$_GET['month']."-".date('d');
    $date_c2 =date("Y-m-t", strtotime($a_date));
	
	$qryClLimit="select cl_limit from public_settings where company='".$_SESSION['company']."'";  //	
$qryClLimit = mysql_query($qryClLimit, $db) or die (mysql_error($db));
while ($qryClLimit = mysql_fetch_array($qryClLimit)){
    $cl_limit=$qryClLimit['cl_limit'];
}
	

    
    echo ' <table class="table table-border"  >
                         <tr>
                             <th rowspan="2">sno</th>
                            <th rowspan="2">Emp.Id</th>
                            <th rowspan="2">Employee Name</th>
                            <th rowspan="2">Designation</th>
                            <th colspan="6">Opening Balance</th>
                            <th colspan="6">Leave Availed</th>
                            <th colspan="6">Closing Balance</th> 
                        </tr>
                        <tr class="te"> 
                            <th>cl</th><th>pl</th><th>sl</th><th>lwp</th><th>pal</th><th>mal</th> 
                            <th>cl</th><th>pl</th><th>sl</th><th>lwp</th><th>pal</th><th>mal</th> 
                            <th>cl</th><th>pl</th><th>sl</th><th>lwp</th><th>pal</th><th>mal</th> 
                        </tr>';
   $qrytrans="select * from `employee` where ".$aaa."  AND (p_type != 'Resigned' AND p_type != 'Terminated' AND p_type != '') order by sno desc"; 
						 $rstrans = $conn->query($qrytrans);
                                                    $i=1;  
							$o=0;
                                while ($rowtrans = $rstrans->fetch_assoc())
{ 
                            $re_days=0; 
                            $emp_id = $rowtrans['sno'];

                            


            
// Opening Balannce  
$opening_cl = $opening_pl = $opening_sl = $opening_lwp = $opening_pal = $opening_mal = 0; 

$cl = $pl = $sl = $lwp = $pal = $mal = $pl_last_year =0;
$cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr = $pl_last_year_dr =0;

if(!empty($_GET['month'])){
    $mnts = ($_GET['month']-1);
    $curr_mnts = $_GET['month'];
    if($mnts < 10){
        $mnts = '0'.$mnts;
    } else {
        $mnts = $mnts;
    }
    $yrs = $_GET['year'];
    $prev_yrs = ($_GET['year']-1);
    $stat_date_year = date("$yrs-01-01");
    $last_date_prv_month = date("$yrs-$mnts-d", strtotime("last day of this month"));
    $curr_month_one = date("$yrs-$curr_mnts-01");
    // $curr_month_last = date("$yrs-$curr_mnts-d", strtotime("last day of this month"));
	$curr_month_last = date('Y-m-d', strtotime("last day of $yrs-$curr_mnts"));
    $prev_yrs_frst = date("$prev_yrs-01-01");
    $prev_yrs_last = date("$prev_yrs-12-31");
} else {
    $prev_yrs = date("Y",strtotime("-1 year"));
    $stat_date_year = date('Y-01-01');
    $last_date_prv_month = date('Y-m-d', strtotime('last day of previous month'));
    $curr_month_one = date("Y-m-01");
    $curr_month_last = date("Y-m-d");
    $prev_yrs_frst = date("$prev_yrs-01-01");
    $prev_yrs_last = date("$prev_yrs-12-31");
}

// Last Year pl get
 $qrytran_2="select pl_cr, pl_dr from `leave_details` where `company_id` = '".$_SESSION['company_id']."' AND emp_id ='$emp_id' and (leave_months >= '$prev_yrs_frst' AND leave_months <= '$prev_yrs_last'  )";
$rstran_s2 = $conn->query($qrytran_2);
while ($row2 = $rstran_s2->fetch_assoc()) {
    $pl_last_year +=$row2['pl_cr'];  
    $pl_last_year_dr +=$row2['pl_dr'];
}

$last_year_pl_remain = ($pl_last_year - $pl_last_year_dr);
if($cl_limit < $last_year_pl_remain){
    $nxt_year_fwd = $cl_limit;
} else {
    $nxt_year_fwd = $last_year_pl_remain;
}
// Last Month Credit - debit
//$qrytran_2="select * from `leave_details` where `company_id` = '".$_SESSION['company_id']."' AND emp_id ='$emp_id' and (leave_months >= '$stat_date_year' AND leave_months <= '$last_date_prv_month'  )";
$qrytran_2 = "
SELECT 
    DATE_FORMAT(leave_months,'%Y-%m') as leave_month,

    SUM(cl_cr) as cl_cr,
    SUM(cl_dr) as cl_dr,

    SUM(pl_cr) as pl_cr,
    SUM(pl_dr) as pl_dr,
	
	 SUM(sl_cr) as sl_cr,
    SUM(sl_dr) as sl_dr,
	
	 SUM(lwp_cr) as lwp_cr,
    SUM(lwp_dr) as lwp_dr,
	
	SUM(pal_cr) as pal_cr,
    SUM(pal_dr) as pal_dr,
	
	SUM(mal_cr) as mal_cr,
    SUM(mal_dr) as mal_dr

FROM leave_details

WHERE company_id = '".$_SESSION['company_id']."'
AND emp_id = '$emp_id'
AND leave_months >= '$stat_date_year'
AND leave_months <= '$last_date_prv_month'

GROUP BY DATE_FORMAT(leave_months,'%Y-%m')
ORDER BY leave_month ASC
";

$rstran_s2 = $conn->query($qrytran_2);
while ($row2 = $rstran_s2->fetch_assoc()) { 
     // $cl   += $row2['cl_balance'];
         $cl = $row2['cl_cr'] - $row2['cl_dr'];
         $pl = $row2['pl_cr'] - $row2['pl_dr'];
         $sl = $row2['sl_cr'] - $row2['sl_dr'];
         $lwp = $row2['lwp_cr'] - $row2['lwp_dr'];
         $pal = $row2['pal_cr'] - $row2['pal_dr'];
         $mal = $row2['mal_cr'] - $row2['mal_dr'];
    // $pl   += $row2['pl_balance'];
    // $sl   += $row2['sl_balance'];
    // $lwp  += $row2['lwp_balance'];
    // $pal  += $row2['pal_balance'];
    // $mal  += $row2['mal_balance'];
}
// Current month leave
$cl1 = $pl1 = $sl1 = $lwp1 = $pal1 = $mal1 = "0";
$cl_dr1 = $pl_dr1 = $sl_dr1 = $lwp_dr1 = $pal_dr1 = $mal_dr1 = "0";
$qrytran_21="select * from `leave_details` where 1 AND `company_id` = '".$_SESSION['company_id']."' AND emp_id ='$emp_id' and (leave_months >= '$curr_month_one' AND leave_months <= '$curr_month_last' ) ";
$rstran_s21 = $conn->query($qrytran_21);
while ($row21 = $rstran_s21->fetch_assoc()) { 
    $cl1 +=$row21['cl_cr']; 
    $pl1 +=$row21['pl_cr']; 
    $sl1 +=$row21['sl_cr']; 
    $lwp1 +=$row21['lwp_cr']; 
    $pal1 +=$row21['pal_cr']; 
    $mal1 +=$row21['mal_cr'];
    $cl_dr1 +=$row21['cl_dr']; 
    $pl_dr1 +=$row21['pl_dr']; 
    $sl_dr1 +=$row21['sl_dr']; 
    $lwp_dr1 +=$row21['lwp_dr']; 
    $pal_dr1 +=$row21['pal_dr']; 
    $mal_dr1 +=$row21['mal_dr']; 
}
//====

$cl_cr_dr = $cl;
if($cl_cr_dr <= 0){
    $cl_cr_dr = 0;
} else {
    $cl_cr_dr = $cl_cr_dr;
}
$opening_cl = ($cl_cr_dr + $cl1);
//==
$pl_cr_dr = $pl;
if($pl_cr_dr <= 0){
    $pl_cr_dr = 0;
} else {
    $pl_cr_dr = $pl_cr_dr;
}
$opening_pl = ($pl_cr_dr + $pl1 + $nxt_year_fwd);
//==
$sl_cr_dr = $sl;
if($sl_cr_dr <= 0){
    $sl_cr_dr = 0;
} else {
    $sl_cr_dr = $sl_cr_dr;
}
$opening_sl = ($sl_cr_dr + $sl1);
//==
$lwp_cr_dr = $lwp;
if($lwp_cr_dr <= 0){
    $lwp_cr_dr = 0;
} else {
    $lwp_cr_dr = $lwp_cr_dr;
}
$opening_lwp = ($lwp_cr_dr + $lwp1);
//==
$pal_cr_dr = $pal;
if($pal_cr_dr <= 0){
    $pal_cr_dr = 0;
} else {
    $pal_cr_dr = $pal_cr_dr;
}
$opening_pal = ($pal_cr_dr + $pal1);
//==
$mal_cr_dr = $mal;
if($mal_cr_dr <= 0){
    $mal_cr_dr = 0;
} else {
    $mal_cr_dr = $mal_cr_dr;
}
$opening_mal = ($mal_cr_dr + $mal1);  

                                                                 
                                                                
                                                            
								//echo $name;
								$j=(($_REQUEST['p']-1)*15)+$i; 
								echo '<tr id="row'.$j.'">';
								echo '<td>'.$i.'</td>';								
							    echo '<td>'.$rowtrans['eid'].'</td>';
							    echo '<td>'.$rowtrans['name'].'</td>'; 
							    echo '<td>'.$rowtrans['designation'].'</td>'; 
							    echo '<td>'.$opening_cl.'</td>'; 
							    echo '<td>'.$opening_pl.'</td>'; 
							    echo '<td>'.$opening_sl.'</td>'; 
							    echo '<td>'.$opening_lwp.'</td>'; 
							    echo '<td>'.$opening_pal.'</td>'; 
							    echo '<td>'.$opening_mal.'</td>';  
							    echo '<td>'; ?>

                               
                                
                                <?php echo $cl_dr1.'</td>'; 
							    echo '<td>'.$pl_dr1.'</td>'; 
							    echo '<td>'.$sl_dr1.'</td>'; 
							    echo '<td>'.$lwp_dr1.'</td>'; 
							    echo '<td>'.$pal_dr1.'</td>'; 
							    echo '<td>'.$mal_dr1.'</td>';                                                           
                                echo '<td>'.($opening_cl-$cl_dr1).'</td>'; 
							    echo '<td>'.($opening_pl-$pl_dr1).'</td>'; 
							    echo '<td>'.($opening_sl-$sl_dr1).'</td>'; 
							    echo '<td>'.($opening_lwp-$lwp_dr1).'</td>'; 
							    echo '<td>'.($opening_pal-$pal_dr1).'</td>'; 
							    echo '<td>'.($opening_mal-$mal_dr1).'</td>'; 
                                echo '</tr>';
								$i++;
							}
                                                        echo "</table>";
     }
                                                        