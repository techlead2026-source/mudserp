<!DOCTYPE html>
<?php  require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */ 
include_once('chklogin.php');
     if ($val==1)
     {
         
              if (isset($_GET['export'])) {
				if($_GET['s_date'] != '' && $_GET['e_date'] != ''){
					$aaa = "and add_date between '" . $_GET['s_date'] . "' and '" . $_GET['e_date'] . "' and company='" . $_SESSION['company'] . "'";
				}else{
					$aaa = "and company='" . $_SESSION['company'] . "'";
				}
				if($_GET['product']){
				$aaa .= " and product = '".$_GET['product']."'";
			
				}else{
					$pro = "";
				}
			} else {
				$today = date('Y-m-d');
				$aaa = "and company='" . $_SESSION['company'] . "'";
			}
	 	$qrytra2="select * from user where level='admin' and company='".$_SESSION['company']."'";
        $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
        $rst2 = mysql_fetch_array($rstr2);
		
/*********************************
 * BEGIN Company wise Lead Id
 *********************************/
$qry_clead_id="SELECT * FROM lead_info where company='".$_SESSION['company']."' order by sno";
$rs_clead_id=  mysql_query($qry_clead_id);
$ci=1;
$clead='';
while ($row_clead_id = mysql_fetch_array($rs_clead_id))
{
     $sn= $row_clead_id['sno'];
    if($ci==1)
    {
      
       $clead_id =array($row_clead_id['sno']=>$ci); 
       //echo $clead_id[$sn];
        $clead.='<option value="'.$row_clead_id['sno'].'">'.$ci.'</option>';  
    }
    else{
    $clead_id += array($row_clead_id['sno']=>$ci);
    //echo $clead_id[$sn];
    $clead.='<option value="'.$row_clead_id['sno'].'">'.$ci.'</option>';
    }
     
     $ci++;
}
//print_r($clead_id);
/*********************************
 * END Company wise Lead Id
 *********************************/

/******************** Date Range for showing************************/
	//$date1 =  date_format($sdate,'d-M-Y');		// date format 
	//$date2 =  date_format($edate,'d-M-Y');
	//if($date1 == $date2) {$msgng = " till date : $date2" ;}
	//else{$msgng = " from $date1 to $date2" ;}
/*********************Data Range Closing*************************************/ 


	 $qryuser = "select name from user where userid='" . $_SESSION['user_id'] . "' and company='" . $_SESSION['company'] . "'";
    $rsuser1 = mysql_query($qryuser) or die(mysql_error($db));
    $rsuser = mysql_fetch_assoc($rsuser1);
    //echo $rsuser['name'].'<br>';

    $userid = "'" . $rsuser['name'] . "'";
    $userid1 = '<option value="' . $rsuser['name'] . '">' . $rsuser['name'] . '</option>';
    $qryuser = "select name from user where manager='" . $rsuser['name'] . "' and company='" . $_SESSION['company'] . "'";
    $rsuser = mysql_query($qryuser) or die(mysql_error($db));
    while ($rowuser = mysql_fetch_array($rsuser)) {
        $i = 1;
        $userid .= ',' . "'" . $rowuser['name'] . "'";
        if ($i = 1) {
            $manager2 = "'" . $rowuser['name'] . "'";
        } else {
            $manager2 .= ',' . "'" . $rowuser['name'] . "'";
        }
        $userid1 .= '<option value="' . $rowuser['name'] . '">' . $rowuser['name'] . '</option>';
        $i++;

        // One Level Manaager's User Found
        if(!empty($rowuser['name'])){
            $qryuserL1 = "select name from user where manager='" . $rowuser['name'] . "' and company='" . $_SESSION['company'] . "'";
            $rsuserL1 = mysql_query($qryuserL1) or die(mysql_error($db));
            while ($rowuserL1 = mysql_fetch_array($rsuserL1)) {
                $userid .= ',' . "'" . $rowuserL1['name'] . "'";
            }
        }

        // One Level Manager User's Found #END
    }
    $rowuser_no = mysql_num_rows($rsuser);

    if (isset($manager2)) {
        $qryuser1 = "select name from user where manager IN (" . $manager2 . ") and company='" . $_SESSION['company'] . "'";
        //echo $qryuser1;
        $rsuser1 = mysql_query($qryuser1) or die(mysql_error($db));
        while ($rowuser1 = mysql_fetch_array($rsuser1)) {
            $userid .= ',' . "'" . $rowuser1['name'] . "'";
            $userid1 .= '<option value="' . $rowuser1['name'] . '">' . $rowuser1['name'] . '</option>';
        }
    }
	
?>
<html>
<head>
<?php include_once('head.php'); ?>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<style type="text/css" media="screen">

body {
		margin:0px ;
		padding:0px;

       	}
	
#page {

margin:15px auto;
	height: 800px;
	width:80%;
}
p {
	text-align:justify;
	
}

.style2 {font-family: Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; text-decoration:none; }
 
#tabulate{

	margin:0px auto;
	height: 800px;
	width:100%; 
}
td,tr{
	font-size:10px;
}
@page {
  size: A4;
  margin: 0;
}

@media print {
  .page {
    margin: 0;
    border: initial;
    border-radius: initial;
    width: initial;
    min-height: initial;
    box-shadow: initial;
    background: initial;
    page-break-after: always;
  }
}

</style>



</head>
<body >

