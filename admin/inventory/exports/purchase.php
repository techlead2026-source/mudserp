<?php
     include_once('../chklogin.php');
     if ($val==1)
     {
         visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../../config.php');
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "Purchase List";

$file_type = "vnd.ms-excel";
$file_ending = "xls";

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Purchase .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php


if (!empty($_GET['search'])) {
    $aaa="where p_date between '".$s_date."' and '".$e_date."' and vendor like '%".$_GET['userid']."%' and sno like '%".$_GET['p_id']."%' and service like '%".  mysql_real_escape_string($_GET['service'])."%' and company='".$_SESSION['company']."'";
}
else {
    $aaa="where company='".$_SESSION['company']."'";
}



$qrytrans="select * from purchase $aaa and b_id=0 order by p_date DESC";
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";

echo "SNo" ."\t"."P.ID" ."\t". "Invoice". "\t". "Vendor Name" ."\t". "Purchase Date" ."\t". "Rate" ."\t". "Units" ."\t"."Total Price" ."\t". "VAT/S. Tax" ."\t". "Net Payable"."\t". "Discount" ."\n";

$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
  
  if($rowtrans['service']=='Multiple'){
    $multiple1 = "Multiple";
    $multiple2 = "Multiple";
  } else {
    $multiple1 = $rowtrans['rate'];
    $multiple2 = $rowtrans['unit'];
  }


    echo $i."\t".$rowtrans['sno']."\t".$rowtrans['invoice']."\t".$rowtrans['vendor']."\t".date($rowtrans['p_date'])."\t".$multiple1."\t".$multiple2."\t".$rowtrans['amt']."\t".$rowtrans['samt']."\t".$rowtrans['total']."\t".$rowtrans['discount']."\n";



$i++; 
     
}

?>

<?php
}
?>