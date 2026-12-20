
<?php
     include_once('chklogin.php');
     require_once('../config.php');
     if ($val==1){


       
   visited($_SERVER['REMOTE_ADDR'], 'Visited:Print Salary Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  


$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Salary Slip";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')


HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=SalarySlip .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");


?>
<?php

// === SEARCH
$s_date = date('Y-m-d',strtotime($_GET['s_date']));
if(isset($_GET['e_date'])){
	$e_date = date('Y-m-d',strtotime($_GET['e_date']));
} else {
	$e_date = date('Y-m-d');
}

if(!empty($_GET['search'])){
   if( !empty($_GET['month'])){
      $data['month_get'] = $_GET['month'];
      $month = $_GET['month'];
   } else{
      $data['month_get'] = date('m', strtotime("-1 month"));
      $month = date('m', strtotime("-1 month"));
   }
   if( !empty($_GET['year'])){
      $data['year_get'] = $_GET['year'];
      $year = $_GET['year'];
   } else{
      $data['year_get'] = date('Y');
      $year = date('Y');
   }

   $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
   $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
	$aaa="where a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."' and a.name like '%".$_GET['userid']."%' and a.sno like '%".$_GET['sid']."%' and a.company='".$_SESSION['company']."' and a.b_id=0";
} else {
	$month = date('m', strtotime("-1 month"));
   if($month == '12'){
   $year = date("Y",strtotime("-1 year"));
   } else {
   $year = date('Y');
   }
   $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
   $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
   

   $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
}
// === SEARCH #END

$qrytrans="select a.*,  b.*, b.sno as emp_ids, b.report_to, b.department,b.location, b.join_date, b.uan,b.pf as pfemp from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND b.p_type = 'DailyWages' AND b.status != 'Resigned' GROUP BY a.sno order by a.date DESC";
$result1=  mysql_query($qrytrans);

echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";


//Company Holidays --

      echo "sno" ."\t".
      "Reporting Manager" ."\t".
      "Employee ID" ."\t".
      "User ID" ."\t".
      "Employee Name" ."\t".
      "Department" ."\t".
      "Job Location" ."\t".
      "D.O.J" ."\t".
      "Per Hour Amount" ."\t".
      "Working Hours" ."\t".
      "Incentive" ."\t".
      "Performance Sharing Scheme" ."\t".
      "Arrears" ."\t".
      "TDS" ."\t".
      "Other deduction" ."\t".
      "Gross Salary" ."\t".
      "CTC" ."\n";

?>
   
   <?php
   $i=1;
   
   while ($rowtrans = mysql_fetch_array($result1)){
   
      $comp_att="select punch_in, punch_out, work_hour from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and (`date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."') ";
      $ResEmpAtt=  mysql_query($comp_att);
      while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
         $punch_in = $rowEmpAtt['punch_in'];
         $punch_out = $rowEmpAtt['punch_out'];
         $work_hour = $rowEmpAtt['work_hour'];
      }
      $out_time = date("Y-m-d").' '.$punch_out;
      $in_time = date("Y-m-d").' '.$punch_in;
      $to_time = strtotime($out_time);
      $from_time = strtotime($in_time);
      $work_minute = round(abs($to_time - $from_time) / 60,2);

      $per_min_sal = ($rowtrans['basic']/60);
      $totla_payment = ($per_min_sal*$work_minute);
      
      echo $i."\t".
      $rowtrans['report_to']."\t".
      $rowtrans['code']."\t".
      $rowtrans['userid']."\t".
      $rowtrans['name']."\t".
      $rowtrans['department']."\t".
      $rowtrans['location']."\t".
      $rowtrans['join_date']."\t".
      $rowtrans['basic']."\t".
      $work_hour."\t".
      $rowtrans['incentive']."\t".
      $rowtrans['pss']."\t".
      $rowtrans['arrears']."\t".
      $rowtrans['tds']."\t".
      $rowtrans['other']."\t".
      $totla_payment."\t".
      ($totla_payment+$rowtrans['incentive']+$rowtrans['pss']+$rowtrans['arrears']-$rowtrans['tds']-$rowtrans['other'])."\n";
   $i++; 
  
        
   }

   ?>
  



<?php
}
?>


