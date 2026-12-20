<!DOCTYPE html>
<?php 
include_once('chklogin.php');
     if ($val==1)
     {


        function total_weekly_off($month,$year,$day){
            $sundays=0;
            $total_days=cal_days_in_month(CAL_GREGORIAN, $month, $year);
            for($i=1;$i<=$total_days;$i++)
            if(date('N',strtotime($year.'-'.$month.'-'.$i))==$day)
            $sundays++;
            return $sundays;
         }


        function pf_employee_amount($sal_id, $date, $db){

            // == Public Setting -- 
            $qrytrans="select * from public_settings where company='".$_SESSION['company']."'";  //	
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
            while ($rowtrans = mysql_fetch_array($rstrans)){    
                //PF Setting
                $pf_setting=$rowtrans['pf_setting'];
                $PF_val=$rowtrans['PF_val'];
                $pf_amount_limit = $rowtrans['pf_amount_limit'];
                $esi_amount_limit = $rowtrans['esi_amount_limit'];
                $pf_per = $rowtrans['pf_per'];
                $grs_lmt_emplr_pf = $rowtrans['grs_lmt_emplr_pf'];
                $emplr_pf_limit = $rowtrans['emplr_pf_limit'];
                $emplr_pf_per = $rowtrans['emplr_pf_per'];
                // ESI Setting
                $esi_setting = $rowtrans['esi_setting'];
                $esi = $rowtrans['esi'];
                $esi_per = $rowtrans['esi_per'];
                $grs_lmt_emplr_esi = $rowtrans['grs_lmt_emplr_esi'];
                $emplr_esi_per = $rowtrans['emplr_esi_per'];
    
                $emp_welf_amt = $rowtrans['emp_welf_amt'];
                $emplr_welf_amt = $rowtrans['emplr_welf_amt'];
            }
    
            $qrytrans="select pf_emp_cal, gross_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
            while ($rowtrans = mysql_fetch_array($rstrans)){ 
                $pf_emp_cal = $rowtrans['pf_emp_cal'];
                $gross_sal_cal=$rowtrans['gross_sal_cal'];
            }
    
            $gross_sal_cal = explode(",",$gross_sal_cal);
            $pf_emp_cal = explode(",", $pf_emp_cal);
           
    
            $month = date('m', strtotime($date));
            $year = date('Y', strtotime($date));
            $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
            $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
            $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
            $qrytrans="select a.*,  b.emp_tBouns, b.emp_tVehicle_maintenance1, b.emp_tVehicle_maintenance2, b.emp_tVehicle_maintenance, b.emp_tCompensatory, b.mobile_allownce, b.sno as emp_ids from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND a.sno = '".$sal_id."' GROUP BY a.sno order by a.date DESC";
            $result1=  mysql_query($qrytrans);
            while ($rowtrans = mysql_fetch_array($result1)){
    
                
                $gross_salary="0";
                foreach($gross_sal_cal as $gCal){
                    if($gCal == '1'){
                        $gross_salary += $rowtrans['basic'];
                    }
                    if($gCal == '2'){
                        $gross_salary += $rowtrans['hra'];
                    }
                    if($gCal == '3'){
                        $gross_salary += $rowtrans['ta'];
                    }
                    if($gCal == '4'){
                        $gross_salary += $rowtrans['ea'];
                    }
                    if($gCal == '5'){
                        $gross_salary += $rowtrans['emp_tBouns'];
                    }
                    if($gCal == '6'){
                        $gross_salary += $rowtrans['emp_tVehicle_maintenance1'];
                    }
                    if($gCal == '7'){
                        $gross_salary += $rowtrans['emp_tVehicle_maintenance2'];
                    }
                    if($gCal == '8'){
                        $gross_salary += $rowtrans['emp_tVehicle_maintenance'];
                    }
                    if($gCal == '9'){
                        $gross_salary += $rowtrans['emp_tCompensatory'];
                    }
                    if($gCal == '10'){
                        $gross_salary += $rowtrans['incentive'];
                    }
                    if($gCal == '11'){
                        $gross_salary += $rowtrans['pss'];
                    }
                    if($gCal == '12'){
                        $gross_salary += $rowtrans['arrears'];
                    }
                    if($gCal == '13'){
                        $gross_salary += $rowtrans['mobile_allownce'];
                    }
                    if($gCal == '14'){
                        $gross_salary -= $rowtrans['other'];
                    }
                    if($gCal == '15'){
                        $gross_salary -= $rowtrans['tds'];
                    }
                }
                
    
                //PF Employee --
                if(!empty($pf_emp_cal)){
                    $pf_empVal = "0";
                    foreach($pf_emp_cal as $gCal){
                        if($gCal == '1'){
                            $pf_empVal += $rowtrans['basic'];
                        }
                        if($gCal == '2'){
                            $pf_empVal += $rowtrans['hra'];
                        }
                        if($gCal == '3'){
                            $pf_empVal += $rowtrans['ta'];
                        }
                        if($gCal == '4'){
                            $pf_empVal += $rowtrans['ea'];
                        }
                        if($gCal == '5'){
                            $pf_empVal += $rowtrans['emp_tBouns'];
                        }
                        if($gCal == '6'){
                            $pf_empVal += $rowtrans['emp_tVehicle_maintenance1'];
                        }
                        if($gCal == '7'){
                            $pf_empVal += $rowtrans['emp_tVehicle_maintenance2'];
                        }
                        if($gCal == '8'){
                            $pf_empVal += $rowtrans['emp_tVehicle_maintenance'];
                        }
                        if($gCal == '9'){
                            $pf_empVal += $rowtrans['emp_tCompensatory'];
                        }
                        if($gCal == '10'){
                            $pf_empVal += $rowtrans['incentive'];
                        }
                        if($gCal == '11'){
                            $pf_empVal += $rowtrans['pss'];
                        }
                        if($gCal == '12'){
                            $pf_empVal += $rowtrans['arrears'];
                        }
                        if($gCal == '13'){
                            $pf_empVal += $rowtrans['mobile_allownce'];
                        }
                        if($gCal == '14'){
                            $pf_empVal -= $rowtrans['other'];
                        }
                        if($gCal == '15'){
                            $pf_empVal -= $rowtrans['tds'];
                        }
                    }
                    $tot_pf_employee = ($gross_salary - $pf_empVal);
                } else {
                    $tot_pf_employee = $gross_salary;
                }
                if($tot_pf_employee > $PF_val){
                    $pf_employee = $pf_amount_limit;
                } else {
                    $pf_employee = ($tot_pf_employee*$pf_per)/100;
                }
                if($pf_setting == "Yes"){
                    $pf_employee = $pf_employee;
                } else {
                    $pf_employee = "0";
                }
    
            }
            return $pf_employee;
          }
    
    
          function esi_employee_amount($sal_id, $date, $db){
    
            // == Public Setting -- 
            $qrytrans="select * from public_settings where company='".$_SESSION['company']."'";  //	
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
            while ($rowtrans = mysql_fetch_array($rstrans)){    
                //PF Setting
                $pf_setting=$rowtrans['pf_setting'];
                $PF_val=$rowtrans['PF_val'];
                $pf_amount_limit = $rowtrans['pf_amount_limit'];
                $esi_amount_limit = $rowtrans['esi_amount_limit'];
                $pf_per = $rowtrans['pf_per'];
                $grs_lmt_emplr_pf = $rowtrans['grs_lmt_emplr_pf'];
                $emplr_pf_limit = $rowtrans['emplr_pf_limit'];
                $emplr_pf_per = $rowtrans['emplr_pf_per'];
                // ESI Setting
                $esi_setting = $rowtrans['esi_setting'];
                $esi = $rowtrans['esi'];
                $esi_per = $rowtrans['esi_per'];
                $grs_lmt_emplr_esi = $rowtrans['grs_lmt_emplr_esi'];
                $emplr_esi_per = $rowtrans['emplr_esi_per'];
    
                $emp_welf_amt = $rowtrans['emp_welf_amt'];
                $emplr_welf_amt = $rowtrans['emplr_welf_amt'];
            }
    
            
            $qrytrans="select esi_emp_cal, gross_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
            while ($rowtrans = mysql_fetch_array($rstrans)){ 
                $esi_emp_cal = $rowtrans['esi_emp_cal'];
                $gross_sal_cal=$rowtrans['gross_sal_cal'];
            }
    
            $gross_sal_cal = explode(",",$gross_sal_cal);
            $esi_emp_cal = explode(",", $esi_emp_cal);
           
    
            $month = date('m', strtotime($date));
            $year = date('Y', strtotime($date));
            $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
            $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
            $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
            $qrytrans="select a.*,  b.emp_tBouns, b.emp_tVehicle_maintenance1, b.emp_tVehicle_maintenance2, b.emp_tVehicle_maintenance, b.emp_tCompensatory, b.mobile_allownce, b.sno as emp_ids from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND a.sno = '".$sal_id."' GROUP BY a.sno order by a.date DESC";
            $result1=  mysql_query($qrytrans);
            while ($rowtrans = mysql_fetch_array($result1)){
    
                $gross_salary="0";
                foreach($gross_sal_cal as $gCal){
                    if($gCal == '1'){
                        $gross_salary += $rowtrans['basic'];
                    }
                    if($gCal == '2'){
                        $gross_salary += $rowtrans['hra'];
                    }
                    if($gCal == '3'){
                        $gross_salary += $rowtrans['ta'];
                    }
                    if($gCal == '4'){
                        $gross_salary += $rowtrans['ea'];
                    }
                    if($gCal == '5'){
                        $gross_salary += $rowtrans['emp_tBouns'];
                    }
                    if($gCal == '6'){
                        $gross_salary += $rowtrans['emp_tVehicle_maintenance1'];
                    }
                    if($gCal == '7'){
                        $gross_salary += $rowtrans['emp_tVehicle_maintenance2'];
                    }
                    if($gCal == '8'){
                        $gross_salary += $rowtrans['emp_tVehicle_maintenance'];
                    }
                    if($gCal == '9'){
                        $gross_salary += $rowtrans['emp_tCompensatory'];
                    }
                    if($gCal == '10'){
                        $gross_salary += $rowtrans['incentive'];
                    }
                    if($gCal == '11'){
                        $gross_salary += $rowtrans['pss'];
                    }
                    if($gCal == '12'){
                        $gross_salary += $rowtrans['arrears'];
                    }
                    if($gCal == '13'){
                        $gross_salary += $rowtrans['mobile_allownce'];
                    }
                    if($gCal == '14'){
                        $gross_salary -= $rowtrans['other'];
                    }
                    if($gCal == '15'){
                        $gross_salary -= $rowtrans['tds'];
                    }
                }
                
    
                //ESI Employee
                if(!empty($esi_emp_cal)){
                    $esi_empVal = "0";
                    foreach($esi_emp_cal as $gCal){
                    if($gCal == '1'){
                        $esi_empVal += $rowtrans['basic'];
                    }
                    if($gCal == '2'){
                        $esi_empVal += $rowtrans['hra'];
                    }
                    if($gCal == '3'){
                        $esi_empVal += $rowtrans['ta'];
                    }
                    if($gCal == '4'){
                        $esi_empVal += $rowtrans['ea'];
                    }
                    if($gCal == '5'){
                        $esi_empVal += $rowtrans['emp_tBouns'];
                    }
                    if($gCal == '6'){
                        $esi_empVal += $rowtrans['emp_tVehicle_maintenance1'];
                    }
                    if($gCal == '7'){
                        $esi_empVal += $rowtrans['emp_tVehicle_maintenance2'];
                    }
                    if($gCal == '8'){
                        $esi_empVal += $rowtrans['emp_tVehicle_maintenance'];
                    }
                    if($gCal == '9'){
                        $esi_empVal += $rowtrans['emp_tCompensatory'];
                    }
                    if($gCal == '10'){
                        $esi_empVal += $rowtrans['incentive'];
                    }
                    if($gCal == '11'){
                        $esi_empVal += $rowtrans['pss'];
                    }
                    if($gCal == '12'){
                        $esi_empVal += $rowtrans['arrears'];
                    }
                    if($gCal == '13'){
                        $esi_empVal += $rowtrans['mobile_allownce'];
                    }
                    if($gCal == '14'){
                        $esi_empVal -= $rowtrans['other'];
                    }
                    if($gCal == '15'){
                        $esi_empVal -= $rowtrans['tds'];
                    }
                    }
                    $tot_esi_employee = ($gross_salary - $esi_empVal);
                } else {
                    $tot_esi_employee = $gross_salary;
                }
                if($tot_esi_employee > $esi){
                    $esi_employee = $esi_amount_limit;
                } else {
                    $esi_employee = ($tot_esi_employee*$esi_per)/100;
                }
                if($esi_setting == "Yes"){
                    $esi_employee = $esi_employee;
                } else {
                    $esi_employee = "0";
                }
    
            }
            return $esi_employee;
          }

          function gross_amount($sal_id, $date, $db){


            $qrytrans="select gross_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
            while ($rowtrans = mysql_fetch_array($rstrans)){ 
                $gross_sal_cal=$rowtrans['gross_sal_cal'];
            }
    
            $gross_sal_cal = explode(",",$gross_sal_cal);
           
            $month = date('m', strtotime($date));
            $year = date('Y', strtotime($date));
            $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
            $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
            $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
            $qrytrans="select a.*,  b.emp_tBouns, b.emp_tVehicle_maintenance1, b.emp_tVehicle_maintenance2, b.emp_tVehicle_maintenance, b.emp_tCompensatory, b.mobile_allownce, b.sno as emp_ids from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND a.sno = '".$sal_id."' GROUP BY a.sno order by a.date DESC";
            $result1=  mysql_query($qrytrans);
            while ($rowtrans = mysql_fetch_array($result1)){
    
                
                $gross_salary="0";
                foreach($gross_sal_cal as $gCal){
                    if($gCal == '1'){
                        $gross_salary += $rowtrans['basic'];
                    }
                    if($gCal == '2'){
                        $gross_salary += $rowtrans['hra'];
                    }
                    if($gCal == '3'){
                        $gross_salary += $rowtrans['ta'];
                    }
                    if($gCal == '4'){
                        $gross_salary += $rowtrans['ea'];
                    }
                    if($gCal == '5'){
                        $gross_salary += $rowtrans['emp_tBouns'];
                    }
                    if($gCal == '6'){
                        $gross_salary += $rowtrans['emp_tVehicle_maintenance1'];
                    }
                    if($gCal == '7'){
                        $gross_salary += $rowtrans['emp_tVehicle_maintenance2'];
                    }
                    if($gCal == '8'){
                        $gross_salary += $rowtrans['emp_tVehicle_maintenance'];
                    }
                    if($gCal == '9'){
                        $gross_salary += $rowtrans['emp_tCompensatory'];
                    }
                    if($gCal == '10'){
                        $gross_salary += $rowtrans['incentive'];
                    }
                    if($gCal == '11'){
                        $gross_salary += $rowtrans['pss'];
                    }
                    if($gCal == '12'){
                        $gross_salary += $rowtrans['arrears'];
                    }
                    if($gCal == '13'){
                        $gross_salary += $rowtrans['mobile_allownce'];
                    }
                    if($gCal == '14'){
                        $gross_salary -= $rowtrans['other'];
                    }
                    if($gCal == '15'){
                        $gross_salary -= $rowtrans['tds'];
                    }
                }
            }
            return $gross_salary;
          }


          function net_payable($sal_id, $date, $gross_salary, $pf_employee, $esi_employee, $db){

            // == Public Setting -- 
            $emp_welf_amt = "";
            $emplr_welf_amt = "";
            $qrytrans="select emp_welf_amt, emplr_welf_amt from public_settings where company='".$_SESSION['company']."'";  //	
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
            while ($rowtrans = mysql_fetch_array($rstrans)){    
                $emp_welf_amt = $rowtrans['emp_welf_amt'];
                $emplr_welf_amt = $rowtrans['emplr_welf_amt'];
            }

            $qrytrans="select net_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
            $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
            while ($rowtrans = mysql_fetch_array($rstrans)){ 
                $net_sal_cal=$rowtrans['net_sal_cal'];
            }
            $net_sal_cal = explode(",",$net_sal_cal);
           
            $month = date('m', strtotime($date));
            $year = date('Y', strtotime($date));
            $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
            $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
            $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
            $qrytrans="select a.*,  b.emp_tBouns, b.emp_tVehicle_maintenance1, b.emp_tVehicle_maintenance2, b.emp_tVehicle_maintenance, b.emp_tCompensatory, b.mobile_allownce, b.sno as emp_ids from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND a.sno = '".$sal_id."' GROUP BY a.sno order by a.date DESC";
            $result1=  mysql_query($qrytrans);
            while ($rowtrans = mysql_fetch_array($result1)){
    
                if(!empty($net_sal_cal)){
                    $net_salVal = "0";
                    foreach($net_sal_cal as $gCal){
                       if($gCal == '1'){
                          $net_salVal += $pf_employee;
                       }
                       if($gCal == '2'){
                          $net_salVal += $esi_employee;
                       }
                       if($gCal == '3'){
                          $net_salVal += $emp_welf_amt;
                       }
                       if($gCal == '4'){
                          $net_salVal += $emplr_welf_amt;
                       }
                    }
                    $net_salary = ($gross_salary - $net_salVal);
                } else {
                    $net_salary = $gross_salary;
                }
            }
            return $net_salary;
          }

	$qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency']; 
	 
	$qrytra="select * from salary where sno='".$_REQUEST['sno']."' and company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $name = $rst['name'];
	  
	  $qrytra1="select * from employee where name='".$name."' and company='".$_SESSION['company']."'";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);
