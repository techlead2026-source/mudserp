<?php
     include_once('chklogin.php');
     if ($val==1)
     {
require_once('../config.php');
$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Expense from ".$_GET['s_date']." To ".$_GET['e_date'];
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

 $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Manage Purchase Invoice.$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php
       if (date('m') <= 3) {//Upto June 2014-2015
//                   echo  $financial_year = (date('Y')-1) . '-' . date('Y');
                    $s_date = (date('Y')-1)."-03-31";
                    $e_date = date('Y')."-04-01";
                } else {//After June 2015-2016
//                    echo $financial_year = date('Y') . '-' . (date('Y') + 1);
                     $s_date = date('Y')."-03-31";
                    $e_date = (date('Y')+1)."-04-01";
                } 
		if(isset($_REQUEST['e_date']))
		{
                    $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));
		} 
		if($_REQUEST['s_date'] !='')
		{
		$s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
		} 
               
//                echo "dsfsdfsdf";         
    
    /*******************************
     * Begin Search Condition Code 
     ********************************/
    if(isset($_REQUEST['search']))
              {
    			 //--N.K. BHARTI - 22-Mar-2017
                  //$cashinv = $_REQUEST['cashinv'] != "" ? ($_REQUEST['cashinv'] == 1 ? "and customer == 'CASH'"  : "customer != 'CASH'") : "";
                  $aaa="and b.invoice_cat='purchase' and a.p_date between '".$s_date."' and '".$e_date."' and a.customer like '%".$_REQUEST['userid']."%' and a.sno like '%".$_REQUEST['s_id']."%' and a.service like '%".  mysql_real_escape_string($_REQUEST['service'])."%' and a.company='".$_SESSION['company']."'";
                 $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&customer=".$_REQUEST['userid']."&sales_id=".$_REQUEST['s_id']."&service=".$_REQUEST['service']."&search=search"; 
                         
              }
              else {
                   $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&search=search1";
                  $aaa="and b.invoice_cat='purchase' and a.company='".$_SESSION['company']."' and a.p_date between '".$s_date."' and '".$e_date."' ";
                
              }     


$qrytrans="select a.* from po_sales a join po_invoice b on b.invoice_no = a.invoice $aaa and a.b_id=0 group by  b.invoice_no order by a.p_date DESC";
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";
echo "PO ID" ."\t". "PO No" ."\t". "Customer Name" ."\t". "PO Date" ."\t". "Total Price"."\t". "Total GST"."\t"."Net Payable."."\n";
while ($rowtrans = mysql_fetch_array($result1)){
    
    echo $rowtrans['sno']."\t".$rowtrans['invoice']."\t".$rowtrans['customer']."\t".date('d-M-Y',strtotime($rowtrans['p_date']))."\t".$rowtrans['amt']."\t".$rowtrans['samt']."\t".$rowtrans['total']."\n";

     
}
}
?>