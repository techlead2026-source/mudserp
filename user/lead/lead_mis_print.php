<!DOCTYPE html>
<?php  
include_once('chklogin.php');
     if ($val==1)
     {
	 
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
 
 /*---------------------------------- FOR USER ID ----------------------------------*/
	$qryuser="select name from user where userid='".$_COOKIE['user_id']."' and company='".$_COOKIE['company']."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
	  //echo $rsuser['name'].'<br>';
	  
	  $userid = "'".$rsuser['name']."'";
	  $userid1 ='<option value="'.$rsuser['name'].'">'.$rsuser['name'].'</option>';
	  $qryuser="select name from user where manager='".$rsuser['name']."' and company='".$_COOKIE['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      while($rowuser = mysql_fetch_array($rsuser))
	  {
	  $i=1;
	  $userid .= ','."'".$rowuser['name']."'";
	  if($i=1)
	  {
	  $manager2 = "'".$rowuser['name']."'";
	  }
	  else{
	  $manager2 .= ','."'".$rowuser['name']."'";
	  }
	  $userid1 .='<option value="'.$rowuser['name'].'">'.$rowuser['name'].'</option>';
	  $i++;
	  }
		
	 
	if(isset($manager2))
	  {
	  $qryuser1="select name from user where manager IN (".$manager2.") and company='".$_SESSION['company']."'";
      //echo $qryuser1;
	  $rsuser1 = mysql_query($qryuser1) or die (mysql_error($db));
      while($rowuser1 = mysql_fetch_array($rsuser1))
	  {
	  $i=1;
	  $userid .= ','."'".$rowuser1['name']."'";
	  if($i=1)
	  {
	  $manager2 = "'".$rowuser['name']."'";
	  }
	  else{
	  $manager2 .= ','."'".$rowuser['name']."'";
	  }
	  $userid1 .='<option value="'.$rowuser1['name'].'">'.$rowuser1['name'].'</option>';
	  $i++;
	  }
	  }
     
/*---------------------------------- FOR USER ID ----------------------------------*/ 
              if(isset($_GET['lead_mis_print']))
              {
               $aaa="date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and lead_company like '%".$_GET['lead_company']."%' and product like '%". mysql_real_escape_string($_GET['product'])."%' and source_ivr='yes' and sno like '%".$_GET['L_id']."%' and sno like '".$_GET['clead']."' and company='".$_SESSION['company']."'";
				//$sdate=date_create($_GET['s_date']);
               // $edate=date_create($_GET['e_date']);  
             }
			 else{
                $today=date('Y-m-d');
				$aaa="company='".$_SESSION['company']."'";
				
				}
	 	$qrytra2="select * from user where level='admin' and company='".$_SESSION['company']."'";
        $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
        $rst2 = mysql_fetch_array($rstr2);
			


/******************** Date Range for showing************************/
	//$date1 =  date_format($sdate,'d-M-Y');		// date format 
	//$date2 =  date_format($edate,'d-M-Y');
	//if($date1 == $date2) {$msgng = " till date : $date2" ;}
	//else{$msgng = " from $date1 to $date2" ;}
/*********************Data Range Closing*************************************/ 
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
	width:768px;
}
p {
	text-align:justify;
	
}

.style2 {font-family: Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; text-decoration:none; }

#tabulate{

	margin:0px auto;
	height: 800px;
	width:768px;
}

</style>



</head>
<body >

<div id="page" >
    <b>M/S <?php echo $_SESSION['company']; ?></b><br />
	<?php print_r($rst2['address']); ?><br /><hr /> <br />
	
	<div id="tabulate" >
	<?php
	$qrytrans="select * from lead_info where $aaa and source_ivr='yes' and assign_to IN (".$userid.") order by sno DESC";
	// echo $qrytrans;
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      echo "<table width='80%' border='0' cellpadding='3px' cellspacing='0' >";
	  echo '<tr><td colspan="7" align="center"><h3><b>Missed Call Leads</b></h3></td></tr>';
	  echo "<tr style='height:30px;'><b><th style='text-align:left; width:5%;'>L-ID</th><th style='text-align:left; width:5%;padding-right:3px;'>T-ID</th><th style='text-align:left;width:15%;'>Contact no.</th><th style='text-align:left; width:18%;'>Contact person</th><th style='text-align:left; width:16%;'>Reporting Date</th><th style='text-align:left; width:14%;'>Assign To</th><th style='text-align:left; width:20%;'>Product/Service</th></b></tr>";
	  
      while ($rowtrans = mysql_fetch_array($rstrans))
	{
		   
		$cno=$rowtrans['sno'];
		echo"<tr><td style='text-align:left;'>".$clead_id[$cno]."</td>";
		echo "<td style='text-align:left;'> ".$rowtrans['sno']."</td>";
		//echo "<td style='text-align:left;'> &nbsp;<a href='update_lead.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']."'><span class='fa fa-edit'></span></a></td>";
		//echo "<td style='text-align:left;'>".mb_substr($rowtrans['lead_adder'],0,12)."</td>";
		//echo "<td style='text-align:left;'>".mb_substr($rowtrans['assign_to'],0,12)."</td>";
		echo "<td style='text-align:left;'>".$rowtrans['contact']."</td>";
		echo "<td style='text-align:left;'>".$rowtrans['person_name']."</td>";
		echo "<td style='text-align:left;'>".$rowtrans['date']."</td>";
		//echo "<td style='text-align:left;'>".$rowtrans['status']."</td>";													// Status
		// echo "<td style='text-align:left;'>".$rowtrans['next_call']."</td>";												// Follow Up
		echo "<td style='text-align:left;'>".$rowtrans['assign_to']."</td>";												// Assign To
		//echo "<td style='text-align:center;'><a href=''><span class='fa fa-phone-square' style='color:green;'></span></a></td>"; // Click to call
		//echo "<td style='text-align:left;'>".$rowtrans['next_call']."</td>";												// Follow Up
		//echo "<td style='text-align:left;'>".$rowtrans['lead_company']."</td>";											//Company
		echo "<td style='text-align:left;'>".$rowtrans['product']."</td>";													//Product/Service
		//echo "<td style='text-align:left;'>".$rowtrans['email']."</td>"; 													//Email	
		//echo"<td style='text-align:left;'>".$rowtrans['product_s']."</td>";												//Category
		//echo "<td style='text-align:left;'>".$rowtrans['source']."</td>";													//Source
		//echo "<td style='text-align:left;'>".$rowtrans['state']."</td>";													//State
		//echo "<td style='text-align:left;'>".$rowtrans['city']."</td>";													//City
		//echo "<td style='text-align:left;' title='".$rowtrans['remark']."'>".mb_substr($rowtrans['remark'],0,35)."</td>";  // remark
		echo "</tr>";
    
    

	}
	
	echo '<tr><td colspan="7" align="center"><a href="#" onclick="window.print();return false;"><br /><br />Print This Document</a></td></tr>';
	echo '</table>';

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