//      print_r($rst1);
	  
	
?>
<html>
<head>
<?php include_once('head.php'); ?>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<script src="../js/toword.js" type="text/javascript"></script>
<link href="../css/print.css" rel="stylesheet" type="text/css" media="print" />
<style type="text/css" media="screen">

body {
		margin-left: auto;
        margin-right: auto;
		height: 942px;
        width: 700px;
		padding-right:auto !important;
		margin-right:auto !important;
	}
	
.style2 {font-family: Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; text-decoration:none; }


</style>



</head>
<body>

<div>
    <h1>&nbsp;<br><br><br></h1>
<h3 style="text-align:center;"><U><b>Salary Slip</b></U></h3>
</div>
</br></br>
<div>
<h5 style="float:left;"><b>&nbsp;&nbsp;&nbsp;M/S <?php echo $_SESSION['company']; ?></b></h5>
<h5 style="float:right;"><?php echo $rst['month']; ?>&nbsp;&nbsp;&nbsp;</h5>
</div>

<div>
<table style="background-color:#dae6f0; border:1px solid #F2F2F2; width:700px;">
<tr>
<td style="background-color:#dae6f0;">
<b>&nbsp;&nbsp;Name of Employee:</b></td>
<td><?php echo $name; ?></td>
<td><b>PAN Card No.:</b></td>
<td><?php echo $rst1['pan']; ?></td>
</tr>
<tr><td>
<b>&nbsp;&nbsp;Employee Code:</b></td>
<td><?php echo $rst1['eid']; ?></td>
<td><b>ESI No:</b></td>
<td><?php echo $rst1['esi']; ?></td>
</tr>
<tr><td><b>&nbsp;&nbsp;Job Type:</b></td>
<td><?php echo $rst['job_type']; ?></td>
<td><b>PF Account No:</b></td>
<td><?php echo $rst1['pf']; ?></td>
</tr>
<tr><td><b>&nbsp;&nbsp;Number of Leaves:</td>
<td><?php echo $rst['nnpl']; ?></td>
<td><b>Reporting at:</b></td>
<td><?php echo $rst1['location']; $a=0; ?></td>
</tr></table>

