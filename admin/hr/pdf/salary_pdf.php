<!DOCTYPE html>
<?php  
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









$web_url="https://".$_SERVER['HTTP_HOST'];
   $salary_id=$_REQUEST['s_id'];
  $company=$_REQUEST['company'];
  $company_id=$_REQUEST['company_id'];
 $salary_id = base64_decode($salary_id, TRUE);
 $company = base64_decode($company, TRUE);
 $company_id = base64_decode($company_id, TRUE);


$qry_currency = "select currency from company_info where company_id='".$company_id."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency']; 
	 
	$qrytra="select * from salary where sno='".$salary_id."' and company='".$company."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $name = $rst['name'];
	  
	  $qrytra1="select * from employee where name='".$name."' and company='".$company."'";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);
//      print_r($rst1);
	  
	
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<script src="../js/toword.js" type="text/javascript"></script>
<link href="../css/print.css" rel="stylesheet" type="text/css" media="print" />
<style type="text/css" media="screen">

body {
		margin-left: auto;
        margin-right: auto;
		height: 942px;
        width: 595px;
		padding-right:auto !important;
		margin-right:auto !important;
	}
	
.style2 {font-family: Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; text-decoration:none; }


</style>



</head>
<body>

<div>
<h3 style="text-align:center;"><U><b>Salary Slip</b></U></h3>
</div>
</br></br>
<div>
<h5 style="float:left;"></h5>
<h5 style="float:right;"></h5>
</div>

<div>
<table style="background-color:#dae6f0; border:1px solid #F2F2F2; width:595px;">
<tr>
    <td colspan="2" style="background-color:#fff;border:1px solid #F2F2F2;"><b>&nbsp;&nbsp;&nbsp;M/S <?php echo $_SESSION['company']; ?></b></td>
    <td colspan="2" style="background-color:#fff;border:1px solid #F2F2F2;text-align:right;"><?php echo $rst['month']; ?>&nbsp;&nbsp;&nbsp;</td>
</tr>
<tr>
    <td colspan="4" style="background-color:#fff;"> &nbsp;</td>
</tr>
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
<table  style="background-color:#dae6f0; border:1px solid #fff; width:595px;">
    <tr>
        <td style="background-color:#dae6f0; border:1px solid #F2F2F2;    ">
            <table  style="background-color:#dae6f0; border:1px solid #F2F2F2;    width: 100%;">
                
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
<!--
<tr><td  style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right;">
<b>Salary Before Deductions: </b>
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
<b>&nbsp;&nbsp;<?php print_r($rst['nsbd']); ?></b>
</td>
 
</tr>
-->
            </table>
        </td>
        <td style="background-color:#dae6f0; border:1px solid #fff;    ">
            <table  style="background-color:#dae6f0; border:1px solid #fff;    width: 100%;">
                
<tr>
    <th colspan="2" style="text-align:center;background-color:#dae6f0; border:1px solid #F2F2F2;">Deductions</th>
</tr>

<tr> 
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;PF 
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php echo pf_employee_amount($rst['sno'], $rst['date'], $db); ?>
</td>
</tr>

<tr> 
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;ESI 
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp; <?php echo esi_employee_amount($rst['sno'], $rst['date'], $db); ?>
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
&nbsp;&nbsp;No Paid Leaves
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['npl']); ?>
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
 
<!---
<tr> 
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right;">
<b>Total Deduction: </b>
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
<b>&nbsp;&nbsp;<?php print_r($rst['total_d']); ?></b>
</td>
</tr>
--->
            </table>  
        </td>
    </tr>
</table>
<br />
<table style="background-color:#dae6f0; border:1px solid #F2F2F2; width:595px;">
<tr style="margin-top:20px;">
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp; <!--<?php echo $currency." "; print_r($rst['nsc']); ?>-->
</td>
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right; margin-top:20px;">
<!--<b>Salary Credited: </b>-->
<b> Gross Salary: </b>
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right; width:220px;">
<!--<b>&nbsp;&nbsp; <?php echo $currency." "; print_r($rst['payment']); ?></b>-->
<b>&nbsp;&nbsp; <?php echo $currency." "; //print_r($rst['nsc']); ?>
<?php echo gross_amount($rst['sno'], $rst['date'], $db); ?>
</b>

</td>
</tr>

</table>

<br /><br />
 
			 
</body>
</html> 