<div id="page" >
    <b>M/S <?php echo $_SESSION['company']; ?></b><br />
	<?php print_r($rst2['address']); ?><br /><hr /> <br />
	
	<div id="tabulate" >
	<?php 
	
	 $qrytrans = "select * from user where level = 'user' and userid IN (" . $userid . ") and company = '".$_SESSION['company']."' and company_id = '".$_SESSION['company_id']."' order by name asc";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
	  
      echo "<div class='page'><table class='table table-bordered' width='80%' border='0' cellpadding='3px' cellspacing='0' >";
	  echo '<tr><td colspan="22" align="center"><h3><b>Team Lead Summary</b></h3></td></tr>';
	  echo "<tr style='height:30px;'><th style='text-align:left; width:5%;'>User name</th><th style='text-align:left; width:5%;'>User Id</th><th style='text-align:left;width:15%;'>Total Leads</th>";
	  
			$qrystatus = "select * from custom_lead_status where company_id = " . $_SESSION['company_id'];
			$rsstatus = mysql_query($qrystatus, $db) or die(mysql_error($db));
			$rowstatus = mysql_fetch_assoc($rsstatus);
			$status = json_decode($rowstatus['status_data']);

			for ($i = 0; $i < php8_count($status); $i++) {
				echo "<th style='text-align:left;'>".$status[$i]."</th>";
			}

			echo "<th style='text-align:left; width:20%;'>Contacted</th></tr>";

	  
												$qrytt = "select COUNT(*) AS total_lead from lead_info where  company LIKE '%".$_SESSION['company']."%' and status != 'Contacted' and assign_to IN (" . $userid . ") $aaa";
												
													$rstt = mysql_query($qrytt, $db) or die(mysql_error($db));
													$rowtt = mysql_fetch_assoc($rstt);
										
										echo "<th></th><th></th>";
											echo "<th >".$rowtt['total_lead']."</th>"; 
											
												$statuses = str_replace('[','',$rowstatus['status_data']);
												$statuses = str_replace(']','',$statuses);
												$statuses = str_replace('"',"'",$statuses);
												
												for($i=0 ;$i < php8_count($status) ;$i++){
													$qrytotalleads = "select COUNT(*) AS total_lead from lead_info where status LIKE '%".$status[$i]."%' and assign_to IN (" . $userid . ") and company LIKE '%".$_SESSION['company']."%' and status IN (".$statuses.") $aaa";
													$rstotalleads = mysql_query($qrytotalleads, $db) or die(mysql_error($db));
													$rowtotalleads = mysql_fetch_assoc($rstotalleads);
													echo "<th style='text-align:right;'>".$rowtotalleads['total_lead']."</th>";
												}
												
												$qrytotalleads = "select COUNT(*) AS total_lead from lead_info where status LIKE '%Contacted%' and assign_to IN (" . $userid . ") and company LIKE '%".$_SESSION['company']."%' $aaa";
													$rstotalleads = mysql_query($qrytotalleads, $db) or die(mysql_error($db));
													$rowtotalleads = mysql_fetch_assoc($rstotalleads);
												echo '<th>'.$rowtotalleads['total_lead'].'</th>';
											
	  
	  
      while ($rowtrans = mysql_fetch_array($rstrans))
	{
		 
											$cno = $rowtrans['sno'];
												echo "<tr>";
                                                echo "<th>" . mb_substr($rowtrans['name'], 0, 12) . "</th><th>" . $rowtrans['userid'] . "</th>";
												
										$qrytotallead = "select COUNT(*) AS total_lead from lead_info where assign_to LIKE '%".$rowtrans['userid']."%' and company LIKE '%".$_SESSION['company']."%' $aaa";
												// print_r($qrytotallead);
												$rstotallead = mysql_query($qrytotallead, $db) or die(mysql_error($db));
												$rowtotallead = mysql_fetch_assoc($rstotallead);
												
                                                echo "<td style='text-align:right;' >".$rowtotallead['total_lead']."</td>";
												for($a=0 ;$a < php8_count($status) ;$a++){
													$qryleadcount = "select COUNT(*) AS total_lead from lead_info where assign_to LIKE '%".$rowtrans['userid']."%' and status LIKE '%".$status[$a]."%' and company LIKE '%".$_SESSION['company']."%'  $aaa ";
													$rsleadcount = mysql_query($qryleadcount, $db) or die(mysql_error($db));
													$rowleadcount = mysql_fetch_assoc($rsleadcount);
												
													echo "<td style='text-align:right;'>".$rowleadcount['total_lead']."</td>";
												}
												
												$qryleadcount = "select COUNT(*) AS total_lead from lead_info where assign_to LIKE '%".$rowtrans['userid']."%' and status LIKE '%Contacted%' and company LIKE '%".$_SESSION['company']."%'  $aaa";
													$rsleadcount = mysql_query($qryleadcount, $db) or die(mysql_error($db));
													$rowleadcount = mysql_fetch_assoc($rsleadcount);
												echo '<td>'.$rowleadcount['total_lead'].'</td>';
                                                echo '</tr>';
    
    

	}
	
	echo '<tr><td colspan="22" align="center"><a href="#" onclick="window.print();return false;"><br /><br />Print This Document</a></td></tr>';
	echo '</table></div>';

?>
</div>
 <!--
		<div style="text-align:center; clear:both; display:block;">
		<a href="#" onclick="window.print();return false;"><br /><br />Print This Document</a>
               <td><a href="profit_pdf.php?id=<?php echo $rst['sno'] ?>" download="Profit-Loss">Save as PDF</a></td>
		
        </div>
	-->	
</div>
</body>
</html>
<?php
}
	 ?>