</div>
<br />
<div>
<table border=1 style="background-color:#dae6f0; border:1px solid #F2F2F2; width:700px;">
    <tr>
        <td>
            <table border=1 style="background-color:#dae6f0; border:1px solid #F2F2F2;    width: 100%;">
                
<tr>
    <th colspan="2" style="text-align:center;background-color:#dae6f0; border:1px solid #F2F2F2;">Salary Particulars</th>

<tr><td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;Basic Salary
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['basic']); ?>
</td>
 
</tr>
<?php if($rst['hra']>0) {?>
<tr><td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;HRA (House Rent Allowance)
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['hra']); ?>
</td>
 
</tr><?php } else {$a++;} ?>
<?php if($rst['ea']>0) {?>
<tr><td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;Education allowance
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['ea']); ?>
</td>
 
</tr><?php } else {$a++;} ?>
<?php if($rst['ta']>0) {?>
<tr><td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;Transport Allowance
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['ta']); ?>
</td>
 
</tr><?php } else {$a++;} ?>
<?php if($rst['emp_tCompensatory']>0) {?>
<tr><td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;Compensatory Allowance
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['emp_tCompensatory']); ?>
</td>
 
</tr> <?php } else {$a++;} ?>
<?php if($rst['incentive']>0) {?>
<tr><td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;Incentive
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['incentive']); ?>
</td>
 
