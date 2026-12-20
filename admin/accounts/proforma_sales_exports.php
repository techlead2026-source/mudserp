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
$title = "Proforma Sales";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

$file_type = "vnd.ms-excel";
$file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Proforma Sales .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

// === SEARCH

if (date('m') <= 3) {//Upto June 2014-2015
//echo  $financial_year = (date('Y')-1) . '-' . date('Y');
    //$s_date = (date('Y')-1)."-03-31";
    $s_date = date('Y-03-31', strtotime('-1 years'));
    $e_date = date('Y')."-04-01";
} else {//After June 2015-2016
//echo $financial_year = date('Y') . '-' . (date('Y') + 1);
    $s_date = date('Y')."-03-31";
   // $e_date = (date('Y')+1)."-04-01";
    $e_date = date('Y-04-01', strtotime('+1 years'));
} 

if($_REQUEST['e_date'] != ''){
    $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));
} 
if($_REQUEST['s_date'] !=''){
  $s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
} 

if ($_REQUEST['search'] == 'Search') {
    $aaa=" where p_date between '".$s_date."' and '".$e_date."' and customer like '%".$_REQUEST['userid']."%' and sno like '%".$_REQUEST['s_id']."%' and service like '%".  mysql_real_escape_string($_REQUEST['service'])."%' and company='".$_SESSION['company']."'";         
} else {
    $aaa=" where company='".$_SESSION['company']."' and p_date between '".$s_date."' and '".$e_date."'";
}
// === SEARCH #END


$qrytrans="select * from proforma_sales $aaa and b_id=0 order by p_date DESC";
//echo $qrytrans;
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";


echo "Sale ID" ."\t". "Invoice" ."\t". "Customer Name" ."\t". "Sale Date" ."\t". "Due Date" ."\t". "Total Price" ."\t". "Discount" ."\t". "Total GST" ."\t". "Net Payable" ."\t". "Particulars" ."\t". "Order By" ."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1)){

  $order_by="";
  $qrytra="select order_by from proforma_invoice where sales_id='".$rowtrans['sno']."'  and company='".$_SESSION['company']."'";
  $rstr = mysql_query($qrytra) or die (mysql_error($db));
  $rst = mysql_fetch_array($rstr);
	$order_by = display_usernamebyuserid($rst['order_by']);

  //=====
  $services="";
  $qry_pre="select service from proforma_pre where session_id='".$rowtrans['session_id']."' and maxid='".$rowtrans['maxid']."' and customer='".$rowtrans['customer']."'";
	$rs_pre=mysql_query($qry_pre,$db) or die(mysql_error($db));
	while($row_pre=mysql_fetch_array($rs_pre)){
    $services .= $row_pre['service'];
    $services .="/";
  }


    echo $rowtrans['sno']."\t".$rowtrans['invoice']."\t".$rowtrans['customer']."\t".date('d-M-Y',strtotime($rowtrans['p_date']))."\t".date('d-M-Y',strtotime($rowtrans['due_date']))."\t".$rowtrans['amt']."\t".$rowtrans['inv_dis']."\t".$rowtrans['samt']."\t".$rowtrans['total']."\t".$services."\t".$order_by."\n";

$i++; 
     
}

?>



<?php
}
?>