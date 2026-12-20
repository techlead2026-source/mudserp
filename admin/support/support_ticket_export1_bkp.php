<?php
     include_once('chklogin.php');
     if ($val==1)
     {
		 
         //visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../config.php');
$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Lead Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

 $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')

// HEADER("Content-Type: application/$file_type");
// HEADER("Content-Disposition: attachment; filename=Ticket Details .$file_ending");
// HEADER("Pragma: no-cache");


?>
<?php

if(isset($_GET['export']))
{
    if(isset($_GET['tkt_id'])){ $tkt_id = $_GET['tkt_id'];}else{$tkt_id='';}
    if(isset($_GET['userid'])){ $userid = $_GET['userid'];}else{$userid='';}
    if(isset($_GET['service'])){ $service = $_GET['service'];}else{$service='';}
    if(isset($_GET['s_date'])){ $s_date = $_GET['s_date'];}else{$datefrom='';}
    if(isset($_GET['e_date'])){ $e_date = $_GET['e_date'];}else{$dateto=date('Y-m-d');}

    
    //$dateto = $_GET['dateto'];
    //$drreferred = $_GET['drreferred'];
    //$name = $_GET['name'];
    //$mobile = $_GET['mobile'];
/*$aaa=" where (date between '".$datefrom."' and '".$dateto."') and pay_name like '%".$pay_name."%' ";*/

/*$aaa="where date(date) between '".$_GET['s_date']."' and '".$_GET['e_date']."' and tkt_id like '%".$_GET['tkt_id']."%' and service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%'";*/

$aaa="where date(date) between '".$s_date."' and '".$e_date."' and tkt_id like '%".$tkt_id."%' and service like '%".$service."%' and company_id='".$_SESSION['company_id']."' and cust_id like '%".$userid."%'";
			
}		  
else{
//$aaa="";
$aaa="where company_id='".$_SESSION['company_id']."'";
				
}

/*********************************
 * BEGIN Company wise leadId
 *********************************/
$qry_clead_id="SELECT * FROM support_tktdetails  order by tkt_id";
$rs_clead_id=  mysqli_query($conn, $qry_clead_id);
$ci=1;
while ($row_clead_id = mysqli_fetch_array($rs_clead_id))
{
     $sn= $row_clead_id['tkt_id'];
    if($ci==1)
    {
      
       $clead_id =array($row_clead_id['tkt_id']=>$ci); 
       //echo $clead_id[$sn];
          
    }
    else{
    $clead_id += array($row_clead_id['tkt_id']=>$ci);
    //echo $clead_id[$sn];
    
    }
     
     $ci++;
}
//print_r($clead_id);
/*********************************
 * END Company wise leadId
 *********************************/

$qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC";
//echo $qrytrans;
$result1=  mysqli_query($conn, $qrytrans);
//echo $_SESSION['company']."\n";
//echo "\t\t\t".$title."\n";


echo "S.No" ."\t". "Ticket ID" ."\t". "Customer Name" ."\t". "AMC Contract" ."\t". "Bill Amt" ."\t". "Received Amt" ."\t". "Customer Email" ."\t". "Customer Phone" ."\t". "Department" ."\t". "Category" ."\t" . "Service" ."\t". "Subject" ."\t". "Assign To" ."\t". "Status" ."\t". "Priority" ."\t". "Stage7" ."\t". "Country Name" ."\t". "State Name" ."\t". "Date Opened" ."\t". "Previous Follow Date" ."\t". "Next Follow Date" ."\t". "Company" ."\n";
$i=1; 
while ($rowtrans = mysqli_fetch_array($result1))
{
$cno=$rowtrans['tkt_id'];
       $qrytra="select name, contact from customer where company='".$_SESSION['company']."' and email ='".$rowtrans['cust_id']."'"; 
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
     $rst = mysqli_fetch_assoc($rstr);
        $customer_name=$rst['name'];
        $customer_phone=$rst['contact'];
      


     $assgn="select name from user where company='".$_SESSION['company']."' and userid = '".$rowtrans['assign_to']."'";
      $assgn1 = mysqli_query($conn, $assgn) or die (mysqli_error($conn));
     $assgn2 = mysqli_fetch_assoc($assgn1);
 
          $assign_to_cust=$assgn2['name'];
     
      if($assign_to_cust == ''){
        $assign_to_cust="Not Assigned";
      }
	  
	  
	   if ($rowtrans['sub_ticket']) {
    # code...
    if ($rowtrans['sub_ticket'] == ' A') {
          $tkt_id = $rowtrans['tkt_id'].$rowtrans['sub_ticket'];
         
    }else{

     $tkt_id = $rowtrans['sub_ticket'];
    
    }
  }else{
     $tkt_id = $rowtrans['tkt_id'];
  }
  
  $invoice_blance = 0;
  $queryck11="select amt,cgst_amt,sgst_amt,igst_amt,dis_amt from sales_pre where ticket_id = '$tkt_id' and company_id= '".$_SESSION['company_id']."' ";
    $rstrans11 = mysql_query($queryck11, $db) or die (mysql_error($db));
   while($rowpro11 = mysql_fetch_assoc($rstrans11))
{
       $invoice_blance += ($rowpro11['amt']+$rowpro11['cgst_amt']+$rowpro11['sgst_amt']+$rowpro11['igst_amt'])-$rowpro11['dis_amt'];
} 






$bank_trans_blance = 0;
 $queryck1="select credit from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' ";
    $rstrans1 = mysql_query($queryck1, $db) or die (mysql_error($db));
   while($rowpro1 = mysql_fetch_assoc($rstrans1))
{
       $bank_trans_blance += $rowpro1['credit'];
} 

$tkt_text_val = preg_replace("/[0-9]/", "", $tkt_id);
	
$amc_value = '';
if($tkt_text_val){
	

// Corrected SQL query with AND
$queryck111 = "SELECT receivable_amt FROM contract 
               WHERE distributor = '".$customer_name."' 
               AND sub_contract REGEXP '".$tkt_text_val."' 
               AND company = '".$_SESSION['company']."' ORDER BY sno DESC";


$rstrans111 = mysql_query($queryck111, $db) or die (mysql_error($db));
$rowpro111 = mysql_fetch_assoc($rstrans111);
if($rowpro111){
$amc_value = $rowpro111['receivable_amt'];
}
}

 $qry_stage="select stage_number,cruent_status from stage_status_log where  ticket_id = '".$cno."' order by id DESC limit 0,1";
	$rs_stage = mysql_query($qry_stage) or die (mysql_error($db));
$row_stage = mysql_fetch_assoc($rs_stage);
$stage7= ($row_stage['stage_number'] == '7') ? $row_stage['cruent_status'] : '';

    echo $i."\t".$rowtrans['tkt_id']."\t".$customer_name."\t".$amc_value."\t".$invoice_blance."\t".$bank_trans_blance."\t".$rowtrans['cust_id']."\t".$customer_phone."\t".$rowtrans['department']."\t".$rowtrans['category']."\t".$rowtrans['service']."\t".$rowtrans['subject']."\t".$assign_to_cust."\t".$rowtrans['status']."\t".$rowtrans['level']."\t".$stage7."\t".$rowtrans['country_name']."\t".$rowtrans['state_name']."\t".$rowtrans['date']."\t".$rowtrans['prev_follow_up_date']."\t".$rowtrans['next_follow_up_date']."\t".$_SESSION['company']."\n";

$i++; 
     
}
  
?>



<?php
}
?>