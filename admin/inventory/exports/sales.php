<?php
     include_once('../chklogin.php');
     if ($val==1)
     {
         visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

require_once('../../config.php');
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "Sales List";

$file_type = "vnd.ms-excel";
$file_ending = "xls";

HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Sales .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

?>
<?php

$s_date = date('Y-m-d',strtotime($_GET['s_date']));    
if(isset($_GET['e_date'])){
  $e_date = date('Y-m-d',strtotime($_GET['e_date']));
}else{
  $e_date = date('Y-m-d');
}


if (!empty($_GET['search'])) {
    $aaa="where p_date between '".$s_date."' and '".$e_date."' and customer like '%".$_GET['userid']."%' and sno like '%".$_GET['s_id']."%' and service like '%".  mysql_real_escape_string($_GET['service'])."%' and company='".$_SESSION['company']."'";
    
}
else {
    $aaa="where company='".$_SESSION['company']."'";
  
}



$qrytrans="select * from sales $aaa and b_id=0 order by p_date DESC";
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";

echo "SNo" ."\t"."Sale ID" ."\t". "Invoice". "\t". "Customer Name" ."\t". "Sales Date" ."\t". "Units" ."\t"."Net Payable" ."\t". "Remark" ."\n";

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


    echo $i."\t".$rowtrans['sno']."\t".$rowtrans['invoice']."\t".$rowtrans['customer']."\t".date($rowtrans['p_date'])."\t".$multiple2."\t".$rowtrans['samt']."\t".$rowtrans['remark']."\n";



$i++; 
     
}

?>


<?php
}
?>