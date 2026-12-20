<?php  //report_converted_cdr
     include_once('chklogin.php');
     if ($val==1)
     {
         visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 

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
		 

require_once('../config.php');
$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Missed Call Leads Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Missed_Call_Leads_Report.$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

	if(isset($_GET['export']))
		{
		$aaa="date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and lead_company like '%".$_GET['lead_company']."%' and product like '%". mysql_real_escape_string($_GET['product'])."%' and source_ivr='yes' and sno like '%".$_GET['L_id']."%' and company='".$_SESSION['company']."'";
		}
	else{
		$today=date('Y-m-d');
		$aaa="company='".$_SESSION['company']."' ";
		}

/*********************************
 * BEGIN Company wise leadId
 *********************************/

//print_r($clead_id);
/*********************************
 * END Company wise leadId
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
	  $userid .= ','."'".$rowuser1['name']."'";
	  $userid1 .='<option value="'.$rowuser1['name'].'">'.$rowuser1['name'].'</option>';
	  }
	  }
   
     
/*---------------------------------- FOR USER ID ----------------------------------*/ 

$qrytrans="select * from lead_info where $aaa and source_ivr='yes' and assign_to IN (".$userid.") order by sno DESC";
//echo $qrytrans;
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";


echo "Lead ID" ."\t". "Tracking ID" ."\t". "Added By" ."\t". "Assign To" ."\t". "Contact No" ."\t". "Reporting Date" ."\t". "Lead Status" ."\t". "Follow Up Date" ."\t". "Contact Person" ."\t". "Company Name" ."\t". "Email ID" ."\t". "Product/Service" ."\t". "Category" ."\t". "Lead Source" ."\t". "State" ."\t". "City" ."\t". "Remark" ."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
$cno=$rowtrans['sno'];

    echo $clead_id[$cno]."\t".$rowtrans['sno']."\t".$rowtrans['lead_adder']."\t".$rowtrans['assign_to']."\t".$rowtrans['contact']."\t".$rowtrans['date']."\t".$rowtrans['status']."\t".$rowtrans['next_call']."\t".$rowtrans['person_name']."\t".$rowtrans['lead_company']."\t".$rowtrans['email']."\t".$rowtrans['product']."\t".$rowtrans['product_s']."\t".$rowtrans['source']."\t".$rowtrans['state']."\t".$rowtrans['city']."\t".$rowtrans['remark']."\n";

$i++; 
     
}

?>



<?php
}
?>