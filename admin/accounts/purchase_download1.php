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
HEADER("Content-Disposition: attachment; filename=Manage Purchase.$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php

                 if (date('m') <= 3) {//Upto June 2014-2015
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
//                ------------------
if(isset($_GET['search']))
{
     $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&vendor=".$_REQUEST['userid']."&sno=".$_REQUEST['p_id']."&service=".$_REQUEST['service']."&search=search"; 
                   
    $aaa="where p_date between '".$s_date."' and '".$e_date."' and vendor like '%".$_GET['userid']."%' and sno like '%".$_GET['p_id']."%' and service like '%".  mysql_real_escape_string($_GET['service'])."%' and company='".$_SESSION['company']."'";
}
else {
    $aaa="where company='".$_SESSION['company']."'";
     $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&search=search1";
    $aaa="where company='".$_SESSION['company']."' and p_date between '".$s_date."' and '".$e_date."'";
                
}

$qrytrans="select * from purchase $aaa and b_id=0";
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";



echo "P_ID" ."\t". "Invoice" ."\t". "Vendor" ."\t". "Purchase-Date" ."\t". "Rate"."\t". "Date" ."\t". "Total Price" ."\t". "GST No" ."\t". "IGST" . "\t"."CGST No" ."\t"."SGST No" ."\t"."State Code"."\t"."Net Payable."."\n";
while ($rowtrans = mysql_fetch_array($result1)){



    // // $qry_cus="select gst from vendor where name='".$rowtrans['customer']."' and company='".$_SESSION['company']."'";
    // $qry_cus="select * from vendor ";
    // $rs_cus=mysql_query($qry_cus) or die(mysql_error($db));
    // $row_cus=mysql_fetch_array($rs_cus);

    $qry_cus="select gst,tin from vendor where name='".$rowtrans['vendor']."' and company='".$_SESSION['company']."'";
    $rs_cus=mysql_query($qry_cus) or die(mysql_error($db));
    $row_cus=mysql_fetch_array($rs_cus);

   

    if($rowtrans['gst_type'] == '(CGST + SGST)'){
        $igst = "0";
        $cgst = ($rowtrans['samt']/2);
        $sgst = ($rowtrans['samt']/2);
    } else {
        $igst = $rowtrans['samt'];
        $cgst = 0;
        $sgst = 0;
    }




    
    echo $rowtrans['sno']."\t".$rowtrans['invoice']."\t".$rowtrans['vendor']."\t".$rowtrans['p_date']."\t".$rowtrans['rate']."\t".date('d-m-Y',strtotime($rowtrans['date']))."\t".$rowtrans['amt']."\t".$row_cus['gst']."\t".$igst."\t".$cgst."\t".$sgst."\t".$row_cus['tin']."\t".$rowtrans['total']."\n";

     
}

?>



<?php
}
?>