</tr> <?php } else {$a++;} ?>
<?php if($rst['bonus']>0) {?>
<tr>
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;Medical Allowance
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['bonus']); ?>
</td>
 
</tr>
<?php } else {$a++;} ?>
<?php if($rst['pss']>0) {?>
<tr>
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;Performance Sharing Scheme
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['pss']); ?>
</td> 
</tr>
<?php } else {$a++;} ?>
<?php
for($rr=0;$rr<$a;$rr++){
     echo "<tr><td style='background-color:#dae6f0; border:1px solid #F2F2F2;'>&nbsp;</td><td style='background-color:#dae6f0; border:1px solid #F2F2F2;'>&nbsp;</td></tr>";
}
?>
<!--<tr><td  style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right;">
<b>Salary Before Deductions: </b>
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
<b>&nbsp;&nbsp;<?php print_r($rst['nsbd']); ?></b>
</td>
 
</tr>-->
            </table>
        </td>
        <td>
            <table border=1 style="background-color:#dae6f0; border:1px solid #F2F2F2;    width: 100%;">
                
<tr>
    <th colspan="2" style="text-align:center;background-color:#dae6f0; border:1px solid #F2F2F2;">Deductions</th>
</tr>

<tr> 
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;PF 
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php echo $pf_employee_amt = pf_employee_amount($rst['sno'], $rst['date'], $db); ?>
</td>
</tr>

