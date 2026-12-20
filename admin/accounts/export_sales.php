<?php
     include_once('chklogin.php');
     if ($val==1)
     {
         visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../config.php');
$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Sales Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=SalesDetails .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

//$s_date = date('Y-m-d',strtotime($_REQUEST['s_date'])); 

if (date('m') <= 3) {
    $s_date = (date('Y')-1)."-03-31";
    $e_date = date('Y')."-04-01";
} else {
    $financial_year = date('Y') . '-' . (date('Y') + 1);
    $s_date = date('Y')."-03-31";
    $e_date = (date('Y')+1)."-04-01";
} 
if($_REQUEST['e_date'] !=''){
    $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));
} 
if($_REQUEST['s_date'] !=''){
    $s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
} 

		  
				  

if($_GET['expo'] == 'Search'){
	$_REQUEST['ticket_id'] = trim($_REQUEST['ticket_id']);
				  $max_ids = [];
				  $max_id_condition = '';
				  if($_REQUEST['ticket_id'] != ''){
					  $qry_sales_pre = "SELECT maxid FROM sales_pre WHERE ticket_id like '".$_REQUEST['ticket_id']."%' and company_id = '".$_SESSION['company_id']."' group by maxid ";
						$rs_sales_pre = mysqli_query($conn,$qry_sales_pre) or die (mysqli_error($conn));
						
						while($row_sales_pre = mysqli_fetch_assoc($rs_sales_pre)){
							$max_ids[] = $row_sales_pre['maxid'];
						}
						if(!empty($max_ids)){
							$max_id = implode("','",$max_ids);
							$max_id_condition = "and maxid IN ('$max_id')";
						}
				  }
				  
  $aaa=" where p_date between '".$s_date."' and '".$e_date."' and customer like '%".$_REQUEST['userid']."%' and sno like '%".$_REQUEST['s_id']."%' and service like '%".  mysql_real_escape_string($_REQUEST['service'])."%' and company='".$_SESSION['company']."' $max_id_condition";   
}
else {
  $aaa=" where company='".$_SESSION['company']."' and p_date between '".$s_date."' and '".$e_date."'";

} 





$qrytrans="select * from sales $aaa and b_id=0 order by p_date DESC";
//echo $qrytrans;
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";


echo "SNo" ."\t". "Date" ."\t". "Invoice No" ."\t". "Ticket Id" ."\t". "Milestone Stage" ."\t". "Customer Name" ."\t"."GST No" ."\t". "Taxable Value"."\t"."IGST No" ."\t"."CGST No" ."\t"."SGST No" ."\t". "Total Amount" ."\t". "Type" ."\t". "Services" ."\t". "Order By" ."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1)){

    $qry_cus="select gst from customer where name='".$rowtrans['customer']."' and company='".$_SESSION['company']."'";
    $rs_cus=mysql_query($qry_cus) or die(mysql_error($db));
    $row_cus=mysql_fetch_array($rs_cus);

    // --- Order By ----
    $qry_cus1="select order_by from invoice where invoice_no='".$rowtrans['invoice']."' and company='".$_SESSION['company']."'";
    $rs_cus1=mysql_query($qry_cus1) or die(mysql_error($db));
    $row_cus1=mysql_fetch_array($rs_cus1);
    $order_by = display_usernamebyuserid($row_cus1['order_by']);
    // --- Order By ----

    if($rowtrans['gst_type'] == '(CGST + SGST)'){
        $igst = "0";
        $cgst = ($rowtrans['samt']/2);
        $sgst = ($rowtrans['samt']/2);
    } else {
        $igst = $rowtrans['samt'];
        $cgst = 0;
        $sgst = 0;
    }
	
	$qry_sales_pre = "SELECT ticket_id,service FROM sales_pre WHERE maxid = '".$rowtrans['maxid']."%' and company_id = '".$_SESSION['company_id']."' ";
			$rs_sales_pre = mysqli_query($conn,$qry_sales_pre) or die (mysqli_error($conn));
			$row_sales_pre = mysqli_fetch_assoc($rs_sales_pre);
			if($rowtrans['service'] == 'Multiple'){
				$service = $row_sales_pre['service'];
			}else{
				$service = $rowtrans['service'];
			}
			
			$qry_bank_trans = "SELECT milestone_stage FROM bank_trans_with_ticket WHERE invoice_id = '".$rowtrans['invoice']."' and ticket_id='".$row_sales_pre['ticket_id']."' and company_id = '".$_SESSION['company_id']."' ";
			$rs_bank_trans = mysqli_query($conn,$qry_bank_trans) or die (mysqli_error($conn));
			$row_bank_trans = mysqli_fetch_assoc($rs_bank_trans);

    echo $i."\t".date('d-M-Y',strtotime($rowtrans['p_date']))."\t".$rowtrans['invoice']."\t".(int)$row_sales_pre['ticket_id']."\t".$row_bank_trans['milestone_stage']."\t".$rowtrans['customer']."\t".$row_cus['gst']."\t".$rowtrans['amt']."\t".$igst."\t".$cgst."\t".$sgst."\t".$rowtrans['total']."\t".$rowtrans['s_type']."\t".$service."\t".$order_by."\n";

$i++; 
     
}

?>



<?php
}
?>