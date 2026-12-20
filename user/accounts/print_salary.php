<!DOCTYPE html>
<?php 
include_once('chklogin.php');
     if ($val==1)
     {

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
<h5 style="float:left;"><b>&nbsp;&nbsp;&nbsp;M/S <?php echo $_SESSION['company']; ?></b></h5>
<h5 style="float:right;"><?php echo $rst['month']; ?>&nbsp;&nbsp;&nbsp;</h5>
</div>

<div>
<table style="background-color:#dae6f0; border:1px solid #F2F2F2; width:595px;">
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
<td><?php echo $rst1['report']; ?></td>
</tr></table>

</div>
<br />
<div>
<table border=1 style="background-color:#dae6f0; border:1px solid #F2F2F2; width:595px;">
<tr><th colspan="2" style="text-align:center;background-color:#dae6f0; border:1px solid #F2F2F2;">Salary Particulars</th><th colspan="2" style="text-align:center;background-color:#dae6f0; border:1px solid #F2F2F2;">Deductions</th></tr>

<tr><td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;Basic Salary
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['basic']); ?>
</td>
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;PF 
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['pf']); ?>
</td>
</tr>

<tr><td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;HRA (House Rent Allowance)
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['hra']); ?>
</td>
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;ESI 
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['esi']); ?>
</td>
</tr>

<tr><td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;Education allowance
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['ea']); ?>
</td>
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;TDS/Tax
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['tds']); ?>
</td>
</tr>

<tr><td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;Transport Allowance
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['ta']); ?>
</td>
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;No Paid Leaves
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['npl']); ?>
</td>
</tr>

<tr><td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;Incentive
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['incentive']); ?>
</td>
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;Other
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['other']); ?>
</td>
</tr>
<tr>
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;Bonus
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['bonus']); ?>
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;"></td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;"></td>
</tr>
<tr>
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;Performance Sharing Scheme
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp;<?php print_r($rst['pss']); ?>
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;"></td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;"></td>
</tr>

<tr><td  style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right;">
<b>Salary Before Deductions: </b>
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
<b>&nbsp;&nbsp;<?php print_r($rst['nsbd']); ?></b>
</td>
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right;">
<b>Total Deduction: </b>
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
<b>&nbsp;&nbsp;<?php print_r($rst['total_d']); ?></b>
</td>
</tr>
</table>
<br />
<table style="background-color:#dae6f0; border:1px solid #F2F2F2; width:595px;">
<tr style="margin-top:20px;"><td  style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right;">
<!-- Net Salary: -->
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2;">
&nbsp;&nbsp; <!--<?php echo $currency." "; print_r($rst['nsc']); ?>-->
</td>
<td  style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right; margin-top:20px;">
<!--<b>Salary Credited: </b>-->
<b> Net Salary: </b>
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2; width:120px;">
<!--<b>&nbsp;&nbsp; <?php echo $currency." "; print_r($rst['payment']); ?></b>-->
<b>&nbsp;&nbsp; <?php echo $currency." "; print_r($rst['nsc']); ?></b>
</td>
</tr>

</table>

<br /><br />

<table align="center" border="0" cellpadding="0" cellspacing="0" width="50%" class="width">
              <tr>
			  
				<td class="style2" style="width="38%"><div align="center" class="style2"> <a href="salary_email.php?sno=<?php echo $rst['sno'] ?>">Send Email</a></div></td>
               
                <td class="style2" style="width="38%"><div align="center" class="style2"> <a class="style2 exclude" href="#" onclick="window.print();return false;">Print This Document</a></div></td>
				
				<td class="style2" style="width="31%"><div align="center">
                 <a href="salary_pdf.php?sno=<?php echo $rst['sno'] ?>" download="Salary Slip">Save as PDF</a>
                  </div></td>
                
                </tr>
            </table>
			<br /><br /><br /><br /><br />
			<!--
			<div><p style="float:right; font-size:10px;">Accounts Managed by Macrodel Unified SME Manager(USM)</p></div>
			-->
</body>
</html>
<?php
}
	 ?>