<tr> 
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;ESI 
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php echo $esi_employee_amt = esi_employee_amount($rst['sno'], $rst['date'], $db); ?>
</td>
</tr>

<tr> 
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;TDS/Tax
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['tds']); ?>
</td>
</tr>

<tr> 
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;Other Deduction
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['other']); ?>
</td>
</tr>


<?php

$qrytrans="select * from public_settings where company='".$_SESSION['company']."'";  //	
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($rstrans)){    
   //PF Setting
   $pf_setting=$rowtrans['pf_setting'];
   $PF_val=$rowtrans['PF_val'];
   $pf_amount_limit = $rowtrans['pf_amount_limit'];
   $esi_amount_limit = $rowtrans['esi_amount_limit'];
   $pf_per = $rowtrans['pf_per'];
   $grs_lmt_emplr_pf = $rowtrans['grs_lmt_emplr_pf'];
   $emplr_pf_limit = $rowtrans['emplr_pf_limit'];
   $emplr_pf_per = $rowtrans['emplr_pf_per'];
   // ESI Setting
   $esi_setting = $rowtrans['esi_setting'];
   $esi = $rowtrans['esi'];
   $esi_per = $rowtrans['esi_per'];
   $grs_lmt_emplr_esi = $rowtrans['grs_lmt_emplr_esi'];
   $emplr_esi_per = $rowtrans['emplr_esi_per'];
   // Attendance Setting
   $weekly_off = $rowtrans['weekly_off'];
   $atten_set=$rowtrans['atten_set'];
   $basic_in_time = $rowtrans['Punch_in'];
	$basic_out_time = $rowtrans['Punch_out'];
   $basic_late_inc = $rowtrans['Punch_limit'];
   $late_early_count = $rowtrans['late_early_count'];
   $late_early_amt = $rowtrans['late_early_amt'];
   $late_early_amt1 = $rowtrans['late_early_amt1'];

   $emp_welf_amt = $rowtrans['emp_welf_amt'];
   $emplr_welf_amt = $rowtrans['emplr_welf_amt'];

   // Leave Holidays ---
   $cl_comp=$rowtrans['cl'];
   $pl_comp=$rowtrans['pl'];
   $sl_comp=$rowtrans['sl'];
   $lwp_comp=$rowtrans['lwp'];
   $pal_comp=$rowtrans['pal'];
   $mal_comp=$rowtrans['mal'];
   
   $cl1_comp=$rowtrans['cl1'];
   $pl1_comp=$rowtrans['pl1'];
   $sl1_comp=$rowtrans['sl1'];
   $lwp1_comp=$rowtrans['lwp1'];
   $pal1_comp=$rowtrans['pal1'];
   $mal1_comp=$rowtrans['mal1'];
   
   $cl2_comp=$rowtrans['cl2'];
   $pl2_comp=$rowtrans['pl2'];
   $sl2_comp=$rowtrans['sl2'];
   $lwp2_comp=$rowtrans['lwp2'];
   $pal2_comp=$rowtrans['pal2'];
   $mal2_comp=$rowtrans['mal2'];

}

// For Exta Income
$dayStartBefore1 = strtotime("-$basic_late_inc minutes", strtotime($basic_in_time));
$dayStartTime1 = date('H:i:s', $dayStartBefore1);
$dayEndBefore1 = strtotime("+$basic_late_inc minutes", strtotime($basic_out_time));
$dayEndTime1 = date('H:i:s', $dayEndBefore1);

// For Late Deduct
$dayStartBefore = strtotime("+$basic_late_inc minutes", strtotime($basic_in_time));
$dayStartTime = date('H:i:s', $dayStartBefore);
$dayEndBefore = strtotime("-$basic_late_inc minutes", strtotime($basic_out_time));
$dayEndTime = date('H:i:s', $dayEndBefore);


$month = date('m', strtotime($rst['date']));
$year = date('Y', strtotime($rst['date']));
$firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
$lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
// Attendance
$attendance = "0";
$paid_days = "0";
$comp_att="select COUNT(id) as workingDayss from `attendance` where name = '".$rst1['name']."' AND company_id='".$_SESSION['company_id']."' and (`date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."') ";
$ResEmpAtt=  mysql_query($comp_att);
while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
   $attendance = $rowEmpAtt['workingDayss'];
}
// Paid Leave ---
$cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr = 0;
$comp_att="select cl_dr, pl_dr, sl_dr, lwp_dr, pal_dr, mal_dr FROM `leave_details` where emp_id = '".$rst1['sno']."' AND lwp_cr != '1' AND company_id='".$_SESSION['company_id']."' and (`leave_months` >= '".$firstDayPrevMonth."' AND `leave_months` <= '".$lastDayPrevMonth."') ";
$ResEmpAtt=  mysql_query($comp_att);
while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
   $cl_dr +=$row2['cl_dr']; 
   $pl_dr +=$row2['pl_dr']; 
   $sl_dr +=$row2['sl_dr']; 
   $lwp_dr +=$row2['lwp_dr']; 
   $pal_dr +=$row2['pal_dr']; 
   $mal_dr +=$row2['mal_dr'];
}
if($rst1['p_type'] == 'Contract'){
   if($cl1_comp < $cl_dr){
      $cl_avl = $cl1_comp;
   } else {
      $cl_avl = $cl_dr;
   }
   if($pl1_comp < $pl_dr){
      $pl_avl = $pl1_comp;
   } else {
      $pl_avl = $pl_dr;
   }
   if($sl1_comp < $sl_dr){
      $sl_avl = $sl1_comp;
   } else {
      $sl_avl = $sl_dr;
   }
   if($lwp1_comp < $lwp_dr){
      $lwp_avl = $lwp1_comp;
   } else {
      $lwp_avl = $lwp_dr;
   }
   if($pal1_comp < $pal_dr){
      $pal_avl = $pal1_comp;
   } else {
      $pal_avl = $pal_dr;
   }
   if($mal1_comp < $mal_dr){
      $mal_avl = $mal1_comp;
   } else {
      $mal_avl = $mal_dr;
   }
} else if($rst1['p_type'] == 'Trainee'){
   if($cl2_comp < $cl_dr){
      $cl_avl = $cl2_comp;
   } else {
      $cl_avl = $cl_dr;
   }
   if($pl2_comp < $pl_dr){
      $pl_avl = $pl2_comp;
   } else {
      $pl_avl = $pl_dr;
   }
   if($sl2_comp < $sl_dr){
      $sl_avl = $sl2_comp;
   } else {
      $sl_avl = $sl_dr;
   }
   if($lwp2_comp < $lwp_dr){
      $lwp_avl = $lwp2_comp;
   } else {
      $lwp_avl = $lwp_dr;
   }
   if($pal2_comp < $pal_dr){
      $pal_avl = $pal2_comp;
   } else {
      $pal_avl = $pal_dr;
   }
   if($mal2_comp < $mal_dr){
      $mal_avl = $mal2_comp;
   } else {
      $mal_avl = $mal_dr;
   }
} else {
   if($cl_comp < $cl_dr){
      $cl_avl = $cl_comp;
   } else {
      $cl_avl = $cl_dr;
   }
   if($pl_comp < $pl_dr){
      $pl_avl = $pl_comp;
   } else {
      $pl_avl = $pl_dr;
   }
   if($sl_comp < $sl_dr){
      $sl_avl = $sl_comp;
   } else {
      $sl_avl = $sl_dr;
   }
   if($lwp_comp < $lwp_dr){
      $lwp_avl = $lwp_comp;
   } else {
      $lwp_avl = $lwp_dr;
   }
   if($pal_comp < $pal_dr){
      $pal_avl = $pal_comp;
   } else {
      $pal_avl = $pal_dr;
   }
   if($mal_comp < $mal_dr){
      $mal_avl = $mal_comp;
   } else {
      $mal_avl = $mal_dr;
   }
}
$total_paid_leave_in_month = ($cl_avl + $pl_avl + $sl_avl + $lwp_avl + $pal_avl + $mal_avl);
// Paid Days

//Company Holidays --
$comp_leave="select id from `leave` where company_id='".$_SESSION['company_id']."' and (`s_date` >= '".$firstDayPrevMonth."' AND `e_date` <= '".$lastDayPrevMonth."') ";
$ResCompLeave=  mysql_query($comp_leave);          
$tot_comp_leave = mysql_num_rows($ResCompLeave);

// Weekly Off
$weekly_off = explode(",",$weekly_off);
$num_sundays="0";
foreach($weekly_off as $day){
   $num_sundays += total_weekly_off($month,$year,$day);
}

foreach($weekly_off as $day){
   if($day == '8'){
      $num_sundays += 2;
   }
   if($day == '9'){
      $num_sundays += 2;
   }
}

// Half Day Calculation --
$lateCount="0";
$comp_att="select COUNT(id) as ids from `attendance` where name = '".$rst1['name']."' AND company_id='".$_SESSION['company_id']."' and (`date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."') AND Punch_in > '".$dayStartTime."' ";
$ResEmpAtt=  mysql_query($comp_att);
while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
   $lateCount = $rowEmpAtt['ids'];
}
if($lateCount > 0){
   $lateDays123 = floor($lateCount/$late_early_count);
} else {
   $lateDays123 = 0;
}
if($lateDays123 > 0){
   $halfDays = ($lateDays123*0.5);
} else {
   $halfDays = 0; 
}

// Extra/Late Calculation ===========
// ---------- Extra Working
$extraMin="0";
$lateMin="0";
for($i=0; $i <= $day_in_current_month; $i++){
    $new_date = date('Y-m-d', strtotime("+$i day", strtotime($firstDayPrevMonth)));
    // Extra In
    
    $comp_att="select id, Punch_in from `attendance` where name = '".$rst1['name']."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_in < '".$dayStartTime1."' ORDER BY id ASC LIMIT 0, 1 ";
    $ResEmpAtt=  mysql_query($comp_att);
    while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
    $to_time = strtotime("$basic_in_time");
    $newPunchIn = $rowEmpAtt['Punch_in'];
    $from_time = strtotime("$newPunchIn");
    $extraMin1 = abs($to_time - $from_time) / 60;
    $extraMin += $extraMin1;
    }
    // Extra Out
    $comp_att="select id, Punch_out from `attendance` where name = '".$rst1['name']."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_out > '".$dayEndTime1."' ORDER BY id DESC LIMIT 0, 1 ";
    $ResEmpAtt=  mysql_query($comp_att);
    while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
    $to_time = strtotime("$basic_out_time");
    $newPunchOut = $rowEmpAtt['Punch_out'];
    $from_time = strtotime("$newPunchOut");
    $extraMin1 = abs($to_time - $from_time) / 60;
    $extraMin += $extraMin1;
    }
}
// ----------
// ---------- Late Working --
for($i=0; $i < $day_in_current_month; $i++){
    $new_date = date('Y-m-d', strtotime("+$i day", strtotime($firstDayPrevMonth)));
    // Late In
    $comp_att="select id, Punch_in from `attendance` where name = '".$rst1['name']."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_in > '".$dayStartTime."' ORDER BY id ASC LIMIT 0, 1 ";
    $ResEmpAtt=  mysql_query($comp_att);
    while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
    $to_time = strtotime("$basic_in_time");
    $newPunchIn = $rowEmpAtt['Punch_in'];
    $from_time = strtotime("$newPunchIn");
    $lateMin += abs($to_time - $from_time) / 60;
    }
    // Early Out
    $comp_att="select id, Punch_out from `attendance` where name = '".$rst1['name']."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_out < '".$dayEndTime."' ORDER BY id DESC LIMIT 0, 1 ";
    $ResEmpAtt=  mysql_query($comp_att);
    while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
    $to_time = strtotime("$basic_out_time");
    $newPunchOut = $rowEmpAtt['Punch_out'];
    $from_time = strtotime("$newPunchOut");
    $lateMin += abs($to_time - $from_time) / 60;
    }
}
// Extra/Late Calculation ===========
$extraMin = ($extraMin * $late_early_amt1);
$lateMin = ($lateMin * $late_early_amt);
if($extraMin > 0){
    $extraMinDay = $extraMin/$per_day_working;
} else {
    $extraMinDay = "0";
}
if($lateMin > 0){
    $lateMinDay = $lateMin/$per_day_working;
} else {
    $lateMinDay = "0";
}

// Extra/Late Calculation #END ===========

$day_in_current_month =cal_days_in_month(CAL_GREGORIAN,$month,$year);
if($rst1['fixed_salary'] == '1'){
    $paid_days = $day_in_current_month;
 } else {
    $paid_days = ($attendance + $total_paid_leave_in_month + $tot_comp_leave + $num_sundays + $extraMinDay) - ( $halfDays + $lateMinDay);
 }

 $gross_amount = gross_amount($rst['sno'], $rst['date'], $db);
 $gross_amount;
 $perdayamount = ($gross_amount / $day_in_current_month);
 $tot_w_amount = ($perdayamount * $paid_days);
 $no_paid_amount_gross = ($gross_amount - $tot_w_amount);
 ?>

<tr> 
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;No Paid Leaves
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php echo round($no_paid_amount_gross,2); // print_r($rst['npl']); ?>
</td>
</tr>

 
<tr> 
    <td style="background-color:#dae6f0; border:1px solid #F2F2F2;">&nbsp;</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">&nbsp;</td>
</tr>
<tr>  
    <td style="background-color:#dae6f0; border:1px solid #F2F2F2;">&nbsp;</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">&nbsp;</td>
</tr>
<tr> 
    <td style="background-color:#dae6f0; border:1px solid #F2F2F2;">&nbsp;</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">&nbsp;</td>
</tr>
 

<!--<tr> 
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right;">
<b>Total Deduction: </b>
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
<b>&nbsp;&nbsp;<?php print_r($rst['total_d'] + pf_employee_amount($rst['sno'], $rst['date'], $db) + esi_employee_amount($rst['sno'], $rst['date'], $db) ); ?></b>
</td>
</tr>-->
            </table>  
        </td>
    </tr>
</table>
<br />
<table style="background-color:#dae6f0; border:1px solid #F2F2F2; width:700px;">
<tr style="margin-top:20px;"><td  style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right;">
<!-- Net Salary: -->
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp; <!--<?php echo $currency." "; print_r($rst['nsc']); ?>-->
</td>
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right; margin-top:20px;">
<!--<b>Salary Credited: </b>-->
<b> Gross Salary: </b>
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2; width:120px;">
<b>&nbsp;&nbsp; <?php echo $currency." "; //print_r($rst['nsc']); ?>
<?php echo $gross_amount; ?>
</b>
</td>
</tr>

<tr style="margin-top:20px;"><td  style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right;">
<!-- Net Salary: -->
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp; <!--<?php echo $currency." "; print_r($rst['nsc']); ?>-->
</td>
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right; margin-top:20px;">
<!--<b>Salary Credited: </b>-->
<b> Gross Salary After Deduction: </b>
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2; width:120px;">
<b>&nbsp;&nbsp; <?php echo $currency." "; //print_r($rst['nsc']); ?>
<?php echo round($tot_w_amount,2); ?>
</b>
</td>
</tr>



<tr style="margin-top:20px;"><td  style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right;">
<!-- Net Salary: -->
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;
</td>
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right; margin-top:20px;">
<!--<b>Salary Credited: </b>-->
<b> Net Payable: </b>
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2; width:120px;">
<b>&nbsp;&nbsp; <?php echo $currency." "; ?>
<?php echo net_payable($rst['sno'], $rst['date'], $gross_amount, $pf_employee_amt, $esi_employee_amt, $db); ?>
</b>
</td>
</tr>

</table>

<br /><br />
<?php 
$s_id = base64_encode($rst['sno']);
$company = base64_encode($_SESSION['company']);
$company_id = base64_encode($_SESSION['company_id']);

?>
<table align="center" border="0" cellpadding="0" cellspacing="0" width="50%" class="width print_act">
              <tr>
		 <td class="style2" style="width:38%"><a href="salary_email.php?s_id=<?php echo $s_id."&company=".$company."&company_id=".$company_id; ?>">Send Email</a></td>
                	  
                <!--<td class="style2" style="width="38%"><div align="center" class="style2"> <a href="salary_email.php?sno=<?php echo $rst['sno'] ?>">Send Email</a></div></td>-->
               
                <!--<td class="style2" style="width:38%"><div align="center" class="style2"> <a class="style2 exclude" href="#" onclick="window.print();return false;">Print This Document</a></div></td>-->
                <td class="style2" style="width:38%"><div align="center" class="style2"> <a class="style2 exclude" href="#" onclick="btn_show();">Print This Document</a></div></td>
				
				<td class="style2" style="width:31%"><div align="center">
                 <a href="salary_pdf.php?s_id=<?php echo $s_id."&company=".$company."&company_id=".$company_id; ?>" download="Salary Slip">Save as PDF</a>
                  </div></td>
                
                </tr>
            </table>
			<br /><br /><br /><br /><br />
			<!--
			<div><p style="float:right; font-size:10px;">Accounts Managed by Macrodel Unified SME Manager(USM)</p></div>
			-->
</body>
</html>
<script>
function btn_show()
{
    $('.print_act').hide();
    $('div.wrapper').removeClass('slide-nav-toggle');
    window.print();
    $('.print_act').show();
    $('div.wrapper').addClass('slide-nav-toggle'); 
}

</script>
<?php
}
	 ?>
